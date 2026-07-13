<div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full overflow-hidden">
    <!-- Image -->
    <div class="relative w-full pt-[100%] bg-gray-50 overflow-hidden">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        @endif
        
        <!-- Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-2">
            @if($product->sale_price)
                @php
                    $discount = round((($product->price - $product->sale_price) / $product->price) * 100);
                @endphp
                <span class="bg-accent text-white text-xs font-bold px-2 py-1 rounded-md">
                    -{{ $discount }}%
                </span>
            @endif
            @if($product->featured)
                <span class="bg-primary text-white text-xs font-bold px-2 py-1 rounded-md">
                    HOT
                </span>
            @endif
        </div>
        
        <!-- Quick Actions -->
        <div class="absolute right-3 top-3 translate-x-12 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300 flex flex-col gap-2">
            <button class="w-10 h-10 bg-white shadow-md rounded-full flex items-center justify-center text-gray-500 hover:text-primary hover:bg-emerald-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </button>
        </div>
    </div>

    <!-- Content -->
    <div class="p-5 flex flex-col flex-grow">
        <a href="{{ route('products', ['category' => $product->category->slug]) }}" class="text-xs font-bold text-primary uppercase tracking-wider mb-2 hover:underline">
            {{ $product->category->name }}
        </a>
        <a href="{{ route('product.show', $product->slug) }}" class="block">
            <h3 class="font-rubik font-semibold text-foreground text-lg leading-snug mb-2 group-hover:text-primary transition-colors line-clamp-2">
                {{ $product->name }}
            </h3>
        </a>
        
        <div class="mt-auto pt-4 flex items-center justify-between">
            <div class="flex flex-col">
                @if($product->sale_price)
                    <span class="text-xs text-gray-400 line-through mb-0.5">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                    <span class="text-lg font-extrabold text-accent">{{ number_format($product->sale_price, 0, ',', '.') }} ₫</span>
                @else
                    <span class="text-lg font-extrabold text-foreground">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                @endif
            </div>
            
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="w-10 h-10 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-full flex items-center justify-center transition-colors cursor-pointer" title="Thêm vào giỏ hàng">
                    <svg class="w-5 h-5 pl-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>
            </form>
        </div>
    </div>
</div>
