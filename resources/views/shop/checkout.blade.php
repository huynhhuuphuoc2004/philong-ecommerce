@extends('layouts.shop')

@section('title', '- Thanh Toán')

@section('content')
<div class="bg-gray-50 py-8 border-b">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
        <h1 class="text-3xl font-extrabold font-rubik text-foreground">
            Thanh Toán Đơn Hàng
        </h1>
        <div class="flex items-center text-sm text-gray-500 mt-2 gap-2">
            <a href="{{ route('cart.index') }}" class="hover:text-primary">Giỏ hàng</a>
            <span>/</span>
            <span class="text-gray-700 font-medium">Thanh toán</span>
        </div>
    </div>
</div>

<div class="mx-auto px-4 sm:px-6 lg:px-8 py-12" style="max-width: 1600px; width: 95%;" x-data="{ paymentMethod: 'cod' }">
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        @if(isset($isBuyNow) && $isBuyNow)
            <input type="hidden" name="is_buy_now" value="1">
        @endif
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Form thông tin giao hàng & thanh toán -->
            <div class="w-full lg:w-2/3 space-y-8">
                <!-- Thông tin giao hàng -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-xl font-rubik font-bold mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm">1</span>
                        Thông tin giao hàng
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Họ và tên <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm" placeholder="Nhập họ và tên">
                            @error('name') <span class="text-red-500 text-xs mt-1.5">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Số điện thoại <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm" placeholder="Nhập số điện thoại">
                            @error('phone') <span class="text-red-500 text-xs mt-1.5">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Địa chỉ giao hàng chi tiết <span class="text-red-500">*</span></label>
                            <input type="text" name="address" value="{{ old('address') }}" required class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                            @error('address') <span class="text-red-500 text-xs mt-1.5">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ghi chú (Tuỳ chọn)</label>
                            <textarea name="notes" rows="3" class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm resize-none shadow-sm" placeholder="Lưu ý khi giao hàng...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-xl font-rubik font-bold mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm">2</span>
                        Phương thức thanh toán
                    </h2>

                    <div class="space-y-4">
                        <label class="flex items-center justify-between p-4 border rounded-xl cursor-pointer transition-colors"
                               :class="paymentMethod === 'cod' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:border-gray-300'">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="w-5 h-5 text-primary border-gray-300 focus:ring-primary">
                                <span class="font-medium">Thanh toán khi nhận hàng</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 text-xs font-extrabold bg-primary text-white rounded-md tracking-wider shadow-xs">COD</span>
                            </div>
                        </label>

                        <label class="flex items-center justify-between p-4 border rounded-xl cursor-pointer transition-colors"
                               :class="paymentMethod === 'vnpay' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:border-gray-300'">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="vnpay" x-model="paymentMethod" class="w-5 h-5 text-primary border-gray-300 focus:ring-primary">
                                <span class="font-medium">Thanh toán online qua VNPay (Quét mã QR / Thẻ ATM)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 text-xs font-extrabold bg-blue-600 text-white rounded-md tracking-wider shadow-xs">VNPAY</span>
                            </div>
                        </label>
                    </div>

                </div>
            </div>
            
            <!-- Summary -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-28">
                    <h2 class="text-xl font-rubik font-bold mb-6 border-b border-gray-100 pb-4">Tóm Tắt Đơn Hàng</h2>
                    
                    <ul class="space-y-4 mb-6">
                        @foreach($cart as $item)
                        <li class="flex gap-4">
                            <div class="w-16 h-16 bg-gray-50 rounded-lg p-1 border border-gray-100 flex-shrink-0 relative">
                                <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://placehold.co/100x100/ecfdf5/059669?text=P' }}" class="w-full h-full object-contain">
                                <span class="absolute -top-2 -right-2 bg-gray-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">{{ $item['quantity'] }}</span>
                            </div>
                            <div class="flex-1 flex flex-col justify-center">
                                <h4 class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $item['name'] }}</h4>
                                <div class="text-sm font-bold text-accent mt-1">{{ number_format($item['price'], 0, ',', '.') }} ₫</div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    
                    @php $shipping_fee = 30000; @endphp
                    
                    <div class="space-y-3 pt-6 border-t border-gray-100 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Tạm tính</span>
                            <span class="font-medium text-gray-900">{{ number_format($total, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Phí vận chuyển</span>
                            <span class="font-medium text-gray-900">{{ number_format($shipping_fee, 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-100 mb-8 flex justify-between items-end">
                        <span class="font-bold text-gray-900">Tổng thanh toán</span>
                        <span class="text-2xl font-extrabold text-accent">{{ number_format($total + $shipping_fee, 0, ',', '.') }} ₫</span>
                    </div>
                    
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-secondary text-white text-lg font-bold rounded-xl transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1">
                        Đặt Hàng Ngay
                    </button>
                    <p class="text-xs text-center text-gray-500 mt-4">Bằng việc đặt hàng, bạn đồng ý với Điều khoản dịch vụ của chúng tôi.</p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
