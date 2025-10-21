@extends('layouts.admin')

@section('title', 'Dashboard - Quản Lý Thư Viện')

@section('content')
<h2 style="margin-bottom: 30px; color: #343a40;">Màn Hình Quản Trị Hệ Thống</h2>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stats-card blue">
            <i class="fas fa-book-open stats-icon"></i>
            <h3>TỔNG SỐ SÁCH ĐANG CÓ TRONG HỆ THỐNG</h3>
            <div class="number">{{ $totalBooks }} <span class="unit">Quyển</span></div>
            <button class="refresh-btn" onclick="refreshData('books')">Làm mới dữ liệu</button>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card red">
            <i class="fas fa-users stats-icon"></i>
            <h3>TỔNG SỐ ĐỌC GIẢ ĐANG CÓ TRONG HỆ THỐNG</h3>
            <div class="number">{{ $totalReaders }} <span class="unit">Đọc giả</span></div>
            <button class="refresh-btn" onclick="refreshData('readers')">Làm mới dữ liệu</button>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card green">
            <i class="fas fa-exchange-alt stats-icon"></i>
            <h3>TỔNG SỐ ĐỌC GIẢ ĐANG MƯỢN SÁCH</h3>
            <div class="number">{{ $totalBorrowingReaders }} <span class="unit">Đọc giả</span></div>
            <button class="refresh-btn" onclick="refreshData('borrowing')">Làm mới dữ liệu</button>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card yellow">
            <i class="fas fa-user-tie stats-icon"></i>
            <h3>TỔNG SỐ THỦ THƯ CÓ TRONG HỆ THỐNG</h3>
            <div class="number">{{ $totalLibrarians }} <span class="unit">Thủ thư</span></div>
            <button class="refresh-btn" onclick="refreshData('librarians')">Làm mới dữ liệu</button>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row">
    <div class="col-md-6">
        <div class="chart-container">
            <div class="chart-title">Báo Cáo Số Lượng Thể Loại Sách</div>
            <canvas id="horizontalChart" width="400" height="200"></canvas>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="chart-container">
            <div class="chart-title">Báo Cáo Số Lượng Thể Loại Sách</div>
            <canvas id="verticalChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Refresh data function
    function refreshData(type) {
        // Show loading state
        const btn = event.target;
        const originalText = btn.textContent;
        btn.textContent = 'Đang tải...';
        btn.disabled = true;
        
        // Simulate refresh (in real app, you'd make an AJAX call)
        setTimeout(() => {
            btn.textContent = originalText;
            btn.disabled = false;
            location.reload(); // Refresh the page
        }, 1000);
    }
    
    // Dữ liệu từ Laravel
    const categoryData = @json($categoryStats);
    const labels = categoryData.map(item => item.ten_the_loai);
    const data = categoryData.map(item => item.books_count);
    const maxValue = Math.max(...data) + 1;
    
    // Horizontal Bar Chart
    const horizontalCtx = document.getElementById('horizontalChart').getContext('2d');
    new Chart(horizontalCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số lượng',
                data: data,
                backgroundColor: '#17a2b8',
                borderColor: '#17a2b8',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: maxValue
                }
            }
        }
    });
    
    // Vertical Bar Chart
    const verticalCtx = document.getElementById('verticalChart').getContext('2d');
    new Chart(verticalCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số lượng',
                data: data,
                backgroundColor: '#17a2b8',
                borderColor: '#17a2b8',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: maxValue
                }
            }
        }
    });
</script>
@endsection
