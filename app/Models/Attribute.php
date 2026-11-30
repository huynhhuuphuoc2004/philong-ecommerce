<?php

// Model thuộc tính động (Dynamic Attribute) - VD: Socket, Bus, DDR...
// Vị trí: app/Models/Attribute.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attribute extends Model
{
    protected $fillable = ['name', 'slug'];

    // Tự động tạo slug từ name đảm bảo unique
    protected static function booted(): void
    {
        static::creating(function ($attribute) {
            if (empty($attribute->slug)) {
                $slug = Str::slug($attribute->name);
                $originalSlug = $slug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                $attribute->slug = $slug;
            }
        });
    }

    // Quan hệ tới các giá trị thuộc tính
    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    // Quan hệ tới danh mục
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'attribute_category');
    }
}
