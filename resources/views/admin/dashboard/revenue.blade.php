@extends('layouts.admin')

@section('header', 'Phân Tích Doanh Thu Theo Năm')

@section('content')
<div class="space-y-8 pb-12">
    <!-- Top Action Bar & Year Selector -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Doanh Thu 12 Tháng Năm {{ $selectedYear }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">Báo cáo tổng hợp doanh thu thuần từ các đơn hàng đã hoàn thành</p>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.revenue') }}" method="GET" class="flex items-center gap-2 m-0">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Chọn năm:</span>
                <select name="year" onchange="this.form.submit()" class="bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200 rounded-xl px-4 py-2 text-sm font-bold text-emerald-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none cursor-pointer transition-colors shadow-xs">
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>Năm {{ $year }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- KPI Summary Cards for Selected Year -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Total Revenue in Year -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <span class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Tổng Doanh Thu Năm {{ $selectedYear }}</span>
                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shadow-xs" style="background-color: #fef3c7; color: #d97706;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="relative z-10 my-2">
                <span class="text-3xl lg:text-4xl font-black text-gray-900">{{ number_format($totalYearRevenue, 0, ',', '.') }}đ</span>
            </div>
            <p class="text-xs text-amber-800 font-medium w-max px-3 py-1.5 rounded-xl mt-2" style="background-color: #fef3c7; color: #92400e;">Tổng số tiền thực thu trong cả năm</p>
        </div>

        <!-- Card 2: Total Completed Orders -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <span class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Đơn Hàng Giao Thành Công</span>
                <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="relative z-10 my-2">
                <span class="text-3xl lg:text-4xl font-black text-gray-900">{{ number_format($totalCompletedOrders) }} <span class="text-lg font-bold text-gray-600">đơn</span></span>
            </div>
            <p class="text-xs text-blue-700 font-medium bg-blue-50 w-max px-3 py-1.5 rounded-xl mt-2">Các đơn đã hoàn tất & quyết toán</p>
        </div>

        <!-- Card 3: Peak Month -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <span class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Doanh Thu Kỷ Lục 1 Tháng</span>
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
            </div>
            <div class="relative z-10 my-2">
                <span class="text-3xl lg:text-4xl font-black text-gray-900">{{ number_format($maxMonthlyRevenue, 0, ',', '.') }}đ</span>
            </div>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-xs text-emerald-800 font-bold bg-emerald-100 px-3 py-1.5 rounded-xl">Đỉnh cao: {{ $peakMonthLabel }}</span>
            </div>
        </div>
    </div>

    <!-- Main Chart Section -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6 pb-4 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                    Biểu Đồ Trực Quan Doanh Thu 12 Tháng
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Biểu diễn sự thay đổi quy mô doanh thu theo từng tháng trong năm {{ $selectedYear }}</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold text-gray-500 flex-wrap">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md inline-block shadow-2xs" style="background-color: #059669;"></span> Doanh thu tháng</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md inline-block shadow-2xs" style="background-color: #064e3b;"></span> Tháng hiện tại</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border-2 bg-white inline-block" style="border-color: #059669;"></span> Đỉnh doanh thu</span>
            </div>
        </div>
        
        <!-- Chart Container with overflow protection -->
        <div class="w-full overflow-x-auto pb-2">
            <div class="flex items-end justify-between gap-3 sm:gap-4 lg:gap-6 relative border-b border-gray-100" style="height: 420px; min-width: 680px; padding-top: 76px; padding-bottom: 0px; padding-left: 75px; padding-right: 24px;">
                <!-- Y-axis lines -->
                @php
                    $stepRev = $maxMonthlyRevenue > 0 ? ceil($maxMonthlyRevenue / 5) : 1000000;
                    if ($stepRev >= 1000000000) {
                        $stepRev = ceil($stepRev / 100000000) * 100000000;
                    } elseif ($stepRev >= 1000000) {
                        $stepRev = ceil($stepRev / 1000000) * 1000000;
                    } elseif ($stepRev >= 1000 && $maxMonthlyRevenue > 0) {
                        $stepRev = ceil($stepRev / 100000) * 100000;
                    }
                @endphp
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none" style="padding-top: 76px; padding-bottom: 32px; padding-left: 75px; padding-right: 24px;">
                    @for($i = 5; $i >= 0; $i--)
                        @php
                            $val = $i * $stepRev;
                            if($val >= 1000000000) $label = round($val/1000000000, 2) . ' tỷ';
                            elseif($val >= 1000000) $label = round($val/1000000, 1) . 'tr';
                            elseif($val >= 1000) $label = round($val/1000, 1) . 'k';
                            else $label = '0';
                        @endphp
                        <div class="border-t border-gray-100 w-full flex items-center relative">
                            <span class="absolute text-xs font-bold text-gray-500 whitespace-nowrap" style="right: 100%; margin-right: 14px; top: 0; transform: translateY(-50%);">{{ $label }}</span>
                        </div>
                    @endfor
                </div>
                
                <!-- Bars -->
                @foreach($monthlyRevenueAnalytics as $data)
                    @php
                        $height = ($maxMonthlyRevenue > 0 && ($stepRev * 5) > 0) ? ($data['revenue'] / ($stepRev * 5)) * 100 : 0;
                        $visualHeight = max($height, 2); 
                        $isMax = ($data['revenue'] == $maxMonthlyRevenue && $maxMonthlyRevenue > 0);
                        $barColor = $data['is_current'] ? '#064e3b' : '#059669';
                    @endphp
                    <div class="flex-1 flex flex-col justify-end items-center h-full z-10 group cursor-pointer" title="{{ $data['month_label'] }}: {{ number_format($data['revenue'], 0, ',', '.') }}đ ({{ $data['completed_count'] }} đơn)">
                        <div class="w-full flex-1 flex justify-center items-end relative">
                            <div class="w-6 sm:w-8 md:w-10 xl:w-12 rounded-xl transition-all duration-300 relative {{ $isMax ? 'opacity-100 shadow-xl' : 'hover:opacity-95 opacity-85 group-hover:opacity-100 group-hover:shadow-lg' }}" style="height: {{ $visualHeight }}%; background-color: {{ $barColor }};">
                                @if($data['revenue'] > 0)
                                    <div class="absolute text-white text-xs font-bold py-1.5 px-2.5 rounded-lg whitespace-nowrap z-30 shadow-md pointer-events-none transition-opacity duration-200 {{ $isMax ? 'opacity-100' : 'opacity-0 group-hover:opacity-100' }}" style="top: {{ $isMax ? '-60px' : '-42px' }}; left: 50%; transform: translateX(-50%); background-color: {{ $barColor }};">
                                        {{ number_format($data['revenue'], 0, ',', '.') }}đ
                                    </div>
                                    @if($isMax)
                                        <div class="absolute w-3.5 h-3.5 rounded-full bg-white border-[3px] shadow-xs z-20 pointer-events-none" style="top: -22px; left: 50%; transform: translateX(-50%); border-color: {{ $barColor }};"></div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="h-8 flex flex-col items-center justify-center mt-3">
                            <span class="text-xs sm:text-sm font-bold {{ $data['is_current'] ? 'text-emerald-900 font-black' : ($isMax ? 'text-emerald-800 font-black' : 'text-gray-700') }}">{{ $data['short_label'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Detailed Monthly Breakdown Grid -->
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
        <div class="mb-6 pb-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                Bảng Thống Kê Chi Tiết 12 Tháng (Năm {{ $selectedYear }})
            </h3>
            <p class="text-xs text-gray-400 mt-0.5">Dữ liệu doanh thu, số lượng đơn hoàn tất và giá trị trung bình trên mỗi đơn hàng</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($monthlyRevenueAnalytics as $item)
                @php
                    $avgOrderValue = $item['completed_count'] > 0 ? $item['revenue'] / $item['completed_count'] : 0;
                    $isMaxMonth = ($item['revenue'] == $maxMonthlyRevenue && $maxMonthlyRevenue > 0);
                @endphp
                <div class="p-5 rounded-2xl {{ $item['is_current'] ? 'bg-emerald-50 shadow-md' : 'border border-gray-100 bg-white hover:border-gray-200 shadow-2xs hover:shadow-xs' }} transition-all flex flex-col justify-between" {!! $item['is_current'] ? 'style="border: 2px solid #10b981;"' : '' !!}>
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-base font-bold {{ $item['is_current'] ? 'text-emerald-800 font-black' : ($isMaxMonth ? 'text-gray-900 font-black' : 'text-gray-900') }}">
                                {{ $item['month_label'] }}
                            </span>
                            @if($item['is_current'])
                                <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full shadow-2xs">Tháng hiện tại</span>
                            @elseif($isMaxMonth)
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shadow-2xs" style="background-color: #fef3c7; color: #92400e;">Cao nhất</span>
                            @endif
                        </div>
                        <div class="my-3">
                            <div class="text-xs text-gray-400 uppercase font-semibold">Doanh thu thuần</div>
                            <div class="text-2xl font-black mt-0.5 {{ $item['is_current'] ? 'text-emerald-700' : ($item['revenue'] > 0 ? 'text-emerald-600' : 'text-gray-400') }}">{{ number_format($item['revenue'], 0, ',', '.') }}đ</div>
                        </div>
                    </div>
                    
                    @if($item['completed_count'] > 0)
                        <div class="mt-4 pt-3.5 space-y-2 {{ $item['is_current'] ? 'border-t border-emerald-200' : 'border-t border-gray-100' }}">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 font-medium">Số đơn hoàn tất:</span>
                                <strong class="text-gray-900 font-bold bg-gray-100 px-2 py-0.5 rounded">{{ number_format($item['completed_count']) }} đơn</strong>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 font-medium">Trung bình/đơn:</span>
                                <strong class="text-emerald-700 font-bold">{{ number_format($avgOrderValue, 0, ',', '.') }}đ</strong>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 pt-3.5 border-t border-gray-100 text-gray-400 text-xs italic text-center py-2 bg-gray-50/50 rounded-xl">
                            Chưa phát sinh giao dịch
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
