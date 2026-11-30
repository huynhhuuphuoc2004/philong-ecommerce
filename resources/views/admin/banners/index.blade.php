@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Quản lý Banner</h1>
    </div>

    <form action="{{ route('admin.banners.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-3 gap-6">
            <!-- Main Banner -->
            <div class="col-span-1 md:col-span-3 p-4 border rounded-xl bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hình Ảnh Chính (Lớn)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
                        <input type="file" name="main_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand hover:file:bg-brand-100">
                        @if($banner->main_image_url)
                            <div class="mt-2 flex items-start gap-4">
                                <img src="{{ $banner->main_image_url }}" alt="Main Banner" class="w-32 h-auto rounded-lg shadow-sm border border-gray-100">
                                <label class="select-none text-sm text-red-600 hover:text-red-700 cursor-pointer font-semibold mt-1 hover:underline">
                                    <input type="checkbox" name="delete_main_image" value="1" class="hidden" onchange="this.parentElement.previousElementSibling.style.opacity = this.checked ? '0.3' : '1'; this.nextElementSibling.innerText = this.checked ? 'Đã chọn xóa (Hủy)' : 'Xóa';">
                                    <span>Xóa</span>
                                </label>
                            </div>
                        @endif
                        @error('main_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Đường dẫn liên kết (Link)</label>
                        <input type="url" name="main_link" value="{{ old('main_link', $banner->main_link) }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('main_link') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Sub Banner 1 -->
            <div class="p-4 border rounded-xl bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hình Nhỏ 1</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
                        <input type="file" name="sub_image_1" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand hover:file:bg-brand-100">
                        @if($banner->sub_image_1_url)
                            <div class="mt-2 flex items-start gap-4">
                                <img src="{{ $banner->sub_image_1_url }}" alt="Sub Banner 1" class="w-32 h-auto rounded-lg shadow-sm border border-gray-100">
                                <label class="select-none text-sm text-red-600 hover:text-red-700 cursor-pointer font-semibold mt-1 hover:underline">
                                    <input type="checkbox" name="delete_sub_image_1" value="1" class="hidden" onchange="this.parentElement.previousElementSibling.style.opacity = this.checked ? '0.3' : '1'; this.nextElementSibling.innerText = this.checked ? 'Đã chọn xóa (Hủy)' : 'Xóa';">
                                    <span>Xóa</span>
                                </label>
                            </div>
                        @endif
                        @error('sub_image_1') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                        <input type="url" name="sub_link_1" value="{{ old('sub_link_1', $banner->sub_link_1) }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('sub_link_1') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Sub Banner 2 -->
            <div class="p-4 border rounded-xl bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hình Nhỏ 2</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
                        <input type="file" name="sub_image_2" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand hover:file:bg-brand-100">
                        @if($banner->sub_image_2_url)
                            <div class="mt-2 flex items-start gap-4">
                                <img src="{{ $banner->sub_image_2_url }}" alt="Sub Banner 2" class="w-32 h-auto rounded-lg shadow-sm border border-gray-100">
                                <label class="select-none text-sm text-red-600 hover:text-red-700 cursor-pointer font-semibold mt-1 hover:underline">
                                    <input type="checkbox" name="delete_sub_image_2" value="1" class="hidden" onchange="this.parentElement.previousElementSibling.style.opacity = this.checked ? '0.3' : '1'; this.nextElementSibling.innerText = this.checked ? 'Đã chọn xóa (Hủy)' : 'Xóa';">
                                    <span>Xóa</span>
                                </label>
                            </div>
                        @endif
                        @error('sub_image_2') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                        <input type="url" name="sub_link_2" value="{{ old('sub_link_2', $banner->sub_link_2) }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('sub_link_2') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Sub Banner 3 -->
            <div class="p-4 border rounded-xl bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hình Nhỏ 3</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
                        <input type="file" name="sub_image_3" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand hover:file:bg-brand-100">
                        @if($banner->sub_image_3_url)
                            <div class="mt-2 flex items-start gap-4">
                                <img src="{{ $banner->sub_image_3_url }}" alt="Sub Banner 3" class="w-32 h-auto rounded-lg shadow-sm border border-gray-100">
                                <label class="select-none text-sm text-red-600 hover:text-red-700 cursor-pointer font-semibold mt-1 hover:underline">
                                    <input type="checkbox" name="delete_sub_image_3" value="1" class="hidden" onchange="this.parentElement.previousElementSibling.style.opacity = this.checked ? '0.3' : '1'; this.nextElementSibling.innerText = this.checked ? 'Đã chọn xóa (Hủy)' : 'Xóa';">
                                    <span>Xóa</span>
                                </label>
                            </div>
                        @endif
                        @error('sub_image_3') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                        <input type="url" name="sub_link_3" value="{{ old('sub_link_3', $banner->sub_link_3) }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('sub_link_3') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Bottom Banner -->
            <div class="col-span-1 md:col-span-3 p-4 border rounded-xl bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hình Ngang Dưới Cùng</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hình ảnh</label>
                        <input type="file" name="bottom_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand hover:file:bg-brand-100">
                        @if($banner->bottom_image_url)
                            <div class="mt-2 flex items-start gap-4">
                                <img src="{{ $banner->bottom_image_url }}" alt="Bottom Banner" class="w-48 h-auto rounded-lg shadow-sm border border-gray-100">
                                <label class="select-none text-sm text-red-600 hover:text-red-700 cursor-pointer font-semibold mt-1 hover:underline">
                                    <input type="checkbox" name="delete_bottom_image" value="1" class="hidden" onchange="this.parentElement.previousElementSibling.style.opacity = this.checked ? '0.3' : '1'; this.nextElementSibling.innerText = this.checked ? 'Đã chọn xóa (Hủy)' : 'Xóa';">
                                    <span>Xóa</span>
                                </label>
                            </div>
                        @endif
                        @error('bottom_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                        <input type="url" name="bottom_link" value="{{ old('bottom_link', $banner->bottom_link) }}" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('bottom_link') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100">
            <button type="submit" class="bg-brand hover:bg-brand-dark text-white px-6 py-2.5 rounded-xl text-sm font-medium transition-colors">
                Lưu Thay Đổi
            </button>
        </div>
    </form>
</div>
@endsection
