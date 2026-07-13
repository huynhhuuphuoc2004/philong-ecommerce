@extends('layouts.shop')

@section('title', '- Đặt hàng thành công')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Header Success -->
            <div class="bg-emerald-500 p-8 text-center text-white">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold font-rubik mb-2">Đặt Hàng Thành Công!</h1>
                <p class="text-emerald-100 text-lg">Cảm ơn bạn đã tin tưởng và mua sắm tại Philong Ecommerce.</p>
            </div>

            <!-- Order Info -->
            <div class="p-8">
                <div class="text-center mb-8 pb-8 border-b border-gray-100">
                    <p class="text-sm text-gray-500 mb-1">Mã đơn hàng của bạn là:</p>
                    <p class="text-3xl font-mono font-bold text-gray-900 tracking-wider">{{ $order->order_number }}</p>
                    <p class="text-sm text-gray-500 mt-2">Chúng tôi đã gửi email xác nhận đến địa chỉ của bạn.</p>
                </div>

                @if($order->payment_method === 'bank_transfer' && $order->payment_status === 'unpaid')
                <!-- QR Code Section -->
                <div class="mb-8 p-6 bg-blue-50 border border-blue-200 rounded-2xl flex flex-col md:flex-row items-center gap-8">
                    <div class="w-48 h-48 bg-white p-2 rounded-xl border border-blue-100 shadow-sm flex-shrink-0">
                        <!-- Giả lập VietQR với link gen từ vietqr.io (cần thay đổi theo STK thật) -->
                        <img src="https://img.vietqr.io/image/970415-113366668888-compact2.png?amount={{ $order->total_amount }}&addInfo={{ $order->order_number }}&accountName=PHILONG ECOMMERCE" alt="QR Code Thanh Toán" class="w-full h-full object-contain">
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h3 class="text-lg font-bold text-blue-900 mb-2 flex items-center justify-center md:justify-start gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Quét mã QR để thanh toán
                        </h3>
                        <p class="text-sm text-blue-800 mb-4">Sử dụng App ngân hàng của bạn quét mã này để thanh toán. Đơn hàng sẽ tự động được xác nhận ngay sau khi giao dịch thành công.</p>
                        
                        <div class="text-sm text-blue-900 bg-white p-4 rounded-xl border border-blue-100 font-mono">
                            <p class="mb-1"><span class="font-semibold">Ngân hàng:</span> VietinBank</p>
                            <p class="mb-1"><span class="font-semibold">Số TK:</span> 113366668888</p>
                            <p class="mb-1"><span class="font-semibold">Chủ TK:</span> PHILONG ECOMMERCE</p>
                            <p class="mb-1"><span class="font-semibold">Số tiền:</span> <span class="text-accent font-bold text-base">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</span></p>
                            <p><span class="font-semibold">Nội dung:</span> {{ $order->order_number }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Customer Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wider">Địa chỉ giao hàng</h4>
                        <div class="text-gray-600 text-sm leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                            {{ $order->shipping_address }}
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wider">Phương thức</h4>
                        <div class="text-gray-600 text-sm bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <p class="mb-1"><span class="font-medium text-gray-700">Thanh toán:</span> {{ $order->payment_method === 'cod' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản ngân hàng' }}</p>
                            <p><span class="font-medium text-gray-700">Trạng thái:</span> <span class="text-orange-500 font-semibold">{{ $order->payment_status === 'unpaid' ? 'Chưa thanh toán' : 'Đã thanh toán' }}</span></p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <h4 class="font-semibold text-gray-900 mb-4 text-sm uppercase tracking-wider">Sản phẩm đã đặt</h4>
                <div class="border border-gray-100 rounded-xl overflow-hidden mb-8">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 rounded-tl-xl">Sản phẩm</th>
                                <th scope="col" class="px-6 py-3 text-center">Số lượng</th>
                                <th scope="col" class="px-6 py-3 text-right rounded-tr-xl">Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="bg-white border-b border-gray-100 last:border-0">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $item->product->name }}
                                    @if($item->variant)
                                        <span class="block text-xs text-gray-500 font-normal mt-0.5">Loại: {{ $item->variant->name }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 text-right font-medium">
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
                                <td colspan="2" class="px-6 py-4 text-right text-base font-bold text-gray-900">Tổng thanh toán:</td>
                                <td class="px-6 py-4 text-right text-xl font-extrabold text-accent">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('home') }}" class="w-full sm:w-auto px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-colors text-center">
                        Về Trang Chủ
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
