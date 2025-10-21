<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Staff Dashboard - Thư Viện Online')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Staff Dashboard for Library Management System" name="description">
    <meta content="Library Management" name="author">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.5rem;
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }

        .staff-badge {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .submenu {
            list-style: none;
            padding-left: 15px;
            display: none;
        }

        .menu-item:hover .submenu {
            display: block;
        }

        .menu-item a {
            text-decoration: none;
            color: white;
        }

        .menu-item a:hover {
            color: #FFD700;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h5 class="navbar-brand mb-0">
                            <i class="fas fa-book-open me-2"></i>
                            Thư Viện
                        </h5>
                        <div class="mt-2">
                            <span class="staff-badge">
                                <i class="fas fa-user-tie me-1"></i>
                                Nhân viên
                            </span>
                        </div>
                    </div>

                    <nav class="nav flex-column px-3">
                        <a class="nav-link {{ request()->routeIs('staff.dashboard*') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.books*') ? 'active' : '' }}" href="{{ route('staff.books.index') }}">
                            <i class="fas fa-book me-2"></i>
                            Quản lý sách
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.readers*') ? 'active' : '' }}" href="{{ route('staff.readers.index') }}">
                            <i class="fas fa-users me-2"></i>
                            Quản lý độc giả
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.borrows*') ? 'active' : '' }}" href="{{ route('staff.borrows.index') }}">
                            <i class="fas fa-hand-holding me-2"></i>
                            Mượn/Trả sách
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.reservations*') ? 'active' : '' }}" href="{{ route('staff.reservations.index') }}">
                            <i class="fas fa-calendar-check me-2"></i>
                            Đặt chỗ
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.reviews*') ? 'active' : '' }}" href="{{ route('staff.reviews.index') }}">
                            <i class="fas fa-star me-2"></i>
                            Đánh giá
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.fines*') ? 'active' : '' }}" href="{{ route('staff.fines.index') }}">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Phạt
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.reports*') ? 'active' : '' }}" href="{{ route('staff.reports.index') }}">
                            <i class="fas fa-chart-bar me-2"></i>
                            Báo cáo
                        </a>

                        <a class="nav-link {{ request()->routeIs('staff.notifications*') ? 'active' : '' }}" href="{{ route('staff.notifications.index') }}">
                            <i class="fas fa-bell me-2"></i>
                            Thông báo
                        </a>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <i class="bi bi-gear"></i> <span>🧑‍💼 Quản trị viên</span>
                            </a>
                            <ul class="submenu">

                                <li><a href="{{ route('staff.index')}}">👤 Quản lý nhân viên</a></li>
                                <li><a href="#">⚙️ Cấu hình hệ thống</a></li>
                            </ul>
                        </li>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Top Navigation -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                        <div class="container-fluid">
                            <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                                <i class="fas fa-bars"></i>
                            </button>

                            <div class="navbar-nav ms-auto">
                                <div class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('profile.edit')}}"><i class="fas fa-user me-2"></i> cập nhật Thông tin nhân viên</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>

                                        <li><a class="dropdown-item" href="{{ route('staff.index')}}"><i></i>Thông tin nhân viên</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>

                    <!-- Page Content -->
                    <div class="container-fluid p-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>

    @yield('scripts')

    <!-- Nút chat hỗ trợ -->
    <div id="admin-chat-bar"
        style="position: fixed; bottom: 20px; left: 20px; 
            background-color: #3B82F6; color: white; 
            border-radius: 30px; padding: 10px 20px; 
            cursor: pointer; font-weight: bold; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.3); 
            z-index: 1000;">
        💬 Chat hỗ trợ
    </div>

    <!-- Hộp chat -->
    <div id="chat-box"
        style="display: none; position: fixed; bottom: 80px; left: 20px; 
            width: 320px; height: 420px; 
            background: #fff; border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
            z-index: 1001; overflow: hidden;">

        <div style="background-color: #3B82F6; color: white; 
                padding: 10px; font-weight: bold;">
            Chat với người dùng
            <span id="close-chat"
                style="float: right; cursor: pointer;">✖</span>
        </div>

        <div id="chat-messages"
            style="height: 300px; padding: 10px; overflow-y: auto;">
            <p style="color: #999;">Chưa có tin nhắn...</p>
        </div>

        <form id="chat-form" style="display: flex; border-top: 1px solid #ddd;">
            <input type="text" id="chat-input" placeholder="Nhập tin nhắn..."
                style="flex: 1; border: none; padding: 10px;">
            <button type="submit"
                style="background: #3B82F6; color: white; 
                       border: none; padding: 10px 15px;">Gửi</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chatBar = document.getElementById('admin-chat-bar');
            const chatBox = document.getElementById('chat-box');
            const closeChat = document.getElementById('close-chat');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatMessages = document.getElementById('chat-messages');

            // Mở hộp chat
            chatBar.addEventListener('click', () => {
                chatBox.style.display = 'block';
                chatBar.style.display = 'none';
            });

            // Đóng hộp chat
            closeChat.addEventListener('click', () => {
                chatBox.style.display = 'none';
                chatBar.style.display = 'block';
            });

            // Gửi tin nhắn
            chatForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const message = chatInput.value.trim();
                if (message !== '') {
                    const msgDiv = document.createElement('div');
                    msgDiv.textContent = "Bạn: " + message;
                    msgDiv.style.marginBottom = '8px';
                    chatMessages.appendChild(msgDiv);
                    chatInput.value = '';
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            });
        });
    </script>
</body>

</html>