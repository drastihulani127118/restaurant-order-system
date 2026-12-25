<?php

namespace App\Http\Controllers;

use App\Models\Order;

class DashboardController extends Controller
{
    // Today's summary for the staff
    public function index()
    {
        $today = Order::whereDate('ordered_at', today());

        $todayOrders = (clone $today)->count();
        $todaySales = (clone $today)->where('status', '!=', 'cancelled')->sum('total_amount');

        // Number of orders in each status (all dates)
        $counts = Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        // Orders the kitchen still has to finish, oldest first
        $pending = Order::with('items')
            ->whereIn('status', ['placed', 'preparing'])
            ->orderBy('ordered_at')
            ->take(8)
            ->get();

        return view('dashboard', compact('todayOrders', 'todaySales', 'counts', 'pending'));
    }
}
