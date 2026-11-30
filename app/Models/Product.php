<?php

// Model sản phẩm trung tâm - quản lý thông tin cơ bản, giá, kho
// Vị trí: app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'description',
        'content', 'price', 'sale_price', 'stock',
        'is_active', 'featured', 'image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'featured'  => 'boolean',
        'price'     => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    // Tự động tạo slug từ name
    protected static function booted(): void
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    // Quan hệ tới danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Quan hệ tới danh sách ảnh phụ
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // Quan hệ tới các biến thể (variant)
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Quan hệ tới bảng giá trị thuộc tính của sản phẩm
    public function productAttributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    // Lấy tất cả attribute_value thông qua bảng pivot
    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values')
                    ->withPivot('attribute_id')
                    ->withTimestamps();
    }

    // Quan hệ tới chi tiết đơn hàng
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
