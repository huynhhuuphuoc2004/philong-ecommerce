@extends('layouts.admin')

@section('header', 'Danh sách sản phẩm')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <a href="{{ route('admin.products.create') }}"
       class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
        + Thêm sản phẩm
    </a>
</div>

<div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Ảnh</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tên sản phẩm</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Danh mục</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Giá</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tồn kho</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Hành động</th>
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-3">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/48x48/ecfdf5/059669?text=P' }}"
                         alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded" />
                </td>
                <td class="px-6 py-4 text-sm font-medium max-w-xs truncate">{{ $product->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $product->category->name }}</td>
                <td class="px-6 py-4 text-sm text-right font-medium text-emerald-700">
                    {{ number_format($product->price, 0, ',', '.') }} ₫
                </td>
                <td class="px-6 py-4 text-sm text-right">
                    <span class="{{ $product->stock <= 5 ? 'text-red-600 font-semibold' : '' }}">{{ $product->stock }}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-0.5 text-xs rounded-full {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        {{ $product->is_active ? 'Hiển thị' : 'Ẩn' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-right space-x-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-emerald-600 hover:underline">Sửa</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                          onsubmit="return confirm('Xác nhận xoá sản phẩm này?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline cursor-pointer">Xoá</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Chưa có sản phẩm nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $products->links() }}</div>
</div>
@endsection
