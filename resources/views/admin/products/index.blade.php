@extends('layouts.admin')

@section('header', 'Danh sách sản phẩm')

@section('content')
<div class="mb-6 flex justify-end items-center">
    <a href="{{ route('admin.products.create') }}"
       class="flex items-center justify-center gap-2 bg-emerald-600 px-5 py-2.5 rounded-xl shadow-sm hover:bg-emerald-700 hover:shadow-md transition-all text-white text-sm font-bold shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm sản phẩm
    </a>
</div>

<!-- Thanh công cụ Tìm kiếm & Lọc -->
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col xl:flex-row items-end xl:items-center gap-4">
        
        <!-- Ô tìm kiếm -->
        <div class="flex-grow w-full relative xl:min-w-[400px] flex">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm theo tên..." 
                   class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 hover:bg-white transition-colors z-0">
        </div>
        
        <!-- Các bộ lọc -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full xl:w-auto shrink-0">
            @php 
                $selectedCategories = is_array(request('category_id')) ? request('category_id') : (request('category_id') ? [request('category_id')] : []);
                // Đảm bảo các giá trị là chuỗi để x-model của Alpine so khớp đúng
                $selectedCategories = array_map('strval', $selectedCategories);
            @endphp
            <div x-data="{ open: false, selected: {{ json_encode($selectedCategories) }} }" class="relative w-full sm:w-auto shrink-0">
                <button type="button" @click="open = !open" class="w-full sm:w-auto sm:min-w-[170px] border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 hover:bg-white transition-colors flex items-center justify-between gap-2">
                    <span x-text="selected.length ? selected.length + ' danh mục' : '-- Danh mục --'" class="truncate text-gray-700"></span>
                    <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div x-show="open" @click.away="open = false" style="display: none;" x-transition class="absolute z-50 mt-1 w-full sm:w-72 bg-white border border-gray-100 rounded-xl shadow-xl max-h-[85vh] overflow-y-auto p-2 left-0">
                    @foreach($categories as $category)
                        <label class="flex items-center gap-3 px-3 py-2.5 hover:bg-emerald-50/50 rounded-lg cursor-pointer transition-colors group">
                            <input type="checkbox" name="category_id[]" value="{{ $category->id }}" x-model="selected" class="w-4 h-4 text-emerald-600 rounded border-gray-300 focus:ring-emerald-500 cursor-pointer">
                            <span class="text-sm text-gray-700 group-hover:text-emerald-700 font-medium transition-colors">{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            
            <select name="sort_price" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Giá: Mặc định</option>
                <option value="asc" {{ request('sort_price') == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                <option value="desc" {{ request('sort_price') == 'desc' ? 'selected' : '' }}>Giảm dần</option>
            </select>

            <select name="sort_stock" class="w-full sm:w-auto border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-gray-50/50 cursor-pointer hover:bg-white transition-colors">
                <option value="">Tồn kho: Mặc định</option>
                <option value="asc" {{ request('sort_stock') == 'asc' ? 'selected' : '' }}>Ít nhất</option>
                <option value="desc" {{ request('sort_stock') == 'desc' ? 'selected' : '' }}>Nhiều nhất</option>
            </select>
            
            <div class="flex items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
                <button type="submit" class="flex-1 sm:flex-none bg-gray-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-900 transition-colors shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Lọc
                </button>
                
                @if(request()->hasAny(['search', 'category_id', 'sort_price', 'sort_stock']) && (request('search') || request('category_id') || request('sort_price') || request('sort_stock')))
                    <a href="{{ route('admin.products.index') }}" title="Xoá tất cả bộ lọc"
                       class="flex items-center justify-center px-3 py-2.5 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="text-[11px] text-gray-400 font-bold border-b border-gray-100">
                    <th class="pb-4 px-4 uppercase tracking-wider">Ảnh</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Tên sản phẩm</th>
                    <th class="pb-4 px-4 uppercase tracking-wider">Danh mục</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Giá</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Tồn kho</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-center">Trạng thái</th>
                    <th class="pb-4 px-4 uppercase tracking-wider text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($products as $product)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group">
                    <td class="py-3 px-4">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/48x48/ecfdf5/059669?text=P' }}"
                             alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded-xl shadow-sm border border-gray-100" />
                    </td>
                    <td class="py-4 px-4 font-bold text-gray-900 max-w-xs truncate">{{ $product->name }}</td>
                    <td class="py-4 px-4 text-gray-500 font-medium">{{ $product->category->name }}</td>
                    <td class="py-4 px-4 text-right font-bold text-brand">
                        {{ number_format($product->price, 0, ',', '.') }} ₫
                    </td>
                    <td class="py-4 px-4 text-right">
                        <span class="{{ $product->stock <= 5 ? 'text-red-600 font-bold' : 'text-gray-500 font-medium' }}">{{ $product->stock }}</span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-md {{ $product->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                            {{ $product->is_active ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right space-x-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-emerald-600 hover:text-emerald-700 font-medium">Sửa</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                              onsubmit="return confirm('Xác nhận xoá sản phẩm này?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 cursor-pointer font-medium">Xoá</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-sm text-gray-500">Chưa có sản phẩm nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection
