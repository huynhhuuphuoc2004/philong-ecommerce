<?php

// Controller quản lý thuộc tính động (Dynamic Attributes) cho admin
// Vị trí: app/Http/Controllers/Admin/AttributeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    // Hiển thị danh sách thuộc tính kèm giá trị
    public function index()
    {
        $categories = Category::with(['attributes' => function($q) {
            $q->with(['values' => function($q2) {
                $q2->withCount('products');
            }])->latest();
        }])->get();
        
        $unassignedAttributes = Attribute::doesntHave('categories')->with(['values' => function($q) {
            $q->withCount('products');
        }])->latest()->get();
        
        return view('admin.attributes.index', compact('categories', 'unassignedAttributes'));
    }

    // Form tạo thuộc tính mới
    public function create()
    {
        $categories = Category::all();
        return view('admin.attributes.create', compact('categories'));
    }

    // Lưu thuộc tính mới và các giá trị của nó
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'categories'=> 'nullable|array',
            'categories.*'=>'exists:categories,id',
            'values'   => 'nullable|array',
            'values.*' => 'required|string|max:255',
        ]);

        $attribute = Attribute::create(['name' => $request->name]);

        // Gán danh mục
        if ($request->has('categories')) {
            $attribute->categories()->sync($request->categories);
        }

        // Lưu tất cả các giá trị vào bảng attribute_values
        if ($request->filled('values')) {
            foreach (array_filter($request->values) as $value) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value'        => $value,
                ]);
            }
        }

        return redirect()->route('admin.attributes.index')
                         ->with('success', 'Thuộc tính đã được tạo thành công!');
    }

    // Form chỉnh sửa thuộc tính
    public function edit(Attribute $attribute)
    {
        $attribute->load('values', 'categories');
        $categories = Category::all();
        return view('admin.attributes.edit', compact('attribute', 'categories'));
    }

    // Cập nhật thuộc tính và giá trị
    public function update(Request $request, Attribute $attribute)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'categories'=> 'nullable|array',
            'categories.*'=>'exists:categories,id',
            'values'   => 'nullable|array',
            'values.*' => 'nullable|string|max:255',
        ]);

        $attribute->update(['name' => $request->name]);

        // Cập nhật danh mục
        if ($request->has('categories')) {
            $attribute->categories()->sync($request->categories);
        } else {
            $attribute->categories()->detach();
        }

        // Cập nhật giá trị thuộc tính: giữ lại giá trị cũ để không bị mất liên kết sản phẩm (Foreign Key cascade)
        $newValues = $request->filled('values') ? array_filter($request->values) : [];
        $existingValues = $attribute->values()->pluck('id', 'value')->toArray();
        $valuesToKeep = [];

        foreach ($newValues as $val) {
            if (isset($existingValues[$val])) {
                $valuesToKeep[] = $existingValues[$val];
            } else {
                $newAttrVal = \App\Models\AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value'        => $val,
                ]);
                $valuesToKeep[] = $newAttrVal->id;
            }
        }

        // Xoá những giá trị không còn tồn tại trong request
        $attribute->values()->whereNotIn('id', $valuesToKeep)->delete();

        return redirect()->route('admin.attributes.index')
                         ->with('success', 'Thuộc tính đã được cập nhật!');
    }

    // Xoá thuộc tính cùng toàn bộ giá trị của nó
    public function destroy(Attribute $attribute)
    {
        $attribute->delete();
        return redirect()->route('admin.attributes.index')
                         ->with('success', 'Thuộc tính đã được xoá!');
    }

    // API lấy thuộc tính theo danh mục
    public function getByCategory(Category $category)
    {
        $attributes = $category->attributes()->with('values')->get();
        return response()->json($attributes);
    }
}
