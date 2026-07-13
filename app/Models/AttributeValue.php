<?php

// Model giá trị của một thuộc tính - VD: AM5 (socket), DDR5 (chuẩn RAM)
// Vị trí: app/Models/AttributeValue.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    protected $fillable = ['attribute_id', 'value'];

    // Quan hệ lên Attribute cha
    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    // Quan hệ tới các sản phẩm có giá trị này
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_attribute_values')
                    ->withTimestamps();
    }
}
