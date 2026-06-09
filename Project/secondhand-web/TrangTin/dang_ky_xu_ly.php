<?php
// Kết nối đến cơ sở dữ liệu
include_once 'config.php'; // Thay đổi đường dẫn nếu cần thiết

// Kiểm tra nếu dữ liệu được gửi từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $fullName = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $userName = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Kiểm tra dữ liệu đầu vào
    if (empty($fullName) || empty($userName) || empty($password)) {
        die("Vui lòng điền đầy đủ thông tin.");
    }

    // Kiểm tra trùng lặp email, số điện thoại và tên đăng nhập
    $checkSql = "SELECT * FROM tbl_users WHERE Email = ? OR Phone = ? OR Username = ?";
    $checkStmt = $connect->prepare($checkSql);

    if ($checkStmt) {
        $checkStmt->bind_param("sss", $email, $phone, $userName);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email, số điện thoại hoặc tên đăng nhập đã tồn tại!'); window.history.back();</script>";
            exit;
        }

        $checkStmt->close();
    } else {
        die("Lỗi: " . $connect->error);
    }

    // Mã hóa mật khẩu
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Thêm người dùng vào bảng tbl_users
    $sql = "INSERT INTO tbl_users (Fullname, Email, Phone, Address, Username, Password, Role, `Key`) VALUES (?, ?, ?, ?, ?, ?, 2, 0)";
    $stmt = $connect->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssss", $fullName, $email, $phone, $address, $userName, $hashedPassword);

        if ($stmt->execute()) {
            echo "<script>alert('Đăng ký thành công!'); window.history.back();</script>";
        } else {
            echo "Lỗi: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Lỗi: " . $connect->error;
    }
}

$connect->close();
?>
