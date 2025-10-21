<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    // Danh sách nhân viên
    public function index()
    {
        $staffs = User::where('role', 'staff')->get();
        return view('staff.index', compact('staffs'));
    }
public function profile()
{
    $user = auth()->user(); // lấy thông tin người đăng nhập hiện tại
    return view('staff.profile', compact('user'));
}
    // Hiển thị form thêm mới
    public function create()
    {
        return view('staff.create');
    }

    // Lưu nhân viên mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'role' => 'staff',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('staffs.index')
                         ->with('success', 'Thêm nhân viên thành công!');
    }

    // Hiển thị form sửa
    public function edit($id)
    {
        $staff = User::findOrFail($id);
        return view('staff.edit', compact('staff'));
    }

    // Cập nhật nhân viên
    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $staff->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'password' => $request->filled('password') 
                            ? Hash::make($validated['password'])
                            : $staff->password,
        ]);

        return redirect()->route('staffs.index')
                         ->with('success', 'Cập nhật nhân viên thành công!');
    }

    // Xoá nhân viên
    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()->route('staffs.index')
                         ->with('success', 'Đã xoá nhân viên thành công!');
    }
}
