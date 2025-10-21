<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Quản Lý Thư Viện')</title>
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
            display: block;
            text-decoration: none;
            color: white;
        }
        
        .sidebar-menu .menu-item:hover {
            background-color: #495057;
            color: white;
            text-decoration: none;
        }
        
        .sidebar-menu .menu-item.active {
            background-color: #007bff;
        }
        
        .sidebar-menu .menu-item i {
            margin-right: 10px;
            width: 20px;
        }
        
        .submenu {
            background-color: #2c3e50;
            padding-left: 0;
        }
        
        .submenu-item {
            display: block;
            padding: 12px 20px 12px 50px;
            color: #bdc3c7;
            text-decoration: none;
            border-bottom: 1px solid #34495e;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .submenu-item:hover {
            background-color: #34495e;
            color: white;
            text-decoration: none;
        }
        
        .submenu-item.active {
            background-color: #3498db;
            color: white;
        }
        
        .submenu-item i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }
        
        .sidebar-menu .menu-item .arrow {
            float: right;
            margin-top: 2px;
            transition: transform 0.3s;
        }
        
        .sidebar-menu .menu-item .arrow.rotated {
            transform: rotate(180deg);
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
            justify-content: space-between;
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
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .stats-card.blue { 
            border-left: 5px solid #007bff;
        }
        
        .stats-card.red { 
            border-left: 5px solid #dc3545;
        }
        
        .stats-card.green { 
            border-left: 5px solid #28a745;
        }
        
        .stats-card.yellow { 
            border-left: 5px solid #ffc107;
        }
        
        .stats-card h3 {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stats-card.blue h3 { color: #007bff; }
        .stats-card.red h3 { color: #dc3545; }
        .stats-card.green h3 { color: #28a745; }
        .stats-card.yellow h3 { color: #ffc107; }
        
        .stats-card .number {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #343a40;
            line-height: 1.2;
        }
        
        .stats-card .unit {
            font-size: 14px;
            color: #6c757d;
            font-weight: 500;
        }
        
        .stats-card .refresh-btn {
            background: none;
            border: 2px solid;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stats-card.blue .refresh-btn {
            color: #007bff;
            border-color: #007bff;
        }
        
        .stats-card.blue .refresh-btn:hover {
            background: #007bff;
            color: white;
        }
        
        .stats-card.red .refresh-btn {
            color: #dc3545;
            border-color: #dc3545;
        }
        
        .stats-card.red .refresh-btn:hover {
            background: #dc3545;
            color: white;
        }
        
        .stats-card.green .refresh-btn {
            color: #28a745;
            border-color: #28a745;
        }
        
        .stats-card.green .refresh-btn:hover {
            background: #28a745;
            color: white;
        }
        
        .stats-card.yellow .refresh-btn {
            color: #ffc107;
            border-color: #ffc107;
        }
        
        .stats-card.yellow .refresh-btn:hover {
            background: #ffc107;
            color: #212529;
        }
        
        .stats-card .stats-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 32px;
            opacity: 0.3;
            transition: all 0.3s ease;
        }
        
        .stats-card.blue .stats-icon {
            color: #007bff;
        }
        
        .stats-card.red .stats-icon {
            color: #dc3545;
        }
        
        .stats-card.green .stats-icon {
            color: #28a745;
        }
        
        .stats-card.yellow .stats-icon {
            color: #ffc107;
        }
        
        .stats-card:hover .stats-icon {
            opacity: 0.6;
            transform: scale(1.1);
        }
        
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
        
        .admin-table {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        /* Button Styles for Admin */
        .btn-group .btn {
            margin: 0 2px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .btn-group .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8, #138496);
            border: none;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            border: none;
            color: #212529;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
        }
        
        /* Table Enhancement */
        .table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #e9ecef;
        }
        
        /* Search Form Enhancement */
        .admin-table form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .admin-table .form-control,
        .admin-table .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .admin-table .form-control:focus,
        .admin-table .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .admin-table .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .admin-table .btn-success:hover {
            background: linear-gradient(135deg, #218838, #1ea085);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        
        .admin-table .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .admin-table .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268, #495057);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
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
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                Quản trị hệ thống
            </a>
            
            <div style="padding: 15px 20px; font-weight: bold; color: #adb5bd;">
                CHỨC NĂNG ỨNG DỤNG
            </div>
            
            <a href="{{ route('admin.categories.index') }}" class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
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
            
        <a href="{{ route('admin.authors.index') }}" class="menu-item {{ request()->routeIs('admin.authors.*') ? 'active' : '' }}">
            <i class="fas fa-user-edit"></i>
            Quản lý Tác giả
            <i class="fas fa-chevron-right arrow"></i>
        </a>
            
            <div class="menu-item" onclick="toggleSubmenu('books-submenu')">
                <i class="fas fa-books"></i>
                Quản lý Sách Tổng hợp
                <i class="fas fa-chevron-down arrow" id="books-arrow"></i>
            </div>
            
            <div id="books-submenu" class="submenu" style="display: none;">
                <a href="{{ route('admin.books.unified') }}" class="submenu-item {{ request()->routeIs('admin.books.unified') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    Tổng quan
                </a>
                <a href="{{ route('admin.books.index') }}" class="submenu-item {{ request()->routeIs('admin.books.*') && !request()->routeIs('admin.books.unified') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    Quản lý Sách Mượn
                </a>
                <a href="{{ route('admin.purchasable-books.index') }}" class="submenu-item {{ request()->routeIs('admin.purchasable-books.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i>
                    Quản lý Sách Mua
                </a>
            </div>
            
            <div class="menu-item">
                <i class="fas fa-user-tie"></i>
                Quản lý Thủ Thư
                <i class="fas fa-chevron-right arrow"></i>
            </div>
            
            <a href="{{ route('admin.borrows.index') }}" class="menu-item {{ request()->routeIs('admin.borrows.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                Quản lý Mượn Sách
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <a href="{{ route('admin.borrows.dashboard') }}" class="menu-item {{ request()->routeIs('admin.borrows.dashboard*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                Dashboard Mượn Sách
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <a href="{{ route('admin.notifications.index') }}" class="menu-item {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell"></i>
                Quản lý Thông báo
                <i class="fas fa-chevron-right arrow"></i>
            </a>
        @can('view-reports')
        <a href="{{ route('admin.reports.index') }}" class="menu-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i>
            Báo cáo thống kê
            <i class="fas fa-chevron-right arrow"></i>
        </a>
        @endcan
        @can('view-reviews')
        <a href="{{ route('admin.reviews.index') }}" class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <i class="fas fa-star"></i>
            Quản lý đánh giá
            <i class="fas fa-chevron-right arrow"></i>
        </a>
        @endcan
        @can('view-fines')
        <a href="{{ route('admin.fines.index') }}" class="menu-item {{ request()->routeIs('admin.fines.*') ? 'active' : '' }}">
            <i class="fas fa-exclamation-triangle"></i>
            Quản lý phí phạt
            <i class="fas fa-chevron-right arrow"></i>
        </a>
        @endcan
        @can('view-reservations')
        <a href="{{ route('admin.reservations.index') }}" class="menu-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i>
            Quản lý Đặt trước
            <i class="fas fa-chevron-right arrow"></i>
        </a>
        @endcan
        </div>
        
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Bar -->
        <div class="header-bar">
            <div>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
            <div>
                @auth
                    <span class="text-muted me-3">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                @endauth
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle submenu function
        function toggleSubmenu(submenuId) {
            const submenu = document.getElementById(submenuId);
            const arrow = document.getElementById(submenuId.replace('-submenu', '-arrow'));
            
            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
                arrow.classList.add('rotated');
            } else {
                submenu.style.display = 'none';
                arrow.classList.remove('rotated');
            }
        }
        
        // Auto-expand submenu if current page is in submenu
        document.addEventListener('DOMContentLoaded', function() {
            // Check if current page is in books submenu
            if (window.location.pathname.includes('/admin/books') || 
                window.location.pathname.includes('/admin/purchasable-books')) {
                const submenu = document.getElementById('books-submenu');
                const arrow = document.getElementById('books-arrow');
                if (submenu) {
                    submenu.style.display = 'block';
                    arrow.classList.add('rotated');
                }
            }
        });
        
        // Scroll to top when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to top immediately when page loads
            window.scrollTo(0, 0);
            
            // Scroll to top when form is submitted
            document.querySelectorAll('form').forEach(function(form) {
                form.addEventListener('submit', function() {
                    setTimeout(function() {
                        window.scrollTo(0, 0);
                    }, 100);
                });
            });
            
            // Scroll to top when clicking any link that might reload the page
            document.querySelectorAll('a[href]').forEach(function(link) {
                link.addEventListener('click', function() {
                    setTimeout(function() {
                        window.scrollTo(0, 0);
                    }, 100);
                });
            });
        });
        
        // Additional scroll to top for page refresh
        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
        
        // Scroll to top when page is shown (for back/forward navigation)
        window.addEventListener('pageshow', function() {
            window.scrollTo(0, 0);
        });
    </script>
    
    @yield('scripts')
</body>
</html>