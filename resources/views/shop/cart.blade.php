@extends('layouts.shop')

@section('title', '- Giỏ Hàng')

@section('content')
<div class="bg-gray-50 py-8 border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold font-rubik text-foreground">
            Giỏ Hàng Của Bạn
        </h1>
        <div class="flex items-center text-sm text-gray-500 mt-2 gap-2">
            <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
            <span>/</span>
            <span class="text-gray-700 font-medium">Giỏ hàng</span>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if(count($cart) > 0)
    <div class="flex flex-col lg:flex-row gap-8">
        <div class="w-full lg:w-2/3">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-lg font-bold">Danh sách sản phẩm ({{ collect($cart)->sum('quantity') }})</h2>
                </div>
                
                <ul class="divide-y divide-gray-100">
                    @foreach($cart as $key => $item)
                    <li class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <!-- Image -->
                        <div class="w-24 h-24 flex-shrink-0 bg-gray-50 rounded-xl p-2 border border-gray-100">
                            <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://placehold.co/200x200/ecfdf5/059669?text=P' }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain">
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 mb-1 leading-snug">{{ $item['name'] }}</h3>
                            @if($item['variant_name'])
                                <p class="text-sm text-gray-500 mb-2">Loại: <span class="font-medium text-gray-700">{{ $item['variant_name'] }}</span></p>
                            @endif
                            <div class="font-extrabold text-accent text-lg">{{ number_format($item['price'], 0, ',', '.') }} ₫</div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center gap-4 mt-4 sm:mt-0 w-full sm:w-auto justify-between sm:justify-end">
                            <form action="{{ route('cart.update', $key) }}" method="POST" x-data="{ qty: {{ $item['quantity'] }} }" class="flex items-center w-28 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden">
                                @csrf @method('PATCH')
                                <button type="button" @click="if(qty > 1) { qty--; $el.form.submit() }" class="w-8 h-10 flex items-center justify-center text-gray-500 hover:text-primary transition-colors focus:outline-none">-</button>
                                <input type="number" name="quantity" x-model="qty" readonly class="w-full h-10 text-center text-sm font-bold border-none focus:ring-0 p-0 bg-transparent">
                                <button type="button" @click="qty++; $el.form.submit()" class="w-8 h-10 flex items-center justify-center text-gray-500 hover:text-primary transition-colors focus:outline-none">+</button>
                            </form>

                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-colors cursor-pointer" title="Xoá">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        
        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-28">
                <h2 class="text-xl font-rubik font-bold mb-6">Tổng Đơn Hàng</h2>
                
                @php 
                    $total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
                @endphp
                
                <div class="space-y-4 mb-6 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính</span>
                        <span class="font-medium text-gray-900">{{ number_format($total, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Thuế & Phí</span>
                        <span>Được tính ở bước thanh toán</span>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-100 mb-8 flex justify-between items-end">
                    <span class="font-bold text-gray-900">Tổng cộng</span>
                    <span class="text-2xl font-extrabold text-accent">{{ number_format($total, 0, ',', '.') }} ₫</span>
                </div>
                
                <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-secondary text-white text-lg font-bold rounded-xl transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1 text-center">
                    Tiến Hành Thanh Toán
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('products') }}" class="text-sm font-medium text-primary hover:underline flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="max-w-2xl mx-auto py-16 text-center bg-white rounded-3xl border border-gray-100 shadow-sm">
        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold font-rubik text-gray-900 mb-3">Giỏ hàng trống!</h2>
        <p class="text-gray-500 mb-8 max-w-md mx-auto">Bạn chưa thêm bất kỳ sản phẩm nào vào giỏ hàng. Hãy lướt xem các linh kiện cực chất của chúng tôi nhé.</p>
        <a href="{{ route('products') }}" class="inline-flex px-8 py-3 bg-primary hover:bg-secondary text-white font-bold rounded-xl transition-all shadow-md shadow-primary/20">
            Khám phá ngay
        </a>
    </div>
    @endif
</div>
@endsection
