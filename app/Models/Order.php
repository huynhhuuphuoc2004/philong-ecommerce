<?php

// Model đơn hàng - lưu thông tin mỗi giao dịch mua hàng
// Vị trí: app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'total_amount', 'status',
        'payment_method', 'payment_status', 'shipping_address',
        'shipping_fee', 'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
    ];

    // Tự động tạo mã đơn hàng duy nhất khi tạo mới
    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'PL-' . strtoupper(Str::random(8));
            }
        });
    }

    // Quan hệ tới người dùng đặt hàng
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Quan hệ tới chi tiết từng sản phẩm trong đơn
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Lấy nhãn hiển thị cho trạng thái đơn hàng
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'Chờ xác nhận',
            'processing' => 'Đã xác nhận',
            'shipped'    => 'Đang giao hàng',
            'completed'  => 'Đã giao hàng',
            'cancelled'  => 'Đã hủy',
            default      => $this->status,
        };
    }
}
