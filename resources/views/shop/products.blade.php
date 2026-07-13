@extends('layouts.shop')

@section('title', '- Danh sách sản phẩm')

@section('content')
<div class="bg-gray-50 py-8 border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold font-rubik text-foreground">
            @if(request('category'))
                Sản phẩm thuộc danh mục: <span class="text-primary capitalize">{{ str_replace('-', ' ', request('category')) }}</span>
            @elseif(request('q'))
                Kết quả tìm kiếm cho: "<span class="text-primary">{{ request('q') }}</span>"
            @else
                Tất Cả Sản Phẩm
            @endif
        </h1>
        <div class="flex items-center text-sm text-gray-500 mt-2 gap-2">
            <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
            <span>/</span>
            <span class="text-gray-700 font-medium">Sản phẩm</span>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ mobileFiltersOpen: false }">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Filters -->
        <div class="w-full lg:w-1/4 flex-shrink-0">
            <!-- Mobile filter dialog toggle -->
            <button @click="mobileFiltersOpen = !mobileFiltersOpen" type="button" class="lg:hidden w-full flex items-center justify-center gap-2 bg-white border border-gray-300 rounded-xl px-4 py-3 text-sm font-semibold mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Lọc Sản Phẩm
            </button>

            <form action="{{ route('products') }}" method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-8" :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'">
                
                <!-- Category Filter -->
                <div>
                    <h3 class="font-rubik font-semibold text-lg mb-4">Danh Mục</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('products') }}" class="text-sm {{ !request('category') ? 'text-primary font-bold' : 'text-gray-600 hover:text-primary' }}">
                                Tất cả danh mục
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('products', array_merge(request()->query(), ['category' => $cat->slug])) }}" 
                               class="text-sm flex items-center justify-between {{ request('category') == $cat->slug ? 'text-primary font-bold' : 'text-gray-600 hover:text-primary' }}">
                                {{ $cat->name }}
                                <span class="bg-gray-100 text-gray-500 text-xs py-0.5 px-2 rounded-full">{{ $cat->products_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Price Filter -->
                <div class="pt-6 border-t border-gray-100">
                    <h3 class="font-rubik font-semibold text-lg mb-4">Khoảng Giá</h3>
                    <div class="flex items-center gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Từ" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-primary focus:outline-none">
                        <span class="text-gray-400">-</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Đến" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-primary focus:outline-none">
                    </div>
                </div>

                <!-- Dynamic Attributes Filter -->
                @if($attributes->count() > 0)
                    @foreach($attributes as $attr)
                    <div class="pt-6 border-t border-gray-100">
                        <h3 class="font-rubik font-semibold text-lg mb-4">{{ $attr->name }}</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                            @foreach($attr->values as $val)
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="attrs[{{ $attr->id }}]" value="{{ $val->id }}" 
                                       {{ (request("attrs.{$attr->id}") == $val->id) ? 'checked' : '' }}
                                       onchange="this.form.submit()"
                                       class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                                <span class="text-sm text-gray-600 group-hover:text-primary transition-colors">{{ $val->value }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @endif

                <div class="pt-6 border-t border-gray-100">
                    <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-xl transition-colors">
                        Áp Dụng Lọc
                    </button>
                    @if(request()->except('page'))
                        <a href="{{ route('products') }}" class="block text-center w-full mt-3 text-sm text-gray-500 hover:text-red-500 hover:underline">
                            Xoá bộ lọc
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 border-b border-gray-100 gap-4">
                <p class="text-gray-500 text-sm">
                    Hiển thị <span class="font-bold text-foreground">{{ $products->firstItem() ?? 0 }}</span> - <span class="font-bold text-foreground">{{ $products->lastItem() ?? 0 }}</span> trong số <span class="font-bold text-foreground">{{ $products->total() }}</span> sản phẩm
                </p>
                
                <div class="flex items-center gap-3">
                    <label class="text-sm font-medium text-gray-700">Sắp xếp:</label>
                    <select onchange="window.location.href=this.value" class="bg-white border border-gray-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao xuống Thấp</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    @include('shop.components.product-card', ['product' => $product])
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-2xl border border-gray-100 border-dashed">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Không tìm thấy sản phẩm!</h3>
                        <p class="text-gray-500 mb-6">Thử thay đổi hoặc xoá các bộ lọc để xem thêm kết quả.</p>
                        <a href="{{ route('products') }}" class="text-primary font-semibold hover:underline">Xoá bộ lọc</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
