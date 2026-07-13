@extends('layouts.admin')

@section('header', 'Sửa thuộc tính: ' . $attribute->name)

@section('content')
<div class="max-w-2xl bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
    <form action="{{ route('admin.attributes.update', $attribute) }}" method="POST" class="space-y-5"
          x-data="{ values: {{ json_encode($attribute->values->pluck('value')->toArray()) ?: "['']" }} }">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Tên thuộc tính <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $attribute->name) }}" required
                   class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors" />
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Các giá trị</label>
            <div class="space-y-2">
                <template x-for="(val, idx) in values" :key="idx">
                    <div class="flex gap-2 items-center">
                        <input type="text" :name="'values[' + idx + ']'" x-model="values[idx]"
                               class="flex-1 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm transition-colors" />
                        <button type="button" @click="values.splice(idx, 1)" x-show="values.length > 1"
                                class="text-red-500 hover:text-red-700 cursor-pointer text-lg leading-none">&times;</button>
                    </div>
                </template>
            </div>
            <button type="button" @click="values.push('')"
                    class="mt-2 text-sm text-emerald-600 hover:underline cursor-pointer">+ Thêm giá trị</button>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-md transition-colors cursor-pointer">
                Cập nhật
            </button>
            <a href="{{ route('admin.attributes.index') }}" class="px-5 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-50 transition-colors">
                Huỷ
            </a>
        </div>
    </form>
</div>
@endsection
