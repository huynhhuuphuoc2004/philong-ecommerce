@extends('layouts.shop')

@section('title', '- Chính Sách Vận Chuyển')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1200px;">
        
        <!-- Header -->
        <div class="flex items-center justify-center mb-8">
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
            <h1 class="text-xl md:text-2xl font-bold text-red-600 px-6 uppercase tracking-wider text-center">Chính Sách Vận Chuyển</h1>
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
        </div>

        <!-- Content Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12 text-gray-700">
            
            <!-- 1. Giao hàng -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">1. Giao hàng miễn phí và Dịch vụ giao hàng tiết kiệm</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>Giao hàng miễn phí:</strong> Áp dụng cho nội ô quận Ninh Kiều, Cần Thơ, bao gồm lắp đặt tại chỗ.</li>
                    <li><strong>Dịch vụ giao hàng tiết kiệm:</strong>
                        <ul class="list-circle list-outside ml-5 mt-2 space-y-2 text-gray-600">
                            <li>Khu vực áp dụng: Toàn lãnh thổ Việt Nam.</li>
                            <li>Quý khách điền thông tin giao hàng (tỉnh/thành, phường/xã) để bộ phận tiếp nhận báo thời gian và phí dự kiến.</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- 2. Thời gian -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">2. Thời gian giao - nhận hàng</h2>
                <p class="mb-3 text-sm md:text-base italic text-gray-600">Thời gian vận chuyển phụ thuộc vào kho xử lý, địa chỉ nhận hàng và tình trạng sản phẩm.</p>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>Dự kiến:</strong> Nội thành có thể trong 24 giờ sau khi xử lý đơn hàng; tỉnh xa từ 3-5 ngày.</li>
                    <li>Thời gian được tính từ lúc hoàn tất thủ tục đặt hàng đến khi nhận hàng.</li>
                    <li><strong>Lưu ý:</strong> Thời gian chỉ mang tính dự kiến, có thể thay đổi do thời tiết, hàng hóa hoặc các yếu tố khác. Quý khách có thể gọi hotline hoặc nhắn tin để theo dõi đơn hàng.</li>
                    <li><strong>Trường hợp chậm trễ:</strong> Nếu giao hàng chậm quá 10 ngày mà không do lỗi khách hàng, quý khách có quyền hủy đơn mà không chịu bất kỳ chi phí nào.</li>
                </ul>
            </div>

            <!-- 3. Hình thức -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">3. Hình thức giao hàng</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>Giao hàng tiết kiệm:</strong> Bằng xe khách, chành xe, giao hàng chậm.</li>
                    <li><strong>Giao hàng nhanh, COD, có bảo hiểm:</strong> Khách hàng chi trả phí vận chuyển.</li>
                    <li><strong>Sử dụng dịch vụ vận chuyển chuyên nghiệp</strong> (đối với tỉnh xa, nội/ngoại thành).</li>
                    <li><strong>Đóng gói:</strong> Tất cả đơn hàng được đóng gói sẵn sàng, niêm phong bởi Philong Ecommerce trước khi vận chuyển. Trên bao bì có thông tin người nhận (tên, số điện thoại, địa chỉ).</li>
                    <li><strong>Chứng từ hàng hóa:</strong>
                        <ul class="list-circle list-outside ml-5 mt-2 space-y-2 text-gray-600">
                            <li>Philong Ecommerce cung cấp đầy đủ chứng từ liên quan (phiếu bán hàng hợp lệ gửi kèm trong bưu kiện; hóa đơn điện tử gửi qua email sau khi khách xác nhận nhận hàng).</li>
                            <li>Đơn vị vận chuyển: Chịu trách nhiệm cung cấp phiếu giao hàng (thông tin người nhận, tên hàng hóa) và vận chuyển theo nguyên tắc "Nguyên đai, nguyên kiện". Họ có quyền cung cấp hóa đơn cho cơ quan nhà nước nếu yêu cầu.</li>
                            <li>Hóa đơn/phiếu bán hàng là căn cứ xử lý khiếu nại (xác định giá trị hàng hóa, đảm bảo lưu thông hợp lệ).</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- 4. Trách nhiệm -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-red-600 mb-4">4. Trách nhiệm của Philong Ecommerce với hàng hóa vận chuyển</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li><strong>Nếu dịch vụ do Philong Ecommerce đề xuất:</strong> Chúng tôi chịu trách nhiệm về mất mát hoặc hư hại trong quá trình vận chuyển đến tay khách hàng.</li>
                    <li><strong>Nếu dịch vụ do khách chỉ định:</strong> Khách hàng chịu trách nhiệm về rủi ro mất mát, hư hỏng.</li>
                    <li><strong>Phân định trách nhiệm với đơn vị logistics:</strong>
                        <ul class="list-circle list-outside ml-5 mt-2 space-y-2 text-gray-600">
                            <li>Philong Ecommerce: Cung cấp chứng từ chính xác, đóng gói niêm phong an toàn.</li>
                            <li>Đơn vị vận chuyển: Chỉ chịu trách nhiệm vận chuyển nguyên đai nguyên kiện, cung cấp chứng từ giao nhận.</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- 5. Kiểm hàng -->
            <div class="mb-6">
                <h2 class="text-lg font-bold text-red-600 mb-4">5. Chính sách kiểm hàng khi nhận</h2>
                <ul class="list-disc list-outside ml-5 space-y-3 text-sm md:text-base">
                    <li>Quý khách có quyền <strong>yêu cầu nhân viên giao hàng mở kiểm tra hàng hóa</strong> trước khi nhận và thanh toán.</li>
                    <li><strong>Trường hợp sai sót:</strong>
                        <ul class="list-circle list-outside ml-5 mt-2 space-y-2 text-gray-600">
                            <li>Không đúng sản phẩm/loại: Quyền trả hàng mà không thanh toán; nếu đã thanh toán trước, chúng tôi hoàn tiền hoặc giao lại đơn mới.</li>
                            <li>Hư hỏng do vận chuyển/nhà sản xuất: Đổi miễn phí, chúng tôi chịu toàn bộ chi phí.</li>
                        </ul>
                    </li>
                    <li>Sau khi quý khách xác nhận tình trạng hàng hóa (quay video, chụp ảnh, ký nhận), Philong Ecommerce không chịu trách nhiệm về hư hại, trầy xước, bể vỡ, móp méo hoặc sai hàng.</li>
                    <li><strong>Liên hệ khiếu nại:</strong> Gửi email <span class="text-blue-600">support@philong.com</span> hoặc gọi hotline <span class="font-bold text-red-600">0292 3835 977</span>. Chúng tôi cam kết giải quyết mọi yêu cầu nhanh chóng.</li>
                </ul>
            </div>
            
            <p class="text-sm md:text-base text-gray-500 italic text-center mt-8">
                Quý khách vui lòng kiểm tra kỹ hàng hóa ngay khi nhận để đảm bảo quyền lợi. Mọi thắc mắc về vận chuyển, vui lòng liên hệ hotline hoặc email để được hỗ trợ tận tình.
            </p>

        </div>
    </div>
</div>
@endsection
