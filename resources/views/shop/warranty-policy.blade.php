@extends('layouts.shop')

@section('title', '- Chính Sách Bảo Hành')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1200px;">
        
        <!-- Header -->
        <div class="flex items-center justify-center mb-8">
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
            <h1 class="text-xl md:text-2xl font-bold text-red-600 px-6 uppercase tracking-wider text-center">Chính Sách Bảo Hành</h1>
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
        </div>

        <!-- Content Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12 text-gray-700">
            
            <!-- 1. Chính sách đổi trả -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">1. Chính sách đổi trả</h2>
                <p class="mb-4 text-sm md:text-base leading-relaxed">
                    Chúng tôi cam kết hàng được giao cho khách hàng là hàng chính hãng thật 100% và còn hạn sử dụng. Nếu quý khách phát hiện hàng giả hoặc không đúng như hình, chúng tôi sẽ <strong>hoàn tiền trên hóa đơn thanh toán</strong>.
                </p>
                <ul class="list-disc list-outside ml-5 space-y-2 text-sm md:text-base mb-6">
                    <li>Khi muốn đổi/trả hàng quý khách vui lòng liên hệ chúng tôi kèm theo hình chụp sản phẩm.</li>
                    <li>Hàng trả lại phải đảm bảo là còn nguyên, chưa qua sử dụng và không bị những lỗi hư hỏng do các yếu tố chủ quan của người sử dụng.</li>
                </ul>

                <h3 class="font-semibold text-gray-800 mb-3 italic">Điều kiện đổi trả</h3>
                <ul class="list-disc list-outside ml-5 space-y-2 text-sm md:text-base">
                    <li>Do quá trình vận chuyển và đóng gói bị hư hỏng hoặc giao sai sản phẩm: <strong>sẽ đổi mới 100%</strong> cho khách hàng.</li>
                    <li>Thời gian để yêu cầu đổi trả trong vòng <strong>48h</strong> kể từ lúc nhận hàng. Nếu qua 48 giờ thì không chấp nhận sản phẩm bị lỗi.</li>
                    <li>Trước khi hoàn trả quý khách vui lòng liên hệ số chúng tôi kèm theo ảnh chụp sản phẩm để công ty nắm được hiện trạng sản phẩm để có hướng giải quyết tốt nhất. <strong>Miễn phí vận chuyển</strong>.</li>
                </ul>
            </div>

            <!-- 2. Chính sách bảo hành -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-6">2. Chính sách bảo hành</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Đủ điều kiện -->
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase mb-4 text-sm">NHỮNG SẢN PHẨM ĐỦ ĐIỀU KIỆN BẢO HÀNH</h3>
                        <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                            <li>Sản phẩm nếu có tem niêm phong (seal) trên sản phẩm thì tem niêm phong phải còn nguyên vẹn.</li>
                            <li>Đối với sản phẩm bảo hành trên hộp: sản phẩm còn đầy đủ hộp.</li>
                            <li>Sản phẩm không trầy xước, cấn móp, bể, vỡ, biến dạng so với ban đầu.</li>
                        </ul>
                    </div>
                    
                    <!-- Không đủ điều kiện -->
                    <div>
                        <h3 class="font-bold text-gray-800 uppercase mb-4 text-sm">NHỮNG SẢN PHẨM KHÔNG ĐỦ ĐIỀU KIỆN BẢO HÀNH</h3>
                        <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                            <li>Bị tác động vật lý làm trầy xước, cong vênh, rạn nứt, bể vỡ trong quá trình sử dụng.</li>
                            <li>Bị hư hỏng do tự ý tháo mở, sửa chữa, thay đổi cấu trúc sản phẩm bên trong mà chưa có sự xác nhận đồng ý hoặc giám sát bởi kỹ thuật viên.</li>
                            <li>Bị hư hỏng, chập, cháy do sử dụng sai mục đích, tự ý tháo, lắp đặt không tuân theo các hướng dẫn sử dụng đính kèm theo sản phẩm.</li>
                            <li>Bị hư hỏng do côn trùng xâm nhập (chuột, gián, kiến, mối...).</li>
                            <li>Bị hư hỏng do thiên tai, hỏa hoạn, lụt lội, sét đánh, rỉ sét, hao mòn do môi trường gây ra.</li>
                            <li>Hết thời hạn bảo hành.</li>
                            <li>Không có tem niêm phong, hoặc bị tẩy xóa, không còn nguyên dạng ban đầu.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 3. Trường hợp không bảo hành được -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">3. Trường hợp không bảo hành được hoặc thời gian bảo hành quá lâu</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>ĐỔI SANG THIẾT BỊ KHÁC:</strong> Đổi sang thiết bị khác tương đương với sản phẩm bảo hành hoặc sản phẩm có thông số kỹ thuật cao hơn với chi phí thỏa thuận.</li>
                    <li><strong>NHẬP LẠI SẢN PHẨM THEO GIÁ THỎA THUẬN:</strong> Giá nhập lại sản phẩm được tính dựa trên: tình trạng vật lý của sản phẩm, phụ kiện, vỏ hộp... và khấu hao thời gian sử dụng.</li>
                </ul>
            </div>

            <!-- 4. Góp ý khiếu nại -->
            <div>
                <h2 class="text-lg font-bold text-red-600 mb-4">4. Góp ý khiếu nại</h2>
                <ul class="list-disc list-outside ml-5 space-y-2 text-sm md:text-base">
                    <li><strong>Điện thoại:</strong> <span class="font-bold text-red-600">0292 3835 977</span></li>
                    <li><strong>Mail:</strong> <span class="text-blue-600">support@philong.com</span></li>
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection
