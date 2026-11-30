<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalOrders = \App\Models\Order::count();
        $thisMonthOrders = \App\Models\Order::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count();
        $lastMonthOrders = \App\Models\Order::whereYear('created_at', now()->subMonth()->year)->whereMonth('created_at', now()->subMonth()->month)->count();

        $newCustomers = \App\Models\User::where('role', '!=', 'admin')->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count();
        $lastMonthCustomers = \App\Models\User::where('role', '!=', 'admin')->whereYear('created_at', now()->subMonth()->year)->whereMonth('created_at', now()->subMonth()->month)->count();

        $totalProducts = \App\Models\Product::count();

        $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_amount');
        $thisMonthRevenue = \App\Models\Order::where('status', 'completed')->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->sum('total_amount');
        $lastMonthRevenue = \App\Models\Order::where('status', 'completed')->whereYear('created_at', now()->subMonth()->year)->whereMonth('created_at', now()->subMonth()->month)->sum('total_amount');

        $ordersPercent = $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : ($thisMonthOrders > 0 ? 100 : 0);
        $customersPercent = $lastMonthCustomers > 0 ? (($newCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100 : ($newCustomers > 0 ? 100 : 0);
        $revenuePercent = $lastMonthRevenue > 0 ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : ($thisMonthRevenue > 0 ? 100 : 0);

        // Revenue analytics for the last 7 days ending on selected date
        $selectedDate = $request->has('date') ? \Carbon\Carbon::parse($request->date) : now();
        
        $revenueAnalytics = collect();
        $maxRevenue = 0;
        
        $dayMap = [
            'Mon' => 'Thứ 2', 'Tue' => 'Thứ 3', 'Wed' => 'Thứ 4', 'Thu' => 'Thứ 5', 
            'Fri' => 'Thứ 6', 'Sat' => 'Thứ 7', 'Sun' => 'CN'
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

        // Available years for order statistics (include last 5 years + any older years in DB)
        $selectedYear = $request->has('order_year') ? (int) $request->order_year : (int) now()->year;
        
        $dbYears = \App\Models\Order::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->filter()
            ->toArray();
            
        $defaultYears = range((int) now()->year, (int) now()->year - 4);
        $availableYears = array_unique(array_merge($dbYears, $defaultYears));
        rsort($availableYears);

        // Monthly orders statistics for selected year
        $monthlyOrders = collect();
        for ($m = 1; $m <= 12; $m++) {
            $monthOrders = \App\Models\Order::whereYear('created_at', $selectedYear)
                ->whereMonth('created_at', $m)
                ->get(['status', 'total_amount']);

            $monthlyOrders->push([
                'month' => 'Tháng ' . $m,
                'count' => $monthOrders->count(),
                'completed_count' => $monthOrders->where('status', 'completed')->count(),
                'revenue' => $monthOrders->where('status', 'completed')->sum('total_amount'),
                'is_current' => ($selectedYear === (int)now()->year && $m === (int)now()->month),
            ]);
        }

        // Available years for customer statistics (include last 5 years + any older years in DB)
        $selectedCustomerYear = $request->has('customer_year') ? (int) $request->customer_year : (int) now()->year;
        
        $dbCustomerYears = \App\Models\User::where('role', '!=', 'admin')
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->filter()
            ->toArray();
            
        $availableCustomerYears = array_unique(array_merge($dbCustomerYears, $defaultYears));
        rsort($availableCustomerYears);

        // Total registered users excluding admin accounts
        $totalRegisteredCustomers = \App\Models\User::where('role', '!=', 'admin')->count();

        // Monthly customers statistics for selected year
        $monthlyCustomers = collect();
        for ($m = 1; $m <= 12; $m++) {
            $monthCustomersCount = \App\Models\User::where('role', '!=', 'admin')
                ->whereYear('created_at', $selectedCustomerYear)
                ->whereMonth('created_at', $m)
                ->count();

            $monthlyCustomers->push([
                'month' => 'Tháng ' . $m,
                'count' => $monthCustomersCount,
                'is_current' => ($selectedCustomerYear === (int)now()->year && $m === (int)now()->month),
            ]);
        }

        // Top selling products
        $allTopProducts = \App\Models\OrderItem::select('product_id', \DB::raw('SUM(quantity) as total_sold'))
            ->has('product')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();
            
        $topProducts = $allTopProducts->take(5);

        return view('admin.dashboard.index', compact(
            'totalOrders', 'thisMonthOrders', 'lastMonthOrders', 'ordersPercent',
            'newCustomers', 'lastMonthCustomers', 'customersPercent',
            'totalProducts', 
            'totalRevenue', 'thisMonthRevenue', 'lastMonthRevenue', 'revenuePercent',
            'revenueAnalytics', 'maxRevenue', 
            'selectedDate',
            'recentOrders',
            'topProducts',
            'allTopProducts',
            'monthlyOrders',
            'availableYears',
            'selectedYear',
            'monthlyCustomers',
            'availableCustomerYears',
            'selectedCustomerYear',
            'totalRegisteredCustomers'
        ));
    }

    public function revenue(Request $request)
    {
        $selectedYear = $request->has('year') ? (int) $request->year : (int) now()->year;
        
        $dbYears = \App\Models\Order::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->filter()
            ->toArray();
            
        $defaultYears = range((int) now()->year, (int) now()->year - 4);
        $availableYears = array_unique(array_merge($dbYears, $defaultYears));
        rsort($availableYears);

        $monthlyRevenueAnalytics = collect();
        $maxMonthlyRevenue = 0;
        $peakMonthLabel = 'Chưa có';
        $totalYearRevenue = 0;
        $totalCompletedOrders = 0;
        
        for ($m = 1; $m <= 12; $m++) {
            $completedOrders = \App\Models\Order::whereYear('created_at', $selectedYear)
                ->whereMonth('created_at', $m)
                ->where('status', 'completed')
                ->get(['id', 'total_amount']);
                
            $monthRevenue = $completedOrders->sum('total_amount');
            $completedCount = $completedOrders->count();
            $totalYearRevenue += $monthRevenue;
            $totalCompletedOrders += $completedCount;
                
            $monthlyRevenueAnalytics->push([
                'month_label' => 'Tháng ' . $m,
                'short_label' => 'T' . $m,
                'revenue' => $monthRevenue,
                'completed_count' => $completedCount,
                'is_current' => ($selectedYear === (int)now()->year && $m === (int)now()->month),
            ]);
            
            if ($monthRevenue > $maxMonthlyRevenue) {
                $maxMonthlyRevenue = $monthRevenue;
                $peakMonthLabel = 'Tháng ' . $m;
            }
        }

        return view('admin.dashboard.revenue', compact(
            'monthlyRevenueAnalytics',
            'maxMonthlyRevenue',
            'peakMonthLabel',
            'selectedYear',
            'availableYears',
            'totalYearRevenue',
            'totalCompletedOrders'
        ));
    }
}
