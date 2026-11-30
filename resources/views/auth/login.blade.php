<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>Đăng nhập - Philong Ecommerce</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden" 
      style="background-image: url('{{ asset('images/login-bg.jpg') }}'); background-size: cover; background-position: center;">
    
    <!-- Lớp phủ mờ (overlay) cho nền ngoài để làm nổi bật khung trắng -->
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm z-0"></div>

    <!-- Main Card -->
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
         :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'"
         class="transition-all duration-700 ease-out relative z-10 bg-white w-full max-w-[1000px] shadow-2xl flex flex-col lg:flex-row p-4 sm:p-6 gap-6" 
         style="border-radius: 32px; min-height: 580px; view-transition-name: auth-card;">
        
        <!-- Left Side: Graphic / Branding -->
        <div class="hidden lg:flex relative overflow-hidden shrink-0" style="width: 55%; flex-shrink: 0; border-radius: 24px; view-transition-name: auth-image;">
            <!-- Background Image -->
            <img src="{{ asset('images/login-bg.jpg') }}" alt="Login Background" class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Overlay Gradient (Chỉ tạo bóng đen nhẹ ở dưới để nổi bật chữ, không làm mất màu gốc của ảnh) -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent mix-blend-multiply"></div>

            <!-- Content on Image -->
            <div class="relative z-10 w-full h-full flex flex-col justify-between" style="padding: 48px 56px;">
                <!-- Top quote line -->
                <div class="flex items-center gap-4 text-white/90 font-bold uppercase" style="font-size: 1.1rem; letter-spacing: 0.2em;">
                    <span>PHILONG ECOMMERCE</span>
                    <div class="h-px bg-white/30 flex-1"></div>
                </div>
                
                <!-- Bottom texts -->
                <div>
                    <h1 class="font-rubik font-bold text-white mb-6 tracking-tight" style="font-size: 4rem; line-height: 1.1;">
                        Trải Nghiệm<br>Công Nghệ<br>Đỉnh Cao
                    </h1>
                    <p class="text-gray-200 leading-relaxed max-w-md" style="font-size: 1.1rem;">
                        Mang đến những linh kiện và phụ kiện chất lượng nhất. Xây dựng tương lai công nghệ cùng bạn bằng nỗ lực không ngừng nghỉ.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:flex-1 min-w-0 flex flex-col justify-center px-6 py-10 lg:px-8 lg:py-12 relative border border-gray-100 bg-white shadow-[0_0_40px_rgba(0,0,0,0.02)]" style="border-radius: 24px; view-transition-name: auth-form;">
            
            <!-- Nút back mobile -->
            <a href="{{ route('home') }}" class="lg:hidden absolute top-4 left-4 p-2 text-gray-400 hover:text-gray-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>

            <!-- Logo -->
            <div class="flex justify-center mb-10">
                <a href="{{ route('home') }}" class="font-rubik text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    <span class="w-7 h-7 bg-primary rounded-md text-white flex items-center justify-center text-xs shadow-sm">P</span>
                    Philong
                </a>
            </div>

            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-4xl font-rubik font-bold text-gray-900 mb-3 tracking-tight">Chào mừng trở lại</h2>
                <p class="text-gray-500 text-sm">Nhập email và mật khẩu để truy cập tài khoản của bạn</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-8">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-[13px] font-bold text-gray-800 mb-3 ml-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                           class="block w-full px-4 py-3 bg-[#F8F9FA] border-0 rounded-xl text-gray-900 focus:ring-2 focus:ring-primary/20 transition-all text-sm placeholder-gray-400" 
                           placeholder="Nhập email của bạn">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-500 text-xs font-medium ml-1" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-[13px] font-bold text-gray-800 mb-3 ml-1">Mật khẩu</label>
                    <div class="relative" x-data="{ show: false }">
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" 
                               class="block w-full pl-4 pr-12 py-3 bg-[#F8F9FA] border-0 rounded-xl text-gray-900 focus:ring-2 focus:ring-primary/20 transition-all text-sm placeholder-gray-400" 
                               placeholder="Nhập mật khẩu">
                        
                        <!-- Toggle Password Icon -->
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg x-show="show" class="h-4 w-4 hidden" :class="{'hidden': !show, 'block': show}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-red-500 text-xs font-medium ml-1" />
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between pt-3">
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-gray-300 text-primary focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer bg-[#F8F9FA]">
                        <label for="remember_me" class="ml-2 block text-xs font-medium text-gray-600 cursor-pointer">
                            Ghi nhớ tôi
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-gray-800 hover:text-primary transition-colors">
                            Quên Mật Khẩu?
                        </a>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="pt-6 space-y-4">
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
                        Đăng nhập
                    </button>

                    <!-- Nút Google -->
                    <a href="{{ route('auth.google') }}" class="w-full flex justify-center items-center gap-2 py-3.5 px-4 border border-gray-100 rounded-xl bg-white shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] text-sm font-bold text-gray-700 hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Đăng nhập với Google
                    </a>
                </div>
            </form>

            @if (Route::has('register'))
                <div class="mt-auto pt-8 text-center">
                    <p class="text-[13px] font-medium text-gray-500">
                        Chưa có tài khoản? 
                        <a href="{{ route('register') }}" class="font-bold text-gray-900 hover:text-primary transition-colors ml-1">Đăng ký ngay</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
