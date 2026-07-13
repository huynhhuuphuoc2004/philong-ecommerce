<?php

// Controller xử lý thanh toán và đặt hàng
// Vị trí: app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Hiển thị trang checkout
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }
        
        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return view('shop.checkout', compact('cart', 'total'));
    }

    // Xử lý đặt hàng
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'address'        => 'required|string|max:500',
            'payment_method' => 'required|in:cod,bank_transfer',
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
                
                // Ở đây có thể thêm logic trừ tồn kho (stock)
            }

            DB::commit();
            
            // Xoá giỏ hàng sau khi đặt thành công
            session()->forget('cart');

            return redirect()->route('checkout.success', $order->order_number);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage())->withInput();
        }
    }

    // Trang thông báo đặt hàng thành công
    public function success($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        return view('shop.checkout-success', compact('order'));
    }
}
