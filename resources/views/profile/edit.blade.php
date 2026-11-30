@extends('layouts.shop')

@section('title', 'Quản lý tài khoản')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Top Section: Info & Edit Forms -->
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-stretch">
            
            <!-- Left: User Summary Card -->
            <div class="w-full lg:w-1/4 xl:w-1/5 shrink-0 flex">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center w-full h-full relative">
                    <div class="w-24 h-24 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center font-bold text-4xl mb-4 border-4 border-white shadow-sm mt-4">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-500 mb-6">{{ auth()->user()->email }}</p>
                    
                    <form method="POST" action="{{ route('logout') }}" class="w-full mt-auto">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 bg-white text-red-600 hover:bg-red-50 rounded-xl font-medium transition-colors border border-red-200 shadow-sm">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>

            <!-- Middle: Profile Information Form -->
            <div class="w-full lg:flex-1 flex">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8 w-full h-full flex flex-col">
                    <form method="post" action="{{ route('profile.update') }}" class="flex flex-col h-full">
                        @csrf
                        @method('patch')
                        
                        <h2 class="text-lg font-bold text-gray-900 mb-6">Thông tin cá nhân</h2>

                        <div class="space-y-6 flex-grow">
                            <div>
                                <label for="name" class="block text-sm text-gray-500 mb-1 ml-1">Tên</label>
                                <input id="name" name="name" type="text" class="w-full rounded-full border border-gray-200 px-5 py-2.5 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-gray-900 font-medium" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2 text-red-500 text-sm" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <label for="email" class="block text-sm text-gray-500 mb-1 ml-1">Email</label>
                                <input id="email" name="email" type="email" class="w-full rounded-full border border-gray-200 px-5 py-2.5 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-gray-900 font-medium" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                                <x-input-error class="mt-2 text-red-500 text-sm" :messages="$errors->get('email')" />
                                
                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <div class="mt-2">
                                        <p class="text-sm text-amber-600">
                                            Email chưa được xác minh.
                                            <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900">
                                                Gửi lại email xác minh
                                            </button>
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-8 flex items-center gap-4">
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-8 rounded-xl transition-colors shadow-sm">
                                Lưu
                            </button>
                            
                            @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-medium text-emerald-600">Đã lưu.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: Update Password Form -->
            <div class="w-full lg:flex-1 flex">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8 w-full h-full flex flex-col">
                    <form method="post" action="{{ route('password.update') }}" class="flex flex-col h-full">
                        @csrf
                        @method('put')
                        
                        <h2 class="text-lg font-bold text-gray-900 mb-6">Đổi mật khẩu</h2>

                        <div class="space-y-6 flex-grow">
                            <div>
                                <label for="current_password" class="block text-sm text-gray-500 mb-1 ml-1">Mật khẩu hiện tại</label>
                                <input id="current_password" name="current_password" type="password" class="w-full rounded-full border border-gray-200 px-5 py-2.5 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-gray-900" autocomplete="current-password" />
                                <x-input-error class="mt-2 text-red-500 text-sm" :messages="$errors->updatePassword->get('current_password')" />
                            </div>

                            <div>
                                <label for="password" class="block text-sm text-gray-500 mb-1 ml-1">Mật khẩu mới</label>
                                <input id="password" name="password" type="password" class="w-full rounded-full border border-gray-200 px-5 py-2.5 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-gray-900" autocomplete="new-password" />
                                <x-input-error class="mt-2 text-red-500 text-sm" :messages="$errors->updatePassword->get('password')" />
                            </div>
                        </div>

                        <div class="mt-8 flex items-center gap-4">
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-8 rounded-xl transition-colors shadow-sm">
                                Lưu
                            </button>
                            
                            @if (session('status') === 'password-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-medium text-emerald-600">Đã lưu.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="hidden">
            @csrf
        </form>

        <!-- Bottom Section: Recent Orders -->
        <div id="orders">
            <h2 class="text-lg font-bold text-gray-900 mb-4 px-1">Đơn hàng gần đây</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($orders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse table-fixed min-w-[850px]">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-sm">
                                    <th class="p-4 font-semibold text-gray-600 text-left w-[16%]">Mã đơn</th>
                                    <th class="p-4 font-semibold text-gray-600 text-center w-[17%]">Ngày đặt</th>
                                    <th class="p-4 font-semibold text-gray-600 text-center w-[16%]">Tổng tiền</th>
                                    <th class="p-4 font-semibold text-gray-600 text-center w-[17%]">Trạng thái</th>
                                    <th class="p-4 font-semibold text-gray-600 text-center w-[17%]">Thanh toán</th>
                                    <th class="p-4 font-semibold text-gray-600 text-right w-[17%]">Xem chi tiết</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50 transition-colors group">
                                        <td class="p-4 font-medium text-gray-900 text-left">{{ $order->order_number }}</td>
                                        <td class="p-4 text-gray-500 text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="p-4 font-bold text-emerald-600 text-center">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>
                                        <td class="p-4 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-medium 
                                                {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800' : '' }}
                                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                            ">
                                                {{ $order->status_label }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            @if($order->payment_status === 'paid')
                                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                    Đã thanh toán
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                                    Chưa thanh toán
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-right" x-data="{ openDetail: false }">
                                            <div class="flex items-center justify-end gap-3">
                                                @if($order->status === 'pending')
                                                    <form action="{{ route('order.cancel', $order->order_number) }}" method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-red-600 hover:text-red-700 font-medium transition-colors text-xs px-2 py-1 rounded-lg hover:bg-red-50">
                                                            Hủy đơn
                                                        </button>
                                                    </form>
                                                @endif
                                                <button type="button" x-on:click.prevent="openDetail = true" class="text-primary hover:text-emerald-700 font-medium transition-colors whitespace-nowrap">
                                                    Xem chi tiết &rarr;
                                                </button>
                                            </div>
                                            
                                            <template x-teleport="body">
                                                <div x-show="openDetail" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 text-left" style="display: none;">
                                                    <!-- Backdrop -->
                                                    <div x-show="openDetail" x-transition.opacity.duration.300ms class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" x-on:click="openDetail = false"></div>
                                                    
                                                    <!-- Modal -->
                                                    <div x-show="openDetail" 
                                                         x-transition:enter="transition ease-out duration-300"
                                                         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                                         x-transition:leave="transition ease-in duration-200"
                                                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                                         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                                                         class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" 
                                                         x-on:click.stop>
                                                         
                                                        <div class="p-6">
                                                            <div class="flex justify-between items-center mb-6">
                                                                <h2 class="text-xl font-bold text-gray-900">Chi tiết đơn hàng #{{ $order->order_number }}</h2>
                                                                <button type="button" x-on:click="openDetail = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                                </button>
                                                            </div>

                                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6 text-sm">
                                                                <div>
                                                                    <h3 class="font-bold text-gray-900 mb-2">Thông tin giao hàng</h3>
                                                                    @php
                                                                        $addressParts = explode(' - ', $order->shipping_address, 3);
                                                                        $cleanAddress = count($addressParts) >= 3 ? trim($addressParts[2]) : (count($addressParts) == 2 ? trim($addressParts[1]) : $order->shipping_address);
                                                                        $cleanPhone = count($addressParts) >= 3 ? trim($addressParts[1]) : null;
                                                                    @endphp
                                                                    <p class="text-gray-600"><strong>Người nhận:</strong> {{ $order->user->name ?? ($addressParts[0] ?? 'Khách') }}</p>
                                                                    @if($cleanPhone)
                                                                    <p class="text-gray-600"><strong>Số điện thoại:</strong> {{ $cleanPhone }}</p>
                                                                    @endif
                                                                    <p class="text-gray-600"><strong>Địa chỉ:</strong> {{ $cleanAddress }}</p>
                                                                    <p class="text-gray-600"><strong>Ghi chú:</strong> {{ $order->notes ?? 'Không có' }}</p>
                                                                </div>
                                                                <div>
                                                                    <h3 class="font-bold text-gray-900 mb-2">Trạng thái & Thanh toán</h3>
                                                                    <p class="text-gray-600"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                                                    <p class="text-gray-600 mt-1"><strong>Trạng thái:</strong> 
                                                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium 
                                                                            {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                                            {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                                            {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                                                            {{ $order->status === 'shipped' ? 'bg-indigo-100 text-indigo-800' : '' }}
                                                                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                                                        ">
                                                                            {{ $order->status_label }}
                                                                        </span>
                                                                    </p>
                                                                    <p class="text-gray-600 mt-1"><strong>Phương thức TT:</strong> 
                                                                        @if($order->payment_method === 'cod') Thanh toán khi nhận hàng (COD)
                                                                        @elseif($order->payment_method === 'vnpay') VNPay Sandbox
                                                                        @else Chuyển khoản / Online @endif
                                                                    </p>
                                                                    <p class="text-gray-600 mt-2 flex items-center gap-2">
                                                                        <strong>Thanh toán:</strong>
                                                                        @if($order->payment_status === 'paid')
                                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                                                Đã thanh toán
                                                                            </span>
                                                                        @else
                                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                                                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                                                Chưa thanh toán
                                                                            </span>
                                                                        @endif
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <h3 class="font-bold text-gray-900 mb-3 text-sm">Sản phẩm đã mua</h3>
                                                            <div class="border border-gray-100 rounded-lg overflow-hidden mb-6">
                                                                <table class="w-full text-left text-sm">
                                                                    <thead class="bg-gray-50 border-b border-gray-100">
                                                                        <tr>
                                                                            <th class="p-3 font-semibold text-gray-600">Sản phẩm</th>
                                                                            <th class="p-3 font-semibold text-gray-600 text-center">SL</th>
                                                                            <th class="p-3 font-semibold text-gray-600 text-right">Đơn giá</th>
                                                                            <th class="p-3 font-semibold text-gray-600 text-right">Thành tiền</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="divide-y divide-gray-100">
                                                                        @foreach($order->items as $item)
                                                                            <tr>
                                                                                <td class="p-3">
                                                                                    <div class="flex items-center gap-3">
                                                                                        @if($item->product && $item->product->image)
                                                                                            <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name ?? '' }}" class="w-10 h-10 object-cover rounded border border-gray-100 shrink-0">
                                                                                        @else
                                                                                            <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-gray-400 text-xs shrink-0">Ảnh</div>
                                                                                        @endif
                                                                                        <div class="flex flex-col">
                                                                                            <span class="font-medium text-gray-900 line-clamp-2">{{ $item->product->name ?? 'Sản phẩm không xác định' }}</span>
                                                                                            @if($item->variant)
                                                                                                <span class="text-xs text-gray-500 font-medium mt-0.5">Phân loại: {{ $item->variant->name }}</span>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td class="p-3 text-center text-gray-600">{{ $item->quantity }}</td>
                                                                                <td class="p-3 text-right text-gray-600">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                                                                                <td class="p-3 text-right font-medium text-gray-900">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                    <tfoot class="bg-gray-50 border-t border-gray-100">
                                                                        <tr>
                                                                            <td colspan="3" class="p-3 text-right font-medium text-gray-600">Tổng cộng (bao gồm phí VC):</td>
                                                                            <td class="p-3 text-right font-bold text-emerald-600 text-base">{{ number_format($order->total_amount + $order->shipping_fee, 0, ',', '.') }} ₫</td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                            </div>
                                                            
                                                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                                                                <div>
                                                                    @if($order->status === 'pending')
                                                                        <form action="{{ route('order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <button type="submit" class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold rounded-xl transition-colors text-sm shadow-2xs">
                                                                                Hủy Đơn Hàng
                                                                            </button>
                                                                        </form>
                                                                    @elseif($order->status === 'processing')
                                                                        <p class="text-xs text-amber-800 bg-amber-50 px-3 py-2 rounded-xl border border-amber-200 font-medium max-w-sm">
                                                                            Đơn hàng đã được xác nhận. Nếu cần hủy hay thay đổi, vui lòng <a href="{{ route('contact') }}" class="font-bold underline hover:text-amber-950">liên hệ với Admin</a>.
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                                <button type="button" x-on:click="openDetail = false" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-xl transition-colors text-sm">
                                                                    Đóng
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        Bạn chưa có đơn hàng nào.
                    </div>
                @endif
            </div>
        </div>

    </div>


</div>
@endsection
