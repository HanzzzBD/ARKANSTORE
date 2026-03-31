<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    public function index()
    {
        $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));

        return view('index', compact('cartCount'));
    }

    public function products(Request $request)
    {
        $query = Product::where('stock', '>', 0);

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $products = $query->get();
        $categories = Product::select('category')->distinct()->pluck('category');
        $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));

        return view('user.products', compact('products', 'categories', 'cartCount'));
    }

    public function addToCart(Request $request)
    {
        try {
            $productId = $request->product_id;
            $quantity = $request->quantity ?? 1;

            $product = Product::findOrFail($productId);

            if ($product->stock < $quantity) {
                return response()->json(['error' => 'Stok tidak mencukupi'], 400);
            }

            $cart = Session::get('cart', []);

            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] += $quantity;
            } else {
                $cart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'image' => $product->image
                ];
            }

            Session::put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang',
                'cart_count' => array_sum(array_column($cart, 'quantity'))
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function cart()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        $cartCount = array_sum(array_column($cart, 'quantity'));

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('user.cart', compact('cart', 'total', 'cartCount'));
    }

    public function updateCart(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }

            Session::put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function removeFromCart(Request $request)
    {
        $productId = $request->product_id;
        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'customer_email' => 'nullable|email|max:255',
            'payment_method' => 'required|in:COD,MIDTRANS'
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'customer_email' => $request->customer_email,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'COD' ? 'paid' : 'pending',
            'status' => 'pending'
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);

            // Update stock
            $product = Product::find($item['id']);
            $product->decrement('stock', $item['quantity']);
        }

        Session::forget('cart');

        // Store order ID and phone in session for easy access
        Session::put('last_order_id', $order->id);
        Session::put('last_phone', $request->phone);

        // Handle different payment methods
        if ($request->payment_method === 'COD') {
            return redirect()->route('order.status')->with('success', 'Pesanan berhasil dibuat! Kode pesanan: ' . $order->order_id);
        } elseif ($request->payment_method === 'MIDTRANS') {
            Log::info('Redirecting to Midtrans payment for order: ' . $order->id);
            return redirect()->route('payment.midtrans', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
        }

        // This should never be reached due to validation, but just in case
        return redirect()->route('order.status')->with('error', 'Metode pembayaran tidak valid.');
    }

    public function orderStatus()
    {
        $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));

        // Get the last order ID and phone from session if available
        $lastOrderId = Session::get('last_order_id');
        $lastPhone = Session::get('last_phone');

        return view('user.order-status', compact('cartCount', 'lastOrderId', 'lastPhone'));
    }

    public function checkOrderStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'phone' => 'required|string'
        ]);

        $order = Order::where('id', $request->order_id)
                     ->where('phone', $request->phone)
                     ->with('orderItems.product')
                     ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan');
        }

        $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));
        return view('user.order-detail', compact('order', 'cartCount'));
    }

    public function cancelOrder(Request $request, Order $order)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        if (!$order->canBeCancelled()) {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan. Status: ' . $order->status);
        }

        if ($order->cancel($request->cancellation_reason, 'user')) {
            // Store order ID and phone in session for easy access after cancellation
            Session::put('last_order_id', $order->id);
            Session::put('last_phone', $order->phone);

            return redirect()->route('order.status')->with('success', 'Pesanan #' . $order->id . ' berhasil dibatalkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }

    public function showPayment(Order $order)
    {
        // If payment method is Midtrans, redirect to Midtrans payment page
        if ($order->payment_method === 'MIDTRANS') {
            return redirect()->route('payment.midtrans', $order->id);
        }

        $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));
        return view('user.payment', compact('order', 'cartCount'));
    }

    public function confirmPayment(Request $request, Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('error', 'Pesanan ini sudah dibayar.');
        }

        if ($order->status === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        if ($order->payment_method !== 'COD') {
            return redirect()->back()->with('error', 'Metode pembayaran ini tidak memerlukan konfirmasi manual.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_note' => 'nullable|string|max:500'
        ]);

        // Store payment proof
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'payment_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('payment_proofs', $filename, 'public');

            // Update order with payment proof
            $order->update([
                'payment_status' => 'pending_verification',
                'payment_proof' => $filename,
                'payment_note' => $request->payment_note
            ]);
        }

        return redirect()->route('order.status')->with('success', 'Bukti pembayaran berhasil diupload! Admin akan memverifikasi pembayaran Anda.');
    }

    /**
     * Show Midtrans payment page
     */
    public function showMidtransPayment(Order $order)
    {
        Log::info('showMidtransPayment called for order: ' . $order->id);

        // Check if order is already paid
        if ($order->payment_status === 'paid') {
            Log::info('Order already paid: ' . $order->id);
            return redirect()->route('order.status')->with('error', 'Pesanan ini sudah dibayar.');
        }

        // Check if order is cancelled
        if ($order->status === 'cancelled') {
            Log::info('Order is cancelled: ' . $order->id);
            return redirect()->route('order.status')->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        try {
            // Try direct redirect_url flow for seamless checkout
            Log::info('Attempting redirect_url flow for order: ' . $order->id);
            $redirectUrl = $this->paymentService->createRedirectUrl($order);
            Log::info('Redirecting to: ' . $redirectUrl);
            return redirect()->away($redirectUrl);
        } catch (\Exception $e) {
            // Fallback to Snap token + modal view
            Log::warning('redirect_url flow failed for order ' . $order->id . ': ' . $e->getMessage());
            try {
                Log::info('Falling back to Snap token for order: ' . $order->id);
                $snapToken = $this->paymentService->createSnapToken($order);
                $cartCount = array_sum(array_column(Session::get('cart', []), 'quantity'));
                return view('user.payment-midtrans', compact('order', 'snapToken', 'cartCount'));
            } catch (\Exception $inner) {
                Log::error('Error creating snap token for order ' . $order->id . ': ' . $inner->getMessage());
                return redirect()->back()->with('error', $inner->getMessage());
            }
        }
    }

    /**
     * Handle payment finish callback
     */
    public function paymentFinish(Request $request, Order $order)
    {
        Log::info('Payment finish callback for order: ' . $order->id);

        try {
            // Get transaction status from Midtrans
            $transactionStatus = $this->paymentService->getTransactionStatus($order->order_id);
            Log::info('Transaction status: ' . json_encode($transactionStatus));

            if ($transactionStatus->status_code == 200) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'ready',
                    'midtrans_transaction_id' => $transactionStatus->transaction_id,
                    'midtrans_payment_type' => $transactionStatus->payment_type,
                    'midtrans_transaction_status' => $transactionStatus->transaction_status,
                ]);

                Log::info('Payment successful for order: ' . $order->id);
                return redirect()->route('order.status')->with('success', 'Pembayaran berhasil! Terima kasih atas pembelian Anda. Kode pesanan: ' . $order->order_id);
            } else {
                Log::warning('Payment not completed for order: ' . $order->id . ', status: ' . $transactionStatus->status_code);
                return redirect()->route('order.status')->with('warning', 'Pembayaran belum selesai. Silakan coba lagi. Kode pesanan: ' . $order->order_id);
            }
        } catch (\Exception $e) {
            Log::error('Error in payment finish callback for order ' . $order->id . ': ' . $e->getMessage());
            return redirect()->route('order.status')->with('error', 'Terjadi kesalahan: ' . $e->getMessage() . '. Kode pesanan: ' . $order->order_id);
        }
    }

    /**
     * Handle payment unfinish callback
     */
    public function paymentUnfinish(Request $request, Order $order)
    {
        Log::info('Payment unfinish callback for order: ' . $order->id);
        return redirect()->route('order.status')->with('warning', 'Pembayaran belum selesai. Silakan coba lagi. Kode pesanan: ' . $order->order_id);
    }

    /**
     * Handle payment error callback
     */
    public function paymentError(Request $request, Order $order)
    {
        Log::info('Payment error callback for order: ' . $order->id);
        return redirect()->route('order.status')->with('error', 'Terjadi kesalahan saat pembayaran. Silakan coba lagi. Kode pesanan: ' . $order->order_id);
    }

    /**
     * Handle Midtrans webhook
     */
    public function webhook(Request $request)
    {
        try {
            $notification = $request->all();

            if ($this->paymentService->handleWebhook($notification)) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'failed'], 400);
            }
        } catch (\Exception $e) {
            Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
