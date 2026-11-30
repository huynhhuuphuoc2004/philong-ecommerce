<?php

// Controller quản lý đơn hàng - chỉ xem và cập nhật trạng thái
// Vị trí: app/Http/Controllers/Admin/OrderController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hiển thị danh sách tất cả đơn hàng
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
            if ($request->filled('month')) {
                $query->whereMonth('created_at', $request->month);
            }
        } elseif ($request->filled('month')) {
            $query->whereYear('created_at', now()->year)
                  ->whereMonth('created_at', $request->month);
        }

        if ($request->filled('customer_id')) {
            $query->where('user_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20)->appends($request->query());

        $customers = User::whereHas('orders')->orderBy('name')->get();

        $dbYears = Order::selectRaw('YEAR(created_at) as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->pluck('year')
            ->toArray();

        $years = collect($dbYears);
        $currentYear = (int) now()->year;
        if (!$years->contains($currentYear)) {
            $years->push($currentYear);
        }
        if (!$years->contains($currentYear - 1)) {
            $years->push($currentYear - 1);
        }
        $years = $years->filter()->unique()->sortDesc()->values();

        return view('admin.orders.index', compact('orders', 'customers', 'years'));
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

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update($request->only('status', 'payment_status'));

        // Cập nhật lại tồn kho khi chuyển sang hoặc từ trạng thái đã hủy
        if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
                if ($item->variant) {
                    $item->variant->increment('stock', $item->quantity);
                }
            }
        } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->decrement('stock', $item->quantity);
                }
                if ($item->variant) {
                    $item->variant->decrement('stock', $item->quantity);
                }
            }
        }

        return redirect()->route('admin.orders.show', $order)
                         ->with('success', 'Trạng thái đơn hàng đã được cập nhật!');
    }

    // Xóa đơn hàng trực tiếp
    public function destroy(Order $order)
    {
        // Nếu đơn hàng chưa hủy mà bị xóa, hoàn lại tồn kho trước khi xóa
        if ($order->status !== 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
                if ($item->variant) {
                    $item->variant->increment('stock', $item->quantity);
                }
            }
        }

        // Xóa các chi tiết đơn hàng trước để tránh lỗi khóa ngoại (nếu database chưa có cascade on delete)
        $order->items()->delete();
        
        // Xóa đơn hàng
        $order->delete();
        
        return redirect()->route('admin.orders.index')
                         ->with('success', 'Đơn hàng đã được xóa thành công.');
    }
}
