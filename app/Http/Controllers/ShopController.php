<?php

// Controller hiển thị trang chủ, danh sách và chi tiết sản phẩm cho khách hàng
// Vị trí: app/Http/Controllers/ShopController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Trang chủ - hiển thị sản phẩm nổi bật, danh mục nổi bật
    public function index()
    {
        $featured   = Product::where('is_active', true)->where('featured', true)->with('category')->latest()->take(8)->get();
        $categories = Category::whereNull('parent_id')->withCount('products')->take(8)->get();
        $newProducts = Product::where('is_active', true)->with('category')->latest()->take(8)->get();

        return view('shop.index', compact('featured', 'categories', 'newProducts'));
    }

    // Trang danh sách sản phẩm với bộ lọc động
    public function products(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // Lọc theo khoảng giá
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Lọc theo thuộc tính động (ví dụ: Socket, Bus...)
        if ($request->filled('attrs')) {
            foreach ($request->attrs as $attributeId => $valueId) {
                if ($valueId) {
                    $query->whereHas('productAttributeValues', function ($q) use ($attributeId, $valueId) {
                        $q->where('attribute_id', $attributeId)
                          ->where('attribute_value_id', $valueId);
                    });
                }
            }
        }

        // Sắp xếp
        match ($request->sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest'     => $query->latest(),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::whereNull('parent_id')->withCount('products')->get();
        $attributes = Attribute::with('values')->get();

        return view('shop.products', compact('products', 'categories', 'attributes'));
    }

    // Trang chi tiết sản phẩm
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
                          ->where('is_active', true)
                          ->with(['category', 'images', 'variants', 'productAttributeValues.attribute', 'productAttributeValues.attributeValue'])
                          ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
                           ->where('id', '!=', $product->id)
                           ->where('is_active', true)
                           ->take(4)->get();

        return view('shop.product', compact('product', 'related'));
    }
}
