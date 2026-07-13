<?php

// Model thuộc tính động (Dynamic Attribute) - VD: Socket, Bus, DDR...
// Vị trí: app/Models/Attribute.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attribute extends Model
{
    protected $fillable = ['name', 'slug'];

    // Tự động tạo slug từ name
    protected static function booted(): void
    {
        static::creating(function ($attribute) {
            if (empty($attribute->slug)) {
                $attribute->slug = Str::slug($attribute->name);
            }
        });
    }

    // Quan hệ tới các giá trị thuộc tính
    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }
}
