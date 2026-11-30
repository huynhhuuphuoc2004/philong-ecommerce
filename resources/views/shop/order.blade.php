@extends('layouts.shop')

@section('title', 'Chi tiết đơn hàng ' . $order->order_number)

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Đơn hàng #{{ $order->order_number }}</h1>
            <a href="{{ route('profile.edit') }}" class="text-emerald-600 hover:text-emerald-700 font-medium">
                &larr; Quay lại
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Thông tin giao hàng</h3>
                    @php
                        $addressParts = explode(' - ', $order->shipping_address, 3);
                        $cleanAddress = count($addressParts) >= 3 ? trim($addressParts[2]) : (count($addressParts) == 2 ? trim($addressParts[1]) : $order->shipping_address);
                        $cleanPhone = count($addressParts) >= 3 ? trim($addressParts[1]) : null;
                    @endphp
                    <p class="text-gray-600 mb-2"><strong>Người nhận:</strong> {{ $order->user->name ?? ($addressParts[0] ?? 'Khách') }}</p>
                    @if($cleanPhone)
                    <p class="text-gray-600 mb-2"><strong>Số điện thoại:</strong> {{ $cleanPhone }}</p>
                    @endif
                    <p class="text-gray-600 mb-2"><strong>Địa chỉ:</strong> {{ $cleanAddress }}</p>
                    <p class="text-gray-600"><strong>Ghi chú:</strong> {{ $order->notes ?? 'Không có' }}</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Trạng thái</h3>
                    <p class="text-gray-600 mb-2"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    <p class="text-gray-600 mb-2"><strong>Trạng thái:</strong> 
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium 
                            {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                            {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                            {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                        ">
                            {{ $order->status_label }}
                        </span>
                    </p>
                    <p class="text-gray-600"><strong>Thanh toán:</strong> {{ $order->payment_method == 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản / Online' }}</p>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-900 mb-4">Sản phẩm đã mua</h3>
            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="p-4 font-semibold text-gray-600 text-sm">Sản phẩm</th>
                            <th class="p-4 font-semibold text-gray-600 text-sm text-center">Số lượng</th>
                            <th class="p-4 font-semibold text-gray-600 text-sm text-right">Đơn giá</th>
                            <th class="p-4 font-semibold text-gray-600 text-sm text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="p-4">
                                    <div class="flex items-center gap-4">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name ?? '' }}" class="w-16 h-16 object-cover rounded-lg border border-gray-100 shrink-0">
                                        @else
                                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 shrink-0">Ảnh</div>
                                        @endif
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900">{{ $item->product->name ?? 'Sản phẩm không xác định' }}</span>
                                            @if($item->variant)
                                                <span class="text-xs text-gray-500 font-medium mt-1">Phân loại: {{ $item->variant->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-center text-gray-600">{{ $item->quantity }}</td>
                                <td class="p-4 text-right text-gray-600">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                                <td class="p-4 text-right font-medium text-gray-900">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 text-sm border-t border-gray-100">
                        <tr>
                            <td colspan="3" class="p-4 text-right font-medium text-gray-600">Tạm tính:</td>
                            <td class="p-4 text-right font-bold text-gray-900">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                        </tr>
                        @if($order->shipping_fee > 0)
                        <tr>
                            <td colspan="3" class="p-4 text-right font-medium text-gray-600">Phí vận chuyển:</td>
                            <td class="p-4 text-right font-bold text-gray-900">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="p-4 text-right font-bold text-gray-900">Tổng cộng:</td>
                            <td class="p-4 text-right font-bold text-emerald-600 text-lg">{{ number_format($order->total_amount + $order->shipping_fee, 0, ',', '.') }} ₫</td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="3" class="p-4 text-right font-bold text-gray-900">Tổng cộng:</td>
                            <td class="p-4 text-right font-bold text-emerald-600 text-lg">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>

            @if($order->status === 'pending')
                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <p class="text-sm text-gray-500 font-medium">Đơn hàng hiện đang chờ xác nhận. Bạn có thể tự thao tác hủy đơn nếu muốn thay đổi quyết định.</p>
                    <form action="{{ route('order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold rounded-xl transition-all shadow-2xs shrink-0">
                            Hủy Đơn Hàng Này
                        </button>
                    </form>
                </div>
            @elseif($order->status === 'processing')
                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                        <p class="text-sm text-amber-800 font-medium">Đơn hàng đã được xác nhận và đang chuẩn bị xuất kho nên bạn không thể trực tiếp hủy thao tác. Nếu có thay đổi hoặc cần hủy, vui lòng liên hệ với Admin/Bộ phận hỗ trợ.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="px-6 py-3 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 font-bold rounded-xl transition-all shadow-2xs shrink-0 text-sm">
                        Liên hệ Admin &rarr;
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
