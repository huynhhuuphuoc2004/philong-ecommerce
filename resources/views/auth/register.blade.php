<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>Đăng ký - Philong Ecommerce</title>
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
            
            <!-- Overlay Gradient -->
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

        <!-- Right Side: Register Form -->
        <div class="w-full lg:flex-1 min-w-0 flex flex-col justify-center px-6 py-8 lg:px-8 lg:py-10 relative border border-gray-100 bg-white shadow-[0_0_40px_rgba(0,0,0,0.02)]" style="border-radius: 24px; view-transition-name: auth-form;">
            
            <!-- Nút back mobile -->
            <a href="{{ route('home') }}" class="lg:hidden absolute top-4 left-4 p-2 text-gray-400 hover:text-gray-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>

            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <a href="{{ route('home') }}" class="font-rubik text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    <span class="w-7 h-7 bg-primary rounded-md text-white flex items-center justify-center text-xs shadow-sm">P</span>
                    Philong
                </a>
            </div>

            <!-- Heading -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-rubik font-bold text-gray-900 mb-2 tracking-tight">Tạo tài khoản</h2>
                <p class="text-gray-500 text-sm">Điền thông tin của bạn để bắt đầu</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-[13px] font-bold text-gray-800 mb-1.5 ml-1">Họ và tên</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                           class="block w-full px-4 py-3 bg-[#F8F9FA] border-0 rounded-xl text-gray-900 focus:ring-2 focus:ring-primary/20 transition-all text-sm placeholder-gray-400" 
                           placeholder="Nhập họ và tên">
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-red-500 text-xs font-medium ml-1" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-[13px] font-bold text-gray-800 mb-1.5 ml-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                           class="block w-full px-4 py-3 bg-[#F8F9FA] border-0 rounded-xl text-gray-900 focus:ring-2 focus:ring-primary/20 transition-all text-sm placeholder-gray-400" 
                           placeholder="Nhập email của bạn">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-500 text-xs font-medium ml-1" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-[13px] font-bold text-gray-800 mb-1.5 ml-1">Mật khẩu</label>
                    <div class="relative" x-data="{ show: false }">
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" 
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

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-[13px] font-bold text-gray-800 mb-1.5 ml-1">Xác nhận mật khẩu</label>
                    <div class="relative" x-data="{ show: false }">
                        <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" 
                               class="block w-full pl-4 pr-12 py-3 bg-[#F8F9FA] border-0 rounded-xl text-gray-900 focus:ring-2 focus:ring-primary/20 transition-all text-sm placeholder-gray-400" 
                               placeholder="Nhập lại mật khẩu">
                        
                        <!-- Toggle Password Icon -->
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg x-show="show" class="h-4 w-4 hidden" :class="{'hidden': !show, 'block': show}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-red-500 text-xs font-medium ml-1" />
                </div>

                <!-- Buttons -->
                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
                        Đăng ký
                    </button>
                </div>
            </form>

            @if (Route::has('login'))
                <div class="mt-auto pt-6 text-center">
                    <p class="text-[13px] font-medium text-gray-500">
                        Đã có tài khoản? 
                        <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:text-primary transition-colors ml-1">Đăng nhập ngay</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
