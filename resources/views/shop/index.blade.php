@extends('layouts.shop')

@section('title', '- Trang chủ')

@section('content')

<!-- Banner & Mega Menu Section -->
<section class="mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8" style="max-width: 1600px; width: 95%;">
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left Sidebar: Mega Menu -->
        <div class="hidden lg:block w-64 xl:w-72 flex-shrink-0 relative z-40 bg-white border border-gray-100 rounded-2xl shadow-sm"
             x-data="{ activeCategory: null }" @mouseleave="activeCategory = null">
            <div class="px-4 py-3 border-b border-gray-100 font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                Danh Mục Sản Phẩm
            </div>
            <ul class="py-2">
                @foreach($categories as $category)
                <li class="group static" @mouseenter="activeCategory = {{ $category->id }}">
                    <a href="{{ route('products', ['category' => $category->slug]) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-gray-50 hover:text-primary transition-colors text-sm font-medium text-gray-700"
                       :class="{ 'bg-gray-50 text-primary': activeCategory === {{ $category->id }} }">
                        {{ $category->name }}
                        <svg class="w-4 h-4 text-gray-400" :class="{ 'text-primary': activeCategory === {{ $category->id }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    
                    <!-- Mega Menu Flyout -->
                    <div x-show="activeCategory === {{ $category->id }}"
                         class="absolute left-full top-0 ml-4 bg-white border border-gray-100 rounded-2xl shadow-2xl p-6 grid grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-8 z-50 transition-all"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-x-2"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         style="display: none; width: 750px; min-height: 100%;">
                        @if($category->attributes && $category->attributes->count() > 0)
                            @foreach($category->attributes->take(8) as $attribute)
                                <div>
                                    <h4 class="font-bold text-gray-900 mb-3 text-sm pb-2 border-b border-gray-100">
                                        <a href="{{ route('products', ['category' => $category->slug, 'attribute_id' => $attribute->id]) }}" class="hover:text-primary transition-colors block" title="Xem tất cả {{ $attribute->name }}">
                                            {{ $attribute->name }}
                                        </a>
                                    </h4>
                                    <ul class="space-y-2">
                                        @foreach($attribute->values as $value)
                                            <li>
                                                <a href="{{ route('products', ['category' => $category->slug, 'attrs['.$attribute->id.']' => $value->id]) }}" class="text-sm text-gray-500 hover:text-primary transition-colors block py-0.5">
                                                    {{ $value->value }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        @else
                            <div class="col-span-full text-center text-gray-500 text-sm py-8">
                                Đang cập nhật thuộc tính...
                            </div>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Right Content: Banner -->
        <div class="flex-1 min-w-0 relative z-10">
            @if($banner && ($banner->main_image_url || $banner->sub_image_1_url))
            <div class="flex flex-col gap-4">
                <!-- Main Banner -->
                @if($banner->main_image_url)
                <div class="w-full">
                    @if($banner->main_link)<a href="{{ $banner->main_link }}" class="block group">@endif
                    <img src="{{ $banner->main_image_url }}" alt="Khuyến mãi nổi bật" class="w-full rounded-2xl shadow-sm object-cover group-hover:shadow-md transition-shadow">
                    @if($banner->main_link)</a>@endif
                </div>
                @endif

                <!-- Sub Banners 1, 2, 3 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if($banner->sub_image_1_url)
                    <div class="w-full">
                        @if($banner->sub_link_1)<a href="{{ $banner->sub_link_1 }}" class="block group">@endif
                        <img src="{{ $banner->sub_image_1_url }}" alt="Khuyến mãi 1" class="w-full rounded-xl shadow-sm object-cover hover:opacity-90 transition-opacity group-hover:shadow-md">
                        @if($banner->sub_link_1)</a>@endif
                    </div>
                    @endif

                    @if($banner->sub_image_2_url)
                    <div class="w-full">
                        @if($banner->sub_link_2)<a href="{{ $banner->sub_link_2 }}" class="block group">@endif
                        <img src="{{ $banner->sub_image_2_url }}" alt="Khuyến mãi 2" class="w-full rounded-xl shadow-sm object-cover hover:opacity-90 transition-opacity group-hover:shadow-md">
                        @if($banner->sub_link_2)</a>@endif
                    </div>
                    @endif

                    @if($banner->sub_image_3_url)
                    <div class="w-full">
                        @if($banner->sub_link_3)<a href="{{ $banner->sub_link_3 }}" class="block group">@endif
                        <img src="{{ $banner->sub_image_3_url }}" alt="Khuyến mãi 3" class="w-full rounded-xl shadow-sm object-cover hover:opacity-90 transition-opacity group-hover:shadow-md">
                        @if($banner->sub_link_3)</a>@endif
                    </div>
                    @endif
                </div>

                <!-- Bottom Banner -->
                @if($banner->bottom_image_url)
                <div class="w-full mt-2">
                    @if($banner->bottom_link)<a href="{{ $banner->bottom_link }}" class="block group">@endif
                    <img src="{{ $banner->bottom_image_url }}" alt="Khuyến mãi dưới cùng" class="w-full rounded-2xl shadow-sm object-cover hover:opacity-90 transition-opacity group-hover:shadow-md">
                    @if($banner->bottom_link)</a>@endif
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Sản phẩm khuyến mãi -->
<section class="py-16 bg-gray-50">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-4">Sản Phẩm <span class="text-accent">Khuyến Mãi</span></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featured as $product)
                @include('shop.components.product-card', ['product' => $product])
            @endforeach
        </div>
        
        <div class="mt-8 flex justify-start">
            <a href="{{ route('products', ['sale' => 1]) }}" class="inline-flex items-center gap-2 font-semibold text-primary hover:text-secondary transition-colors">
                Xem tất cả <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</section>

@if($featuredProducts->count() > 0)
<!-- Sản phẩm nổi bật -->
<section class="py-16 bg-white border-b border-gray-100">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-4">Sản Phẩm <span class="text-primary">Nổi Bật</span></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                @include('shop.components.product-card', ['product' => $product])
            @endforeach
        </div>
        
        <div class="mt-8 flex justify-start">
            <a href="{{ route('products', ['featured' => 1]) }}" class="inline-flex items-center gap-2 font-semibold text-primary hover:text-secondary transition-colors">
                Xem tất cả <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Sản phẩm theo danh mục -->
@foreach($categories as $category)
    @if($category->products->count() > 0)
    <section class="py-16 {{ $loop->odd ? 'bg-gray-50' : 'bg-white' }}">
        <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
            <div class="flex items-end justify-between mb-12 gap-4">
                <div class="flex-1 min-w-0">
                    <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-2">{{ $category->name }}</h2>
                    @php
                        $brandAttr = $category->attributes->first(function($attr) {
                            $name = mb_strtolower($attr->name, 'UTF-8');
                            return str_contains($name, 'hãng') || str_contains($name, 'thương hiệu');
                        });
                    @endphp
                    @if($brandAttr && $brandAttr->values->count() > 0)
                        <div class="relative w-full mt-3" 
                             x-data="{ 
                                canScrollRight: true, 
                                canScrollLeft: false,
                                checkScroll() {
                                    const el = this.$refs.scrollContainer;
                                    this.canScrollLeft = el.scrollLeft > 0;
                                    this.canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 5);
                                }
                             }" 
                             x-init="$nextTick(() => checkScroll())">
                            
                            <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none" x-show="canScrollLeft"></div>
                            <button x-show="canScrollLeft" @click="$refs.scrollContainer.scrollBy({left: -200, behavior: 'smooth'}); setTimeout(() => checkScroll(), 300)" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-2 w-8 h-8 bg-white border border-gray-200 rounded-full flex items-center justify-center shadow-md hover:bg-gray-50 z-20 text-gray-600 transition-transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>

                            <div x-ref="scrollContainer" @scroll.debounce="checkScroll()" class="flex items-center gap-3 overflow-x-auto snap-x py-1 px-2 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                                @foreach($brandAttr->values as $value)
                                    <a href="{{ route('products', ['category' => $category->slug, 'attrs['.$brandAttr->id.']' => $value->id]) }}" 
                                       class="snap-start flex-shrink-0 px-4 py-1.5 border border-gray-200 bg-white rounded-lg text-sm font-medium text-gray-600 hover:text-primary hover:border-primary hover:bg-primary/5 transition-all shadow-sm">
                                        {{ $value->value }}
                                    </a>
                                @endforeach
                            </div>

                            <div class="absolute right-0 top-0 bottom-0 w-12 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none" x-show="canScrollRight"></div>
                            <button x-show="canScrollRight" @click="$refs.scrollContainer.scrollBy({left: 200, behavior: 'smooth'}); setTimeout(() => checkScroll(), 300)" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-2 w-8 h-8 bg-white border border-gray-200 rounded-full flex items-center justify-center shadow-md hover:bg-gray-50 z-20 text-gray-600 transition-transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($category->products as $product)
                    @include('shop.components.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-8 flex justify-start">
                <a href="{{ route('products', ['category' => $category->slug]) }}" class="inline-flex items-center gap-2 font-semibold text-primary hover:text-secondary transition-colors">
                    Xem tất cả <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </section>
    @endif
@endforeach

@endsection
