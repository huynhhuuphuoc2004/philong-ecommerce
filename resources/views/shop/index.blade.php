@extends('layouts.shop')

@section('title', '- Trang chủ')

@section('content')
<!-- Hero Section -->
<section class="relative bg-muted overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-primary/10 to-accent/5 pointer-events-none"></div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 border border-primary/20">
                    Bật giới hạn - Vượt giới hạn
                </span>
                <h1 class="text-5xl lg:text-7xl font-extrabold font-rubik tracking-tight text-foreground leading-[1.1] mb-6">
                    Sức Mạnh <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">Đích Thực</span> <br>
                    Cho PC Của Bạn
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
                    Khám phá bộ sưu tập linh kiện cao cấp, từ card đồ hoạ mới nhất đến bộ vi xử lý mạnh mẽ nhất. Build PC trong mơ chưa bao giờ dễ dàng hơn.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products') }}" class="px-8 py-4 bg-primary hover:bg-secondary text-white rounded-xl font-bold transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1">
                        Mua sắm ngay
                    </a>
                    <a href="#" class="px-8 py-4 bg-white hover:bg-gray-50 text-foreground border border-gray-200 rounded-xl font-bold transition-all flex items-center gap-2">
                        Build PC <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
            <div class="relative hidden lg:block">
                <!-- Abstract 3D shape / Hero image placeholder -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-gradient-to-tr from-primary/30 to-accent/20 rounded-full blur-3xl"></div>
                <div class="relative w-full h-[500px] bg-white/40 backdrop-blur-xl border border-white/60 shadow-2xl rounded-3xl overflow-hidden flex items-center justify-center p-8">
                    <!-- Placeholder for Hero Image (e.g. A PC Case or GPU) -->
                    <div class="text-center">
                        <svg class="w-32 h-32 mx-auto text-primary/50 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <p class="font-rubik font-bold text-xl text-foreground">PC Master Race</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Danh mục nổi bật (Bento Grid) -->
<section class="py-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-2">Danh Mục <span class="text-primary">Nổi Bật</span></h2>
                <p class="text-gray-500">Tìm kiếm linh kiện theo danh mục phổ biến</p>
            </div>
            <a href="{{ route('products') }}" class="hidden md:inline-flex items-center gap-2 font-semibold text-primary hover:text-secondary transition-colors">
                Xem tất cả <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($categories as $idx => $category)
                @php 
                    // Make some cards span 2 columns/rows for Bento effect
                    $span = '';
                    if($idx === 0) $span = 'md:col-span-2 md:row-span-2 min-h-[300px]';
                    elseif($idx === 1 || $idx === 2) $span = 'min-h-[200px]';
                    else $span = 'min-h-[200px]';
                @endphp
                <a href="{{ route('products', ['category' => $category->slug]) }}" class="group relative overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 {{ $span }} flex flex-col p-6">
                    <div class="absolute inset-0 bg-gradient-to-br from-white to-gray-50 opacity-100 group-hover:opacity-0 transition-opacity"></div>
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-accent/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <div class="relative z-10 flex-1 flex flex-col">
                        <div class="mt-auto">
                            <h3 class="font-rubik font-bold text-xl group-hover:text-primary transition-colors">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $category->products_count }} Sản phẩm</p>
                        </div>
                    </div>
                    <!-- Icon placeholder -->
                    <div class="absolute top-6 right-6 w-12 h-12 bg-white rounded-full shadow-sm flex items-center justify-center text-primary group-hover:scale-110 group-hover:rotate-12 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Sản phẩm nổi bật -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold font-rubik tracking-tight text-foreground mb-4">Sản Phẩm <span class="text-accent">Khuyến Mãi</span></h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Cơ hội sở hữu những linh kiện cao cấp với mức giá tốt nhất thị trường.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featured as $product)
                @include('shop.components.product-card', ['product' => $product])
            @endforeach
        </div>
        
        <div class="mt-12 text-center">
            <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-8 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 hover:text-primary transition-colors">
                Xem Thêm Các Sản Phẩm
            </a>
        </div>
    </div>
</section>
@endsection
