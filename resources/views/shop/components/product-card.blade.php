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
                <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                    HOT
                </span>
            @endif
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
        
        <div class="mt-auto pt-4 flex flex-row items-center justify-between gap-1 sm:gap-2">
            <div class="flex flex-col">
                @if($product->sale_price)
                    <span class="text-[11px] sm:text-xs text-gray-400 line-through mb-0.5 whitespace-nowrap">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                    <span class="text-sm sm:text-base font-extrabold text-accent whitespace-nowrap">{{ number_format($product->sale_price, 0, ',', '.') }} ₫</span>
                @else
                    <span class="text-sm sm:text-base font-extrabold text-foreground whitespace-nowrap">{{ number_format($product->price, 0, ',', '.') }} ₫</span>
                @endif
            </div>
            
            <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-1 sm:gap-2 shrink-0" x-data="{ adding: false }">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" name="action" value="buy_now" class="px-2 sm:px-3 py-1.5 sm:py-2 bg-primary text-white text-[11px] sm:text-xs font-bold rounded-lg shadow-sm hover:shadow-md hover:bg-primary/90 transition-all hover:-translate-y-0.5 whitespace-nowrap" title="Mua ngay">
                    Mua ngay
                </button>
                <button type="button" 
                        @click="
                            if(adding) return;
                            adding = true;
                            try {
                                let formData = new FormData($root);
                                formData.append('action', 'add');
                                let res = await fetch('{{ route('cart.add') }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: { 
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                });
                                if (!res.ok) {
                                    alert('Server trả về lỗi: ' + res.status);
                                } else {
                                    let data = await res.json();
                                    if (data.success) {
                                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                                    }
                                }
                            } catch(e) {
                                console.error(e);
                                alert('Lỗi Javascript: ' + e.message);
                            }
                            adding = false;
                        "
                        :class="{ 'opacity-50 cursor-not-allowed': adding }" class="w-8 h-8 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg flex items-center justify-center transition-all hover:-translate-y-0.5 shrink-0" title="Thêm vào giỏ hàng">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>
            </form>
        </div>
    </div>
</div>
