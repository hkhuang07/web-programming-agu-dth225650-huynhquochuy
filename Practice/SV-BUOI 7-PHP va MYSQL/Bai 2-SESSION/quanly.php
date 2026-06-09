<?php
session_start();
ob_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý hệ thống</title>
</head>
<body>    
<?php            
if (isset($_SESSION['QuyenHan'])) {
    echo "Xin chào: " . htmlspecialchars($_SESSION['HoVaTen']) . "<br/>";
    echo "<a href='dangxuat.php'>Đăng xuất</a><br/>";

    if ($_SESSION['QuyenHan'] == 1) { // Admin
        echo "<a href='#'>Quản lý người dùng</a><br/>";
        echo "<a href='#'>Quản lý bài viết</a><br/>";
        echo "<a href='#'>Quản lý thay đổi hồ sơ</a><br/>";
        echo "<a href='#'>Sao lưu & Phục hồi Database</a><br/>";
    } else if ($_SESSION['QuyenHan'] == 2) { // User
        echo "<a href='#'>Đăng bài viết</a><br/>";
        echo "<a href='#'>Thay đổi hồ sơ</a><br/>";
    }
} else {
    echo "Bạn chưa đăng nhập!<br/>";
    echo "<a href='index.php'>Đăng nhập</a><br/>";
    exit(); // <-- thêm exit để ngưng luôn nếu chưa đăng nhập
}
?>                    
</body>
</html>
