@extends('layouts.frontend')

@section('title', 'Trang Chủ - Thư Viện Online')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="hero-title">Thư Viện Online</h1>
                <p class="hero-subtitle">Khám phá thế giới tri thức với hàng nghìn cuốn sách hay</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-book-open" style="font-size: 8rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Search Section -->
    <div class="search-section">
        <h3 class="mb-4"><i class="fas fa-search"></i> Tìm kiếm sách</h3>
        <form action="{{ route('books.public') }}" method="GET" class="row g-3">
            <div class="col-md-6">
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
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalBooks }}</div>
                    <div class="stat-label">Tổng số sách</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalCategories }}</div>
                    <div class="stat-label">Thể loại</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $newBooks }}</div>
                    <div class="stat-label">Sách mới</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $popularBooks }}</div>
                    <div class="stat-label">Sách phổ biến</div>
                </div>
            </div>
        </div>
    </div>

    @auth
        @if($currentReader)
            @php
                $userBorrows = \App\Models\Borrow::where('reader_id', $currentReader->id)
                    ->where('trang_thai', 'Dang muon')
                    ->with('book')
                    ->orderBy('ngay_hen_tra', 'asc')
                    ->get();
            @endphp
            
            @if($userBorrows->count() > 0)
                <!-- Sách đang mượn -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-book-reader"></i> Sách bạn đang mượn ({{ $userBorrows->count() }} cuốn)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($userBorrows as $borrow)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100 {{ $borrow->isOverdue() ? 'border-danger' : '' }}">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $borrow->book->ten_sach }}</h6>
                                                    <p class="card-text small text-muted">
                                                        <i class="fas fa-user"></i> {{ $borrow->book->tac_gia }}
                                                    </p>
                                                    <p class="card-text small">
                                                        <i class="fas fa-calendar"></i> 
                                                        Mượn: {{ $borrow->ngay_muon->format('d/m/Y') }}
                                                    </p>
                                                    <p class="card-text small {{ $borrow->isOverdue() ? 'text-danger fw-bold' : '' }}">
                                                        <i class="fas fa-clock"></i> 
                                                        Hạn trả: {{ $borrow->ngay_hen_tra->format('d/m/Y') }}
                                                        @if($borrow->isOverdue())
                                                            <span class="badge bg-danger ms-1">Quá hạn {{ $borrow->days_overdue }} ngày</span>
                                                        @endif
                                                    </p>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('books.show', $borrow->book->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i> Xem
                                                        </a>
                                                        @if($borrow->canExtend())
                                                            <button class="btn btn-sm btn-outline-info extend-btn" 
                                                                    data-borrow-id="{{ $borrow->id }}" 
                                                                    data-book-title="{{ $borrow->book->ten_sach }}">
                                                                <i class="fas fa-clock"></i> Gia hạn
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    @endauth

    <!-- Books Section -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">
                <i class="fas fa-book"></i> 
                @if(request('keyword') || request('category_id'))
                    Kết quả tìm kiếm
                @else
                    Sách mới nhất
                @endif
            </h3>
        </div>
    </div>

    @if($books->count() > 0)
        <!-- Khu Mượn Sách -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-book-reader"></i> Khu Mượn Sách
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($books->take(6) as $book)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="book-card h-100">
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
                                            <h6 class="book-title">{{ $book->ten_sach }}</h6>
                                            <p class="book-author small">
                                                <i class="fas fa-user"></i> {{ $book->tac_gia }}
                                            </p>
                                            <p class="book-category small">
                                                <i class="fas fa-tag"></i> {{ $book->category->ten_the_loai ?? 'Chưa phân loại' }}
                                            </p>
                                            <div class="mt-3">
                                                @auth
                                                    @if($currentReader)
                                                        @php
                                                            $isBorrowed = \App\Models\Borrow::where('book_id', $book->id)
                                                                ->where('trang_thai', 'Dang muon')
                                                                ->exists();
                                                            
                                                            $userBorrowed = \App\Models\Borrow::where('book_id', $book->id)
                                                                ->where('reader_id', $currentReader->id)
                                                                ->where('trang_thai', 'Dang muon')
                                                                ->exists();
                                                        @endphp
                                                        @if($userBorrowed)
                                                            <button class="btn btn-warning btn-sm w-100" disabled>
                                                                <i class="fas fa-check"></i> Đã mượn
                                                            </button>
                                                        @elseif($isBorrowed)
                                                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                                                <i class="fas fa-times"></i> Đã được mượn
                                                            </button>
                                                        @else
                                                            <button class="btn btn-success btn-sm borrow-details-btn w-100" 
                                                                    data-book-id="{{ $book->id }}" 
                                                                    data-book-title="{{ $book->ten_sach }}"
                                                                    data-book-author="{{ $book->tac_gia }}"
                                                                    data-book-publisher="{{ $book->nha_xuat_ban }}"
                                                                    data-book-year="{{ $book->nam_xuat_ban }}"
                                                                    data-book-pages="{{ $book->so_trang }}"
                                                                    data-book-category="{{ $book->category->ten_the_loai ?? 'Chưa phân loại' }}"
                                                                    data-book-available="{{ $book->so_luong_con_lai }}"
                                                                    data-book-description="{{ $book->mo_ta }}"
                                                                    data-book-price="{{ $book->gia ?? 0 }}"
                                                                    data-book-rating="{{ $book->danh_gia_trung_binh ?? 4.6 }}"
                                                                    data-book-sales="{{ $book->so_luong_ban ?? 78 }}"
                                                                    data-book-views="{{ $book->so_luot_xem ?? 1800 }}">
                                                                <i class="fas fa-book"></i> Mượn sách
                                                            </button>
                                                        @endif
                                                    @else
                                                        <button class="btn btn-success btn-sm borrow-details-btn w-100" 
                                                                data-book-id="{{ $book->id }}" 
                                                                data-book-title="{{ $book->ten_sach }}"
                                                                data-book-author="{{ $book->tac_gia }}"
                                                                data-book-publisher="{{ $book->nha_xuat_ban }}"
                                                                data-book-year="{{ $book->nam_xuat_ban }}"
                                                                data-book-pages="{{ $book->so_trang }}"
                                                                data-book-category="{{ $book->category->ten_the_loai ?? 'Chưa phân loại' }}"
                                                                data-book-available="{{ $book->so_luong_con_lai }}"
                                                                data-book-description="{{ $book->mo_ta }}"
                                                                data-book-price="{{ $book->gia ?? 0 }}"
                                                                data-book-rating="{{ $book->danh_gia_trung_binh ?? 4.6 }}"
                                                                data-book-sales="{{ $book->so_luong_ban ?? 78 }}"
                                                                data-book-views="{{ $book->so_luot_xem ?? 1800 }}">
                                                            <i class="fas fa-book"></i> Mượn sách
                                                        </button>
                                                    @endif
                                                @else
                                                    <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm w-100">
                                                        <i class="fas fa-sign-in-alt"></i> Đăng nhập để mượn
                                                    </a>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('books.public') }}" class="btn btn-outline-success">
                                <i class="fas fa-list"></i> Xem tất cả sách có thể mượn
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Khu Mua Sách -->
        <div class="row">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-shopping-cart"></i> Khu Mua Sách
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @forelse($purchasableBooks as $book)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="book-card h-100">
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
                                            <h6 class="book-title">{{ $book->ten_sach }}</h6>
                                            <p class="book-author small">
                                                <i class="fas fa-user"></i> {{ $book->tac_gia }}
                                            </p>
                                            <p class="book-price text-primary fw-bold">
                                                <i class="fas fa-tag"></i> {{ number_format($book->gia, 0, ',', '.') }} VNĐ
                                            </p>
                                            <div class="book-rating mb-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($book->danh_gia_trung_binh))
                                                        <i class="fas fa-star text-warning"></i>
                                                    @elseif($i - 0.5 <= $book->danh_gia_trung_binh)
                                                        <i class="fas fa-star-half-alt text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-warning"></i>
                                                    @endif
                                                @endfor
                                                <small class="text-muted ms-1">({{ $book->danh_gia_trung_binh }})</small>
                                            </div>
                                            <div class="book-stats small text-muted mb-2">
                                                <i class="fas fa-shopping-cart"></i> {{ $book->so_luong_ban }} lượt mua
                                                <span class="ms-2">
                                                    <i class="fas fa-eye"></i> {{ $book->so_luot_xem }} lượt xem
                                                </span>
                                            </div>
                                            <div class="mt-3">
                                                <button class="btn btn-primary btn-sm buy-details-btn w-100" 
                                                            data-book-id="{{ $book->id }}" 
                                                        data-book-title="{{ $book->ten_sach }}"
                                                        data-book-description="{{ $book->mo_ta }}"
                                                        data-book-price="{{ $book->gia }}"
                                                        data-book-author="{{ $book->tac_gia }}"
                                                        data-book-publisher="{{ $book->nha_xuat_ban }}"
                                                        data-book-year="{{ $book->nam_xuat_ban }}"
                                                        data-book-pages="{{ $book->so_trang }}"
                                                        data-book-format="{{ $book->dinh_dang }}"
                                                        data-book-size="{{ $book->formatted_file_size }}">
                                                        <i class="fas fa-shopping-cart"></i> Mua sách
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-book fa-3x mb-3"></i>
                                        <h5>Chưa có sách nào để bán</h5>
                                        <p>Chúng tôi đang cập nhật thêm sách mới. Vui lòng quay lại sau!</p>
                                </div>
                        </div>
                            @endforelse
                        </div>
                        @if($purchasableBooks->count() > 0)
                        <div class="text-center mt-3">
                            <a href="{{ route('purchasable-books.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> Xem tất cả sách có thể mua
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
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

<!-- Modal xác nhận mượn sách -->
<div class="modal fade" id="borrowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận mượn sách</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn mượn sách <strong id="bookTitle"></strong>?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Lưu ý:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Thời gian mượn: 14 ngày</li>
                        <li>Hạn trả: <span id="dueDate"></span></li>
                        <li>Có thể gia hạn tối đa 2 lần</li>
                        <li>Trả sách muộn sẽ bị phạt</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-success" id="confirmBorrow">
                    <i class="fas fa-book"></i> Xác nhận mượn
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal gia hạn mượn sách -->
<div class="modal fade" id="extendModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gia hạn mượn sách</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn gia hạn mượn sách <strong id="extendBookTitle"></strong>?</p>
                <div class="mb-3">
                    <label class="form-label">Số ngày gia hạn:</label>
                    <select id="extendDays" class="form-control">
                        <option value="7">7 ngày</option>
                        <option value="14">14 ngày</option>
                    </select>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Lưu ý:</strong> Bạn có thể gia hạn tối đa 2 lần cho mỗi cuốn sách.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-info" id="confirmExtend">
                    <i class="fas fa-clock"></i> Gia hạn
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal chi tiết sách mượn -->
<div class="modal fade" id="borrowBookDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết sách mượn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="book-image-large text-center">
                            <img id="borrowDetailBookImage" src="" alt="" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 id="borrowDetailBookTitle"></h4>
                        <p class="text-muted mb-2">
                            <i class="fas fa-user"></i> <strong>Tác giả:</strong> <span id="borrowDetailBookAuthor"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-building"></i> <strong>Nhà xuất bản:</strong> <span id="borrowDetailBookPublisher"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar"></i> <strong>Năm xuất bản:</strong> <span id="borrowDetailBookYear"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-file"></i> <strong>Số trang:</strong> <span id="borrowDetailBookPages"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-tag"></i> <strong>Thể loại:</strong> <span id="borrowDetailBookCategory"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-book"></i> <strong>Số lượng có sẵn:</strong> <span id="borrowDetailBookAvailable"></span>
                        </p>
                        
                        <!-- Thông tin giá và đánh giá -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-tag text-primary me-2"></i>
                                <span class="text-primary fw-bold" id="borrowDetailBookPrice"></span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <div class="rating me-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <span class="text-muted" id="borrowDetailBookRating">(4.60)</span>
                            </div>
                            
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shopping-cart text-muted me-1"></i>
                                    <span class="text-muted" id="borrowDetailBookSales">78 lượt mua</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-muted me-1"></i>
                                    <span class="text-muted" id="borrowDetailBookViews">1800 lượt xem</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <h6>Mô tả:</h6>
                            <p id="borrowDetailBookDescription" class="text-muted"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-success" id="borrowFromDetails">
                    <i class="fas fa-book"></i> Mượn sách
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal chi tiết sách mua -->
<div class="modal fade" id="bookDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết sách</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="book-image-large text-center">
                            <img id="detailBookImage" src="" alt="" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 id="detailBookTitle"></h4>
                        <p class="text-muted mb-2">
                            <i class="fas fa-user"></i> <strong>Tác giả:</strong> <span id="detailBookAuthor"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-building"></i> <strong>Nhà xuất bản:</strong> <span id="detailBookPublisher"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-calendar"></i> <strong>Năm xuất bản:</strong> <span id="detailBookYear"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-file"></i> <strong>Số trang:</strong> <span id="detailBookPages"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-file-alt"></i> <strong>Định dạng:</strong> <span id="detailBookFormat"></span>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-weight"></i> <strong>Kích thước:</strong> <span id="detailBookSize"></span>
                        </p>
                        <div class="mb-3">
                            <h5 class="text-primary" id="detailBookPrice"></h5>
                        </div>
                        <div class="mb-3">
                            <h6>Mô tả:</h6>
                            <p id="detailBookDescription" class="text-muted"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="buyFromDetails">
                    <i class="fas fa-shopping-cart"></i> Mua sách
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal mua sách -->
<div class="modal fade" id="buyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mua sách</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn mua sách <strong id="buyBookTitle"></strong>?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Thông tin mua sách:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Sau khi mua, bạn sẽ sở hữu sách vĩnh viễn</li>
                        <li>Có thể đọc offline mọi lúc</li>
                        <li>Không giới hạn thời gian sử dụng</li>
                        <li>Hỗ trợ đọc trên nhiều thiết bị</li>
                    </ul>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phương thức thanh toán:</label>
                    <select id="paymentMethod" class="form-control">
                        <option value="credit_card">Thẻ tín dụng</option>
                        <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                        <option value="momo">Ví MoMo</option>
                        <option value="zalopay">Ví ZaloPay</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="confirmBuy">
                    <i class="fas fa-shopping-cart"></i> Xác nhận mua
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast thông báo -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="borrowToast" class="toast" role="alert">
        <div class="toast-header">
            <i class="fas fa-book text-success me-2"></i>
            <strong class="me-auto">Thông báo</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage">
            <!-- Nội dung thông báo sẽ được thêm vào đây -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded'); // Debug
    
    let currentBookId = null;
    let currentBorrowId = null;
    
    // Đợi một chút để đảm bảo tất cả elements đã được render
    setTimeout(() => {
    const borrowModal = new bootstrap.Modal(document.getElementById('borrowModal'));
    const extendModal = new bootstrap.Modal(document.getElementById('extendModal'));
    const buyModal = new bootstrap.Modal(document.getElementById('buyModal'));
        
        // Khởi tạo modal chi tiết với kiểm tra
        const bookDetailsElement = document.getElementById('bookDetailsModal');
        if (!bookDetailsElement) {
            console.error('bookDetailsModal element not found');
        }
        const bookDetailsModal = new bootstrap.Modal(bookDetailsElement);
        
        // Khởi tạo modal chi tiết sách mượn
        const borrowBookDetailsElement = document.getElementById('borrowBookDetailsModal');
        if (!borrowBookDetailsElement) {
            console.error('borrowBookDetailsModal element not found');
        } else {
            console.log('borrowBookDetailsModal element found:', borrowBookDetailsElement);
        }
        const borrowBookDetailsModal = new bootstrap.Modal(borrowBookDetailsElement);
        
    const borrowToast = new bootstrap.Toast(document.getElementById('borrowToast'));

        console.log('Modals initialized:', {borrowModal, extendModal, buyModal, bookDetailsModal, borrowBookDetailsModal});
        
        // Lưu các modal vào window để có thể truy cập từ event handlers
        window.borrowModal = borrowModal;
        window.extendModal = extendModal;
        window.buyModal = buyModal;
        window.bookDetailsModal = bookDetailsModal;
        window.borrowBookDetailsModal = borrowBookDetailsModal;
        window.borrowToast = borrowToast;
        
        initializeEventHandlers();
    }, 100);
    
    // Load số lượng giỏ hàng ban đầu
    loadCartCount();
    
    function initializeEventHandlers() {
        console.log('Initializing event handlers'); // Debug

    // Xử lý click nút mượn sách - hiển thị chi tiết trước
    document.addEventListener('click', function(e) {
        if (e.target.closest('.borrow-details-btn')) {
            e.preventDefault();
            const button = e.target.closest('.borrow-details-btn');
            
            console.log('Borrow details button clicked'); // Debug
            
            const bookId = button.dataset.bookId;
            const bookTitle = button.dataset.bookTitle;
            const bookAuthor = button.dataset.bookAuthor;
            const bookPublisher = button.dataset.bookPublisher;
            const bookYear = button.dataset.bookYear;
            const bookPages = button.dataset.bookPages;
            const bookCategory = button.dataset.bookCategory;
            const bookAvailable = button.dataset.bookAvailable;
            const bookDescription = button.dataset.bookDescription;
            const bookPrice = button.dataset.bookPrice;
            const bookRating = button.dataset.bookRating;
            const bookSales = button.dataset.bookSales;
            const bookViews = button.dataset.bookViews;
            
            // Cập nhật modal chi tiết sách mượn
            document.getElementById('borrowDetailBookTitle').textContent = bookTitle;
            document.getElementById('borrowDetailBookAuthor').textContent = bookAuthor;
            document.getElementById('borrowDetailBookPublisher').textContent = bookPublisher || 'Chưa cập nhật';
            document.getElementById('borrowDetailBookYear').textContent = bookYear || 'Chưa cập nhật';
            document.getElementById('borrowDetailBookPages').textContent = bookPages ? bookPages + ' trang' : 'Chưa cập nhật';
            document.getElementById('borrowDetailBookCategory').textContent = bookCategory;
            document.getElementById('borrowDetailBookAvailable').textContent = bookAvailable + ' cuốn';
            document.getElementById('borrowDetailBookDescription').textContent = bookDescription || 'Chưa có mô tả';
            
            // Cập nhật thông tin giá và đánh giá
            document.getElementById('borrowDetailBookPrice').textContent = new Intl.NumberFormat('vi-VN').format(bookPrice) + ' VNĐ';
            document.getElementById('borrowDetailBookRating').textContent = '(' + bookRating + ')';
            document.getElementById('borrowDetailBookSales').textContent = bookSales + ' lượt mua';
            document.getElementById('borrowDetailBookViews').textContent = bookViews + ' lượt xem';
            
            // Cập nhật rating stars
            updateRatingStars(parseFloat(bookRating));
            
            // Lưu thông tin để mượn sách
            currentBookId = bookId;
            
            // Hiển thị modal chi tiết trước
            console.log('Showing borrow modal'); // Debug
            window.borrowBookDetailsModal.show();
        }
    });

    // Xử lý click nút gia hạn
    document.querySelectorAll('.extend-btn').forEach(button => {
        button.addEventListener('click', function() {
            currentBorrowId = this.dataset.borrowId;
            const bookTitle = this.dataset.bookTitle;
            
            // Cập nhật modal
            document.getElementById('extendBookTitle').textContent = bookTitle;
            
            // Hiển thị modal
            extendModal.show();
        });
    });

    // Xử lý click nút xem chi tiết sách
    document.querySelectorAll('.view-details-btn').forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.dataset.bookId;
            const bookTitle = this.dataset.bookTitle;
            const bookDescription = this.dataset.bookDescription;
            const bookPrice = this.dataset.bookPrice;
            const bookAuthor = this.dataset.bookAuthor;
            const bookPublisher = this.dataset.bookPublisher;
            const bookYear = this.dataset.bookYear;
            const bookPages = this.dataset.bookPages;
            const bookFormat = this.dataset.bookFormat;
            const bookSize = this.dataset.bookSize;
            
            // Cập nhật modal chi tiết
            document.getElementById('detailBookTitle').textContent = bookTitle;
            document.getElementById('detailBookAuthor').textContent = bookAuthor;
            document.getElementById('detailBookPublisher').textContent = bookPublisher || 'Chưa cập nhật';
            document.getElementById('detailBookYear').textContent = bookYear || 'Chưa cập nhật';
            document.getElementById('detailBookPages').textContent = bookPages ? bookPages + ' trang' : 'Chưa cập nhật';
            document.getElementById('detailBookFormat').textContent = bookFormat || 'PDF';
            document.getElementById('detailBookSize').textContent = bookSize || 'Chưa cập nhật';
            document.getElementById('detailBookPrice').textContent = new Intl.NumberFormat('vi-VN').format(bookPrice) + ' VNĐ';
            document.getElementById('detailBookDescription').textContent = bookDescription || 'Chưa có mô tả';
            
            // Lưu thông tin để mua sách
            currentBookId = bookId;
            
            // Hiển thị modal
            bookDetailsModal.show();
        });
    });

    // Xử lý click nút mượn sách từ modal chi tiết
    document.getElementById('borrowFromDetails').addEventListener('click', function() {
        window.borrowBookDetailsModal.hide();
        
        // Tính ngày hạn trả
        const dueDate = new Date();
        dueDate.setDate(dueDate.getDate() + 14);
        const dueDateStr = dueDate.toLocaleDateString('vi-VN');
        
        // Cập nhật modal mượn sách
        document.getElementById('bookTitle').textContent = document.getElementById('borrowDetailBookTitle').textContent;
        document.getElementById('dueDate').textContent = dueDateStr;
        
        // Hiển thị modal mượn sách
        window.borrowModal.show();
    });

    // Xử lý click nút mua sách - hiển thị chi tiết trước
    document.addEventListener('click', function(e) {
        if (e.target.closest('.buy-details-btn')) {
            e.preventDefault();
            const button = e.target.closest('.buy-details-btn');
            
            console.log('Buy details button clicked'); // Debug
            
            const bookId = button.dataset.bookId;
            const bookTitle = button.dataset.bookTitle;
            const bookDescription = button.dataset.bookDescription;
            const bookPrice = button.dataset.bookPrice;
            const bookAuthor = button.dataset.bookAuthor;
            const bookPublisher = button.dataset.bookPublisher;
            const bookYear = button.dataset.bookYear;
            const bookPages = button.dataset.bookPages;
            const bookFormat = button.dataset.bookFormat;
            const bookSize = button.dataset.bookSize;
            
            // Cập nhật modal chi tiết sách mua
            document.getElementById('detailBookTitle').textContent = bookTitle;
            document.getElementById('detailBookAuthor').textContent = bookAuthor;
            document.getElementById('detailBookPublisher').textContent = bookPublisher || 'Chưa cập nhật';
            document.getElementById('detailBookYear').textContent = bookYear || 'Chưa cập nhật';
            document.getElementById('detailBookPages').textContent = bookPages ? bookPages + ' trang' : 'Chưa cập nhật';
            document.getElementById('detailBookFormat').textContent = bookFormat || 'PDF';
            document.getElementById('detailBookSize').textContent = bookSize || 'Chưa cập nhật';
            document.getElementById('detailBookPrice').textContent = new Intl.NumberFormat('vi-VN').format(bookPrice) + ' VNĐ';
            document.getElementById('detailBookDescription').textContent = bookDescription || 'Chưa có mô tả';
            
            // Lưu thông tin để mua sách
            currentBookId = bookId;
            
            // Hiển thị modal chi tiết trước
            console.log('Showing buy modal'); // Debug
            window.bookDetailsModal.show();
        }
    });

    // Xử lý click nút mua sách từ modal chi tiết
    document.getElementById('buyFromDetails').addEventListener('click', function() {
        window.bookDetailsModal.hide();
        window.buyModal.show();
    });

    // Xử lý xác nhận mượn sách
    document.getElementById('confirmBorrow').addEventListener('click', function() {
        if (!currentBookId) return;

        const button = this;
        const originalText = button.innerHTML;
        
        // Hiển thị loading
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        button.disabled = true;

        // Gửi request
        fetch('/borrow-book', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                book_id: currentBookId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hiển thị thông báo thành công
                showToast('success', data.message);
                
                // Reload trang để cập nhật UI
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
                
                // Đóng modal
                borrowModal.hide();
            } else {
                // Hiển thị thông báo lỗi
                showToast('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Có lỗi xảy ra, vui lòng thử lại');
        })
        .finally(() => {
            // Khôi phục button
            button.innerHTML = originalText;
            button.disabled = false;
        });
    });

    // Xử lý xác nhận gia hạn
    document.getElementById('confirmExtend').addEventListener('click', function() {
        if (!currentBorrowId) return;

        const button = this;
        const originalText = button.innerHTML;
        const days = document.getElementById('extendDays').value;
        
        // Hiển thị loading
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        button.disabled = true;

        // Gửi request
        fetch(`/api/borrows/${currentBorrowId}/extend`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                days: parseInt(days)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hiển thị thông báo thành công
                showToast('success', data.message);
                
                // Reload trang để cập nhật UI
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
                
                // Đóng modal
                extendModal.hide();
            } else {
                // Hiển thị thông báo lỗi
                showToast('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Có lỗi xảy ra, vui lòng thử lại');
        })
        .finally(() => {
            // Khôi phục button
            button.innerHTML = originalText;
            button.disabled = false;
        });
    });

    // Xử lý xác nhận mua sách
    document.getElementById('confirmBuy').addEventListener('click', function() {
        if (!currentBookId) return;

        const button = this;
        const originalText = button.innerHTML;
        const paymentMethod = document.getElementById('paymentMethod').value;
        
        // Hiển thị loading
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
        button.disabled = true;

        // Giả lập quá trình mua sách
        setTimeout(() => {
            // Hiển thị thông báo thành công
            showToast('success', 'Mua sách thành công! Sách đã được thêm vào thư viện cá nhân của bạn.');
            
            // Đóng modal
            window.buyModal.hide();
            
            // Khôi phục button
            button.innerHTML = originalText;
            button.disabled = false;
        }, 2000);
    });

    // Hàm hiển thị toast
    function showToast(type, message) {
        const toastElement = document.getElementById('borrowToast');
        const toastMessage = document.getElementById('toastMessage');
        
        // Cập nhật nội dung
        toastMessage.textContent = message;
        
        // Cập nhật màu sắc
        const toastHeader = toastElement.querySelector('.toast-header');
        const icon = toastHeader.querySelector('i');
        
        if (type === 'success') {
            icon.className = 'fas fa-check-circle text-success me-2';
            toastElement.classList.remove('bg-danger');
        } else {
            icon.className = 'fas fa-exclamation-circle text-danger me-2';
            toastElement.classList.add('bg-danger');
        }
        
        // Hiển thị toast
        window.borrowToast.show();
    }
    
    } // Đóng hàm initializeEventHandlers
    
    // Hàm load số lượng giỏ hàng
    function loadCartCount() {
        fetch('/cart/count')
            .then(response => response.json())
            .then(data => {
                updateCartCount(data.count);
            })
            .catch(error => {
                console.error('Error loading cart count:', error);
            });
    }
    
    // Hàm cập nhật số lượng giỏ hàng trong UI
    function updateCartCount(count) {
        const cartBadge = document.getElementById('cart-count');
        if (cartBadge) {
            cartBadge.textContent = count;
            cartBadge.style.display = count > 0 ? 'inline' : 'none';
        }
    }
    
    // Hàm hiển thị toast thông báo
    function showToast(type, message) {
        // Tạo toast element
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        // Thêm vào container toast
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }
        
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        
        // Hiển thị toast
        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Xóa toast sau khi ẩn
        toastElement.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }
    
    // Hàm cập nhật rating stars
    function updateRatingStars(rating) {
        const ratingContainer = document.querySelector('#borrowBookDetailsModal .rating');
        if (!ratingContainer) return;
        
        const stars = ratingContainer.querySelectorAll('i');
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        stars.forEach((star, index) => {
            star.className = 'fas fa-star text-muted'; // Reset to empty
            
            if (index < fullStars) {
                star.className = 'fas fa-star text-warning'; // Full star
            } else if (index === fullStars && hasHalfStar) {
                star.className = 'fas fa-star-half-alt text-warning'; // Half star
            }
        });
    }
});
</script>
@endpush
