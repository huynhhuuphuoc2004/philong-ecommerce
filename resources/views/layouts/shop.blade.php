<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Philong Ecommerce') }} @yield('title')</title>

        <!-- Google Fonts (Design System) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700&family=Rubik:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @yield('styles')
    </head>
    <body class="font-sans antialiased bg-background text-foreground flex flex-col min-h-screen">
        
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-border transition-all duration-300">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-rubik text-3xl font-extrabold text-primary tracking-tight flex items-center gap-2 group">
                            <span class="w-10 h-10 bg-gradient-to-br from-primary to-accent rounded-xl text-white flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">P</span>
                            Philong
                        </a>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="hidden md:flex flex-1 max-w-lg mx-8">
                        <form action="{{ route('products') }}" method="GET" class="w-full relative group">
                            <input type="text" name="q" placeholder="Tìm kiếm linh kiện, máy tính..." 
                                   class="w-full bg-muted border-none rounded-full py-3 pl-5 pr-12 text-sm focus:ring-2 focus:ring-primary focus:bg-white transition-all duration-300" />
                            <button type="submit" class="absolute right-2 top-1.5 p-2 bg-primary text-white rounded-full hover:bg-secondary transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Navigation & Actions -->
                    <div class="flex items-center space-x-6">
                        <nav class="hidden md:flex items-center space-x-6 font-medium text-sm">
                            <a href="{{ route('products') }}" class="text-foreground hover:text-primary transition-colors">Sản Phẩm</a>
                            
                            <!-- Categories Dropdown -->
                            <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <a href="#" class="text-foreground hover:text-primary transition-colors py-2 inline-flex items-center gap-1">
                                    Danh mục
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </a>
                                
                                <div x-show="open" x-transition.opacity.duration.200ms
                                     class="absolute left-0 top-full pt-2 z-50" style="display: none;">
                                    <div class="min-w-[200px] w-max bg-white rounded-xl shadow-lg py-2 border border-gray-100">
                                        <a href="{{ route('products') }}?category=pc" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">PC</a>
                                        <a href="{{ route('products') }}?category=man-hinh" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">Màn hình</a>
                                        <a href="{{ route('products') }}?category=ban-phim" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">Bàn phím</a>
                                        <a href="{{ route('products') }}?category=chuot-lot-chuot" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">Chuột - Lót chuột</a>
                                        <a href="{{ route('products') }}?category=tai-nghe-loa-mic" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">Tai nghe - Loa - Mic</a>
                                        <a href="{{ route('products') }}?category=linh-kien-may-tinh" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-primary transition-colors whitespace-nowrap">Linh kiện máy tính</a>
                                    </div>
                                </div>
                            </div>

                            <a href="#" class="text-foreground hover:text-primary transition-colors text-accent font-bold">Khuyến Mãi</a>
                        </nav>
                        
                        <div class="flex items-center space-x-4 border-l pl-6 border-gray-200">
                            <!-- User Menu -->
                            @auth
                                <div class="relative flex items-center h-full group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                    <div class="flex items-center gap-3 cursor-pointer py-2">
                                        <div class="text-sm font-medium text-foreground hidden sm:block">
                                            Xin chào, <span class="font-bold text-primary">{{ auth()->user()->name }}</span>
                                        </div>
                                        <div class="w-8 h-8 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center font-bold transition-transform group-hover:scale-105">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                    </div>
                                    
                                    <!-- Invisible hover bridge -->
                                    <div class="absolute right-0 top-full h-2 w-full"></div>
                                    
                                    <div x-show="open" x-transition.opacity.duration.200ms
                                         class="absolute right-0 top-[calc(100%+0.5rem)] w-48 bg-white rounded-xl shadow-lg py-2 border border-gray-100 z-50" style="display: none;">
                                        @if(auth()->user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">Admin Panel</a>
                                        @endif
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">Quản lý tài khoản</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Đăng xuất</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium hover:text-primary transition-colors">Đăng nhập</a>
                                <a href="{{ route('register') }}" class="text-sm font-medium bg-primary text-white px-4 py-2 rounded-full hover:bg-secondary transition-colors">Đăng ký</a>
                            @endauth

                            <!-- Cart -->
                            @php
                                $cartCount = collect(session()->get('cart', []))->sum('quantity');
                            @endphp
                            <a href="{{ route('cart.index') }}" class="relative group p-2">
                                <svg class="w-6 h-6 text-foreground group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                @if($cartCount > 0)
                                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-accent rounded-full border-2 border-white">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            @if(session('success'))
                <div class="container mx-auto px-4 mt-4">
                    <div class="p-4 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded-xl flex items-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="container mx-auto px-4 mt-4">
                    <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl flex items-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t mt-12 pt-16 pb-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                    <div class="col-span-1 md:col-span-1">
                        <a href="{{ route('home') }}" class="font-rubik text-3xl font-extrabold text-primary mb-4 block">Philong</a>
                        <p class="text-sm text-gray-500 mb-6 leading-relaxed">Chuyên cung cấp linh kiện PC cao cấp, thiết bị công nghệ chính hãng với dịch vụ lắp ráp và bảo hành hàng đầu.</p>
                        <div class="flex space-x-4">
                            <!-- Social icons -->
                            <a href="#" class="w-10 h-10 bg-muted flex items-center justify-center rounded-full text-foreground hover:bg-primary hover:text-white transition-colors">
                                f
                            </a>
                            <a href="#" class="w-10 h-10 bg-muted flex items-center justify-center rounded-full text-foreground hover:bg-primary hover:text-white transition-colors">
                                in
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Sản Phẩm</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-primary">Linh kiện PC</a></li>
                            <li><a href="#" class="hover:text-primary">Màn hình</a></li>
                            <li><a href="#" class="hover:text-primary">Laptop</a></li>
                            <li><a href="#" class="hover:text-primary">Gear - Phụ kiện</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Hỗ Trợ</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-primary">Chính sách bảo hành</a></li>
                            <li><a href="#" class="hover:text-primary">Chính sách đổi trả</a></li>
                            <li><a href="#" class="hover:text-primary">Hướng dẫn mua hàng</a></li>
                            <li><a href="#" class="hover:text-primary">Thanh toán & Vận chuyển</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Liên Hệ</h4>
                        <ul class="space-y-3 text-sm text-gray-500">
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">A:</span> 123 Đường Công Nghệ, Quận 1, TP.HCM
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">P:</span> 1900 9999
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">E:</span> support@philong.vn
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-400">© 2026 Philong Ecommerce. All rights reserved.</p>
                    <div class="flex items-center space-x-4 mt-4 md:mt-0">
                        <!-- Thẻ thanh toán -->
                        <div class="h-8 w-12 bg-gray-200 rounded"></div>
                        <div class="h-8 w-12 bg-gray-200 rounded"></div>
                        <div class="h-8 w-12 bg-gray-200 rounded"></div>
                    </div>
                </div>
            </div>
        </footer>

        @yield('scripts')
    </body>
</html>
