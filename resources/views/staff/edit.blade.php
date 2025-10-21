@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Sửa thông tin nhân viên</h2>

    <form method="POST" action="{{ route('staffs.update', $staff->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tên</label>
            <input type="text" name="name" value="{{ $staff->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $staff->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="{{ $staff->phone }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Mật khẩu (để trống nếu không đổi)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('staffs.index') }}" class="btn btn-secondary">Huỷ</a>
    </form>
</div>
@endsection
