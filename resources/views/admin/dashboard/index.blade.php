@extends('layouts.admin')

@section('header', 'Tổng quan doanh thu')

@section('content')


<div class="space-y-6 pb-8">
    <!-- Header Controls -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <button class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ now()->startOfMonth()->format('d/m/Y') }} - {{ now()->format('d/m/Y') }}
            </button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Tổng Đơn Hàng</span>
                <button type="button" onclick="document.getElementById('monthlyOrdersModal').classList.remove('hidden')" title="Xem thống kê đơn hàng theo từng tháng" class="w-8 h-8 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-700 flex items-center justify-center transition-all duration-200 cursor-pointer shadow-sm" style="background-color: #eff6ff; color: #2563eb;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($totalOrders) }}</span>

            </div>
            <div class="flex items-center gap-2 text-xs flex-wrap">
                <span class="flex items-center gap-0.5 font-bold {{ $ordersPercent >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                    @if($ordersPercent >= 0)
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    @else
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"></path></svg>
                    @endif
                    {{ $ordersPercent > 0 ? '+' : '' }}{{ number_format($ordersPercent, 2) }}%
                </span>
                <span class="text-gray-400 font-medium text-[11px] bg-gray-50 px-1.5 py-0.5 rounded">Tháng trước: {{ number_format($lastMonthOrders) }}</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Khách Hàng Mới</span>
                <button type="button" onclick="document.getElementById('monthlyCustomersModal').classList.remove('hidden')" title="Xem thống kê khách hàng mới theo từng tháng" class="w-8 h-8 rounded-full bg-purple-50 hover:bg-purple-100 text-purple-600 hover:text-purple-700 flex items-center justify-center transition-all duration-200 cursor-pointer shadow-sm" style="background-color: #faf5ff; color: #9333ea;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </button>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($newCustomers) }}</span>

            </div>
            <div class="flex items-center gap-2 text-xs flex-wrap">
                <span class="flex items-center gap-0.5 font-bold {{ $customersPercent >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                    @if($customersPercent >= 0)
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    @else
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"></path></svg>
                    @endif
                    {{ $customersPercent > 0 ? '+' : '' }}{{ number_format($customersPercent, 2) }}%
                </span>
                <span class="text-gray-400 font-medium text-[11px] bg-gray-50 px-1.5 py-0.5 rounded">Tháng trước: {{ number_format($lastMonthCustomers) }}</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Tổng Sản Phẩm</span>
                <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 shadow-sm" style="background-color: #f0fdf4; color: #0d9488;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($totalProducts) }}</span>
            </div>
            <p class="text-xs text-gray-400">Đang có trong hệ thống</p>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Tổng Doanh Thu</span>
                <a href="{{ route('admin.revenue') }}" title="Mở trang biểu đồ phân tích doanh thu từng tháng theo năm" class="w-8 h-8 rounded-full bg-amber-100 hover:bg-amber-200 text-amber-600 hover:text-amber-700 flex items-center justify-center transition-all duration-200 cursor-pointer shadow-sm" style="background-color: #fef3c7; color: #d97706;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </a>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($totalRevenue, 0, ',', '.') }}đ</span>

            </div>
            <div class="flex items-center gap-2 text-xs flex-wrap">
                <span class="flex items-center gap-0.5 font-bold {{ $revenuePercent >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                    @if($revenuePercent >= 0)
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    @else
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"></path></svg>
                    @endif
                    {{ $revenuePercent > 0 ? '+' : '' }}{{ number_format($revenuePercent, 2) }}%
                </span>
                <span class="text-gray-400 font-medium text-[11px] bg-gray-50 px-1.5 py-0.5 rounded">Tháng trước: {{ number_format($lastMonthRevenue, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Analytics -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg">Phân Tích Doanh Thu 7 Ngày Qua</h3>
                <form id="chartDateForm" action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-1 text-sm font-medium text-gray-600 bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">
                    <input type="date" name="date" value="{{ $selectedDate->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="bg-transparent border-none p-0 text-sm font-medium text-gray-600 focus:ring-0 cursor-pointer outline-none" onchange="document.getElementById('chartDateForm').submit()">
                </form>
            </div>
            <!-- Mock Chart -->
            <div class="flex items-end justify-between relative pt-16 pb-0 border-b border-gray-100 pl-12 pr-4" style="height: 320px;">
                <!-- Y-axis lines -->
                @php
                    $step = $maxRevenue > 0 ? ceil($maxRevenue / 5) : 1000000;
                    if($step < 1000000 && $maxRevenue > 0) $step = ceil($step / 100000) * 100000;
                @endphp
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pt-16 pb-8 pl-12 pr-4">
                    @for($i = 5; $i >= 0; $i--)
                        @php
                            $val = $i * $step;
                            if($val >= 1000000) $label = round($val/1000000, 1) . 'tr';
                            elseif($val >= 1000) $label = round($val/1000, 1) . 'k';
                            else $label = '0';
                        @endphp
                        <div class="border-t border-gray-100 w-full flex items-center relative"><span class="absolute -left-3 transform -translate-x-full text-[10px] text-gray-400">{{ $label }}</span></div>
                    @endfor
                </div>
                
                <!-- Bars -->
                @foreach($revenueAnalytics as $data)
                    @php
                        $height = $maxRevenue > 0 ? ($data['revenue'] / ($step * 5)) * 100 : 0;
                        // Minimum height for visual effect if 0
                        $visualHeight = max($height, 2); 
                    @endphp
                    <div class="flex-1 flex flex-col justify-end items-center h-full z-10 group" title="{{ $data['date'] }}">
                        <div class="w-full flex-1 flex justify-center items-end relative">
                            <div class="w-6 md:w-10 rounded-xl transition-all duration-300 {{ $data['revenue'] == $maxRevenue && $maxRevenue > 0 ? 'relative opacity-100 shadow-lg' : 'hover:opacity-80 opacity-70' }}" style="height: {{ $visualHeight }}%; background-color: #059669;">
                                @if($data['revenue'] == $maxRevenue && $maxRevenue > 0)
                                    <div class="absolute -top-20 left-1/2 transform -translate-x-1/2 text-white text-[11px] font-bold py-1.5 px-2.5 rounded-lg whitespace-nowrap z-20 shadow-sm" style="background-color: #059669;">
                                        {{ number_format($data['revenue'], 0, ',', '.') }}đ
                                    </div>
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-white border-[3px]" style="border-color: #059669;"></div>
                                @endif
                            </div>
                        </div>
                        <div class="h-8 flex items-center justify-center mt-1">
                            <span class="text-[12px] font-medium text-gray-600">{{ $data['day'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Top Selling Products -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col h-full">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg">Sản Phẩm Nổi Bật</h3>
                <button type="button" onclick="document.getElementById('topProductsModal').classList.remove('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors" title="Xem tất cả">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto space-y-4 pr-1">
                @forelse($topProducts as $item)
                <div class="flex items-center gap-4 group cursor-pointer" onclick="document.getElementById('topProductsModal').classList.remove('hidden')">
                    <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 overflow-hidden flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-gray-900 truncate group-hover:text-emerald-600 transition-colors">{{ $item->product->name }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $item->total_sold }} đã bán</p>
                    </div>
                    <div class="text-sm font-bold text-gray-900 whitespace-nowrap">
                        {{ number_format($item->product->effective_price, 0, ',', '.') }}đ
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-sm text-gray-500">
                    Chưa có dữ liệu
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-900 text-lg">Đơn Hàng Gần Đây</h3>
            <div class="flex gap-3">
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2 border border-gray-200 px-3 py-1.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Xem Tất Cả
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                        <th class="pb-4 px-4 uppercase tracking-wider">Mã ĐH</th>
                        <th class="pb-4 px-4 uppercase tracking-wider">Ngày Tạo</th>
                        <th class="pb-4 px-4 uppercase tracking-wider">Khách Hàng</th>
                        <th class="pb-4 px-4 uppercase tracking-wider">Trạng Thái</th>
                        <th class="pb-4 px-4 uppercase tracking-wider">Sản Phẩm</th>
                        <th class="pb-4 px-4 uppercase tracking-wider text-right">Tổng Tiền</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($recentOrders as $order)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group cursor-pointer" onclick="window.location='{{ route('admin.orders.index') }}'">
                        <td class="py-4 px-4 font-bold text-gray-900">{{ $order->order_number }}</td>
                        <td class="py-4 px-4 text-gray-500 font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-4 px-4 text-gray-700 font-medium">{{ $order->user->name ?? 'Khách' }}</td>
                        <td class="py-4 px-4">
                            @php
                                $badgeClasses = match($order->status) {
                                    'pending' => 'bg-amber-50 text-amber-600',
                                    'processing' => 'bg-blue-50 text-blue-600',
                                    'shipped' => 'bg-indigo-50 text-indigo-600',
                                    'completed' => 'bg-emerald-50 text-emerald-600',
                                    'cancelled' => 'bg-red-50 text-red-600',
                                    default => 'bg-gray-50 text-gray-600',
                                };
                            @endphp
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-md inline-block whitespace-nowrap {{ $badgeClasses }}">{{ $order->status_label }}</span>
                        </td>
                        <td class="py-4 px-4 text-gray-500 font-medium">{{ $order->items->count() }} sản phẩm</td>
                        <td class="py-4 px-4 font-bold text-brand text-right">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">Chưa có đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Top Selling Products Modal -->
<div id="topProductsModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="document.getElementById('topProductsModal').classList.add('hidden')"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-5xl max-h-[90vh] flex flex-col transform transition-all">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-gray-100">
                <h3 class="font-bold text-gray-900 text-base sm:text-lg">Tất Cả Sản Phẩm Nổi Bật</h3>
                <button type="button" onclick="document.getElementById('topProductsModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors bg-gray-50 hover:bg-gray-100 p-1.5 rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-1">
                @forelse($allTopProducts as $index => $item)
                <div class="flex items-center gap-3 py-1.5 px-3 hover:bg-gray-50/80 rounded-xl transition-colors border border-transparent hover:border-gray-100">
                    <div class="w-6 flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-bold {{ $index < 3 ? 'text-emerald-600 bg-emerald-50 w-5 h-5 rounded-full flex items-center justify-center text-[11px]' : 'text-gray-400' }}">{{ $index + 1 }}</span>
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-gray-50 border border-gray-100 overflow-hidden flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-[13px] font-bold text-gray-900 break-words leading-snug">{{ $item->product->name }}</h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-[11px] font-medium text-gray-600 bg-gray-100 px-1.5 py-0.5 rounded">{{ $item->total_sold }} đã bán</span>
                            <span class="text-[11px] text-gray-400">{{ $item->product->category->name ?? 'Không phân loại' }}</span>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0 ml-2">
                        <div class="text-[13px] font-bold text-brand">{{ number_format($item->product->effective_price, 0, ',', '.') }}đ</div>
                        @if($item->product->sale_price)
                            <div class="text-[10px] text-gray-400 line-through">{{ number_format($item->product->price, 0, ',', '.') }}đ</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <p class="text-gray-500 font-medium text-sm">Chưa có sản phẩm nổi bật</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Monthly Orders Statistics Modal -->
<div id="monthlyOrdersModal" class="fixed inset-0 z-50 {{ (request('open_modal') == 'orders' || (request('open_modal') == '1' && !request()->has('customer_year'))) ? '' : 'hidden' }}">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="document.getElementById('monthlyOrdersModal').classList.add('hidden')"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[88vh] flex flex-col transform transition-all overflow-hidden">
            <!-- Spacious Header with Year Selector -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white flex-wrap gap-4">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Số Lượng Đơn Hàng Theo Từng Tháng ({{ $selectedYear }})</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Thống kê chi tiết đơn hàng và doanh thu phát sinh trong 12 tháng năm {{ $selectedYear }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Year Filter Form -->
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2 m-0">
                        @if(request('date'))
                            <input type="hidden" name="date" value="{{ request('date') }}">
                        @endif
                        @if(request('customer_year'))
                            <input type="hidden" name="customer_year" value="{{ request('customer_year') }}">
                        @endif
                        <input type="hidden" name="open_modal" value="orders">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Năm:</span>
                        <select name="order_year" onchange="this.form.submit()" class="bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl px-3 py-1.5 text-sm font-bold text-gray-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none cursor-pointer transition-colors shadow-2xs">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                    
                    <button type="button" onclick="document.getElementById('monthlyOrdersModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors bg-gray-50 hover:bg-gray-100 p-2 rounded-full border border-gray-100 shadow-sm" title="Đóng">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
            
            <!-- Spacious 4-Column Grid Body -->
            <div class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($monthlyOrders as $item)
                        <div class="p-4 rounded-2xl {{ $item['is_current'] ? 'bg-emerald-50 shadow-md' : 'border border-gray-100 bg-white hover:border-gray-200 shadow-xs' }} transition-all flex flex-col justify-between" {!! $item['is_current'] ? 'style="border: 2px solid #10b981;"' : '' !!}>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold {{ $item['is_current'] ? 'text-emerald-700' : 'text-gray-800' }}">
                                    {{ $item['month'] }}
                                </span>
                                @if($item['is_current'])
                                    <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">Tháng hiện tại</span>
                                @endif
                            </div>
                            <div class="flex items-baseline gap-1.5 my-2">
                                <span class="text-2xl font-black {{ $item['is_current'] ? 'text-emerald-700' : ($item['count'] > 0 ? 'text-gray-900' : 'text-gray-400') }}">{{ number_format($item['count']) }}</span>
                                <span class="text-xs {{ $item['is_current'] ? 'text-emerald-600' : 'text-gray-500' }} font-medium">đơn hàng</span>
                            </div>
                            @if($item['count'] > 0)
                                <div class="mt-3 pt-2.5 {{ $item['is_current'] ? 'flex items-center justify-between text-xs' : 'border-t border-gray-100 flex items-center justify-between text-xs' }}" {!! $item['is_current'] ? 'style="border-top: 1px solid #a7f3d0;"' : '' !!}>
                                    <span class="text-emerald-600 font-bold truncate pr-2" title="Doanh thu hoàn thành">{{ number_format($item['revenue'], 0, ',', '.') }}đ</span>
                                    <span class="{{ $item['is_current'] ? 'text-emerald-600' : 'text-gray-500' }} whitespace-nowrap">Hoàn thành: <strong class="{{ $item['is_current'] ? 'text-emerald-700' : 'text-gray-800' }} font-bold">{{ $item['completed_count'] }}</strong></span>
                                </div>
                            @else
                                <div class="mt-3 pt-2.5 {{ $item['is_current'] ? 'text-emerald-600 font-medium text-xs italic text-center' : 'border-t border-gray-100 text-gray-400 text-xs italic text-center' }}" {!! $item['is_current'] ? 'style="border-top: 1px solid #a7f3d0;"' : '' !!}>
                                    Chưa có phát sinh
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly New Customers Statistics Modal -->
<div id="monthlyCustomersModal" class="fixed inset-0 z-50 {{ (request('open_modal') == 'customers' || request()->has('customer_year')) ? '' : 'hidden' }}">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="document.getElementById('monthlyCustomersModal').classList.add('hidden')"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl max-h-[88vh] flex flex-col transform transition-all overflow-hidden">
            <!-- Spacious Header with Total Users & Year Selector -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white flex-wrap gap-4">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Khách Hàng Mới Theo Từng Tháng ({{ $selectedCustomerYear }})</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Thống kê chi tiết tài khoản người dùng đăng ký mới trong năm {{ $selectedCustomerYear }}</p>
                </div>
                <div class="flex items-center gap-4 flex-wrap">
                    <!-- Total Registered Users Badge (Without Icon) -->
                    <div class="bg-emerald-50 px-4 py-2 rounded-xl text-right shadow-xs" style="border: 1px solid #a7f3d0;" title="Tổng số khách hàng đã đăng ký (trừ tài khoản quản trị viên)">
                        <div class="text-[10px] font-bold text-emerald-700 uppercase tracking-wide">Tất cả người dùng</div>
                        <div class="text-base font-black text-emerald-900">{{ number_format($totalRegisteredCustomers) }} <span class="text-xs font-semibold text-emerald-600">tài khoản</span></div>
                    </div>

                    <!-- Year Filter Form -->
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2 m-0">
                        @if(request('date'))
                            <input type="hidden" name="date" value="{{ request('date') }}">
                        @endif
                        @if(request('order_year'))
                            <input type="hidden" name="order_year" value="{{ request('order_year') }}">
                        @endif
                        <input type="hidden" name="open_modal" value="customers">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Năm:</span>
                        <select name="customer_year" onchange="this.form.submit()" class="bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl px-3 py-1.5 text-sm font-bold text-gray-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none cursor-pointer transition-colors shadow-2xs">
                            @foreach($availableCustomerYears as $year)
                                <option value="{{ $year }}" {{ $selectedCustomerYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                    
                    <button type="button" onclick="document.getElementById('monthlyCustomersModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors bg-gray-50 hover:bg-gray-100 p-2 rounded-full border border-gray-100 shadow-sm" title="Đóng">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
            
            <!-- Spacious 4-Column Grid Body -->
            <div class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($monthlyCustomers as $item)
                        <div class="p-4 rounded-2xl {{ $item['is_current'] ? 'bg-emerald-50 shadow-md' : 'border border-gray-100 bg-white hover:border-gray-200 shadow-xs' }} transition-all flex flex-col justify-between" {!! $item['is_current'] ? 'style="border: 2px solid #10b981;"' : '' !!}>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold {{ $item['is_current'] ? 'text-emerald-700' : 'text-gray-800' }}">
                                    {{ $item['month'] }}
                                </span>
                                @if($item['is_current'])
                                    <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">Tháng hiện tại</span>
                                @endif
                            </div>
                            <div class="flex items-baseline gap-1.5 my-2">
                                <span class="text-2xl font-black {{ $item['is_current'] ? 'text-emerald-700' : ($item['count'] > 0 ? 'text-gray-900' : 'text-gray-400') }}">{{ number_format($item['count']) }}</span>
                                <span class="text-xs {{ $item['is_current'] ? 'text-emerald-600' : 'text-gray-500' }} font-medium">tài khoản mới</span>
                            </div>
                            @if($item['count'] > 0)
                                <div class="mt-3 pt-2.5 {{ $item['is_current'] ? 'flex items-center justify-between text-xs' : 'border-t border-gray-100 flex items-center justify-between text-xs' }}" {!! $item['is_current'] ? 'style="border-top: 1px solid #a7f3d0;"' : '' !!}>
                                    <span class="text-emerald-600 font-semibold" title="Tài khoản đăng ký mới">Đăng ký trong tháng</span>
                                    <span class="{{ $item['is_current'] ? 'text-emerald-700' : 'text-gray-800' }} font-bold">+{{ number_format($item['count']) }}</span>
                                </div>
                            @else
                                <div class="mt-3 pt-2.5 {{ $item['is_current'] ? 'text-emerald-600 font-medium text-xs italic text-center' : 'border-t border-gray-100 text-gray-400 text-xs italic text-center' }}" {!! $item['is_current'] ? 'style="border-top: 1px solid #a7f3d0;"' : '' !!}>
                                    Chưa có đăng ký mới
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


