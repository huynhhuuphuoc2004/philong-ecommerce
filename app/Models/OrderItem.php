<?php

// Model chi tiết đơn hàng - mỗi dòng là một sản phẩm trong đơn
// Vị trí: app/Models/OrderItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'product_variant_id', 'quantity', 'price'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Quan hệ lên đơn hàng cha
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Quan hệ tới sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Quan hệ tới biến thể (nếu có)
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    // Tính tổng tiền của dòng này
    public function getSubtotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }
}
