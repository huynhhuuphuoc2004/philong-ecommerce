<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class BuildPcController extends Controller
{
    public function index()
    {
        // Các danh mục linh kiện chính để build PC
        // Chúng ta giả định admin sẽ tạo các danh mục với slug tương ứng
        $buildCategories = [
            ['id' => 'cpu', 'name' => 'Vi xử lý (CPU)', 'slug' => 'cpu'],
            ['id' => 'mainboard', 'name' => 'Bo mạch chủ (Mainboard)', 'slug' => 'mainboard'],
            ['id' => 'ram', 'name' => 'Bộ nhớ trong (RAM)', 'slug' => 'ram'],
            ['id' => 'vga', 'name' => 'Card màn hình (VGA)', 'slug' => 'vga'],
            ['id' => 'storage', 'name' => 'Ổ cứng (SSD/HDD)', 'slug' => 'o-cung'],
            ['id' => 'psu', 'name' => 'Nguồn máy tính (PSU)', 'slug' => 'nguon'],
            ['id' => 'case', 'name' => 'Vỏ case', 'slug' => 'case'],
            ['id' => 'cooler', 'name' => 'Tản nhiệt', 'slug' => 'tan-nhiet'],
        ];

        return view('shop.build-pc', compact('buildCategories'));
    }

    public function getProducts(Request $request)
    {
        $slug = $request->category_slug;
        
        $category = Category::where('slug', $slug)->first();
        if (!$category) {
            return response()->json([]);
        }

        $products = Product::where('category_id', $category->id)
                           ->where('is_active', true)
                           ->with('images') // để lấy hình ảnh đầu tiên
                           ->get()
                           ->map(function ($product) {
                               return [
                                   'id' => $product->id,
                                   'name' => $product->name,
                                   'price' => $product->effective_price,
                                   'price_formatted' => number_format($product->effective_price, 0, ',', '.') . ' ₫',
                                   'image' => $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/100x100?text=P',
                                   'sku' => $product->sku,
                               ];
                           });

        return response()->json($products);
    }
}
