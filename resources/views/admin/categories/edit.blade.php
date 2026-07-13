@extends('layouts.admin')

@section('header', 'Sửa danh mục: ' . $category->name)

@section('content')
<div class="max-w-2xl bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Tên danh mục <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                   class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Danh mục cha</label>
            <select name="parent_id" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                <option value="">-- Không có --</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mô tả</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ảnh đại diện</label>
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="ảnh" class="h-16 w-16 object-cover rounded mb-2" />
            @endif
            <input type="file" name="image" accept="image/*" class="w-full text-sm" />
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-md transition-colors cursor-pointer">
                Cập nhật
            </button>
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-50 transition-colors">
                Huỷ
            </a>
        </div>
    </form>
</div>
@endsection
