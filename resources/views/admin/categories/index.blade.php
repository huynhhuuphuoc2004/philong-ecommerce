@extends('layouts.admin')

@section('header', 'Danh mục sản phẩm')

@section('content')
<div x-data="{ showModal: {{ (old('category_id') === null && $errors->any()) ? 'true' : 'false' }} }" class="mb-6 flex justify-end relative z-20">
    <button type="button" @click.prevent="showModal = true"
       class="flex items-center gap-2 bg-emerald-600 px-4 py-2 rounded-xl shadow-sm hover:bg-emerald-700 transition-colors text-white text-sm font-medium cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm danh mục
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

            <!-- Modal Panel -->
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                
                <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-title">Thêm danh mục mới</h3>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="px-6 py-5">
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên danh mục <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('category_id') === null ? old('name') : '' }}" required
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                            @if(old('category_id') === null)
                                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục cha</label>
                            <select name="parent_id" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">
                                <option value="">-- Không có --</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" {{ (old('category_id') === null && old('parent_id') == $parent->id) ? 'selected' : '' }}>{{ $parent->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Mô tả</label>
                            <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">{{ old('category_id') === null ? old('description') : '' }}</textarea>
                        </div>

                        <div class="flex items-center gap-3 pt-4 pb-2 border-t border-gray-100 mt-2">
                            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                                Lưu danh mục
                            </button>
                            <button type="button" @click="showModal = false" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                                Huỷ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
                <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                    <th class="pb-4 px-4 uppercase tracking-wider">Tên</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Slug</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Danh mục cha</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($categories as $category)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group">
                    <td class="py-4 px-4 font-bold text-gray-900">{{ $category->name }}</td>
                    <td class="py-4 px-4 text-gray-500 font-medium">{{ $category->slug }}</td>
                    <td class="py-4 px-4 text-gray-500 font-medium">{{ $category->parent?->name ?? '-' }}</td>
                    <td class="py-4 px-4 text-right space-x-3">
                        <div x-data="{ showEditModal: {{ (old('category_id') == $category->id && $errors->any()) ? 'true' : 'false' }} }" class="inline-block text-left">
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
                                            <h3 class="text-xl font-bold text-gray-900" id="modal-title">Sửa danh mục: {{ $category->name }}</h3>
                                            <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <div class="px-6 py-5">
                                            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                                                
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên danh mục <span class="text-red-500">*</span></label>
                                                    <input type="text" name="name" value="{{ old('category_id') == $category->id ? old('name') : $category->name }}" required
                                                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                    @if(old('category_id') == $category->id)
                                                        @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                    @endif
                                                </div>
                        
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục cha</label>
                                                    <select name="parent_id" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">
                                                        <option value="">-- Không có --</option>
                                                        @foreach($parents as $parent)
                                                            @if($parent->id !== $category->id)
                                                                <option value="{{ $parent->id }}" {{ (old('category_id') == $category->id ? old('parent_id') : $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                        
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Mô tả</label>
                                                    <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">{{ old('category_id') == $category->id ? old('description') : $category->description }}</textarea>
                                                </div>
                        
                                                <div class="flex items-center gap-3 pt-4 pb-2 border-t border-gray-100 mt-2">
                                                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                                                        Cập nhật
                                                    </button>
                                                    <button type="button" @click="showEditModal = false" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                                                        Huỷ
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                              onsubmit="return confirm('Xác nhận xoá danh mục này?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 cursor-pointer font-medium">Xoá</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-sm text-gray-500">Chưa có danh mục nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
</div>
@endsection
