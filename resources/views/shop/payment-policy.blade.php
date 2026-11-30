@extends('layouts.shop')

@section('title', '- Chính Sách Thanh Toán')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8" style="max-width: 1200px;">

        <!-- Header -->
        <div class="flex items-center justify-center mb-8">
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
            <h1 class="text-xl md:text-2xl font-bold text-red-600 px-6 uppercase tracking-wider text-center">Chính Sách Thanh Toán</h1>
            <div class="h-px bg-red-200 flex-1 max-w-[200px]"></div>
        </div>

        <!-- Content Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12">

            <h2 class="text-lg font-bold text-red-600 mb-4">Các Phương Thức Thanh Toán</h2>
            <p class="text-gray-700 mb-8 text-sm md:text-base leading-relaxed">
                Dưới đây là các hình thức thanh toán tiện lợi mà chúng tôi hỗ trợ. Quý khách vui lòng chọn phương thức phù hợp khi đặt hàng tại hệ thống của Philong.
            </p>

            <!-- Method 1: COD -->
            <div class="mb-10">
                <h3 class="text-blue-600 font-bold mb-3">1. Thanh Toán Khi Nhận Hàng (COD)</h3>
                <ul class="list-disc list-outside ml-5 text-gray-700 space-y-2 text-sm md:text-base">
                    <li>Quý khách thanh toán <strong>trực tiếp bằng tiền mặt</strong> cho nhân viên giao hàng ngay sau khi nhận và kiểm tra sản phẩm.</li>
                    <li><strong>Lưu ý:</strong> Vui lòng chuẩn bị sẵn tiền mặt với số tiền chính xác để quá trình giao nhận diễn ra nhanh chóng và thuận tiện.</li>
                </ul>
            </div>

            <!-- Method 2: In Store -->
            <div class="mb-10">
                <h3 class="text-blue-600 font-bold mb-3">2. Thanh Toán Trực Tiếp Tại Cửa Hàng</h3>
                <ul class="list-disc list-outside ml-5 text-gray-700 space-y-2 text-sm md:text-base">
                    <li>Áp dụng khi quý khách mua hàng trực tiếp tại <strong>cửa hàng hoặc văn phòng</strong> của Philong tại địa chỉ: 151 Lý Tự Trọng, Thới Bình, Cần Thơ.</li>
                    <li>Hỗ trợ thanh toán bằng <strong>tiền mặt hoặc quẹt thẻ</strong> (tùy thuộc vào thiết bị tại chỗ).</li>
                </ul>
            </div>

            <!-- Method 3: Online (VNPay / Transfer) -->
            <div class="mb-10">
                <h3 class="text-blue-600 font-bold mb-4">3. Thanh Toán Chuyển Khoản / Trực Tuyến</h3>

                <h4 class="text-red-600 font-semibold mb-2 text-sm">A. Thanh Toán Qua VNPay</h4>
                <p class="text-gray-700 mb-6 text-sm md:text-base">
                    Hỗ trợ thanh toán trực tuyến nhanh chóng, an toàn và bảo mật qua cổng thanh toán VNPay bằng thẻ ATM nội địa, mã QR Code hoặc tài khoản ngân hàng.
                </p>

                <h4 class="text-red-600 font-semibold mb-2 text-sm">B. Chuyển Khoản Ngân Hàng</h4>
                <p class="text-gray-700 mb-4 text-sm md:text-base">Quý khách chuyển khoản theo thông tin sau:</p>

                <div class="overflow-x-auto mb-4">
                    <table class="w-full text-left border-collapse min-w-[600px] text-sm md:text-base">
                        <thead>
                            <tr class="border-t-2 border-b-2 border-red-200">
                                <th class="py-3 px-4 font-bold text-gray-800 w-1/3">THÔNG TIN</th>
                                <th class="py-3 px-4 font-bold text-gray-800">CHI TIẾT</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <tr class="border-b border-gray-100">
                                <td class="py-3 px-4 font-medium">Tên Chủ Tài Khoản</td>
                                <td class="py-3 px-4 text-gray-600">CÔNG TY TNHH TIN HỌC- ĐIỆN TỬ- ĐIỆN LẠNH PHI LONG</td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <td class="py-3 px-4 font-medium">Ngân Hàng</td>
                                <td class="py-3 px-4 text-gray-600">Ngân hàng TMCP Ngoại Thương Việt Nam (Vietcombank) - Chi nhánh Cần Thơ</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="py-3 px-4 font-medium">Số Tài Khoản (STK)</td>
                                <td class="py-3 px-4 font-bold text-blue-600">0111000123456</td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <td class="py-3 px-4 font-medium">Nội Dung Chuyển Khoản <span class="text-red-500 text-xs">(BẮT BUỘC)</span></td>
                                <td class="py-3 px-4 text-gray-600">[Số điện thoại mua hàng] + [Mã đơn hàng]</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="text-gray-600 text-sm md:text-base italic mb-6">Sau khi nhận thanh toán, bộ phận Chăm Sóc Khách Hàng (CSKH) sẽ liên hệ xác nhận.</p>

                <h4 class="text-red-600 font-semibold mb-2 text-sm">C. Thanh Toán Trực Tuyến Khác</h4>
                <ul class="list-disc list-outside ml-5 text-gray-700 space-y-2 text-sm md:text-base">
                    <li>Thanh toán qua <strong>cổng thanh toán ngân hàng nội địa</strong>.</li>
                    <li>Hỗ trợ <strong>thẻ tín dụng</strong> (Visa, MasterCard...) hoặc trả góp trực tuyến thông qua các cổng liên kết.</li>
                </ul>
            </div>

            <!-- Contact / Footer note -->
            <div class="mt-12 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-700 font-medium">Nếu có bất kỳ thắc mắc nào, vui lòng liên hệ hotline <span class="font-bold text-red-600">0292 3835 977</span> hoặc email <span class="text-blue-600">support@philong.com</span> để được tư vấn!</p>
            </div>

        </div>
    </div>
</div>
@endsection