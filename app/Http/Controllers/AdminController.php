<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();

        // Filter pesanan yang masih aktif (tidak completed/cancelled atau masih dalam 30 menit)
        $thirtyMinutesAgo = now()->subMinutes(30);

        $totalOrders = Order::where(function($query) use ($thirtyMinutesAgo) {
            $query->whereIn('status', ['pending', 'ready'])
                  ->orWhere(function($subQuery) use ($thirtyMinutesAgo) {
                      $subQuery->whereIn('status', ['completed', 'cancelled'])
                               ->where('updated_at', '>', $thirtyMinutesAgo);
                  });
        })->count();

        $pendingOrders = Order::where('status', 'pending')->count();
        $readyOrders = Order::where('status', 'ready')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        // Pendapatan hanya dari pesanan completed (tidak peduli waktu)
        $todayRevenue = Order::whereDate('created_at', today())
                            ->where('status', 'completed')
                            ->sum('total');

        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year)
                              ->where('status', 'completed')
                              ->sum('total');

        // Recent orders: hanya yang masih aktif atau baru saja completed/cancelled (dalam 30 menit)
        $recentOrders = Order::with('orderItems.product')
                            ->where(function($query) use ($thirtyMinutesAgo) {
                                $query->whereIn('status', ['pending', 'ready'])
                                      ->orWhere(function($subQuery) use ($thirtyMinutesAgo) {
                                          $subQuery->whereIn('status', ['completed', 'cancelled'])
                                                   ->where('updated_at', '>', $thirtyMinutesAgo);
                                      });
                            })
                            ->latest()
                            ->take(5)
                            ->get();

        $lowStockProducts = Product::where('stock', '<=', 10)->get();

        return view('admin', compact(
            'totalProducts', 'totalOrders', 'pendingOrders', 'readyOrders',
            'completedOrders', 'todayRevenue', 'monthlyRevenue', 'recentOrders', 'lowStockProducts'
        ));
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function dailyReport()
    {
        $date = request('date', today()->format('Y-m-d'));
        $orders = Order::whereDate('created_at', $date)
                      ->with('orderItems.product')
                      ->get();

        $totalRevenue = $orders->where('status', 'completed')->sum('total');
        $totalOrders = $orders->count();

        return response()->json([
            'date' => $date,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'orders' => $orders
        ]);
    }

    public function monthlyReport()
    {
        $month = request('month', now()->month);
        $year = request('year', now()->year);

        $orders = Order::whereMonth('created_at', $month)
                      ->whereYear('created_at', $year)
                      ->with('orderItems.product')
                      ->get();

        $totalRevenue = $orders->where('status', 'completed')->sum('total');
        $totalOrders = $orders->count();

        // Daily breakdown
        $dailyData = [];
        for ($day = 1; $day <= 31; $day++) {
            $dayOrders = $orders->filter(function ($order) use ($day) {
                return $order->created_at->day == $day;
            });

            $dailyData[] = [
                'day' => $day,
                'revenue' => $dayOrders->where('status', 'completed')->sum('total'),
                'orders' => $dayOrders->count()
            ];
        }

        return response()->json([
            'month' => $month,
            'year' => $year,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'dailyData' => $dailyData
        ]);
    }

    public function yearlyReport()
    {
        $year = request('year', now()->year);

        $orders = Order::whereYear('created_at', $year)
                      ->with('orderItems.product')
                      ->get();

        $totalRevenue = $orders->where('status', 'completed')->sum('total');
        $totalOrders = $orders->count();

        // Monthly breakdown
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthOrders = $orders->filter(function ($order) use ($month) {
                return $order->created_at->month == $month;
            });

            $monthlyData[] = [
                'month' => $month,
                'monthName' => Carbon::create()->month($month)->format('F'),
                'revenue' => $monthOrders->where('status', 'completed')->sum('total'),
                'orders' => $monthOrders->count()
            ];
        }

        return response()->json([
            'year' => $year,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'monthlyData' => $monthlyData
        ]);
    }
}
