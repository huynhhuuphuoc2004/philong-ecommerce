@extends('layouts.shop')

@section('title', 'Liên hệ - Philong')

@section('content')
<div class="min-h-screen py-12 lg:py-16 font-sans text-foreground relative overflow-hidden" style="background-image: url('{{ asset('images/login-bg.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm z-0"></div>
    <div class="relative z-10 mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
        
        <!-- Large wrapper container -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-12 lg:p-16 max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-16 lg:gap-20 items-start">
                
                <!-- Left Side: Text and Info -->
                <div class="w-full lg:w-5/12 pt-4">
                    <h1 class="text-4xl lg:text-5xl font-bold font-rubik text-primary tracking-tight mb-2 flex items-center gap-4 leading-tight">
                        Liên hệ <span class="w-16 h-[3px] bg-primary hidden sm:inline-block rounded-full"></span>
                    </h1>
                    <h1 class="text-4xl lg:text-5xl font-bold font-rubik text-gray-900 tracking-tight mb-8 leading-tight">
                        với chúng tôi
                    </h1>
                    
                    <p class="text-gray-600 text-lg mb-12 leading-relaxed">
                        Chúng tôi ở đây để giúp đỡ! Bất kể bạn có câu hỏi về dịch vụ, cần hỗ trợ với tài khoản của mình hay muốn gửi phản hồi, đội ngũ của chúng tôi luôn sẵn sàng hỗ trợ bạn.
                    </p>

                    <div class="space-y-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2 uppercase tracking-wider">Email:</h3>
                            <a href="mailto:support@philong.com" class="text-xl font-medium hover:text-primary transition-colors text-gray-900">support@philong.com</a>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2 uppercase tracking-wider">Điện thoại:</h3>
                            <a href="tel:02923835977" class="text-xl font-medium hover:text-primary transition-colors text-gray-900">02923835977</a>
                            <p class="text-sm text-gray-500 mt-2">Hỗ trợ từ Thứ Hai đến Thứ Sáu, 9:00 - 18:00</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Form -->
                <div class="w-full lg:w-7/12">
                    <div class="bg-gray-50/50 rounded-3xl border border-gray-100 p-8 md:p-10">
                        
                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Tên</label>
                                <input type="text" name="name" value="{{ auth()->check() ? auth()->user()->name : old('name') }}" required placeholder="Nhập tên của bạn..."
                                       {{ auth()->check() ? 'readonly' : '' }}
                                       class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm {{ auth()->check() ? 'opacity-70 cursor-not-allowed' : '' }}" />
                                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ auth()->check() ? auth()->user()->email : old('email') }}" required placeholder="Nhập địa chỉ email..."
                                       {{ auth()->check() ? 'readonly' : '' }}
                                       class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm {{ auth()->check() ? 'opacity-70 cursor-not-allowed' : '' }}" />
                                @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Số điện thoại</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Nhập số điện thoại của bạn..."
                                       class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm shadow-sm" />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nội dung lời nhắn</label>
                                <textarea name="message" rows="5" required placeholder="Nhập nội dung bạn muốn gửi..."
                                          class="w-full border border-gray-200 rounded-2xl px-5 py-4 bg-white hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-sm resize-none shadow-sm">{{ old('message') }}</textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div class="pt-4 flex justify-end">
                                @auth
                                    <button type="submit" class="bg-primary hover:bg-secondary text-white px-8 py-3.5 rounded-full font-bold transition-colors shadow-sm flex items-center justify-center gap-3 group text-sm">
                                        Gửi tin nhắn
                                        <span class="bg-white text-primary rounded-full p-1.5 group-hover:scale-110 transition-transform">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="bg-primary hover:bg-secondary text-white px-8 py-3.5 rounded-full font-bold transition-colors shadow-sm flex items-center justify-center gap-3 text-sm inline-block w-full sm:w-auto text-center">
                                        Đăng nhập để gửi tin nhắn
                                    </a>
                                @endauth
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
