@extends('layouts.admin')

@section('header', 'Thuộc tính sản phẩm')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <a href="{{ route('admin.attributes.create') }}"
       class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
        + Thêm thuộc tính
    </a>
</div>

<div class="space-y-4">
    @forelse($attributes as $attribute)
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-semibold text-base">{{ $attribute->name }}</h3>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($attribute->values as $val)
                        <span class="px-2 py-0.5 bg-emerald-50 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 text-xs rounded-full border border-emerald-200">{{ $val->value }}</span>
                    @endforeach
                </div>
            </div>
            <div class="flex gap-3 text-sm ml-4 flex-shrink-0">
                <a href="{{ route('admin.attributes.edit', $attribute) }}" class="text-emerald-600 hover:underline">Sửa</a>
                <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST"
                      onsubmit="return confirm('Xoá thuộc tính này sẽ xoá tất cả giá trị của nó!')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline cursor-pointer">Xoá</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-10 text-center text-sm text-gray-500">
        Chưa có thuộc tính nào. Hãy tạo thuộc tính đầu tiên!
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $attributes->links() }}</div>
@endsection
