<?php
session_start();
$conn = new mysqli("localhost", "root", "", "game-website");

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Cổ Điển</title>
    <link rel="stylesheet" href="trang-chu.css">
    <script src="trang-chu.js"></script>
</head>
<body>

<header>
    <h1>gamevui24h.com</h1>
    <div class="auth-buttons">
        <?php if (isset($_SESSION['username'])): ?>
            <div class="dropdown">
                <button onclick="toggleDropdown()" class="dropbtn">
                    Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </button>
                <div id="myDropdown" class="dropdown-content">
                    <a href="/game-website/user/tai-khoan.php">Tài Khoản</a>
                    <a href="/game-website/game-yeu-thich/favorite.html">Game Yêu Thích</a>
                    <a href="/game-website/dang-xuat.php">Đăng xuất</a>
                </div>
            </div>
        <?php else: ?>
            <a href="/game-website/dang-nhap/dang-nhap.php">
                <button class="login">Đăng nhập</button>
            </a>
        <?php endif; ?>
    </div>
</header>

<div class="main-content">
    <!-- Game Container -->
    <div class="game-container">
        <div class="game-card">
            <a href="/game-website/game/Pacman/pacman.html">Pac-Man</a>
            <img src="/game-website/game/image/pacman.jpg" alt="Pac-Man">
        </div>

        <div class="game-card">
            <a href="/game-website/game/Tetris/tetris.php">Tetris</a>
            <img src="/game-website/game/image/tetris.jpg" alt="Tetris">
        </div>

        <div class="game-card">
            <a href="/game-website/game/Snake/snake.html">Snake</a>
            <img src="/game-website/game/image/snake.jpg" alt="Snake">
        </div>
    </div>

    <!-- Leaderboard -->
    <div class="leaderboard">
        <h2>Bảng Xếp Hạng</h2>
        <?php
            // Truy vấn lấy bảng xếp hạng, loại bỏ tài khoản admin
            $sql = "SELECT username, pacman_score FROM users WHERE role != 'admin' ORDER BY pacman_score DESC LIMIT 10";
            $result = $conn->query($sql);

            // Hiển thị bảng xếp hạng Pacman
            echo "<h3>Pacman</h3>";
            while ($row = $result->fetch_assoc()) {
                echo htmlspecialchars($row['username']) . "; điểm: " . $row['pacman_score'] . "<br>";
            }

            // Truy vấn bảng xếp hạng Snake
            $sql = "SELECT username, snake_score FROM users WHERE role != 'admin' ORDER BY snake_score DESC LIMIT 10";
            $result = $conn->query($sql);

            // Hiển thị bảng xếp hạng Snake
            echo "<h3>Snake</h3>";
            while ($row = $result->fetch_assoc()) {
                echo htmlspecialchars($row['username']) . "; điểm: " . $row['snake_score'] . "<br>";
            }

            // Truy vấn bảng xếp hạng Tetris
            $sql = "SELECT username, tetris_score FROM users WHERE role != 'admin' ORDER BY tetris_score DESC LIMIT 10";
            $result = $conn->query($sql);

            // Hiển thị bảng xếp hạng Tetris
            echo "<h3>Tetris</h3>";
            while ($row = $result->fetch_assoc()) {
                echo htmlspecialchars($row['username']) . "; điểm: " . $row['tetris_score'] . "<br>";
            }
        ?>
    </div>
</div>

    <h2>Quảng cáo</h2>
    <div class="ads-container">
        <div class="ads">Quảng cáo 1</div>
        <div class="ads">Quảng cáo 2</div>
        <div class="ads">Quảng cáo 3</div>
        <div class="ads">Quảng cáo 4</div>
    </div>
</div>


<!-- Footer -->
<div class="footer">
    &copy; 2025 Game Cổ Điển. All rights reserved.
</div>
</body>
</html>
