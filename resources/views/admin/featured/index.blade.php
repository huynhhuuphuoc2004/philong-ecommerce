@extends('layouts.admin')

@section('header', 'Quản Lý Sản Phẩm Nổi Bật')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.featured.index') }}" class="w-full md:w-96 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand transition-all text-sm">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="text-[11px] text-gray-500 uppercase bg-gray-50/50 whitespace-nowrap tracking-wider font-bold">
                <tr>
                    <th class="px-6 py-3.5">Sản phẩm</th>
                    <th class="px-6 py-3.5">Giá bán</th>
                    <th class="px-6 py-3.5">Đã bán</th>
                    <th class="px-6 py-3.5">Trạng thái</th>
                    <th class="px-6 py-3.5 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-900 line-clamp-1" title="{{ $product->name }}">{{ $product->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($product->sale_price && $product->sale_price > 0)
                            <div class="font-bold text-red-600">{{ number_format($product->sale_price, 0, ',', '.') }}đ</div>
                            <div class="text-xs text-gray-400 line-through">{{ number_format($product->price, 0, ',', '.') }}đ</div>
                        @else
                            <span class="font-medium text-gray-900">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-900">{{ number_format($product->total_sold ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($product->featured)
                            <span class="px-2.5 py-1 text-[11px] font-bold text-emerald-600 bg-emerald-50 rounded-md inline-block">
                                Nổi bật
                            </span>
                        @else
                            <span class="px-2.5 py-1 text-[11px] font-bold text-gray-600 bg-gray-50 rounded-md inline-block">
                                Thường
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.featured.toggle', $product) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            @if($product->featured)
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-700 hover:underline text-sm transition-colors" title="Xóa khỏi danh sách nổi bật">
                                    Xóa
                                </button>
                            @else
                                <button type="submit" class="font-semibold text-brand hover:text-brand/80 hover:underline text-sm transition-colors" title="Thêm vào danh sách nổi bật">
                                    Thêm
                                </button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">Không có sản phẩm nào</h3>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
    <div class="p-6 border-t border-gray-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
