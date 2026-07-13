@extends('layouts.admin')

@section('header', 'Đơn hàng: ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Chi tiết đơn hàng -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <h3 class="text-base font-semibold mb-4 border-b pb-2">Sản phẩm trong đơn</h3>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr>
                    <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Sản phẩm</th>
                    <th class="py-2 text-center text-xs font-medium text-gray-500 uppercase">SL</th>
                    <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Đơn giá</th>
                    <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach($order->items as $item)
                <tr>
                    <td class="py-3 text-sm">
                        {{ $item->product->name }}
                        @if($item->variant)
                            <span class="text-xs text-gray-400">({{ $item->variant->name }})</span>
                        @endif
                    </td>
                    <td class="py-3 text-sm text-center">{{ $item->quantity }}</td>
                    <td class="py-3 text-sm text-right">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                    <td class="py-3 text-sm text-right font-medium">{{ number_format($item->subtotal, 0, ',', '.') }} ₫</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="border-t">
                <tr>
                    <td colspan="3" class="py-2 text-sm font-medium text-right">Phí vận chuyển:</td>
                    <td class="py-2 text-sm text-right">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</td>
                </tr>
                <tr>
                    <td colspan="3" class="py-2 text-base font-bold text-right">Tổng cộng:</td>
                    <td class="py-2 text-base font-bold text-right text-emerald-700">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Thông tin và cập nhật trạng thái -->
    <div class="space-y-4">
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-semibold mb-3 border-b pb-2">Thông tin khách hàng</h3>
            <p class="text-sm mb-1"><span class="font-medium">Tên:</span> {{ $order->user?->name ?? 'Khách lẻ' }}</p>
            <p class="text-sm mb-1"><span class="font-medium">Email:</span> {{ $order->user?->email ?? '-' }}</p>
            <p class="text-sm mt-3 font-medium">Địa chỉ giao hàng:</p>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $order->shipping_address }}</p>
            @if($order->notes)
            <p class="text-sm mt-3 font-medium">Ghi chú:</p>
            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $order->notes }}</p>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
            <h3 class="text-sm font-semibold mb-3 border-b pb-2">Cập nhật trạng thái</h3>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium mb-1">Trạng thái đơn hàng</label>
                    <select name="status" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-2 py-1.5 text-sm bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        @foreach(['pending'=>'Chờ xử lý','processing'=>'Đang xử lý','shipped'=>'Đang giao','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'] as $val => $label)
                            <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Trạng thái thanh toán</label>
                    <select name="payment_status" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-2 py-1.5 text-sm bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                    </select>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
                    Lưu thay đổi
                </button>
            </form>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="block text-center text-sm text-gray-500 hover:text-emerald-600 hover:underline">← Quay lại danh sách</a>
    </div>
</div>
@endsection
