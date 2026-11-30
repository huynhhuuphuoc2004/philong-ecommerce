<?php

// Controller xử lý thanh toán và đặt hàng
// Vị trí: app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Hiển thị trang checkout
    public function index(Request $request)
    {
        $isBuyNow = $request->query('buy_now');
        $cart = $isBuyNow ? session()->get('buy_now_cart', []) : session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Không có sản phẩm nào để thanh toán!');
        }
        
        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return view('shop.checkout', compact('cart', 'total', 'isBuyNow'));
    }

    // Xử lý đặt hàng
    public function store(Request $request)
    {
        $isBuyNow = $request->input('is_buy_now');
        $cart = $isBuyNow ? session()->get('buy_now_cart', []) : session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Không có sản phẩm nào để thanh toán!');
        }

        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:500',
            'payment_method' => 'required|in:cod,vnpay',
            'notes'          => 'nullable|string',
        ]);

        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        $shipping_fee = 30000; // Phí ship cố định tạm thời

        DB::beginTransaction();
        try {
            // 1. Tạo Order
            $order = Order::create([
                'user_id'          => auth()->id(),
                'total_amount'     => $total + $shipping_fee,
                'status'           => 'pending',
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'unpaid',
                'shipping_address' => $request->name . ' - ' . $request->phone . ' - ' . $request->address,
                'shipping_fee'     => $shipping_fee,
                'notes'            => $request->notes,
            ]);

            // 2. Tạo OrderItems
            foreach ($cart as $key => $item) {
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_id'         => $item['product_id'],
                    'product_variant_id' => $item['variant_id'],
                    'quantity'           => $item['quantity'],
                    'price'              => $item['price'],
                ]);
                
                // Trừ tồn kho (stock) của sản phẩm chính
                if (!empty($item['product_id'])) {
                    $product = Product::find($item['product_id']);
                    if ($product && $product->stock >= $item['quantity']) {
                        $product->decrement('stock', $item['quantity']);
                    } elseif ($product) {
                        $product->update(['stock' => 0]);
                    }
                }

                // Nếu là phiên bản biến thể (variant), trừ luôn tồn kho của variant
                if (!empty($item['variant_id'])) {
                    $variant = ProductVariant::find($item['variant_id']);
                    if ($variant && $variant->stock >= $item['quantity']) {
                        $variant->decrement('stock', $item['quantity']);
                    } elseif ($variant) {
                        $variant->update(['stock' => 0]);
                    }
                }
            }

            DB::commit();
            
            // Xoá giỏ hàng sau khi đặt thành công
            if ($isBuyNow) {
                session()->forget('buy_now_cart');
            } else {
                session()->forget('cart');
            }

            // Nếu thanh toán VNPay, chuyển hướng sang cổng VNPay Sandbox
            if ($order->payment_method === 'vnpay') {
                return $this->redirectToVnPay($order);
            }

            return redirect()->route('checkout.success', $order->order_number);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage())->withInput();
        }
    }

    // Trang thông báo đặt hàng thành công / kết quả thanh toán
    public function success($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        return view('shop.checkout-success', compact('order'));
    }

    // Thực hiện thanh toán lại cho đơn hàng VNPay chưa hoàn tất
    public function vnpayRetry($order_number)
    {
        $order = Order::where('order_number', $order_number)->where('user_id', auth()->id())->firstOrFail();

        if ($order->payment_method !== 'vnpay' || $order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->order_number)->with('warning', 'Đơn hàng này không hợp lệ để thanh toán lại qua VNPay.');
        }

        return $this->redirectToVnPay($order);
    }

    // Chuyển hướng sang cổng thanh toán VNPay Sandbox
    protected function redirectToVnPay(Order $order)
    {
        $vnp_TmnCode = config('vnpay.tmn_code');
        $vnp_HashSecret = config('vnpay.hash_secret');
        $vnp_Url = config('vnpay.url');
        $vnp_Returnurl = config('vnpay.return_url') ?: route('checkout.vnpay_callback');

        $startTime = date("YmdHis");
        $expire = date('YmdHis', strtotime('+15 minutes', strtotime($startTime)));

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => (int)($order->total_amount * 100),
            "vnp_Command" => "pay",
            "vnp_CreateDate" => $startTime,
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => request()->ip(),
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang " . $order->order_number,
            "vnp_OrderType" => "other",
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $order->order_number,
            "vnp_ExpireDate" => $expire,
        ];

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (!empty($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        return redirect()->away($vnp_Url);
    }

    // Xử lý callback trả về từ VNPay
    public function vnpayCallback(Request $request)
    {
        $vnp_HashSecret = config('vnpay.hash_secret');
        $inputData = [];
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash']);
        unset($inputData['vnp_SecureHashType']);
        
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        
        $orderNumber = $inputData['vnp_TxnRef'] ?? '';
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Không tìm thấy thông tin đơn hàng từ giao dịch VNPay!');
        }

        if ($secureHash === $vnp_SecureHash) {
            if ($request->input('vnp_ResponseCode') == '00') {
                $order->update([
                    'payment_status' => 'paid',
                    'notes' => trim($order->notes . "\n[VNPay] Thanh toán thành công. Mã GD: " . $request->input('vnp_TransactionNo')),
                ]);
                return redirect()->route('checkout.success', $order->order_number)
                                 ->with('success', 'Thanh toán đơn hàng thành công qua VNPay Sandbox!');
            } else {
                $order->update([
                    'payment_status' => 'unpaid',
                    'notes' => trim($order->notes . "\n[VNPay] Thanh toán thất bại hoặc bị hủy (Mã phản hồi: " . $request->input('vnp_ResponseCode') . ")."),
                ]);
                return redirect()->route('checkout.success', $order->order_number)
                                 ->with('error', 'Bạn chưa hoàn tất thanh toán VNPay hoặc giao dịch bị lỗi/hủy (Mã: ' . $request->input('vnp_ResponseCode') . ').');
            }
        } else {
            return redirect()->route('checkout.success', $order->order_number)
                             ->with('error', 'Chữ ký giao dịch VNPay không hợp lệ (Sai checksum)!');
        }
    }
}
