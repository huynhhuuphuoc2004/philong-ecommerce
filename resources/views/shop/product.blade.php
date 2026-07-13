@extends('layouts.shop')

@section('title', '- ' . $product->name)

@section('content')
<div class="bg-gray-50 py-4 border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('products', ['category' => $product->category->slug]) }}" class="hover:text-primary">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-gray-700 font-medium truncate max-w-xs">{{ $product->name }}</span>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ 
    selectedVariant: null,
    quantity: 1,
    activeImage: '{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x600/ecfdf5/059669?text=P' }}',
    updatePrice(price) {
        this.currentPrice = price;
    }
}">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <!-- Product Images -->
            <div class="p-8 lg:p-12 border-b lg:border-b-0 lg:border-r border-gray-100 flex flex-col items-center">
                <div class="relative w-full max-w-md aspect-square mb-6 rounded-2xl overflow-hidden bg-gray-50 flex items-center justify-center p-8">
                    <img :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-contain transition-all duration-300 transform hover:scale-110 cursor-zoom-in">
                    
                    @if($product->sale_price)
                    <div class="absolute top-4 left-4">
                        @php $discount = round((($product->price - $product->sale_price) / $product->price) * 100); @endphp
                        <span class="bg-accent text-white text-sm font-bold px-3 py-1.5 rounded-lg shadow-sm">
                            -{{ $discount }}%
                        </span>
                    </div>
                    @endif
                </div>
                
                @if($product->images->count() > 0)
                <div class="flex gap-4 overflow-x-auto w-full max-w-md py-2 custom-scrollbar">
                    <!-- Main image thumb -->
                    <button @click="activeImage = '{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x600/ecfdf5/059669?text=P' }}'" 
                            class="w-20 h-20 flex-shrink-0 rounded-xl border-2 overflow-hidden focus:outline-none transition-colors"
                            :class="activeImage === '{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x600/ecfdf5/059669?text=P' }}' ? 'border-primary' : 'border-gray-200 hover:border-gray-300'">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x600/ecfdf5/059669?text=P' }}" class="w-full h-full object-cover">
                    </button>
                    <!-- Gallery thumbs -->
                    @foreach($product->images as $img)
                    <button @click="activeImage = '{{ asset('storage/'.$img->image_path) }}'" 
                            class="w-20 h-20 flex-shrink-0 rounded-xl border-2 overflow-hidden focus:outline-none transition-colors"
                            :class="activeImage === '{{ asset('storage/'.$img->image_path) }}' ? 'border-primary' : 'border-gray-200 hover:border-gray-300'">
                        <img src="{{ asset('storage/'.$img->image_path) }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-8 lg:p-12 flex flex-col">
                <span class="text-sm font-bold text-primary uppercase tracking-wider mb-2">{{ $product->category->name }}</span>
                <h1 class="text-3xl lg:text-4xl font-extrabold font-rubik text-foreground leading-tight mb-4">
                    {{ $product->name }}
                </h1>
                
                <div class="flex items-center gap-4 mb-6 text-sm text-gray-500">
                    <div class="flex items-center gap-1">
                        <span class="font-medium text-gray-700">SKU:</span>
                        <span>{{ $product->sku ?? 'Đang cập nhật' }}</span>
                    </div>
                    <span>|</span>
                    <div class="flex items-center gap-1">
                        <span class="font-medium text-gray-700">Tình trạng:</span>
                        @if($product->stock > 0)
                            <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Còn hàng
                            </span>
                        @else
                            <span class="text-red-500 font-semibold">Hết hàng</span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-100">
                    @if($product->sale_price)
                        <div class="flex items-end gap-3">
                            <span class="text-4xl font-extrabold text-accent">{{ number_format($product->sale_price, 0, ',', '.') }} ₫</span>
                            <span class="text-lg text-gray-400 line-through mb-1">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                        </div>
                    @else
                        <span class="text-4xl font-extrabold text-foreground">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                    @endif
                </div>

                @if($product->description)
                <div class="text-gray-600 leading-relaxed mb-8">
                    {{ $product->description }}
                </div>
                @endif

                <form action="{{ route('cart.add') }}" method="POST" class="mt-auto pt-8 border-t border-gray-100">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    @if($product->variants->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Tuỳ chọn sản phẩm:</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($product->variants as $variant)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" class="peer sr-only" required>
                                <div class="px-4 py-2 bg-white border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 peer-checked:border-primary peer-checked:text-primary peer-checked:bg-primary/5 hover:border-gray-300 transition-all">
                                    {{ $variant->name }} 
                                    @if($variant->price)
                                        <span class="block text-xs font-bold mt-0.5">{{ number_format($variant->price, 0, ',', '.') }} ₫</span>
                                    @endif
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-4">
                        <!-- Quantity Selector -->
                        <div class="flex items-center w-32 bg-white border border-gray-300 rounded-xl overflow-hidden shadow-sm">
                            <button type="button" @click="if(quantity > 1) quantity--" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 transition-colors focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            </button>
                            <input type="number" name="quantity" x-model="quantity" min="1" class="w-full h-12 text-center text-gray-900 font-bold border-none focus:ring-0 p-0" readonly>
                            <button type="button" @click="quantity++" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 transition-colors focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                        
                        <button type="submit" @if($product->stock <= 0) disabled @endif
                                class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-secondary disabled:bg-gray-400 disabled:cursor-not-allowed text-white text-lg font-bold rounded-xl transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            {{ $product->stock > 0 ? 'Thêm Vào Giỏ Hàng' : 'Hết Hàng' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Details & Specs Section -->
    <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Description -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:p-12 prose max-w-none prose-emerald">
                <h2 class="font-rubik text-2xl font-bold text-foreground mb-6 pb-4 border-b border-gray-100">Đặc điểm nổi bật</h2>
                @if($product->content)
                    {!! nl2br(e($product->content)) !!}
                @else
                    <p class="text-gray-500 italic">Đang cập nhật nội dung chi tiết...</p>
                @endif
            </div>
        </div>

        <!-- Technical Specifications -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-28">
                <h2 class="font-rubik text-xl font-bold text-foreground mb-6 pb-4 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    Thông Số Kỹ Thuật
                </h2>
                
                @if($product->productAttributeValues->count() > 0)
                    <ul class="space-y-4">
                        @foreach($product->productAttributeValues as $attrVal)
                        <li class="flex flex-col sm:flex-row sm:items-center py-2 border-b border-gray-50 last:border-0">
                            <span class="w-full sm:w-1/2 text-sm text-gray-500">{{ $attrVal->attribute->name }}</span>
                            <span class="w-full sm:w-1/2 text-sm font-semibold text-gray-900 mt-1 sm:mt-0">{{ $attrVal->attributeValue->value }}</span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-8">
                        <p class="text-sm text-gray-500">Chưa có thông số kỹ thuật.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <div class="mt-20">
        <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-8 text-center">Sản Phẩm <span class="text-primary">Liên Quan</span></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $rel)
                @include('shop.components.product-card', ['product' => $rel])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
