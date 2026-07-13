<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Philong Ecommerce') }} - Admin</title>

        <!-- Google Fonts (Design System) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .bg-brand { background-color: #f05a28 !important; }
            .text-brand { color: #f05a28 !important; }
            .hover\:bg-brand-light:hover { background-color: #fff0eb !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f4f7f6] text-gray-900 flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-sm flex-shrink-0 flex flex-col h-full border-r border-gray-100 z-10 relative">
            <div class="h-20 flex items-center px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-gray-900 font-rubik flex items-center gap-3">
                    <div class="w-8 h-8 bg-brand rounded-xl flex items-center justify-center text-white shadow-sm">
                        P
                    </div>
                    Philong
                </a>
            </div>
            
            <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
                <!-- Menu Section -->
                <div>
                    <h3 class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Danh Mục Chính</h3>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-brand text-white shadow-md' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            <span class="font-medium text-sm">Bảng Điều Khiển</span>
                        </a>
                        <a href="#" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 text-gray-500 hover:text-gray-900 hover:bg-gray-50">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span class="font-medium text-sm">Khách Hàng</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Products Section -->
                <div>
                    <h3 class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Sản Phẩm</h3>
                    <div class="space-y-1">
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-brand text-white shadow-md' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span class="font-medium text-sm">Phân Loại</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.attributes.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.attributes.*') ? 'bg-brand text-white shadow-md' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                <span class="font-medium text-sm">Thuộc Tính</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-brand text-white shadow-md' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                <span class="font-medium text-sm">Sản Phẩm</span>
                            </div>
                            <span class="bg-brand {{ request()->routeIs('admin.products.*') ? 'bg-white text-brand' : 'text-white' }} text-[10px] font-bold px-2 py-0.5 rounded-full">{{ \App\Models\Product::count() }}</span>
                        </a>
                    </div>
                </div>
                
                <!-- Sales Section -->
                <div>
                    <h3 class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Bán Hàng</h3>
                    <div class="space-y-1">
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-brand text-white shadow-md' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <span class="font-medium text-sm">Đơn Hàng</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- General Section -->
                <div>
                    <h3 class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Cài Đặt Chung</h3>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 text-gray-500 hover:text-gray-900 hover:bg-gray-50">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="font-medium text-sm">Cấu Hình</span>
                            </div>
                        </a>
                    </div>
                </div>
            </nav>
            
            <div class="p-4 border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl transition-all duration-200 text-brand hover:bg-brand-light bg-gray-50 font-medium text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Đăng Xuất
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <!-- Header -->
            <header class="h-0 md:h-16 flex items-center justify-between px-8 flex-shrink-0 z-10 pt-4">
                <h2 class="text-2xl font-bold leading-tight text-gray-900 hidden md:block">
                    @yield('header')
                </h2>
                
                <div class="hidden md:flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden shadow-sm border border-white">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=f05a28&color=fff" alt="User">
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-8 pt-4">
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded-xl shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </body>
</html>
