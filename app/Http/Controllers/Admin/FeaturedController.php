<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class FeaturedController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Liệt kê sản phẩm, ưu tiên sản phẩm nổi bật lên đầu, sau đó sắp xếp theo số lượng đã bán giảm dần
        $products = Product::withSum('orderItems as total_sold', 'quantity')
            ->when($search, function($q) use ($search) {
                $q->where(function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('featured', 'desc')
            ->orderByRaw('COALESCE(total_sold, 0) desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();
            
        return view('admin.featured.index', compact('products', 'search'));
    }

    public function toggle(Product $product)
    {
        $product->update([
            'featured' => !$product->featured,
        ]);

        $status = $product->featured ? 'thiết lập nổi bật' : 'bỏ nổi bật';
        return redirect()->back()->with('success', "Đã {$status} cho sản phẩm thành công!");
    }
}
