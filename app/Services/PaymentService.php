<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct()
    {
        // Configure Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Create Snap token for payment
     *
     * @param Order $order
     * @return string
     */
    public function createSnapToken(Order $order): string
    {
        try {
            // Check if order already has a valid snap token
            if ($order->snap_token && $order->payment_status === 'pending') {
                return $order->snap_token;
            }

            $params = $this->buildSnapParams($order);

            Log::info('Creating snap token for order: ' . $order->id, $params);

            $snapToken = Snap::getSnapToken($params);

            Log::info('Snap token created: ' . $snapToken);

            // Update order with snap token
            $order->update([
                'snap_token' => $snapToken,
                'payment_status' => 'pending'
            ]);

            return $snapToken;
        } catch (\Exception $e) {
            Log::error('Failed to create Snap token for order ' . $order->id . ': ' . $e->getMessage());
            Log::error('Exception details: ' . $e->getTraceAsString());
            throw new \Exception('Gagal membuat token pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Build common Snap params used for token or redirect_url
     *
     * @param Order $order
     * @return array
     */
    protected function buildSnapParams(Order $order): array
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_id,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone' => $order->phone,
                'email' => $order->customer_email ?? 'customer@example.com',
            ],
            'item_details' => $this->getItemDetails($order),
            'callbacks' => [
                'finish' => route('payment.finish', $order->id),
                'unfinish' => route('payment.unfinish', $order->id),
                'error' => route('payment.error', $order->id)
            ],
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s O'),
                'unit' => 'hour',
                'duration' => 24
            ]
        ];

        // Respect enabled payments if configured
        $enabled = config('midtrans.payment_methods');
        if (is_array($enabled) && !empty($enabled)) {
            $params['enabled_payments'] = $enabled;
        }

        return $params;
    }

    /**
     * Create transaction and return Midtrans redirect_url for direct checkout
     *
     * @param Order $order
     * @return string
     */
    public function createRedirectUrl(Order $order): string
    {
        try {
            $params = $this->buildSnapParams($order);

            // Add callbacks for better user experience
            $params['callbacks'] = [
                'finish' => route('payment.finish', $order->id),
                'unfinish' => route('payment.unfinish', $order->id),
                'error' => route('payment.error', $order->id)
            ];

            Log::info('Creating redirect_url for order: ' . $order->order_id, $params);

            $transaction = Snap::createTransaction($params);

            if (!isset($transaction->redirect_url)) {
                throw new \RuntimeException('Midtrans response missing redirect_url');
            }

            // Ensure snap_token is stored for consistency
            if (isset($transaction->token)) {
                $order->update([
                    'snap_token' => $transaction->token,
                    'payment_status' => 'pending'
                ]);
            }

            Log::info('redirect_url created: ' . $transaction->redirect_url);
            return $transaction->redirect_url;
        } catch (\Exception $e) {
            Log::error('Failed to create redirect_url for order ' . $order->order_id . ': ' . $e->getMessage());
            throw new \Exception('Gagal membuat tautan pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Get item details for Midtrans
     *
     * @param Order $order
     * @return array
     */
    private function getItemDetails(Order $order): array
    {
        $items = [];

        foreach ($order->orderItems as $orderItem) {
            $items[] = [
                'id' => (string) $orderItem->product_id,
                'price' => (int) $orderItem->product->price,
                'quantity' => (int) $orderItem->quantity,
                'name' => $orderItem->product->name,
                'category' => $orderItem->product->category ?? 'General',
            ];
        }

        // If no items, add a default item
        if (empty($items)) {
            $items[] = [
                'id' => '1',
                'price' => (int) $order->total,
                'quantity' => 1,
                'name' => 'Order #' . $order->id,
                'category' => 'General',
            ];
        }

        return $items;
    }

    /**
     * Get transaction status from Midtrans
     *
     * @param string $orderId
     * @return mixed
     */
    public function getTransactionStatus(string $orderId): mixed
    {
        try {
            return Transaction::status($orderId);
        } catch (\Exception $e) {
            Log::error('Failed to get transaction status: ' . $e->getMessage());
            throw new \Exception('Gagal mendapatkan status transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Handle webhook notification
     *
     * @param array $notification
     * @return bool
     */
    public function handleWebhook(array $notification): bool
    {
        try {
            $orderId = $notification['order_id'];
            $statusCode = $notification['status_code'];
            $grossAmount = $notification['gross_amount'];

            $order = Order::where('order_id', $orderId)->first();
            if (!$order) {
                Log::warning('Order not found for webhook: ' . $orderId);
                return false;
            }

            // Verify amount
            if ($order->total != $grossAmount) {
                Log::warning('Amount mismatch for order: ' . $orderId);
                return false;
            }

            // Update order status based on notification
            switch ($statusCode) {
                case '200':
                    $order->update([
                        'payment_status' => 'paid',
                        'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                        'midtrans_payment_type' => $notification['payment_type'] ?? null,
                        'midtrans_transaction_status' => $notification['transaction_status'] ?? null,
                    ]);
                    break;
                case '201':
                    $order->update([
                        'payment_status' => 'pending',
                        'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                        'midtrans_payment_type' => $notification['payment_type'] ?? null,
                        'midtrans_transaction_status' => $notification['transaction_status'] ?? null,
                    ]);
                    break;
                case '202':
                    $order->update([
                        'payment_status' => 'cancelled',
                        'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                        'midtrans_payment_type' => $notification['payment_type'] ?? null,
                        'midtrans_transaction_status' => $notification['transaction_status'] ?? null,
                    ]);
                    break;
                default:
                    Log::warning('Unknown status code: ' . $statusCode);
                    return false;
            }

            Log::info('Webhook processed successfully for order: ' . $orderId);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to process webhook: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Cancel transaction
     *
     * @param string $orderId
     * @return bool
     */
    public function cancelTransaction(string $orderId): bool
    {
        try {
            Transaction::cancel($orderId);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to cancel transaction: ' . $e->getMessage());
            return false;
        }
    }
}
