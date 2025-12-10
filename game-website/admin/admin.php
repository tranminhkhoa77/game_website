<?php
session_start(); // Bắt đầu session

// Kiểm tra xem đã đăng nhập và có phải là admin không
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    // Nếu chưa đăng nhập hoặc không phải admin
    echo "<script>alert('Bạn không có quyền truy cập do chưa đăng nhập!');</script>";
    echo "<script>window.location.href = '/game-website/dang-nhap/dang-nhap.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị Game</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <!-- Header -->
    <div class="header">
         <a href="trang-chu.html"><img src="" height="50px" width="auto" alt=""></a>
        
        <!-- Avatar + Menu Dropdown -->
        <div class="admin-menu">
            <img src="" alt="Admin Avatar" class="admin-avatar">
            <div class="dropdown">
                <a href="trang-chu.html">Trang chủ</a>
                <a href="admin.html">Quản trị</a>
                <a href="/game-website/dang-xuat.php">Đăng xuất</a>
            </div>
        </div>
    </div>

    <!-- Bố cục chính -->
    <div class="container">
        <!-- Menu quản lý -->
        <div class="menu">
            <h3>Quản lý</h3>
            <ul>
                <li onclick="showSection('game')">Thêm/Sửa/Xóa Game</li>
                <li onclick="showSection('players')">Quản lý Người chơi</li>
                <li onclick="showSection('settings')">Cấu hình Hệ thống</li>
            </ul>
        </div>

        <!-- Khu vực nội dung -->
        <div class="content">
            <h2>Thống kê hệ thống</h2>
            <div class="stats">
                <div class="stat-box">
                    <h3>10</h3>
                    <p>Game đang hoạt động</p>
                </div>
                <div class="stat-box">
                    <h3>500+</h3>
                    <p>Người chơi đăng ký</p>
                </div>
                <div class="stat-box">
                    <h3>99%</h3>
                    <p>Uptime hệ thống</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2025 Lê Quốc Khánh. All rights reserved.</p>
    </div>

    <script>
        function showSection(section) {
            alert("Chức năng " + section + " sẽ được cập nhật!");
        }
    </script>

</body>
</html>
