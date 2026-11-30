@extends('layouts.admin')

@section('header', 'Đơn hàng: ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Chi tiết đơn hàng -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Sản phẩm trong đơn</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                        <th class="pb-3 pr-4 uppercase tracking-wider">Sản phẩm</th>
                        <th class="pb-3 px-4 uppercase tracking-wider text-center">SL</th>
                        <th class="pb-3 px-4 uppercase tracking-wider text-right">Đơn giá</th>
                        <th class="pb-3 pl-4 uppercase tracking-wider text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($order->items as $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 pr-4 font-bold text-gray-900">
                            <div class="flex items-center gap-3.5">
                                @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name ?? '' }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100 shadow-2xs shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-400 font-bold text-[11px] shrink-0">
                                        No img
                                    </div>
                                @endif
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-900">{{ $item->product->name ?? 'Sản phẩm không xác định' }}</span>
                                    @if($item->variant)
                                        <span class="text-xs text-gray-500 font-medium mt-0.5">Phân loại: {{ $item->variant->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center font-medium">{{ $item->quantity }}</td>
                        <td class="py-4 px-4 text-right text-gray-500">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                        <td class="py-4 pl-4 text-right font-bold text-gray-900">{{ number_format($item->subtotal, 0, ',', '.') }} ₫</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="py-4 pr-4 text-sm font-bold text-right text-gray-700 border-b border-gray-50">Phí vận chuyển:</td>
                        <td class="py-4 pl-4 text-sm text-right font-bold border-b border-gray-50">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="pt-4 pr-4 text-sm font-bold text-right text-gray-900">Tổng cộng:</td>
                        <td class="pt-4 pl-4 text-base font-bold text-right text-brand">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Thông tin và cập nhật trạng thái -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Thông tin khách hàng</h3>
            @php
                $addressParts = explode(' - ', $order->shipping_address, 3);
                $cleanName = count($addressParts) >= 3 ? trim($addressParts[0]) : ($order->user?->name ?? 'Khách lẻ');
                $cleanPhone = count($addressParts) >= 3 ? trim($addressParts[1]) : ($order->user?->phone ?? '-');
                $cleanAddress = count($addressParts) >= 3 ? trim($addressParts[2]) : (count($addressParts) == 2 ? trim($addressParts[1]) : $order->shipping_address);

                $paymentMethodText = match($order->payment_method) {
                    'cod' => 'Thanh toán khi nhận hàng (COD)',
                    'bank_transfer' => 'Chuyển khoản / Online (Ngân hàng)',
                    default => $order->payment_method ? strtoupper($order->payment_method) : 'Không xác định'
                };
            @endphp
            <div class="space-y-3">
                <p class="text-sm"><span class="font-bold text-gray-700">Tên:</span> <span class="font-medium text-gray-900">{{ $cleanName }}</span></p>
                <p class="text-sm"><span class="font-bold text-gray-700">Email:</span> <span class="font-medium text-gray-900">{{ $order->user?->email ?? '-' }}</span></p>
                @if($cleanPhone && $cleanPhone !== '-')
                <p class="text-sm"><span class="font-bold text-gray-700">Số điện thoại:</span> <span class="font-medium text-gray-900">{{ $cleanPhone }}</span></p>
                @endif
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-sm font-bold text-gray-700 mb-1">Địa chỉ giao hàng:</p>
                    <p class="text-sm text-gray-600 font-medium">{{ $cleanAddress }}</p>
                </div>
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-sm font-bold text-gray-700 mb-1">Phương thức thanh toán:</p>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold {{ $order->payment_method === 'cod' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                        {{ $paymentMethodText }}
                    </span>
                </div>
                @if($order->notes)
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-sm font-bold text-gray-700 mb-1">Ghi chú:</p>
                    <p class="text-sm text-gray-600 font-medium">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Cập nhật trạng thái</h3>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    @php
                        $badgeClasses = match($order->status) {
                            'pending' => 'bg-amber-50 text-amber-600',
                            'processing' => 'bg-blue-50 text-blue-600',
                            'shipped' => 'bg-indigo-50 text-indigo-600',
                            'completed' => 'bg-emerald-50 text-emerald-600',
                            'cancelled' => 'bg-red-50 text-red-600',
                            default => 'bg-gray-50 text-gray-600',
                        };
                        $optionClasses = [
                            'pending' => 'text-amber-600 font-bold',
                            'processing' => 'text-blue-600 font-bold',
                            'shipped' => 'text-indigo-600 font-bold',
                            'completed' => 'text-emerald-600 font-bold',
                            'cancelled' => 'text-red-600 font-bold'
                        ];
                    @endphp
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-sm font-bold text-gray-700">Trạng thái đơn hàng</label>
                        <span class="px-2 py-0.5 text-[11px] font-bold rounded-md inline-block whitespace-nowrap {{ $badgeClasses }}">{{ $order->status_label }}</span>
                    </div>
                    <select name="status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm font-bold text-gray-800">
                        @foreach(['pending'=>'Chờ xác nhận','processing'=>'Đã xác nhận','shipped'=>'Đang giao hàng','completed'=>'Đã giao hàng','cancelled'=>'Đã hủy'] as $val => $label)
                            <option value="{{ $val }}" class="{{ $optionClasses[$val] ?? '' }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Trạng thái thanh toán</label>
                    <select name="payment_status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm font-medium text-gray-700">
                        <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                    </select>
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-sm transition-colors cursor-pointer">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-center gap-2 w-full px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-bold hover:bg-gray-50 transition-colors text-gray-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Quay lại danh sách
        </a>
    </div>
</div>
@endsection
