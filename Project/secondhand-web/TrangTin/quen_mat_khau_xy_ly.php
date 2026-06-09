<?php
// Include database connection
include_once 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = trim($_POST['email']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);


    // if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //     die("Email không hợp lệ.");
    // }

    

    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Check if the email exists in the database
    $query = "SELECT * FROM tbl_users WHERE Email = ?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Email không tồn tại trong hệ thống.'); window.history.back();</script>";
        exit;
    }

    if ($new_password !== $confirm_password) {
        echo "<script>alert('Mật khẩu mới và xác nhận mật khẩu không khớp.'); window.history.back();</script>";
        exit;
    }

    // Update the password in the database
    $update_query = "UPDATE tbl_users SET Password = ? WHERE Email = ?";
    $update_stmt = $connect->prepare($update_query);
    $update_stmt->bind_param("ss", $hashed_password, $email);

    if ($update_stmt->execute()) {
        echo "<script>
                    alert('Mật khẩu đã được cập nhật thành công.');
                    window.location.href = 'index.php?do=dang_nhap';
                </script>";

    } else {
        echo "<script>alert('Có lỗi xảy ra khi cập nhật mật khẩu.'); window.history.back();</script>";
    }

    // Close statements and connection
    $stmt->close();
    $update_stmt->close();
    $connect->close();
}
?>