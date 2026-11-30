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
        <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @yield('styles')
    </head>
    <body class="font-sans antialiased bg-background text-foreground flex flex-col min-h-screen">
        
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-border transition-all duration-300">
            <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-rubik text-3xl font-extrabold text-primary tracking-tight flex items-center gap-2 group">
                            <span class="w-10 h-10 bg-gradient-to-br from-primary to-accent rounded-xl text-white flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">P</span>
                            Philong
                        </a>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="hidden md:flex flex-1 max-w-lg mx-4 lg:mx-8 min-w-[200px]">
                        <form action="{{ route('products') }}" method="GET" class="w-full relative group">
                            <input type="text" name="q" value="{{ request('q', request('search')) }}" placeholder="Tìm kiếm sản phẩm..." 
                                   class="w-full bg-muted border-none rounded-full py-3 pl-5 pr-12 text-sm focus:ring-2 focus:ring-primary focus:bg-white transition-all duration-300" />
                            <button type="submit" class="absolute right-2 top-1.5 p-2 bg-primary text-white rounded-full hover:bg-secondary transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Navigation & Actions -->
                    <div class="flex items-center space-x-3 lg:space-x-6">
                        <nav class="hidden lg:flex items-center space-x-4 lg:space-x-6 font-medium text-sm whitespace-nowrap">
                            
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

                            <a href="{{ route('products', ['sale' => 1]) }}" class="text-foreground hover:text-primary transition-colors text-accent font-bold">Khuyến Mãi</a>
                            <a href="{{ route('contact') }}" class="text-foreground hover:text-primary transition-colors font-bold {{ request()->routeIs('contact') ? 'text-primary' : '' }}">Liên Hệ</a>
                        </nav>
                        
                        <div class="flex items-center space-x-3 lg:space-x-4 border-l ml-5 pl-5 lg:ml-8 lg:pl-8 border-gray-200 whitespace-nowrap">
                            <!-- User Menu -->
                            @auth
                                <div class="relative flex items-center h-full group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                    <div class="flex items-center gap-3 cursor-pointer py-2">
                                        <div class="text-sm font-medium text-foreground hidden sm:block">
                                            <span class="font-bold text-primary">{{ auth()->user()->name }}</span>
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
                                <a href="{{ route('login') }}" class="text-sm font-medium bg-primary text-white px-5 py-2.5 rounded-full hover:bg-secondary transition-colors">Đăng nhập</a>
                            @endauth

                            <!-- Cart -->
                            @php
                                $cartCount = collect(session()->get('cart', []))->sum('quantity');
                            @endphp
                            <a href="{{ route('cart.index') }}" class="relative group p-2" x-data="{ count: {{ $cartCount }} }" @cart-updated.window="count = $event.detail.cartCount">
                                <svg class="w-6 h-6 text-foreground group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <template x-if="count > 0">
                                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-accent rounded-full border-2 border-white" x-text="count">
                                    </span>
                                </template>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t mt-12 pt-8 pb-10">
            <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-1">
                        <a href="{{ route('home') }}" class="font-rubik text-3xl font-extrabold text-primary mb-4 block">Philong</a>
                        <p class="text-sm text-gray-500 mb-6 leading-relaxed">Chuyên cung cấp linh kiện PC cao cấp, thiết bị công nghệ chính hãng với dịch vụ lắp ráp và bảo hành hàng đầu.</p>
                        <div class="flex space-x-4 mb-6">
                            <!-- Social icons -->
                            <a href="#" class="w-10 h-10 bg-muted flex items-center justify-center rounded-full text-foreground hover:bg-primary hover:text-white transition-colors">
                                f
                            </a>
                            <a href="#" class="w-10 h-10 bg-muted flex items-center justify-center rounded-full text-foreground hover:bg-primary hover:text-white transition-colors">
                                in
                            </a>
                        </div>
                        <p class="text-sm text-gray-400 whitespace-nowrap">© 2026 Philong Ecommerce. All rights reserved.</p>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Sản Phẩm</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            @php
                                $footerCategories = \App\Models\Category::whereNull('parent_id')->take(5)->get();
                            @endphp
                            @foreach($footerCategories as $category)
                                <li><a href="{{ route('products', ['category' => $category->slug]) }}" class="hover:text-primary">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Hỗ Trợ</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="{{ route('warranty-policy') }}" class="hover:text-primary">Chính sách bảo hành</a></li>
                            <li><a href="{{ route('return-policy') }}" class="hover:text-primary">Chính sách đổi trả</a></li>
                            <li><a href="{{ route('payment-policy') }}" class="hover:text-primary">Chính sách thanh toán</a></li>
                            <li><a href="{{ route('shipping-policy') }}" class="hover:text-primary">Chính sách vận chuyển</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-rubik font-semibold text-lg mb-4">Liên Hệ</h4>
                        <ul class="space-y-3 text-sm text-gray-500">
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">A:</span> 151 Lý Tự Trọng, Thới Bình, Cần Thơ
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">P:</span> 02923835977
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-primary font-bold">E:</span> support@philong.com
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Toast Notifications (Popups) -->
        <div class="fixed top-6 left-1/2 -translate-x-1/2 flex flex-col gap-3 pointer-events-none max-w-sm w-full px-4 sm:px-0" style="z-index: 99999;"
             x-data="{ toasts: [] }"
             @cart-updated.window="let id = Date.now(); toasts.push({ id: id, msg: $event.detail.message }); setTimeout(() => { toasts = toasts.filter(t => t.id !== id) }, 3500)">
            
            <template x-for="toast in toasts" :key="toast.id">
                <div x-data="{ show: true }" x-show="show"
                     x-transition:enter="transform ease-out duration-300 transition"
                     x-transition:enter-start="-translate-y-4 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-4 opacity-0"
                     class="pointer-events-auto bg-white border-l-4 border-emerald-500 p-4 rounded-xl shadow-xl flex items-start gap-3 w-full">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="flex-1 text-sm text-gray-800 font-medium" x-text="toast.msg"></div>
                    <button type="button" @click="show = false" class="flex-shrink-0 text-gray-400 hover:text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </template>

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
                     x-transition:enter="transform ease-out duration-300 transition"
                     x-transition:enter-start="-translate-y-4 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-4 opacity-0"
                     class="pointer-events-auto bg-white border-l-4 border-emerald-500 p-4 rounded-xl shadow-xl flex items-start gap-3 w-full">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="flex-1 text-sm text-gray-800 font-medium">
                        {{ session('success') }}
                    </div>
                    <button type="button" @click="show = false" class="flex-shrink-0 text-gray-400 hover:text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:enter="transform ease-out duration-300 transition"
                     x-transition:enter-start="-translate-y-4 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-4 opacity-0"
                     class="pointer-events-auto bg-white border-l-4 border-red-500 p-4 rounded-xl shadow-xl flex items-start gap-3 w-full">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414-1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="flex-1 text-sm text-gray-800 font-medium">
                        {{ session('error') }}
                    </div>
                    <button type="button" @click="show = false" class="flex-shrink-0 text-gray-400 hover:text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif
        </div>
        
        <!-- Scroll to Top Button -->
        <button x-data="{ show: false }"
                @scroll.window="show = window.pageYOffset > 300"
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-10"
                class="fixed z-50 bg-primary text-white p-3 rounded-full shadow-lg hover:bg-secondary hover:shadow-xl hover:-translate-y-1 transition-all focus:outline-none"
                title="Lên đầu trang"
                style="display: none; bottom: 2rem; right: 2rem;">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path></svg>
        </button>

        @yield('scripts')
    </body>
</html>
