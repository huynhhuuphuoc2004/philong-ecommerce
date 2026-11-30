@extends('layouts.admin')

@section('header', 'Sửa sản phẩm: ' . $product->name)

@section('content')
<div class="max-w-4xl bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Tên sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Danh mục <span class="text-red-500">*</span></label>
                <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>


            <div x-data="{ 
                displayPrice: '{{ old('price', $product->price) ? number_format(old('price', $product->price), 0, ',', '.') : '' }}', 
                realPrice: '{{ old('price', $product->price) ? round(old('price', $product->price)) : '' }}',
                formatPrice(e) {
                    let val = e.target.value.replace(/[^0-9]/g, '');
                    this.realPrice = val;
                    if(val === '') {
                        this.displayPrice = '';
                    } else {
                        this.displayPrice = new Intl.NumberFormat('vi-VN').format(val);
                    }
                }
            }">
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Giá gốc (₫) <span class="text-red-500">*</span></label>
                <input type="text" x-model="displayPrice" @input="formatPrice" required
                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                <input type="hidden" name="price" x-model="realPrice">
                @error('price') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ 
                displayPrice: '{{ old('sale_price', $product->sale_price) ? number_format(old('sale_price', $product->sale_price), 0, ',', '.') : '' }}', 
                realPrice: '{{ old('sale_price', $product->sale_price) ? round(old('sale_price', $product->sale_price)) : '' }}',
                formatPrice(e) {
                    let val = e.target.value.replace(/[^0-9]/g, '');
                    this.realPrice = val;
                    if(val === '') {
                        this.displayPrice = '';
                    } else {
                        this.displayPrice = new Intl.NumberFormat('vi-VN').format(val);
                    }
                }
            }">
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Giá khuyến mãi (₫)</label>
                <input type="text" x-model="displayPrice" @input="formatPrice"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
                <input type="hidden" name="sale_price" x-model="realPrice">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Tồn kho <span class="text-red-500">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm" />
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 accent-emerald-600 rounded" />
                    <span class="text-sm font-bold text-gray-700">Hiển thị</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="featured" value="0">
                    <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}
                           class="w-4 h-4 accent-emerald-600 rounded" />
                    <span class="text-sm font-bold text-gray-700">Sản phẩm nổi bật</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Mô tả ngắn</label>
            <textarea name="description" id="description" rows="2" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Nội dung chi tiết</label>
            <textarea name="content" id="content" rows="6" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors text-sm">{{ old('content', $product->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Ảnh đại diện</label>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded-xl mb-3 shadow-sm border border-gray-100" />
            @endif
            <input type="file" name="image" id="imageInput" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-colors" />
            <div id="imagePreviewContainer" class="mt-3 hidden">
                <img src="" class="h-20 w-20 object-cover rounded-xl border border-gray-200 shadow-sm" />
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1.5">Ảnh chi tiết sản phẩm</label>
            @if($product->images && $product->images->count() > 0)
                <div class="flex flex-wrap gap-3 mb-3">
                    @foreach($product->images as $img)
                        <div class="relative group">
                            <img src="{{ asset('storage/'.$img->image_path) }}" class="h-20 w-20 object-cover rounded-xl shadow-sm border border-gray-100" />
                        </div>
                    @endforeach
                </div>
            @endif
            <input type="file" name="detail_images[]" id="detailImagesInput" multiple accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-colors" />
            <p class="text-xs text-gray-500 mt-1.5">Có thể chọn nhiều ảnh cùng lúc.</p>
            <div id="detailImagesPreviewContainer" class="mt-3 flex flex-wrap gap-3 empty:hidden"></div>
        </div>

        {{-- Thuộc tính động --}}
        <div>
            <h3 class="text-sm font-bold text-gray-900 mb-3 border-b border-gray-100 pb-2">Thông số kỹ thuật (Dynamic Attributes)</h3>
            <div id="attributes-container" class="min-h-[60px] text-gray-500 text-sm">
                Vui lòng chọn danh mục để tải thuộc tính tương ứng.
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-sm transition-colors cursor-pointer text-sm">
                Cập nhật
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors text-gray-700">
                Huỷ
            </a>
        </div>
    </form>
</div>

<!-- CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline {
        min-height: 200px;
        border-radius: 0 0 0.75rem 0.75rem !important;
    }
    .ck-toolbar {
        border-radius: 0.75rem 0.75rem 0 0 !important;
        background-color: #f9fafb !important;
    }
</style>
<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
    
    ClassicEditor
        .create(document.querySelector('#content'))
        .catch(error => {
            console.error(error);
        });

    // Dynamic Attributes Fetching
    const categorySelect = document.querySelector('select[name="category_id"]');
    const attributesContainer = document.querySelector('#attributes-container');
    const selectedValues = {!! json_encode($selectedValues ?? []) !!};

    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;
        if (!categoryId) {
            attributesContainer.innerHTML = 'Vui lòng chọn danh mục để tải thuộc tính tương ứng.';
            return;
        }
        
        attributesContainer.innerHTML = 'Đang tải thuộc tính...';
        
        fetch(`/admin/api/categories/${categoryId}/attributes`)
            .then(res => res.json())
            .then(attributes => {
                if (attributes.length === 0) {
                    attributesContainer.innerHTML = '<p class="text-sm text-gray-500">Danh mục này chưa được gán thuộc tính động nào.</p>';
                    return;
                }
                
                let html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">';
                attributes.forEach(attr => {
                    html += `<div>
                        <label class="block text-xs font-bold mb-1.5 text-gray-700">${attr.name}</label>`;
                        
                    const categoryName = categorySelect.options[categorySelect.selectedIndex].text.toUpperCase();
                    const attrName = attr.name.toUpperCase();
                    
                    if (attrName.includes('PHÂN LOẠI') || attrName.includes('KẾT NỐI')) {
                        html += `<div class="flex flex-col gap-1.5 border border-gray-200 rounded-xl px-3 py-2 bg-white max-h-32 overflow-y-auto custom-scrollbar">`;
                        attr.values.forEach(val => {
                            let isChecked = selectedValues[attr.id] && selectedValues[attr.id].includes(val.id);
                            let checked = isChecked ? 'checked' : '';
                            html += `<label class="flex items-center gap-2 cursor-pointer text-sm">
                                <input type="checkbox" name="attribute_values[${attr.id}][]" value="${val.id}" ${checked} class="w-4 h-4 accent-emerald-600 rounded">
                                ${val.value}
                            </label>`;
                        });
                        html += `</div></div>`;
                    } else {
                        html += `<select name="attribute_values[${attr.id}]" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-colors">
                            <option value="">-- Không áp dụng --</option>`;
                        attr.values.forEach(val => {
                            let isSelected = false;
                            if (Array.isArray(selectedValues[attr.id])) {
                                isSelected = selectedValues[attr.id].includes(val.id);
                            } else {
                                isSelected = selectedValues[attr.id] == val.id;
                            }
                            let selected = isSelected ? 'selected' : '';
                            html += `<option value="${val.id}" ${selected}>${val.value}</option>`;
                        });
                        html += `</select></div>`;
                    }
                });
                html += '</div>';
                attributesContainer.innerHTML = html;
            })
            .catch(err => {
                attributesContainer.innerHTML = '<p class="text-sm text-red-500">Lỗi khi tải thuộc tính.</p>';
                console.error(err);
            });
    });

    // Trigger on load
    if (categorySelect.value) {
        categorySelect.dispatchEvent(new Event('change'));
    }

    // Image Preview Functionality
    const imageInput = document.getElementById('imageInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    
    if(imageInput && imagePreviewContainer) {
        imageInput.addEventListener('change', function() {
            const img = imagePreviewContainer.querySelector('img');
            if (this.files && this.files[0]) {
                img.src = URL.createObjectURL(this.files[0]);
                imagePreviewContainer.classList.remove('hidden');
            } else {
                imagePreviewContainer.classList.add('hidden');
            }
        });
    }

    const detailImagesInput = document.getElementById('detailImagesInput');
    const detailImagesPreviewContainer = document.getElementById('detailImagesPreviewContainer');
    
    if(detailImagesInput && detailImagesPreviewContainer) {
        detailImagesInput.addEventListener('change', function() {
            detailImagesPreviewContainer.innerHTML = '';
            if (this.files && this.files.length > 0) {
                Array.from(this.files).forEach(file => {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = 'h-20 w-20 object-cover rounded-xl border border-gray-200 shadow-sm';
                    detailImagesPreviewContainer.appendChild(img);
                });
            }
        });
    }
</script>
@endsection
