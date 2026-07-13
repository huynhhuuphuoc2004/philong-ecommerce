@extends('layouts.shop')

@section('title', '- Build PC')

@section('content')
<div class="bg-gray-50 py-8 border-b">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold font-rubik text-foreground">
            Xây Dựng Cấu Hình PC
        </h1>
        <p class="text-gray-500 mt-2">Chọn linh kiện để tự build bộ PC trong mơ của bạn</p>
    </div>
</div>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="buildPc()">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Left Column: Component List -->
        <div class="w-full lg:w-2/3 space-y-4">
            <template x-for="category in categories" :key="category.slug">
                <div class="bg-white rounded-2xl p-6 border transition-all duration-300 shadow-sm"
                     :class="selectedComponents[category.slug] ? 'border-emerald-200 bg-emerald-50/30' : 'border-gray-100'">
                    
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center flex-shrink-0">
                                <!-- Placeholder icon -->
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900" x-text="category.name"></h3>
                                <template x-if="!selectedComponents[category.slug]">
                                    <p class="text-sm text-gray-500">Chưa chọn linh kiện</p>
                                </template>
                                <template x-if="selectedComponents[category.slug]">
                                    <div>
                                        <p class="text-sm font-medium text-emerald-700" x-text="selectedComponents[category.slug].name"></p>
                                        <p class="text-xs text-gray-500 mt-0.5" x-text="'SKU: ' + (selectedComponents[category.slug].sku || 'N/A')"></p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <template x-if="selectedComponents[category.slug]">
                                <div class="text-right hidden sm:block">
                                    <p class="font-bold text-gray-900" x-text="selectedComponents[category.slug].price_formatted"></p>
                                </div>
                            </template>
                            
                            <template x-if="!selectedComponents[category.slug]">
                                <button @click="openSelectionModal(category)" class="px-6 py-2.5 bg-gray-100 hover:bg-primary hover:text-white text-gray-700 font-semibold rounded-xl transition-colors whitespace-nowrap">
                                    Chọn
                                </button>
                            </template>
                            
                            <template x-if="selectedComponents[category.slug]">
                                <div class="flex gap-2">
                                    <button @click="openSelectionModal(category)" class="p-2.5 bg-gray-100 hover:bg-primary hover:text-white text-gray-700 rounded-xl transition-colors" title="Đổi linh kiện">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    </button>
                                    <button @click="removeComponent(category.slug)" class="p-2.5 bg-red-50 hover:bg-red-500 text-red-500 hover:text-white rounded-xl transition-colors" title="Xoá">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Right Column: Summary -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-28">
                <h2 class="text-xl font-rubik font-bold mb-6">Chi Phí Ước Tính</h2>
                
                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto custom-scrollbar pr-2">
                    <template x-for="(comp, slug) in selectedComponents" :key="slug">
                        <div class="flex justify-between items-start text-sm border-b border-gray-50 pb-2">
                            <span class="text-gray-600 pr-4 line-clamp-2 leading-tight" x-text="comp.name"></span>
                            <span class="font-medium text-gray-900 whitespace-nowrap" x-text="comp.price_formatted"></span>
                        </div>
                    </template>
                    <template x-if="Object.keys(selectedComponents).length === 0">
                        <p class="text-gray-500 text-sm italic text-center">Chưa có linh kiện nào được chọn.</p>
                    </template>
                </div>
                
                <div class="pt-4 border-t border-gray-200 mb-8 flex justify-between items-end">
                    <span class="font-bold text-gray-900">Tổng cộng</span>
                    <span class="text-2xl font-extrabold text-accent" x-text="formatPrice(totalPrice)"></span>
                </div>
                
                <div class="space-y-3">
                    <button @click="addToCart" :disabled="Object.keys(selectedComponents).length === 0" class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-secondary disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-lg font-bold rounded-xl transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1">
                        Thêm Vào Giỏ Hàng
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </button>
                    <button @click="clearAll" class="w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold rounded-xl transition-colors text-sm">
                        Làm Mới Cấu Hình
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal Chọn Linh Kiện -->
    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" @click="closeModal"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal Panel -->
            <div x-show="isModalOpen" x-transition.translate.y class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl flex flex-col max-h-[90vh]">
                
                <!-- Modal Header -->
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900" id="modal-title" x-text="'Chọn ' + (activeCategory ? activeCategory.name : '')"></h3>
                    </div>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Modal Body (Products List) -->
                <div class="px-6 py-4 overflow-y-auto bg-gray-50 flex-1 custom-scrollbar">
                    
                    <!-- Loading state -->
                    <div x-show="isLoading" class="flex flex-col items-center justify-center py-20">
                        <svg class="animate-spin -ml-1 mr-3 h-10 w-10 text-primary mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-gray-500 font-medium">Đang tải danh sách linh kiện...</p>
                    </div>

                    <!-- Products Grid -->
                    <div x-show="!isLoading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <template x-for="product in productsList" :key="product.id">
                            <div class="bg-white rounded-xl border border-gray-200 p-4 hover:border-primary hover:shadow-md transition-all flex flex-col cursor-pointer"
                                 @click="selectComponent(product)">
                                <div class="w-full aspect-square bg-gray-50 rounded-lg mb-3 p-2 relative overflow-hidden">
                                    <img :src="product.image" class="w-full h-full object-contain mix-blend-multiply">
                                </div>
                                <h4 class="font-semibold text-sm text-gray-900 leading-snug mb-2 line-clamp-2 flex-1" x-text="product.name"></h4>
                                <div class="flex items-center justify-between mt-auto pt-2 border-t border-gray-50">
                                    <span class="font-bold text-accent" x-text="product.price_formatted"></span>
                                    <button class="text-xs bg-primary/10 text-primary font-bold px-3 py-1.5 rounded-lg">Chọn</button>
                                </div>
                            </div>
                        </template>

                        <!-- Empty state -->
                        <template x-if="productsList.length === 0 && !isLoading">
                            <div class="col-span-full py-12 text-center">
                                <p class="text-gray-500">Không tìm thấy linh kiện nào trong danh mục này.</p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Form Add To Cart Hidden -->
                <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST" style="display: none;">
                    @csrf
                    <input type="hidden" name="product_id" id="form-product-id">
                    <input type="hidden" name="quantity" value="1">
                </form>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('buildPc', () => ({
        categories: @json($buildCategories),
        selectedComponents: {},
        
        // Modal state
        isModalOpen: false,
        activeCategory: null,
        productsList: [],
        isLoading: false,

        get totalPrice() {
            let total = 0;
            for (let slug in this.selectedComponents) {
                total += this.selectedComponents[slug].price;
            }
            return total;
        },

        formatPrice(price) {
            return new Intl.NumberFormat('vi-VN').format(price) + ' ₫';
        },

        openSelectionModal(category) {
            this.activeCategory = category;
            this.isModalOpen = true;
            this.fetchProducts(category.slug);
        },

        closeModal() {
            this.isModalOpen = false;
            // timeout để chờ animation đóng xong mới clear data
            setTimeout(() => {
                this.activeCategory = null;
                this.productsList = [];
            }, 300);
        },

        async fetchProducts(slug) {
            this.isLoading = true;
            this.productsList = [];
            
            try {
                // Fetch danh sách sản phẩm thông qua API đã tạo
                const response = await fetch(`/api/build-pc/products?category_slug=${slug}`);
                if (response.ok) {
                    this.productsList = await response.json();
                }
            } catch (error) {
                console.error("Lỗi khi tải linh kiện", error);
                alert("Không thể tải danh sách linh kiện. Vui lòng thử lại!");
            } finally {
                this.isLoading = false;
            }
        },

        selectComponent(product) {
            this.selectedComponents[this.activeCategory.slug] = product;
            this.closeModal();
        },

        removeComponent(slug) {
            delete this.selectedComponents[slug];
        },

        clearAll() {
            if (confirm("Bạn có chắc chắn muốn làm mới toàn bộ cấu hình?")) {
                this.selectedComponents = {};
            }
        },

        // Thêm tất cả vào giỏ hàng
        async addToCart() {
            if (Object.keys(this.selectedComponents).length === 0) return;
            
            // Xử lý thêm vào giỏ hàng lần lượt (hoặc có thể tuỳ biến logic CartController để nhận 1 mảng)
            // Ở đây đơn giản nhất là gửi tuần tự từng form submit qua fetch (hoặc chuyển hướng trang với data tổng)
            
            let addedCount = 0;
            let form = document.getElementById('add-to-cart-form');
            let token = form.querySelector('input[name="_token"]').value;

            // Simple async loop to add all
            for (let slug in this.selectedComponents) {
                let productId = this.selectedComponents[slug].id;
                try {
                    await fetch('{{ route('cart.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: 1
                        })
                    });
                    addedCount++;
                } catch (e) {
                    console.error('Lỗi khi thêm ' + slug);
                }
            }

            if(addedCount > 0) {
                alert(`Đã thêm ${addedCount} linh kiện vào giỏ hàng!`);
                window.location.href = '{{ route('cart.index') }}';
            }
        }
    }));
});
</script>
@endsection
