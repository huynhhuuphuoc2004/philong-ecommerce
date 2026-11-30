<?php

// Controller quản lý sản phẩm - gồm upload ảnh và gán thuộc tính động
// Vị trí: app/Http/Controllers/Admin/ProductController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Hiển thị danh sách sản phẩm
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            if (is_array($request->category_id)) {
                $query->whereIn('category_id', $request->category_id);
            } else {
                $query->where('category_id', $request->category_id);
            }
        }

        if ($request->filled('sort_price') && in_array($request->sort_price, ['asc', 'desc'])) {
            $query->orderBy('price', $request->sort_price);
        }

        if ($request->filled('sort_stock') && in_array($request->sort_stock, ['asc', 'desc'])) {
            $query->orderBy('stock', $request->sort_stock);
        }

        if (!$request->filled('sort_price') && !$request->filled('sort_stock')) {
            $query->latest();
        }

        $products = $query->paginate(15)->appends($request->all());
        $categories = Category::defaultOrder()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    // Form thêm sản phẩm mới
    public function create()
    {
        $categories = Category::defaultOrder()->get();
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
            'detail_images.*' => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'name', 'category_id', 'description',
            'content', 'price', 'sale_price', 'stock', 'is_active', 'featured'
        ]);

        $data['slug']      = Str::slug($request->name) . '-' . Str::lower(Str::random(5));
        $data['is_active'] = $request->boolean('is_active', true);
        $data['featured']  = $request->boolean('featured');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        if ($request->hasFile('detail_images')) {
            foreach ($request->file('detail_images') as $file) {
                $path = $file->store('products/details', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        // Gán giá trị thuộc tính động cho sản phẩm
        if ($request->has('attribute_values')) {
            foreach ($request->attribute_values as $attributeId => $value) {
                if (is_array($value)) {
                    foreach ($value as $vId) {
                        if ($vId) {
                            ProductAttributeValue::create([
                                'product_id'         => $product->id,
                                'attribute_id'       => $attributeId,
                                'attribute_value_id' => $vId,
                            ]);
                        }
                    }
                } else if ($value) {
                    ProductAttributeValue::create([
                        'product_id'         => $product->id,
                        'attribute_id'       => $attributeId,
                        'attribute_value_id' => $value,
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
        $categories = Category::defaultOrder()->get();
        $attributes = Attribute::with('values')->get();
        $product->load(['productAttributeValues', 'images']);
        // Xây dựng map attribute_id -> [attribute_value_id1, attribute_value_id2] để hỗ trợ multi-select
        $selectedValues = $product->productAttributeValues
            ->groupBy('attribute_id')
            ->map(function ($group) {
                return $group->pluck('attribute_value_id')->toArray();
            })->toArray();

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
            'detail_images.*' => 'nullable|image|max:4096',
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

        if ($request->hasFile('detail_images')) {
            foreach ($request->file('detail_images') as $file) {
                $path = $file->store('products/details', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        // Cập nhật thuộc tính động: xoá cũ, tạo lại
        $product->productAttributeValues()->delete();
        if ($request->has('attribute_values')) {
            foreach ($request->attribute_values as $attributeId => $value) {
                if (is_array($value)) {
                    foreach ($value as $vId) {
                        if ($vId) {
                            ProductAttributeValue::create([
                                'product_id'         => $product->id,
                                'attribute_id'       => $attributeId,
                                'attribute_value_id' => $vId,
                            ]);
                        }
                    }
                } else if ($value) {
                    ProductAttributeValue::create([
                        'product_id'         => $product->id,
                        'attribute_id'       => $attributeId,
                        'attribute_value_id' => $value,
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
