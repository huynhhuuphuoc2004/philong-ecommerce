@extends('layouts.admin')

@section('header', 'Quản lý đơn hàng')

@section('content')
<!-- Thanh công cụ Tìm kiếm & Lọc -->
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col xl:flex-row items-end xl:items-center gap-4">
        
        <!-- Ô tìm kiếm -->
        <div class="flex-grow w-full relative xl:min-w-[320px] flex">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm theo mã đơn, tên, email..." 
                   class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 hover:bg-white transition-colors z-0">
        </div>
        
        <!-- Các bộ lọc -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full xl:w-auto shrink-0">
            <select name="year" id="filter-year" onchange="toggleMonthFilter()" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Năm: Tất cả</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                @endforeach
            </select>

            <select name="month" id="filter-month" {{ !request('year') ? 'disabled' : '' }} class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-100">
                <option value="">Tháng: Tất cả</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}</option>
                @endfor
            </select>

            <select name="customer_id" class="w-full sm:w-auto max-w-[220px] truncate border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Khách hàng: Tất cả</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Trạng thái: Tất cả</option>
                <option value="pending" class="text-amber-600 font-bold" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="processing" class="text-blue-600 font-bold" {{ request('status') === 'processing' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="shipped" class="text-indigo-600 font-bold" {{ request('status') === 'shipped' ? 'selected' : '' }}>Đang giao hàng</option>
                <option value="completed" class="text-emerald-600 font-bold" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã giao hàng</option>
                <option value="cancelled" class="text-red-600 font-bold" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
            
            <div class="flex items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
                <button type="submit" class="flex-1 sm:flex-none bg-gray-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-900 transition-colors shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Lọc
                </button>
                
                @if(request()->hasAny(['search', 'year', 'month', 'customer_id', 'status']) && (request('search') || request('year') || request('month') || request('customer_id') || request('status')))
                    <a href="{{ route('admin.orders.index') }}" title="Xoá tất cả bộ lọc"
                       class="flex items-center justify-center px-3 py-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
    function toggleMonthFilter() {
        const yearSelect = document.getElementById('filter-year');
        const monthSelect = document.getElementById('filter-month');
        if (yearSelect && monthSelect) {
            if (yearSelect.value === '') {
                monthSelect.disabled = true;
                monthSelect.value = '';
            } else {
                monthSelect.disabled = false;
            }
        }
    }
</script>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                    <th class="pb-4 px-4 uppercase tracking-wider">Mã đơn</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Khách hàng</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Tổng tiền</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-center">Trạng thái</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-center">Thanh toán</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Ngày tạo</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($orders as $order)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group">
                    <td class="py-4 px-4 font-mono font-bold text-gray-900">{{ $order->order_number }}</td>
                    <td class="py-4 px-4 font-medium text-gray-700">{{ $order->user?->name ?? 'Khách lẻ' }}</td>
                    <td class="py-4 px-4 text-right font-bold text-brand">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                    <td class="py-4 px-4 text-center">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-50 text-amber-600',
                                'processing' => 'bg-blue-50 text-blue-600',
                                'shipped' => 'bg-indigo-50 text-indigo-600',
                                'completed' => 'bg-emerald-50 text-emerald-600',
                                'cancelled' => 'bg-red-50 text-red-600'
                            ];
                            $c = $statusClasses[$order->status] ?? 'bg-gray-50 text-gray-600';
                        @endphp
                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-md inline-block whitespace-nowrap {{ $c }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-md {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-orange-50 text-orange-600' }}">
                            {{ $order->payment_status === 'paid' ? 'Đã TT' : 'Chưa TT' }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-gray-500 font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-4 px-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-brand hover:text-brand-dark font-medium transition-colors">Xem</a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này vĩnh viễn không?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition-colors">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-sm text-gray-500">Chưa có đơn hàng nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
