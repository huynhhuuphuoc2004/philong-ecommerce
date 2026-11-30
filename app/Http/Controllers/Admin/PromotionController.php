<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Liệt kê tất cả sản phẩm, ưu tiên các sản phẩm đang có giá khuyến mãi
        $products = Product::when($search, function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })
            ->orderByRaw('sale_price IS NULL, sale_price = 0, id DESC')
            ->paginate(15)
            ->withQueryString();
            
        return view('admin.promotions.index', compact('products', 'search'));
    }

    public function update(Request $request, Product $product)
    {
        if ($request->has('clear_promotion')) {
            $product->update([
                'sale_price' => null,
            ]);
            return redirect()->back()->with('success', 'Đã xóa khuyến mãi thành công!');
        }

        $request->validate([
            'sale_price' => 'nullable|numeric|min:0|max:' . $product->price,
        ], [
            'sale_price.max' => 'Giá khuyến mãi không được lớn hơn giá gốc (' . number_format($product->price, 0, ',', '.') . 'đ).'
        ]);

        $product->update([
            'sale_price' => $request->sale_price,
        ]);

        return redirect()->back()->with('success', 'Cập nhật khuyến mãi thành công!');
    }
}
