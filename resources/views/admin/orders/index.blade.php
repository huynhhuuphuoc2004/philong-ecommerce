@extends('layouts.admin')

@section('header', 'Quản lý đơn hàng')

@section('content')
<div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mã đơn</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Khách hàng</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tổng tiền</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Thanh toán</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Ngày tạo</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Hành động</th>
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-4 text-sm font-mono font-medium">{{ $order->order_number }}</td>
                <td class="px-6 py-4 text-sm">{{ $order->user?->name ?? 'Khách lẻ' }}</td>
                <td class="px-6 py-4 text-sm text-right font-medium text-emerald-700">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                <td class="px-6 py-4 text-center">
                    @php
                        $colors = ['pending'=>'yellow','processing'=>'blue','shipped'=>'indigo','completed'=>'emerald','cancelled'=>'red'];
                        $c = $colors[$order->status] ?? 'gray';
                    @endphp
                    <span class="px-2 py-0.5 text-xs rounded-full bg-{{ $c }}-100 text-{{ $c }}-700">{{ $order->status_label }}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-0.5 text-xs rounded-full {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700' }}">
                        {{ $order->payment_status === 'paid' ? 'Đã TT' : 'Chưa TT' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 text-sm text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-emerald-600 hover:underline">Xem</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Chưa có đơn hàng nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $orders->links() }}</div>
</div>
@endsection
