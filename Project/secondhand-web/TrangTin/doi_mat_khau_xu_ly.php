<?php
session_start();
include_once  'config.php'; // Kết nối đến cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $user_id = $_SESSION['UserID'];

    // Check if user is logged in
    if (!isset($user_id)) {
        echo "<script>alert('Bạn cần đăng nhập để thực hiện chức năng này!');</script>";
        exit;
    }

    // Fetch the current password from the database
    $query = "SELECT Password FROM tbl_users WHERE UserID = ?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['Password'];

        // Verify the old password
        if (password_verify($old_password, $hashed_password)) {
            // Hash the new password
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $update_query = "UPDATE tbl_users SET Password = ? WHERE UserID = ?";
            $update_stmt = $connect->prepare($update_query);
            $update_stmt->bind_param("si", $new_hashed_password, $user_id);

            if ($update_stmt->execute()) {
                echo "<script>alert('Mật khẩu đã được cập nhật thành công!'); window.history.back();</script>";
            } else {
                echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại sau!'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Mật khẩu cũ không đúng!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Người dùng không tồn tại!'); window.history.back();</script>";
    }

    $stmt->close();
    $connect->close();
} else {
    echo "<script>alert('Phương thức không hợp lệ!');</script>";
}
?>