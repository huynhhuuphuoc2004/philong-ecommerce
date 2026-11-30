<?php

// Model danh mục sản phẩm, hỗ trợ danh mục cha-con
// Vị trí: app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'parent_id', 'description', 'image'];

    // Tự động tạo slug từ name
    protected static function booted(): void
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Scope sắp xếp thứ tự hiển thị danh mục chuẩn theo logic sản phẩm
    public function scopeDefaultOrder($query)
    {
        return $query->orderByRaw("CASE 
            WHEN name LIKE '%Màn hình%' OR slug LIKE '%man-hinh%' THEN 1 
            WHEN name LIKE '%Bàn phím%' OR slug LIKE '%ban-phim%' THEN 2 
            WHEN name LIKE '%PC%' OR slug = 'pc' THEN 3 
            WHEN name LIKE '%Chuột%' AND name NOT LIKE '%Pad%' AND name NOT LIKE '%Lót%' THEN 4 
            WHEN name LIKE '%Pad%' OR name LIKE '%Lót chuột%' OR slug LIKE '%pad%' OR slug LIKE '%lot-chuot%' THEN 5 
            WHEN name LIKE '%Tai nghe%' OR slug LIKE '%tai-nghe%' THEN 6 
            WHEN name LIKE '%Linh kiện%' OR slug LIKE '%linh-kien%' THEN 7 
            ELSE 99 
        END ASC")->orderBy('id', 'asc');
    }

    // Quan hệ tới danh mục cha
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Quan hệ tới danh mục con
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Quan hệ tới sản phẩm
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Quan hệ tới các thuộc tính
    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'attribute_category');
    }
}
