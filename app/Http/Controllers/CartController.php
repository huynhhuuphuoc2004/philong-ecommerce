<?php

// Controller xử lý giỏ hàng - lưu trong Session
// Vị trí: app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Hiển thị trang giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart', compact('cart'));
    }

    // Thêm sản phẩm vào giỏ
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart    = session()->get('cart', []);
        $key     = 'p_' . $product->id . ($request->variant_id ? '_v_' . $request->variant_id : '');

        $price = $product->effective_price;

        // Nếu có chọn biến thể, lấy giá biến thể
        if ($request->filled('variant_id')) {
            $variant = ProductVariant::find($request->variant_id);
            if ($variant && $variant->price) {
                $price = $variant->price;
            }
        }

        $itemData = [
            'product_id'   => $product->id,
            'variant_id'   => $request->variant_id,
            'name'         => $product->name,
            'variant_name' => optional(ProductVariant::find($request->variant_id))->name,
            'price'        => $price,
            'image'        => $product->image,
            'quantity'     => $request->quantity,
        ];

        if ($request->action === 'buy_now') {
            session()->put('buy_now_cart', [$key => $itemData]);
            return redirect()->route('checkout.index', ['buy_now' => 1]);
        }

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = $itemData;
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm "' . $product->name . '" vào giỏ hàng!',
                'cartCount' => collect($cart)->sum('quantity')
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm "' . $product->name . '" vào giỏ hàng!');
    }

    // Cập nhật số lượng
    public function update(Request $request, string $key)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng!');
    }

    // Xoá một sản phẩm khỏi giỏ
    public function remove(string $key)
    {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Đã xoá sản phẩm khỏi giỏ!');
    }
}
