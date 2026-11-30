@extends('layouts.admin')

@section('header', 'Thuộc tính sản phẩm')

@section('content')
<div x-data="{ showModal: {{ (old('attribute_id') === null && $errors->any()) ? 'true' : 'false' }} }" class="mb-6 flex justify-end relative z-20">
    <button type="button" @click.prevent="showModal = true"
       class="flex items-center gap-2 bg-emerald-600 px-4 py-2 rounded-xl shadow-sm hover:bg-emerald-700 transition-colors text-white text-sm font-medium cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm thuộc tính
    </button>

    <!-- Create Modal Background -->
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

            <!-- Create Modal Panel -->
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                
                <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-title">Thêm thuộc tính mới</h3>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="px-6 py-5 text-left">
                    <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-6" x-data="{ values: {{ old('category_id') === null && old('values') ? json_encode(array_values((array)old('values'))) : '[\'\']' }} }">
                        @csrf

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên thuộc tính <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('attribute_id') === null ? old('name') : '' }}" required placeholder="VD: Socket, RAM Bus, DDR..."
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                            @if(old('attribute_id') === null)
                                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục áp dụng (Giữ Ctrl/Cmd để chọn nhiều)</label>
                            <select name="categories[]" multiple class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" size="5">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('attribute_id') === null && is_array(old('categories')) && in_array($cat->id, old('categories'))) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Các giá trị</label>
                            <div class="space-y-3">
                                <template x-for="(val, idx) in values" :key="idx">
                                    <div class="flex gap-2 items-center">
                                        <input type="text" :name="'values[' + idx + ']'" x-model="values[idx]"
                                               placeholder="VD: AM5, DDR5, 6400MHz..."
                                               class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm transition-colors" />
                                        <button type="button" @click="values.splice(idx, 1)" x-show="values.length > 1"
                                                class="text-red-500 hover:text-red-700 cursor-pointer text-xl leading-none">&times;</button>
                                    </div>
                                </template>
                            </div>
                            <button type="button" @click="values.push('')"
                                    class="mt-3 text-sm text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">+ Thêm giá trị</button>
                        </div>

                        <div class="flex items-center gap-3 pt-4 pb-2 border-t border-gray-100 mt-2">
                            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                                Lưu thuộc tính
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

<div class="space-y-6">
    @foreach($categories as $category)
        @if($category->attributes->count() > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-brand mb-4 border-b border-gray-100 pb-3">Danh mục: {{ $category->name }}</h2>
            <div class="space-y-4">
                @foreach($category->attributes as $attribute)
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900 text-base mb-2">{{ $attribute->name }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($attribute->values as $val)
                                    <span class="px-2.5 py-1 bg-white text-gray-600 font-medium text-xs rounded-md border border-gray-200">
                                        {{ $val->value }}
                                        <span class="text-gray-400 text-[10px] ml-0.5">({{ $val->products_count ?? 0 }})</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex gap-4 text-sm ml-4 flex-shrink-0">
                            <div x-data="{ 
                                showEditModal: {{ (old('attribute_id') == $attribute->id && $errors->any()) ? 'true' : 'false' }},
                                values: {{ (old('attribute_id') == $attribute->id && old('values')) ? json_encode(array_values((array)old('values'))) : json_encode($attribute->values->pluck('value')->toArray()) }}
                            }" class="inline-block text-left">
                                <button type="button" @click.prevent="if(values.length === 0) values.push(''); showEditModal = true;" class="text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">Sửa</button>
                                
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
                                                <h3 class="text-xl font-bold text-gray-900" id="modal-title">Sửa thuộc tính: {{ $attribute->name }}</h3>
                                                <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="px-6 py-5 text-left">
                                                <form action="{{ route('admin.attributes.update', $attribute) }}" method="POST" class="space-y-6">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="attribute_id" value="{{ $attribute->id }}">
                                                    
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên thuộc tính <span class="text-red-500">*</span></label>
                                                        <input type="text" name="name" value="{{ old('attribute_id') == $attribute->id ? old('name') : $attribute->name }}" required placeholder="VD: Socket, RAM Bus, DDR..."
                                                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                        @if(old('attribute_id') == $attribute->id)
                                                            @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                        @endif
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục áp dụng (Giữ Ctrl/Cmd để chọn nhiều)</label>
                                                        <select name="categories[]" multiple class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" size="5">
                                                            @php
                                                                // Pre-calculate selected categories
                                                                if(old('attribute_id') == $attribute->id) {
                                                                    $selectedCats = is_array(old('categories')) ? old('categories') : [];
                                                                } else {
                                                                    // We are inside a loop that goes over $categories. Let's make sure we don't conflict variable names.
                                                                    // For edit, the attribute's categories can be extracted, but wait, if it's unassigned it has none.
                                                                    // Wait, in index we already load $categories for the page.
                                                                    $selectedCats = $attribute->categories ? $attribute->categories->pluck('id')->toArray() : [];
                                                                }
                                                            @endphp
                                                            
                                                            @foreach($categories as $cat)
                                                                <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCats) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Các giá trị</label>
                                                        <div class="space-y-3">
                                                            <template x-for="(val, idx) in values" :key="idx">
                                                                <div class="flex gap-2 items-center">
                                                                    <input type="text" :name="'values[' + idx + ']'" x-model="values[idx]"
                                                                           placeholder="VD: AM5, DDR5, 6400MHz..."
                                                                           class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm transition-colors" />
                                                                    <button type="button" @click="values.splice(idx, 1)" x-show="values.length > 1"
                                                                            class="text-red-500 hover:text-red-700 cursor-pointer text-xl leading-none">&times;</button>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        <button type="button" @click="values.push('')"
                                                                class="mt-3 text-sm text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">+ Thêm giá trị</button>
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
                            <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST"
                                  onsubmit="return confirm('Xoá thuộc tính này sẽ xoá tất cả giá trị của nó!')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 cursor-pointer font-medium">Xoá</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach

    @if(isset($unassignedAttributes) && $unassignedAttributes->count() > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-400 mb-4 border-b border-gray-100 pb-3">Chưa gắn danh mục</h2>
            <div class="space-y-4">
                @foreach($unassignedAttributes as $attribute)
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-900 text-base mb-2">{{ $attribute->name }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($attribute->values as $val)
                                    <span class="px-2.5 py-1 bg-white text-gray-600 font-medium text-xs rounded-md border border-gray-200">
                                        {{ $val->value }}
                                        <span class="text-gray-400 text-[10px] ml-0.5">({{ $val->products_count ?? 0 }})</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex gap-4 text-sm ml-4 flex-shrink-0">
                            <div x-data="{ 
                                showEditModal: {{ (old('attribute_id') == $attribute->id && $errors->any()) ? 'true' : 'false' }},
                                values: {{ (old('attribute_id') == $attribute->id && old('values')) ? json_encode(array_values((array)old('values'))) : json_encode($attribute->values->pluck('value')->toArray()) }}
                            }" class="inline-block text-left">
                                <button type="button" @click.prevent="if(values.length === 0) values.push(''); showEditModal = true;" class="text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">Sửa</button>
                                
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
                                                <h3 class="text-xl font-bold text-gray-900" id="modal-title">Sửa thuộc tính: {{ $attribute->name }}</h3>
                                                <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-500 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="px-6 py-5 text-left">
                                                <form action="{{ route('admin.attributes.update', $attribute) }}" method="POST" class="space-y-6">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="attribute_id" value="{{ $attribute->id }}">
                                                    
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên thuộc tính <span class="text-red-500">*</span></label>
                                                        <input type="text" name="name" value="{{ old('attribute_id') == $attribute->id ? old('name') : $attribute->name }}" required placeholder="VD: Socket, RAM Bus, DDR..."
                                                               class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                                                        @if(old('attribute_id') == $attribute->id)
                                                            @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                                                        @endif
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục áp dụng (Giữ Ctrl/Cmd để chọn nhiều)</label>
                                                        <select name="categories[]" multiple class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" size="5">
                                                            @php
                                                                // Pre-calculate selected categories
                                                                if(old('attribute_id') == $attribute->id) {
                                                                    $selectedCats = is_array(old('categories')) ? old('categories') : [];
                                                                } else {
                                                                    // We are inside a loop that goes over $categories. Let's make sure we don't conflict variable names.
                                                                    // For edit, the attribute's categories can be extracted, but wait, if it's unassigned it has none.
                                                                    // Wait, in index we already load $categories for the page.
                                                                    $selectedCats = $attribute->categories ? $attribute->categories->pluck('id')->toArray() : [];
                                                                }
                                                            @endphp
                                                            
                                                            @foreach($categories as $cat)
                                                                <option value="{{ $cat->id }}" {{ in_array($cat->id, $selectedCats) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                            
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Các giá trị</label>
                                                        <div class="space-y-3">
                                                            <template x-for="(val, idx) in values" :key="idx">
                                                                <div class="flex gap-2 items-center">
                                                                    <input type="text" :name="'values[' + idx + ']'" x-model="values[idx]"
                                                                           placeholder="VD: AM5, DDR5, 6400MHz..."
                                                                           class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm transition-colors" />
                                                                    <button type="button" @click="values.splice(idx, 1)" x-show="values.length > 1"
                                                                            class="text-red-500 hover:text-red-700 cursor-pointer text-xl leading-none">&times;</button>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        <button type="button" @click="values.push('')"
                                                                class="mt-3 text-sm text-emerald-600 hover:text-emerald-700 font-medium cursor-pointer">+ Thêm giá trị</button>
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
                            <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST"
                                  onsubmit="return confirm('Xoá thuộc tính này sẽ xoá tất cả giá trị của nó!')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 cursor-pointer font-medium">Xoá</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($categories->sum(function($c) { return $c->attributes->count(); }) == 0 && (!isset($unassignedAttributes) || $unassignedAttributes->count() == 0))
    <div class="bg-white rounded-2xl p-10 shadow-sm border border-gray-100 text-center text-sm text-gray-500">
        Chưa có thuộc tính nào. Hãy tạo thuộc tính đầu tiên!
    </div>
    @endif
</div>
@endsection
