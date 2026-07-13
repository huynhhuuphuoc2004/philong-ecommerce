<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalOrders = \App\Models\Order::count();
        $lastMonthOrders = \App\Models\Order::whereMonth('created_at', now()->subMonth()->month)->count();

        $newCustomers = \App\Models\User::where('role', 'customer')->whereMonth('created_at', now()->month)->count();
        $lastMonthCustomers = \App\Models\User::where('role', 'customer')->whereMonth('created_at', now()->subMonth()->month)->count();

        $totalProducts = \App\Models\Product::count();

        $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_amount');
        $lastMonthRevenue = \App\Models\Order::where('status', 'completed')->whereMonth('created_at', now()->subMonth()->month)->sum('total_amount');

        // Revenue analytics for the last 7 days ending on selected date
        $selectedDate = $request->has('date') ? \Carbon\Carbon::parse($request->date) : now();
        
        $revenueAnalytics = collect();
        $maxRevenue = 0;
        
        $dayMap = [
            'Mon' => 'T2', 'Tue' => 'T3', 'Wed' => 'T4', 'Thu' => 'T5', 
            'Fri' => 'T6', 'Sat' => 'T7', 'Sun' => 'CN'
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = $selectedDate->copy()->subDays($i);
            $revenue = \App\Models\Order::whereDate('created_at', $date->toDateString())
                ->where('status', 'completed')
                ->sum('total_amount');
            
            $revenueAnalytics->push([
                'day' => $dayMap[$date->format('D')] ?? $date->format('D'),
                'revenue' => $revenue,
                'date' => $date->format('d/m/Y')
            ]);
            
            if ($revenue > $maxRevenue) {
                $maxRevenue = $revenue;
            }
        }

        // Recent orders
        $recentOrders = \App\Models\Order::with(['user', 'items.product'])->latest()->take(10)->get();

        return view('admin.dashboard.index', compact(
            'totalOrders', 'lastMonthOrders', 
            'newCustomers', 'lastMonthCustomers', 
            'totalProducts', 
            'totalRevenue', 'lastMonthRevenue',
            'revenueAnalytics', 'maxRevenue', 
            'selectedDate',
            'recentOrders'
        ));
    }
}
