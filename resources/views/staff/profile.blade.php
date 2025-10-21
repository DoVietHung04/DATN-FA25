@extends('layouts.staff') {{-- hoặc layout bạn đang dùng --}}
@section('content')
<div class="container mt-4">
    <h3>Thông tin cá nhân</h3>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Họ tên</label>
            <input type="text" name="name" id="name" class="form-control" 
                   value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" 
                   value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input type="text" name="phone" id="phone" class="form-control" 
                   value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu mới (nếu đổi)</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>
@endsection