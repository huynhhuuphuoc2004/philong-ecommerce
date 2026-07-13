<?php

// Controller quản lý đơn hàng - chỉ xem và cập nhật trạng thái
// Vị trí: app/Http/Controllers/Admin/OrderController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hiển thị danh sách tất cả đơn hàng
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    // Xem chi tiết đơn hàng
    public function show(Order $order)
    {
        $order->load('items.product', 'items.variant', 'user');
        return view('admin.orders.show', compact('order'));
    }

    // Cập nhật trạng thái đơn hàng
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status'         => 'required|in:pending,processing,shipped,completed,cancelled',
            'payment_status' => 'nullable|in:unpaid,paid',
        ]);

        $order->update($request->only('status', 'payment_status'));

        return redirect()->route('admin.orders.show', $order)
                         ->with('success', 'Trạng thái đơn hàng đã được cập nhật!');
    }

    // Không cho phép xoá đơn hàng trực tiếp - chỉ huỷ
    public function destroy(Order $order)
    {
        $order->update(['status' => 'cancelled']);
        return redirect()->route('admin.orders.index')
                         ->with('success', 'Đơn hàng đã được huỷ.');
    }
}
