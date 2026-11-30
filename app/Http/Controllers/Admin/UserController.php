<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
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

        if ($request->filled('order_count') && in_array($request->order_count, ['asc', 'desc'])) {
            $query->orderBy('orders_count', $request->order_count)->latest();
        } else {
            $query->latest();
        }

        $users = $query->paginate(15)->appends($request->query());

        $dbYears = User::selectRaw('YEAR(created_at) as year')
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

        return view('admin.users.index', compact('users', 'years'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:user,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Tài khoản khách hàng đã được tạo thành công.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|string|in:user,admin',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Thông tin khách hàng đã được cập nhật.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Bạn không thể xóa chính tài khoản của mình.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', 'Tài khoản khách hàng đã được xóa thành công.');
    }
}
