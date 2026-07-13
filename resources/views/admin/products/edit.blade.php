@extends('layouts.admin')

@section('header', 'Sửa sản phẩm: ' . $product->name)

@section('content')
<div class="max-w-4xl bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Danh mục <span class="text-red-500">*</span></label>
                <select name="category_id" required class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Giá gốc (₫) <span class="text-red-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="1000"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Giá khuyến mãi (₫)</label>
                <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" min="0" step="1000"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tồn kho <span class="text-red-500">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 accent-emerald-600" />
                    <span class="text-sm font-medium">Hiển thị</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="featured" value="0">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}
                           class="w-4 h-4 accent-emerald-600" />
                    <span class="text-sm font-medium">Sản phẩm nổi bật</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mô tả ngắn</label>
            <textarea name="description" rows="2" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nội dung chi tiết</label>
            <textarea name="content" rows="6" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">{{ old('content', $product->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ảnh đại diện</label>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded mb-2" />
            @endif
            <input type="file" name="image" accept="image/*" class="w-full text-sm" />
        </div>

        {{-- Thuộc tính động --}}
        @if($attributes->count())
        <div>
            <h3 class="text-sm font-semibold mb-3 border-b pb-2">Thông số kỹ thuật (Dynamic Attributes)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($attributes as $attribute)
                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-600 dark:text-gray-300">{{ $attribute->name }}</label>
                    <select name="attribute_values[{{ $attribute->id }}]"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-2 py-1.5 text-sm bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        <option value="">-- Không áp dụng --</option>
                        @foreach($attribute->values as $val)
                            <option value="{{ $val->id }}" {{ ($selectedValues[$attribute->id] ?? null) == $val->id ? 'selected' : '' }}>
                                {{ $val->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-md transition-colors cursor-pointer">
                Cập nhật
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-50 transition-colors">
                Huỷ
            </a>
        </div>
    </form>
</div>
@endsection
