<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function index()
    {
        // Filter pesanan yang masih aktif (tidak completed/cancelled atau masih dalam 30 menit)
        $thirtyMinutesAgo = now()->subMinutes(30);
        
        $orders = Order::with('orderItems.product')
                      ->where(function($query) use ($thirtyMinutesAgo) {
                          $query->whereIn('status', ['pending', 'ready'])
                                ->orWhere(function($subQuery) use ($thirtyMinutesAgo) {
                                    $subQuery->whereIn('status', ['completed', 'cancelled'])
                                             ->where('updated_at', '>', $thirtyMinutesAgo);
                                });
                      })
                      ->latest()
                      ->paginate(10);
        
        // Status counts: hanya yang masih aktif
        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'completed' => Order::where(function($query) use ($thirtyMinutesAgo) {
                $query->where('status', 'completed')
                      ->where('updated_at', '>', $thirtyMinutesAgo);
            })->count(),
            'cancelled' => Order::where(function($query) use ($thirtyMinutesAgo) {
                $query->where('status', 'cancelled')
                      ->where('updated_at', '>', $thirtyMinutesAgo);
            })->count(),
        ];
        
        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,ready,completed,cancelled'
        ]);

        // Update status dan updated_at untuk tracking waktu perubahan
        $order->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'ready' => 'Siap Diambil',
            'completed' => 'Sudah Diambil',
            'cancelled' => 'Dibatalkan'
        ];

        return redirect()->back()
                        ->with('success', "Status pesanan #{$order->id} berhasil diubah menjadi {$statusLabels[$request->status]}");
    }
}
