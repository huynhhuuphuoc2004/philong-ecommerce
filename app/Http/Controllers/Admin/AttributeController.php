<?php

// Controller quản lý thuộc tính động (Dynamic Attributes) cho admin
// Vị trí: app/Http/Controllers/Admin/AttributeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    // Hiển thị danh sách thuộc tính kèm giá trị
    public function index()
    {
        $attributes = Attribute::with('values')->latest()->paginate(15);
        return view('admin.attributes.index', compact('attributes'));
    }

    // Form tạo thuộc tính mới
    public function create()
    {
        return view('admin.attributes.create');
    }

    // Lưu thuộc tính mới và các giá trị của nó
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255|unique:attributes,name',
            'values'   => 'nullable|array',
            'values.*' => 'required|string|max:255',
        ]);

        $attribute = Attribute::create(['name' => $request->name]);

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
        $attribute->load('values');
        return view('admin.attributes.edit', compact('attribute'));
    }

    // Cập nhật thuộc tính và giá trị
    public function update(Request $request, Attribute $attribute)
    {
        $request->validate([
            'name'     => 'required|string|max:255|unique:attributes,name,' . $attribute->id,
            'values'   => 'nullable|array',
            'values.*' => 'nullable|string|max:255',
        ]);

        $attribute->update(['name' => $request->name]);

        // Xoá tất cả giá trị cũ rồi tạo lại
        $attribute->values()->delete();
        if ($request->filled('values')) {
            foreach (array_filter($request->values) as $value) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value'        => $value,
                ]);
            }
        }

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
}
