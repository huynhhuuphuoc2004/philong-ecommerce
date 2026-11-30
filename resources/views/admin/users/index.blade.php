@extends('layouts.admin')

@section('header', 'Khách Hàng')

@section('content')
<!-- Nút thêm khách hàng & Modal (Alpine.js) -->
<div x-data="{ showModal: {{ $errors->any() ? 'true' : 'false' }} }" class="mb-6 flex justify-end relative z-20">
    <button type="button" @click.prevent="showModal = true" class="flex items-center gap-2 bg-emerald-600 px-5 py-2.5 rounded-xl shadow-sm hover:bg-emerald-700 transition-colors text-white text-sm font-bold w-full sm:w-auto justify-center cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm Khách Hàng
    </button>

    <!-- Modal Background -->
    <div x-show="showModal" 
         style="display: none; z-index: 100;"
         class="fixed inset-0 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
         
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
                 @click="showModal = false" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                
                <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-title">Thêm Khách Hàng</h3>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="px-6 py-5">
                    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên khách hàng <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                            @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                            @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Quyền truy cập (Vai trò) <span class="text-red-500">*</span></label>
                            <select name="role" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Khách hàng (User)</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                            </select>
                            @error('role') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">Mật khẩu <span class="text-red-500">*</span></label>
                                <input type="password" name="password" required
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                @error('password') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">Xác nhận mật khẩu <span class="text-red-500">*</span></label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-5 pb-2 border-t border-gray-100 mt-2">
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                                Thêm tài khoản
                            </button>
                            <button type="button" @click="showModal = false" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                                Huỷ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Thanh công cụ Tìm kiếm & Lọc -->
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col xl:flex-row items-end xl:items-center gap-4">
        
        <!-- Ô tìm kiếm -->
        <div class="flex-grow w-full relative xl:min-w-[320px] flex">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm theo tên, email..." 
                   class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 hover:bg-white transition-colors z-0">
        </div>
        
        <!-- Các bộ lọc -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full xl:w-auto shrink-0">
            <select name="year" id="filter-year" onchange="toggleMonthFilter()" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Năm: Tất cả</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                @endforeach
            </select>

            <select name="month" id="filter-month" {{ !request('year') ? 'disabled' : '' }} class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-100">
                <option value="">Tháng: Tất cả</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}</option>
                @endfor
            </select>

            <select name="order_count" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Số đơn hàng: Tất cả</option>
                <option value="asc" {{ request('order_count') === 'asc' ? 'selected' : '' }}>Tăng dần</option>
                <option value="desc" {{ request('order_count') === 'desc' ? 'selected' : '' }}>Ít dần (Giảm dần)</option>
            </select>
            
            <div class="flex items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
                <button type="submit" class="flex-1 sm:flex-none bg-gray-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-900 transition-colors shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Lọc
                </button>
                
                @if(request()->hasAny(['search', 'year', 'month', 'order_count']) && (request('search') || request('year') || request('month') || request('order_count')))
                    <a href="{{ route('admin.users.index') }}" title="Xoá tất cả bộ lọc"
                       class="flex items-center justify-center px-3 py-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
    function toggleMonthFilter() {
        const yearSelect = document.getElementById('filter-year');
        const monthSelect = document.getElementById('filter-month');
        if (yearSelect && monthSelect) {
            if (yearSelect.value === '') {
                monthSelect.disabled = true;
                monthSelect.value = '';
            } else {
                monthSelect.disabled = false;
            }
        }
    }
</script>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                    <th class="pb-4 px-4 uppercase tracking-wider">Tên khách hàng</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Email</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Vai trò (Quyền)</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Thời gian tạo</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-center">Số đơn hàng</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($users as $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group">
                        <td class="py-4 px-4">
                            <div class="font-bold text-gray-900">{{ $user->name }}</div>
                        </td>
                        <td class="py-4 px-4 text-gray-500 font-medium">
                            {{ $user->email }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-600' : 'bg-gray-50 text-gray-600' }}">
                                {{ $user->role === 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-gray-500 font-medium">
                            @if($user->role !== 'admin')
                                {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : '-' }}
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($user->role !== 'admin')
                                <span class="font-bold {{ ($user->orders_count ?? 0) > 0 ? 'text-brand' : 'text-gray-400 font-medium' }}">
                                    {{ number_format($user->orders_count ?? 0) }}
                                </span>
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right space-x-3">
                            <div x-data="{ showEditModal: {{ (old('user_id') == $user->id && $errors->any()) ? 'true' : 'false' }} }" class="inline-block text-left">
                                <button type="button" @click.prevent="showEditModal = true" class="text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">Sửa</button>
                                
                                <!-- Edit Modal Background -->
                                <div x-show="showEditModal" 
                                     style="display: none; z-index: 100;"
                                     class="fixed inset-0 overflow-y-auto" 
                                     aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                     
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        
                                        <div x-show="showEditModal" 
                                             x-transition:enter="ease-out duration-300" 
                                             x-transition:enter-start="opacity-0" 
                                             x-transition:enter-end="opacity-100" 
                                             x-transition:leave="ease-in duration-200" 
                                             x-transition:leave-start="opacity-100" 
                                             x-transition:leave-end="opacity-0" 
                                             class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" 
                                             @click="showEditModal = false" aria-hidden="true"></div>
                            
                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            
                                        <!-- Edit Modal Panel -->
                                        <div x-show="showEditModal" 
                                             x-transition:enter="ease-out duration-300" 
                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave="ease-in duration-200" 
                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                                            
                                            <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-center">
                                                <h3 class="text-xl font-bold text-gray-900" id="modal-title">Chỉnh Sửa Khách Hàng</h3>
                                                <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="px-6 py-5">
                                                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                    
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên khách hàng <span class="text-red-500">*</span></label>
                                                        <input type="text" name="name" value="{{ old('user_id') == $user->id ? old('name') : $user->name }}" required
                                                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                        @if(old('user_id') == $user->id)
                                                            @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                        @endif
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                                                        <input type="email" name="email" value="{{ old('user_id') == $user->id ? old('email') : $user->email }}" required
                                                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                        @if(old('user_id') == $user->id)
                                                            @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                        @endif
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Quyền truy cập (Vai trò) <span class="text-red-500">*</span></label>
                                                        <select name="role" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">
                                                            <option value="user" {{ (old('user_id') == $user->id ? old('role') : $user->role) == 'user' ? 'selected' : '' }}>Khách hàng (User)</option>
                                                            <option value="admin" {{ (old('user_id') == $user->id ? old('role') : $user->role) == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                                                        </select>
                                                        @if(old('user_id') == $user->id)
                                                            @error('role') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                        @endif
                                                    </div>
                            
                                                    <div class="border-t border-gray-100 pt-5 mt-5">
                                                        <h4 class="text-sm font-bold text-gray-900 mb-4 text-left">Đổi mật khẩu (Bỏ trống nếu không muốn đổi)</h4>
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-left">
                                                            <div>
                                                                <label class="block text-sm font-bold text-gray-700 mb-1.5">Mật khẩu mới</label>
                                                                <input type="password" name="password"
                                                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                                @if(old('user_id') == $user->id)
                                                                    @error('password') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <label class="block text-sm font-bold text-gray-700 mb-1.5">Xác nhận mật khẩu mới</label>
                                                                <input type="password" name="password_confirmation"
                                                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                            </div>
                                                        </div>
                                                    </div>
                            
                                                    <div class="flex items-center gap-3 pt-5 pb-2 border-t border-gray-100 mt-2">
                                                        <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                                                            Cập nhật thông tin
                                                        </button>
                                                        <button type="button" @click="showEditModal = false" class="px-6 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                                                            Huỷ
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 font-medium cursor-pointer">Xóa</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-sm text-gray-500">
                            Chưa có khách hàng nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="mt-6">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
