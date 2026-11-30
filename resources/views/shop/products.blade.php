@extends('layouts.shop')

@section('title', '- Danh sách sản phẩm')

@section('content')

@php
    $currentCategory = null;
    $brandAttr = null;
    $otherAttrs = collect();
    $activeFilters = collect();

    if(request('category')) {
        $currentCategory = $categories->firstWhere('slug', request('category'));
    }

    if($currentCategory && $currentCategory->attributes) {
        $brandAttr = $currentCategory->attributes->first(function($attr) {
            $name = mb_strtolower($attr->name, 'UTF-8');
            return str_contains($name, 'hãng') || str_contains($name, 'thương hiệu');
        });
        
        $otherAttrs = $currentCategory->attributes->reject(function($attr) use ($brandAttr) {
            return $brandAttr && $attr->id === $brandAttr->id;
        });
    }

    if($currentCategory) {
        $activeFilters->push([
            'label' => 'Danh mục',
            'value' => $currentCategory->name,
            'remove_url' => route('products', request()->except(['category', 'page']))
        ]);
    }

    if(request('attribute_id')) {
        $selectedAttrGroup = $attributes->firstWhere('id', request('attribute_id'));
        if($selectedAttrGroup) {
            $activeFilters->push([
                'label' => 'Nhóm',
                'value' => mb_convert_case($selectedAttrGroup->name, MB_CASE_TITLE, "UTF-8"),
                'remove_url' => route('products', request()->except(['attribute_id', 'page']))
            ]);
        }
    }

    if(request('attrs')) {
        foreach(request('attrs') as $attrId => $valId) {
            $attr = $attributes->firstWhere('id', $attrId);
            if($attr) {
                $val = $attr->values->firstWhere('id', $valId);
                if($val) {
                    $activeFilters->push([
                        'label' => mb_convert_case($attr->name, MB_CASE_TITLE, "UTF-8"),
                        'value' => $val->value,
                        'remove_url' => route('products', request()->except(["attrs.{$attrId}", 'page']))
                    ]);
                }
            }
        }
    }
    
    if (!function_exists('buildFilterUrl')) {
        function buildFilterUrl($attrId, $valId, $isActive) {
            if ($isActive) {
                return route('products', request()->except(["attrs.{$attrId}", 'page']));
            }
            $query = request()->query();
            if(!isset($query['attrs']) || !is_array($query['attrs'])) {
                $query['attrs'] = [];
            }
            $query['attrs'][$attrId] = $valId;
            unset($query['page']);
            return route('products', $query);
        }
    }
@endphp

<div class="bg-gray-50 py-8 border-b">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1600px; width: 95%;">
        <h1 class="text-3xl font-extrabold font-rubik text-foreground">
            @if(isset($selectedAttrGroup) && isset($currentCategory))
                {{ $currentCategory->name }}: <span class="text-primary">{{ mb_convert_case($selectedAttrGroup->name, MB_CASE_TITLE, "UTF-8") }}</span>
            @elseif(isset($currentCategory))
                Sản phẩm thuộc danh mục: <span class="text-primary">{{ $currentCategory->name }}</span>
            @elseif(request('category'))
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

<div class="mx-auto px-4 sm:px-6 lg:px-8 py-12" style="max-width: 1600px; width: 95%;">
    
    <!-- Horizontal Filter Bar -->
    @if($currentCategory)
    <div class="bg-white rounded-2xl border border-gray-200 mb-8 overflow-visible z-30 relative shadow-sm">
        <!-- Top Brands -->
        @if($brandAttr && $brandAttr->values->count() > 0)
        <div class="flex flex-col sm:flex-row sm:gap-4 p-4 border-b border-gray-100 sm:items-start">
            <span class="font-bold text-gray-800 min-w-max text-sm mb-3 sm:mb-0 sm:mt-2">Thương hiệu</span>
            <div class="flex-1 w-full">
                <div class="flex flex-wrap gap-2">
                    @foreach($brandAttr->values as $value)
                        @php 
                            $isActive = request("attrs.{$brandAttr->id}") == $value->id;
                            $url = buildFilterUrl($brandAttr->id, $value->id, $isActive);
                        @endphp
                        <a href="{{ $url }}" 
                           class="px-4 py-1.5 border rounded-lg text-sm font-medium transition-colors {{ $isActive ? 'border-primary text-primary bg-primary/5' : 'border-gray-200 text-gray-600 hover:border-primary hover:text-primary bg-white' }}">
                            {{ $value->value }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Dropdown Filters -->
        @if($otherAttrs->count() > 0)
        <div class="flex items-center gap-3 p-4 border-b border-gray-100 flex-wrap relative z-20">
            @foreach($otherAttrs as $attr)
            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open" type="button" class="flex items-center gap-2 px-3 py-1.5 border border-gray-200 rounded-lg text-sm bg-white hover:border-primary transition-colors text-gray-700 font-medium" :class="{'border-primary shadow-sm': open}">
                    {{ mb_convert_case($attr->name, MB_CASE_TITLE, 'UTF-8') }}
                    <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-transition class="absolute top-full left-0 mt-2 bg-white border border-gray-200 shadow-xl rounded-xl z-50 p-4" style="display: none; min-width: 350px;">
                    <div class="grid grid-cols-2 gap-2 max-h-60 overflow-y-auto custom-scrollbar pr-1">
                        @foreach($attr->values as $val)
                            @php 
                                $isActive = request("attrs.{$attr->id}") == $val->id;
                                $url = buildFilterUrl($attr->id, $val->id, $isActive);
                            @endphp
                            <a href="{{ $url }}" class="flex items-center justify-center text-center p-2 text-sm border rounded-lg transition-colors {{ $isActive ? 'bg-primary text-white border-primary' : 'bg-gray-50 border-transparent hover:border-primary hover:text-primary text-gray-700' }}">
                                {{ $val->value }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Active Filters -->
        @if($activeFilters->count() > 0)
        <div class="flex items-center gap-3 p-4 bg-gray-50/80 rounded-b-2xl overflow-x-auto whitespace-nowrap">
            <span class="text-sm text-gray-500 min-w-max">Đang chọn:</span>
            <div class="flex items-center gap-2">
                @foreach($activeFilters as $filter)
                    <a href="{{ $filter['remove_url'] }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-white border border-red-200 text-red-500 rounded-full text-sm hover:bg-red-50 transition-colors">
                        @if($filter['label'] != 'Danh mục')
                            <span class="text-gray-500">{{ $filter['label'] }}:</span> 
                        @endif
                        {{ $filter['value'] }}
                        <svg class="w-4 h-4 bg-red-500 text-white rounded-full p-0.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endforeach
                @if(request()->except('page'))
                <a href="{{ route('products') }}" class="text-sm text-red-500 hover:underline ml-2">Xoá hết</a>
                @endif
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Product Grid -->
    <div class="w-full">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-4 border-b border-gray-100 gap-4">
            <h2 class="text-2xl font-extrabold font-rubik text-gray-800">Sản phẩm</h2>
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium text-gray-700">Sắp xếp:</label>
                <select onchange="window.location.href=this.value" class="bg-white border border-gray-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao xuống Thấp</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
                {{ $products->links('vendor.pagination.shop') }}
            </div>
        </div>
    </div>
</div>
@endsection
