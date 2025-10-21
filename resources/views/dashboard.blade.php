<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Thư Viện</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background-color: #343a40;
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #495057;
            text-align: center;
        }
        
        .sidebar-header h4 {
            margin: 0;
            color: white;
            font-weight: bold;
        }
        
        .sidebar-menu {
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu .menu-item {
            padding: 15px 20px;
            border-bottom: 1px solid #495057;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .sidebar-menu .menu-item:hover {
            background-color: #495057;
        }
        
        .sidebar-menu .menu-item.active {
            background-color: #007bff;
        }
        
        .sidebar-menu .menu-item i {
            margin-right: 10px;
            width: 20px;
        }
        
        .sidebar-menu .menu-item .arrow {
            float: right;
            margin-top: 2px;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 0;
        }
        
        .header-bar {
            background-color: #e9ecef;
            padding: 10px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .header-bar i {
            margin: 0 10px;
            font-size: 18px;
            color: #6c757d;
        }
        
        .content-area {
            padding: 30px;
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid;
        }
        
        .stats-card.blue { border-left-color: #007bff; }
        .stats-card.red { border-left-color: #dc3545; }
        .stats-card.green { border-left-color: #28a745; }
        .stats-card.yellow { border-left-color: #ffc107; }
        
        .stats-card h3 {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .stats-card .number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .stats-card.blue .number { color: #007bff; }
        .stats-card.red .number { color: #dc3545; }
        .stats-card.green .number { color: #28a745; }
        .stats-card.yellow .number { color: #ffc107; }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .chart-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #343a40;
        }
        
        .collapse-btn {
            position: absolute;
            bottom: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #495057;
            border: none;
            color: white;
            cursor: pointer;
        }
        
        .refresh-btn {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 12px;
            cursor: pointer;
        }
        
        .calendar-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-mobile-alt"></i> QUẢN LÝ THƯ VIỆN</h4>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="menu-item active">
                <i class="fas fa-cog"></i>
                Quản trị hệ thống
            </a>
            
            <div style="padding: 15px 20px; font-weight: bold; color: #adb5bd;">
                CHỨC NĂNG ỨNG DỤNG
            </div>
            
            <a href="{{ route('categories.index') }}" class="menu-item">
                <i class="fas fa-book"></i>
                Quản lý Thể Loại Sách
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            
            <div class="menu-item">
                <i class="fas fa-building"></i>
                Quản lý Nhà Xuất Bản
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <div class="menu-item">
                <i class="fas fa-university"></i>
                Quản lý Khoa
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <div class="menu-item">
                <i class="fas fa-graduation-cap"></i>
                Quản lý Ngành
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <div class="menu-item">
                <i class="fas fa-users"></i>
                Quản lý Độc giả
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <a href="{{ route('books.index') }}" class="menu-item">
                <i class="fas fa-book-open"></i>
                Quản lý Sách
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            
            <div class="menu-item">
                <i class="fas fa-user-tie"></i>
                Quản lý Thủ Thư
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <div class="menu-item">
                <i class="fas fa-exchange-alt"></i>
                Quản lý Mượn Sách
                <i class="fas fa-chevron-right arrow"></i>
            </div>
        </div>
        
        <button class="collapse-btn">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Bar -->
        <div class="header-bar">
            <i class="fas fa-user"></i>
            <i class="fas fa-bell"></i>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <h2 style="margin-bottom: 30px; color: #343a40;">Màn Hình Quản Trị Hệ Thống</h2>
            
            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stats-card blue">
                        <i class="fas fa-calendar-alt calendar-icon"></i>
                        <h3>TỔNG SỐ SÁCH ĐANG CÓ TRONG HỆ THỐNG</h3>
                        <div class="number">{{ $totalBooks }} Quyển</div>
                        <button class="refresh-btn">Làm mới dữ liệu</button>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card red">
                        <i class="fas fa-calendar-alt calendar-icon"></i>
                        <h3>TỔNG SỐ ĐỌC GIẢ ĐANG CÓ TRONG HỆ THỐNG</h3>
                        <div class="number">{{ $totalReaders }} Đọc giả</div>
                        <button class="refresh-btn">Làm mới dữ liệu</button>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card green">
                        <i class="fas fa-calendar-alt calendar-icon"></i>
                        <h3>TỔNG SỐ ĐỌC GIẢ ĐANG MƯỢN SÁCH</h3>
                        <div class="number">{{ $totalBorrowingReaders }} Đọc giả</div>
                        <button class="refresh-btn">Làm mới dữ liệu</button>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card yellow">
                        <i class="fas fa-calendar-alt calendar-icon"></i>
                        <h3>TỔNG SỐ THỦ THƯ CÓ TRONG HỆ THỐNG</h3>
                        <div class="number">{{ $totalLibrarians }} Thủ thư</div>
                        <button class="refresh-btn">Làm mới dữ liệu</button>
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
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
        
        // Sidebar collapse functionality
        document.querySelector('.collapse-btn').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            
            if (sidebar.style.width === '80px') {
                sidebar.style.width = '280px';
                mainContent.style.marginLeft = '280px';
            } else {
                sidebar.style.width = '80px';
                mainContent.style.marginLeft = '80px';
            }
        });
        
        // Menu item click functionality
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
