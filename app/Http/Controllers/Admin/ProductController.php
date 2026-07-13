<?php

// Controller quản lý sản phẩm - gồm upload ảnh và gán thuộc tính động
// Vị trí: app/Http/Controllers/Admin/ProductController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\ProductAttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    // Form thêm sản phẩm mới
    public function create()
    {
        $categories = Category::all();
        $attributes = Attribute::with('values')->get();
        return view('admin.products.create', compact('categories', 'attributes'));
    }

    // Lưu sản phẩm mới vào database
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'name', 'category_id', 'sku', 'description',
            'content', 'price', 'sale_price', 'stock', 'is_active', 'featured'
        ]);

        $data['slug']      = Str::slug($request->name) . '-' . Str::lower(Str::random(5));
        $data['is_active'] = $request->boolean('is_active', true);
        $data['featured']  = $request->boolean('featured');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        // Gán giá trị thuộc tính động cho sản phẩm
        if ($request->has('attribute_values')) {
            foreach ($request->attribute_values as $attributeId => $valueId) {
                if ($valueId) {
                    ProductAttributeValue::create([
                        'product_id'         => $product->id,
                        'attribute_id'       => $attributeId,
                        'attribute_value_id' => $valueId,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được tạo thành công!');
    }

    // Form chỉnh sửa sản phẩm
    public function edit(Product $product)
    {
        $categories = Category::all();
        $attributes = Attribute::with('values')->get();
        $product->load('productAttributeValues');
        // Xây dựng map attribute_id -> attribute_value_id để hiển thị giá trị đã chọn
        $selectedValues = $product->productAttributeValues
            ->pluck('attribute_value_id', 'attribute_id');

        return view('admin.products.edit', compact('product', 'categories', 'attributes', 'selectedValues'));
    }

    // Cập nhật sản phẩm
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'name', 'category_id', 'sku', 'description',
            'content', 'price', 'sale_price', 'stock'
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['featured']  = $request->boolean('featured');
        $data['slug']      = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Cập nhật thuộc tính động: xoá cũ, tạo lại
        $product->productAttributeValues()->delete();
        if ($request->has('attribute_values')) {
            foreach ($request->attribute_values as $attributeId => $valueId) {
                if ($valueId) {
                    ProductAttributeValue::create([
                        'product_id'         => $product->id,
                        'attribute_id'       => $attributeId,
                        'attribute_value_id' => $valueId,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được cập nhật!');
    }

    // Xoá sản phẩm
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được xoá!');
    }
}
