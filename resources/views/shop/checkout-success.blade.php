@extends('layouts.shop')

@section('title', '- Đặt hàng thành công')

@section('content')
<div class="mx-auto px-4 sm:px-6 lg:px-8 py-16" style="max-width: 1600px; width: 95%;">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Header Success / Warning / Error -->
            @if($order->payment_method === 'vnpay' && $order->payment_status === 'unpaid')
            <div class="p-8 text-center text-white" style="background-color: #dc2626;">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <svg class="w-10 h-10" style="color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold font-rubik mb-2">Thanh Toán Chưa Thành Công</h1>
                <p class="text-white/95 text-lg">Giao dịch của bạn đã bị hủy hoặc gặp lỗi từ cổng thanh toán VNPay.</p>
            </div>
            @else
            <div class="bg-emerald-500 p-8 text-center text-white" style="background-color: #10b981;">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <svg class="w-10 h-10 text-emerald-500" style="color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold font-rubik mb-2">Đặt Hàng Thành Công!</h1>
                <p class="text-emerald-100 text-lg">Cảm ơn bạn đã tin tưởng và mua sắm tại Philong Ecommerce.</p>
            </div>
            @endif

            <!-- Order Info -->
            <div class="p-8">
                @if(session('success'))
                <div class="mb-8 p-5 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-4 text-emerald-800 font-medium shadow-xs" style="background-color: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
                    <svg class="w-7 h-7 text-emerald-600 shrink-0" style="color: #059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('warning'))
                <div class="mb-8 p-5 border rounded-2xl flex items-center gap-4 font-medium shadow-xs" style="background-color: #fef2f2; border-color: #fca5a5; color: #991b1b;">
                    <svg class="w-7 h-7 shrink-0" style="color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>{{ session('warning') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-8 p-5 border rounded-2xl flex items-center gap-4 font-medium shadow-xs" style="background-color: #fef2f2; border-color: #fca5a5; color: #991b1b;">
                    <svg class="w-7 h-7 shrink-0" style="color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <div class="text-center mb-8 pb-8 border-b border-gray-100">
                    <p class="text-sm text-gray-500 mb-1">Mã đơn hàng của bạn là:</p>
                    <p class="text-3xl font-mono font-bold text-gray-900 tracking-wider">{{ $order->order_number }}</p>
                </div>

                @php
                    $addressParts = explode(' - ', $order->shipping_address, 3);
                    $recipientName = count($addressParts) >= 3 ? trim($addressParts[0]) : ($order->user?->name ?? 'Khách hàng');
                    $recipientPhone = count($addressParts) >= 3 ? trim($addressParts[1]) : ($order->user?->phone ?? '-');
                    $recipientAddress = count($addressParts) >= 3 ? trim($addressParts[2]) : (count($addressParts) == 2 ? trim($addressParts[1]) : $order->shipping_address);
                @endphp
                <!-- Customer Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wider">Thông tin đơn hàng</h4>
                        <div class="text-gray-600 text-sm leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-2">
                            <p><span class="font-bold text-gray-900">Tên:</span> {{ $recipientName }}</p>
                            @if($recipientPhone && $recipientPhone !== '-')
                            <p><span class="font-bold text-gray-900">Số điện thoại:</span> {{ $recipientPhone }}</p>
                            @endif
                            <p><span class="font-bold text-gray-900">Địa chỉ:</span> {{ $recipientAddress }}</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wider">Phương thức</h4>
                        <div class="text-gray-600 text-sm bg-gray-50 p-4 rounded-xl border border-gray-100 flex flex-col gap-2">
                            <p class="flex items-start gap-3">
                                <span class="font-bold text-gray-700 whitespace-nowrap">Thanh toán:</span> 
                                <span class="font-bold text-brand">
                                    @if($order->payment_method === 'cod')
                                        Thanh toán khi nhận hàng
                                    @elseif($order->payment_method === 'vnpay')
                                        Thanh toán online VNPay
                                    @else
                                        Chuyển khoản ngân hàng / Online
                                    @endif
                                </span>
                            </p>
                            <p class="flex items-center gap-3 pt-2 border-t border-gray-200/60">
                                <span class="font-bold text-gray-700 whitespace-nowrap">Trạng thái:</span>
                                @if($order->payment_status === 'paid')
                                    <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-xs font-extrabold rounded-full border border-emerald-300">Đã thanh toán</span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 text-xs font-extrabold rounded-full border border-amber-300">Chưa thanh toán</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <h4 class="font-semibold text-gray-900 mb-4 text-sm uppercase tracking-wider">Sản phẩm đã đặt</h4>
                <div class="border border-gray-100 rounded-xl overflow-hidden mb-8">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 rounded-tl-xl whitespace-nowrap">Sản phẩm</th>
                                <th scope="col" class="px-6 py-3 text-center whitespace-nowrap">Số lượng</th>
                                <th scope="col" class="px-6 py-3 text-right rounded-tr-xl whitespace-nowrap">Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="bg-white border-b border-gray-100 last:border-0">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <div class="flex items-center gap-4">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name ?? '' }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 shadow-2xs shrink-0">
                                        @else
                                            <div class="w-14 h-14 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-400 font-bold text-[11px] shrink-0">
                                                Không ảnh
                                            </div>
                                        @endif
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-900">{{ $item->product->name ?? 'Sản phẩm không xác định' }}</span>
                                            @if($item->variant)
                                                <span class="block text-xs text-gray-500 font-medium mt-0.5">Phân loại: {{ $item->variant->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-gray-800">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">
                                    {{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="2" class="px-6 py-3 text-right font-medium text-gray-700">Phí vận chuyển:</td>
                                <td class="px-6 py-3 text-right font-medium text-gray-700">{{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</td>
                            </tr>
                            <tr>
                                <td colspan="2" class="px-6 py-4 text-right text-base font-bold text-gray-900 whitespace-nowrap">Tổng thanh toán:</td>
                                <td class="px-6 py-4 text-right text-xl font-extrabold text-accent whitespace-nowrap">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if($order->payment_method === 'vnpay' && $order->payment_status === 'unpaid')
                    <a href="{{ route('checkout.vnpay_retry', $order->order_number) }}" class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl transition-all shadow-md shadow-blue-500/20 text-center flex items-center justify-center gap-2">
                        Thanh Toán Lại
                    </a>
                    @endif
                    <a href="{{ route('profile.edit') }}#orders" class="w-full sm:w-auto px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-colors text-center">
                        Xem Đơn Hàng
                    </a>
                    <a href="{{ route('products') }}" class="w-full sm:w-auto px-8 py-3 bg-primary hover:bg-secondary text-white font-bold rounded-xl transition-all shadow-md shadow-primary/20 text-center">
                        Tiếp Tục Mua Sắm
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
