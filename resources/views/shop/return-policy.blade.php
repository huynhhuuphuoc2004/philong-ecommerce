@extends('layouts.shop')

@section('title', '- Chính Sách Đổi Trả')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1200px;">
        
        <!-- Header -->
        <div class="flex items-center justify-center mb-8">
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
            <h1 class="text-xl md:text-2xl font-bold text-red-600 px-6 uppercase tracking-wider text-center">Chính Sách Đổi Trả</h1>
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
        </div>

        <!-- Content Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12 text-gray-700">
            
            <p class="mb-8 text-sm md:text-base leading-relaxed">
                Nhằm đảm bảo quyền lợi và sự hài lòng tuyệt đối của quý khách hàng khi mua sắm tại Philong Ecommerce, chúng tôi xin gửi đến quý khách quy định về chính sách đổi trả sản phẩm chi tiết như sau:
            </p>

            <!-- 1. Điều kiện đổi trả -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">1. Điều kiện áp dụng đổi trả</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li>Sản phẩm gặp sự cố, lỗi kỹ thuật do nhà sản xuất (lỗi phần cứng, phần mềm).</li>
                    <li>Sản phẩm bị hư hỏng, trầy xước, bể vỡ do quá trình vận chuyển.</li>
                    <li>Sản phẩm giao không đúng mẫu mã, màu sắc, thông số kỹ thuật như đơn đặt hàng của quý khách.</li>
                    <li><strong>Lưu ý quan trọng:</strong> Sản phẩm yêu cầu đổi trả phải còn nguyên tem bảo hành, nguyên hộp (đối với hàng mới), còn đầy đủ phụ kiện và quà tặng kèm theo (nếu có).</li>
                </ul>
            </div>

            <!-- 2. Thời gian đổi trả -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">2. Thời gian hỗ trợ đổi trả</h2>
                <ul class="list-disc list-outside ml-5 space-y-2 text-sm md:text-base">
                    <li>Hỗ trợ <strong>đổi mới 100%</strong> miễn phí trong vòng <strong>7 ngày</strong> kể từ ngày quý khách nhận được hàng đối với các lỗi do nhà sản xuất hoặc lỗi vận chuyển.</li>
                    <li>Sau 7 ngày, sản phẩm sẽ được áp dụng theo <a href="{{ route('warranty-policy') }}" class="text-blue-600 font-bold hover:underline">Chính Sách Bảo Hành</a> của chúng tôi.</li>
                </ul>
            </div>

            <!-- 3. Các trường hợp từ chối đổi trả -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">3. Các trường hợp từ chối đổi trả</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li>Sản phẩm bị hư hỏng do lỗi chủ quan của người sử dụng (rơi vỡ, cấn móp, vào nước, chập cháy do sai nguồn điện...).</li>
                    <li>Sản phẩm không còn giữ nguyên vẹn tem bảo hành, tem niêm phong đã bị rách hoặc có dấu hiệu tẩy xóa, sửa chữa.</li>
                    <li>Sản phẩm đã bị can thiệp phần cứng bởi các cá nhân hoặc đơn vị không thuộc hệ thống kỹ thuật của Philong.</li>
                    <li>Yêu cầu đổi trả vượt quá thời hạn quy định (quá 7 ngày kể từ lúc nhận hàng).</li>
                </ul>
            </div>

            <!-- 4. Quy trình đổi trả -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">4. Quy trình thực hiện đổi trả</h2>
                <ul class="list-decimal list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>Bước 1:</strong> Khách hàng liên hệ với bộ phận CSKH qua Hotline hoặc Email, cung cấp mã đơn hàng cùng hình ảnh/video quay lại tình trạng thực tế của sản phẩm.</li>
                    <li><strong>Bước 2:</strong> CSKH tiếp nhận thông tin, hướng dẫn khách hàng đóng gói và gửi sản phẩm về địa chỉ bảo hành của công ty.</li>
                    <li><strong>Bước 3:</strong> Ngay sau khi nhận được sản phẩm hoàn trả, kỹ thuật viên sẽ tiến hành kiểm tra xác định lỗi.</li>
                    <li><strong>Bước 4:</strong> Thông báo kết quả và tiến hành đổi sản phẩm mới hoặc hoàn tiền lại cho khách hàng (thời gian xử lý thường từ 1-3 ngày làm việc).</li>
                </ul>
            </div>

            <!-- Contact / Footer note -->
            <div class="mt-12 pt-6 border-t border-gray-100 text-center bg-blue-50/50 p-6 rounded-xl border-blue-100">
                <p class="text-gray-700 font-medium mb-2">Để yêu cầu hỗ trợ đổi trả, quý khách vui lòng liên hệ:</p>
                <ul class="flex flex-col md:flex-row justify-center gap-2 md:gap-8 text-sm md:text-base">
                    <li><strong>Hotline:</strong> <span class="font-bold text-red-600">0292 3835 977</span></li>
                    <li><strong>Email:</strong> <span class="text-blue-600">support@philong.com</span></li>
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection
