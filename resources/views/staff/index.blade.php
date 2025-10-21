@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Danh sách nhân viên</h2>
    <a href="{{ route('dashboard') }}" class="btn btn-success mb-3">Về Trang Chủ</a>

    <a href="{{ route('staffs.create') }}" class="btn btn-primary mb-3">+ Thêm nhân viên</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($staffs as $staff)
                <tr>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>{{ $staff->phone }}</td>
                    <td>
                        <a href="{{ route('staffs.edit', $staff->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('staffs.destroy', $staff->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xoá nhân viên này?')">Xoá</button>
                        </form>
                    </td>
                </tr>
                
            @endforeach
            
        </tbody>
    </table>
</div>
@endsection
