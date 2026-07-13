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
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($totalOrders) }}</span>

            </div>
            <p class="text-xs text-gray-400">Tháng trước: {{ number_format($lastMonthOrders) }}</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Khách Hàng Mới</span>
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($newCustomers) }}</span>

            </div>
            <p class="text-xs text-gray-400">Tháng trước: {{ number_format($lastMonthCustomers) }}</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <span class="text-gray-500 text-sm font-medium">Tổng Sản Phẩm</span>
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600">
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
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-3xl font-bold text-gray-900">{{ number_format($totalRevenue, 0, ',', '.') }}đ</span>

            </div>
            <p class="text-xs text-gray-400">Tháng trước: {{ number_format($lastMonthRevenue, 0, ',', '.') }}đ</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 gap-6">
        <!-- Revenue Analytics -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg">Phân Tích Doanh Thu 7 Ngày Qua</h3>
                <form id="chartDateForm" action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-1 text-sm font-medium text-gray-600 bg-gray-50 px-3 py-1.5 rounded-xl border border-gray-100">
                    <input type="date" name="date" value="{{ $selectedDate->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="bg-transparent border-none p-0 text-sm font-medium text-gray-600 focus:ring-0 cursor-pointer outline-none" onchange="document.getElementById('chartDateForm').submit()">
                </form>
            </div>
            <!-- Mock Chart -->
            <div class="flex items-end justify-between relative pt-8 pb-6 border-b border-gray-100 pl-12 pr-4" style="height: 320px;">
                <!-- Y-axis lines -->
                @php
                    $step = $maxRevenue > 0 ? ceil($maxRevenue / 5) : 1000000;
                    if($step < 1000000 && $maxRevenue > 0) $step = ceil($step / 100000) * 100000;
                @endphp
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pt-8 pb-6 pl-12 pr-4">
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
                    <div class="flex-1 flex justify-center z-10 relative group h-full items-end" title="{{ $data['date'] }}">
                        <div class="w-10 md:w-16 rounded-lg transition-all duration-300 {{ $data['revenue'] == $maxRevenue && $maxRevenue > 0 ? 'relative opacity-100 shadow-lg' : 'hover:opacity-80 opacity-70' }}" style="height: {{ $visualHeight }}%; background-color: #4ade80;">
                            @if($data['revenue'] == $maxRevenue && $maxRevenue > 0)
                                <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 text-white text-[10px] font-bold py-1 px-2 rounded-md whitespace-nowrap z-20" style="background-color: #4ade80;">
                                    {{ number_format($data['revenue'], 0, ',', '.') }}đ
                                </div>
                                <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-white border-[3px]" style="border-color: #4ade80;"></div>
                            @elseif($data['revenue'] > 0)
                                <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-[10px] font-bold py-1 px-2 rounded-md whitespace-nowrap z-20 opacity-0 group-hover:opacity-100 transition-opacity">
                                    {{ number_format($data['revenue'], 0, ',', '.') }}đ
                                </div>
                            @endif
                        </div>
                        <span class="absolute top-full mt-2 text-[12px] font-medium text-gray-600">{{ $data['day'] }}</span>
                    </div>
                @endforeach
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
                            @if($order->status == 'completed')
                                <span class="px-2.5 py-1 text-[11px] font-bold text-emerald-600 bg-emerald-50 rounded-md">{{ $order->status_label }}</span>
                            @elseif($order->status == 'cancelled')
                                <span class="px-2.5 py-1 text-[11px] font-bold text-red-600 bg-red-50 rounded-md">{{ $order->status_label }}</span>
                            @else
                                <span class="px-2.5 py-1 text-[11px] font-bold text-amber-600 bg-amber-50 rounded-md">{{ $order->status_label }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-gray-500 font-medium">{{ $order->items->count() }} sản phẩm</td>
                        <td class="py-4 px-4 font-bold text-[#f05a28] text-right">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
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
@endsection


