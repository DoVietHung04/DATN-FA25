@extends('layouts.admin')

@section('title', 'Quản Lý Mượn/Trả Sách - Admin')

@section('content')
<div class="admin-table">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-exchange-alt"></i> Quản lý mượn/trả sách</h3>
        <a href="{{ route('admin.borrows.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Cho mượn sách mới
        </a>
    </div>

    {{-- Form tìm kiếm + lọc --}}
    <form action="{{ route('admin.borrows.index') }}" method="GET" class="row mb-4">
        <div class="col-md-4">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Tìm theo tên tác giả hoặc tên sách...">
        </div>
        <div class="col-md-3">
            <select name="trang_thai" class="form-control">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="Dang muon" {{ request('trang_thai') == 'Dang muon' ? 'selected' : '' }}>Đang mượn</option>
                <option value="Da tra" {{ request('trang_thai') == 'Da tra' ? 'selected' : '' }}>Đã trả</option>
                <option value="Qua han" {{ request('trang_thai') == 'Qua han' ? 'selected' : '' }}>Quá hạn</option>
                <option value="Mat sach" {{ request('trang_thai') == 'Mat sach' ? 'selected' : '' }}>Mất sách</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Lọc</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.borrows.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Bảng danh sách --}}
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Độc giả</th>
                    <th>Sách</th>
                    <th>Ngày mượn</th>
                    <th>Hạn trả</th>
                    <th>Ngày trả</th>
                    <th>Gia hạn</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrows as $borrow)
                <tr class="{{ $borrow->isOverdue() ? 'table-danger' : '' }}">
                    <td>{{ $borrow->id }}</td>
                    <td>{{ $borrow->reader->ho_ten }}</td>
                    <td>{{ $borrow->book->ten_sach }}</td>
                    <td>{{ $borrow->ngay_muon->format('d/m/Y') }}</td>
                    <td>{{ $borrow->ngay_hen_tra->format('d/m/Y') }}</td>
                    <td>{{ $borrow->ngay_tra_thuc_te ? $borrow->ngay_tra_thuc_te->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="badge bg-info">{{ $borrow->so_lan_gia_han }}/2</span>
                        @if($borrow->ngay_gia_han_cuoi)
                            <br><small class="text-muted">{{ $borrow->ngay_gia_han_cuoi->format('d/m/Y') }}</small>
                        @endif
                    </td>
                    <td>
                        @if($borrow->trang_thai == 'Dang muon')
                            <span class="badge bg-primary">Đang mượn</span>
                        @elseif($borrow->trang_thai == 'Da tra')
                            <span class="badge bg-success">Đã trả</span>
                        @elseif($borrow->trang_thai == 'Qua han')
                            <span class="badge bg-danger">Quá hạn</span>
                        @else
                            <span class="badge bg-warning">Mất sách</span>
                        @endif
                        @if($borrow->isOverdue())
                            <span class="badge bg-danger ms-1">Quá hạn</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            @if($borrow->trang_thai == 'Dang muon')
                                <a href="{{ route('admin.borrows.return', $borrow->id) }}" class="btn btn-success btn-sm" onclick="return confirm('Xác nhận trả sách?')">
                                    <i class="fas fa-undo"></i> Trả
                                </a>
                                @if($borrow->canExtend())
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#extendModal{{ $borrow->id }}">
                                        <i class="fas fa-clock"></i> Gia hạn
                                    </button>
                                @endif
                            @endif
                            <a href="{{ route('admin.borrows.show', $borrow->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                            <a href="{{ route('admin.borrows.edit', $borrow->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="{{ route('admin.borrows.destroy', $borrow->id) }}" method="POST" style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa phiếu mượn này?')">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Không có phiếu mượn nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $borrows->appends(request()->query())->links() }}
    </div>

    {{-- Modals for extension --}}
    @foreach($borrows as $borrow)
        @if($borrow->canExtend())
        <div class="modal fade" id="extendModal{{ $borrow->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Gia hạn mượn sách</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.borrows.extend', $borrow->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Độc giả:</label>
                                <p class="form-control-plaintext">{{ $borrow->reader->ho_ten }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sách:</label>
                                <p class="form-control-plaintext">{{ $borrow->book->ten_sach }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hạn trả hiện tại:</label>
                                <p class="form-control-plaintext">{{ $borrow->ngay_hen_tra->format('d/m/Y') }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số ngày gia hạn:</label>
                                <select name="days" class="form-control" required>
                                    <option value="7">7 ngày</option>
                                    <option value="14">14 ngày</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lần gia hạn:</label>
                                <p class="form-control-plaintext">{{ $borrow->so_lan_gia_han + 1 }}/2</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary">Gia hạn</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach

</div>
@endsection
