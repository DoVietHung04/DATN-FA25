@extends('layouts.frontend')

@section('title', 'Danh Sách Sách - Thư Viện Online')

@section('content')
<div class="container mt-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">Danh sách sách</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-book"></i> Danh sách sách</h2>
            <p class="text-muted">Tổng cộng {{ $books->total() }} cuốn sách</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-section mb-4">
        <form action="{{ route('books.public') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="keyword" value="{{ request('keyword') }}" 
                       class="form-control" placeholder="Tìm theo tên sách hoặc tác giả...">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">-- Tất cả thể loại --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->ten_the_loai }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">
                    <i class="fas fa-search"></i> Tìm
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('books.public') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="book-card" onclick="window.location.href='{{ route('books.show', $book->id) }}'" style="cursor: pointer;">
                        <div class="book-image">
                            @if($book->hinh_anh)
                                <img src="{{ asset('storage/' . $book->hinh_anh) }}" 
                                     alt="{{ $book->ten_sach }}" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-book"></i>
                            @endif
                        </div>
                        <div class="book-info">
                            <h5 class="book-title">{{ $book->ten_sach }}</h5>
                            <p class="book-author">
                                <i class="fas fa-user"></i> {{ $book->tac_gia }}
                            </p>
                            <span class="book-category">
                                <i class="fas fa-tag"></i> {{ $book->category->ten_the_loai ?? 'Chưa phân loại' }}
                            </span>
                            <p class="book-year">
                                <i class="fas fa-calendar"></i> {{ $book->nam_xuat_ban }}
                            </p>
                            @if($book->mo_ta)
                                <p class="text-muted small">{{ Str::limit($book->mo_ta, 80) }}</p>
                            @endif
                            <div class="mt-2">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="text-center py-5">
            <i class="fas fa-search" style="font-size: 4rem; color: #6c757d;"></i>
            <h4 class="mt-3 text-muted">Không tìm thấy sách phù hợp</h4>
            <p class="text-muted">Hãy thử tìm kiếm với từ khóa khác hoặc chọn thể loại khác.</p>
            <a href="{{ route('books.public') }}" class="btn btn-primary">
                <i class="fas fa-refresh"></i> Xem tất cả sách
            </a>
        </div>
    @endif
</div>
@endsection
