<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Hiển thị form chỉnh sửa
    public function edit()
    {
       return view('staff.profile', [
            'user' => Auth::user()
        ]);
    }

    // Cập nhật thông tin
    public function update(Request $request)
{
    $user = Auth::user();

    // Xác thực dữ liệu nhập
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:20',
        'password' => 'nullable|min:6|confirmed', // chỉ cập nhật nếu nhập
    ]);

    // Cập nhật dữ liệu
    $data = $request->only('name', 'email', 'phone');

    // Nếu có nhập mật khẩu mới thì mã hoá và thêm vào
    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    $user->update($data);

    return redirect()->route('profile.edit')->with('success', 'Cập nhật thông tin thành công!');
}
}