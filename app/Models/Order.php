<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'customer_name',
        'phone',
        'customer_email',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'snap_token',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_transaction_status',
        'payment_proof',
        'payment_note',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Boot method to generate unique order_id
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_id)) {
                $order->order_id = self::generateUniqueOrderId();
            }
        });
    }

    /**
     * Generate unique order ID for Midtrans
     */
    public static function generateUniqueOrderId()
    {
        do {
            $orderId = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        } while (self::where('order_id', $orderId)->exists());

        return $orderId;
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Check if order can be cancelled
     */
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending']) && $this->payment_status !== 'paid';
    }

    /**
     * Cancel the order
     */
    public function cancel($reason, $cancelledBy = 'user')
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
            'cancelled_by' => $cancelledBy,
            'updated_at' => now()
        ]);

        // Restore stock for cancelled items
        foreach ($this->orderItems as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        return true;
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }
}
