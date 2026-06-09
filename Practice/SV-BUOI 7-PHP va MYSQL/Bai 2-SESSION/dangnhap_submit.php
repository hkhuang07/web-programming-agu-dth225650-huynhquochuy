<?php
session_start();
ob_start();
header("Content-type: text/html; charset=utf-8");

$servername = "localhost";
$username = "root";
$password = "vertrigo";
$dbname = "demo_session_nguoidung";

// Kết nối database
$connect = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($connect, "utf8");

// Nếu kết nối lỗi
if ($connect->connect_error) {
    die("Kết nối thất bại: " . $connect->connect_error);
}

// Lấy thông tin từ form
$TenDangNhap = trim($_POST['TenDangNhap']);
$MatKhau = trim($_POST['MatKhau']);

// Kiểm tra nhập liệu
if (empty($TenDangNhap)) {
    echo "Tên đăng nhập không được để trống!";
} elseif (empty($MatKhau)) {
    echo "Mật khẩu không được để trống!";
} else {
    // Mã hóa mật khẩu
    $MatKhau = md5($MatKhau);

    // Dùng Prepared Statement để chống SQL Injection
    $stmt = $connect->prepare("SELECT * FROM tbl_nguoidung WHERE TenDangNhap = ? AND MatKhau = ?");
    $stmt->bind_param("ss", $TenDangNhap, $MatKhau);
    $stmt->execute();
    $danhsach = $stmt->get_result();

    $dong = $danhsach->fetch_array(MYSQLI_ASSOC);

    if ($dong) {
        if ($dong['Khoa'] == 0) {
            // Đăng ký SESSION
            $_SESSION['MaND'] = $dong['MaNguoiDung'];
            $_SESSION['HoVaTen'] = $dong['TenNguoiDung'];
            $_SESSION['QuyenHan'] = $dong['QuyenHan'];

            header("Location: quanly.php");
            exit();
        } else {
            echo "Người dùng đã bị khóa tài khoản!";
        }
    } else {
        echo "Tên đăng nhập hoặc mật khẩu không đúng!<br/>";
        echo "<a href='index.php'>Đăng nhập lại</a>";
    }
}
?>
