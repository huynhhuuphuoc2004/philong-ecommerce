<?php

// Controller hiển thị trang chủ, danh sách và chi tiết sản phẩm cho khách hàng
// Vị trí: app/Http/Controllers/ShopController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Contact;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Trang chủ - hiển thị sản phẩm nổi bật, danh mục nổi bật
    public function index()
    {
        $banner     = \App\Models\Banner::first();
        $featured   = Product::where('is_active', true)->whereNotNull('sale_price')->where('sale_price', '>', 0)->with('category')->orderBy('featured', 'desc')->latest()->take(8)->get();
        $featuredProducts = Product::where('is_active', true)->where('featured', true)->with('category')->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 THEN 1 ELSE 0 END DESC')->latest()->take(8)->get();
        $categories = Category::whereNull('parent_id')->defaultOrder()->with(['products' => function ($query) {
            $query->where('is_active', true)
                  ->orderBy('featured', 'desc')
                  ->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 THEN 1 ELSE 0 END DESC')
                  ->latest()
                  ->take(4);
        }, 'attributes.values'])->get();
        $newProducts = Product::where('is_active', true)->with('category')->orderBy('featured', 'desc')->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 THEN 1 ELSE 0 END DESC')->latest()->take(8)->get();

        return view('shop.index', compact('banner', 'featured', 'featuredProducts', 'categories', 'newProducts'));
    }

    // Trang danh sách sản phẩm với bộ lọc động
    public function products(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');

        // Tìm kiếm theo từ khóa (q hoặc search)
        if ($request->filled('q') || $request->filled('search')) {
            $keyword = $request->input('q', $request->input('search'));
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$keyword}%"));
            });
        }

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

        // Lọc sản phẩm khuyến mãi
        if ($request->filled('sale')) {
            $query->whereNotNull('sale_price')->where('sale_price', '>', 0);
        }

        // Lọc sản phẩm nổi bật
        if ($request->filled('featured')) {
            $query->where('featured', true);
        }

        // Lọc theo nhóm thuộc tính (ví dụ: bấm vào header CPU - BỘ XỬ LÝ, MAINBOARD...)
        if ($request->filled('attribute_id')) {
            $query->whereHas('productAttributeValues', function ($q) use ($request) {
                $q->where('attribute_id', $request->attribute_id);
            });
        }

        // Lọc theo thuộc tính động (ví dụ: Socket, Bus...)
        if ($request->has('attrs') && is_array($request->input('attrs'))) {
            foreach ($request->input('attrs') as $attributeId => $valueId) {
                if ($valueId) {
                    $query->whereHas('productAttributeValues', function ($q) use ($attributeId, $valueId) {
                        $q->where('attribute_id', $attributeId)
                          ->where('attribute_value_id', $valueId);
                    });
                }
            }
        }

        // Sắp xếp
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('sale_price', 'asc')->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('sale_price', 'desc')->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        // DEBUG: uncomment to view SQL
        // dd($query->toSql(), $query->getBindings());

        $products = $query->paginate(12)->appends($request->all());
        $categories = Category::whereNull('parent_id')->defaultOrder()->with(['attributes.values'])->withCount('products')->get();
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

    // Hiển thị form liên hệ
    public function contact()
    {
        return view('shop.contact');
    }

    // Xử lý lưu tin nhắn liên hệ
    public function storeContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('contact')->with('success', 'Tin nhắn của bạn đã được gửi. Chúng tôi sẽ phản hồi sớm nhất có thể!');
    }

    // Xem chi tiết đơn hàng (dành cho User)
    public function orderShow($order_number)
    {
        $order = \App\Models\Order::where('order_number', $order_number)
                    ->where('user_id', auth()->id())
                    ->with('items.product')
                    ->firstOrFail();

        return view('shop.order', compact('order'));
    }

    // Khách hàng tự hủy đơn hàng
    public function orderCancel($order_number)
    {
        $order = \App\Models\Order::where('order_number', $order_number)
                    ->where('user_id', auth()->id())
                    ->with('items.product', 'items.variant')
                    ->firstOrFail();

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Đơn hàng đã được xác nhận hoặc xử lý, bạn không thể tự hủy. Vui lòng liên hệ trực tiếp với Admin để được hỗ trợ!');
        }

        // Hoàn lại tồn kho khi khách hàng hủy đơn
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
            if ($item->variant) {
                $item->variant->increment('stock', $item->quantity);
            }
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Đơn hàng #' . $order->order_number . ' đã được hủy thành công và hoàn lại tồn kho.');
    }
}
