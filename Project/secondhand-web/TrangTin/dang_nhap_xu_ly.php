<?php
// Kết nối đến cơ sở dữ liệu
include_once 'config.php'; 

// Lấy dữ liệu từ form đăng nhập
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Kiểm tra dữ liệu đầu vào
    if (empty($userName) || empty($password)) {
        echo "Vui lòng nhập đầy đủ thông tin.";
        exit;
    }

    // Truy vấn kiểm tra UserName
    $sql = "SELECT UserID, UserName, Password, Role, FullName FROM tbl_users WHERE UserName = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("s", $userName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Kiểm tra mật khẩu
        if (password_verify($password, $user['Password'])) {
            // Đăng nhập thành công
            session_start();
            $_SESSION['UserID'] = $user['UserID'];
            $_SESSION['FullName'] = $user['FullName'];

            // Kiểm tra giỏ hàng của khách hàng
            $userID = $user['UserID'];
            $checkOrderSql = "SELECT OrderID FROM tbl_orders WHERE UserID = ? AND Status = 'Pending'";
            $checkOrderStmt = $connect->prepare($checkOrderSql);
            $checkOrderStmt->bind_param("i", $userID);
            $checkOrderStmt->execute();
            $orderResult = $checkOrderStmt->get_result();

            if ($orderResult->num_rows > 0) {
                // Nếu có giỏ hàng Pending, tạo session OrderID
                $order = $orderResult->fetch_assoc();
                $_SESSION['OrderID'] = $order['OrderID'];
            } else {
                // Nếu không có giỏ hàng Pending, tạo giỏ hàng mới với TotalAmount = 0
                $insertOrderSql = "INSERT INTO tbl_orders (OrderDate, UserID, Status, TotalAmount) VALUES (NOW(), ?, 'Pending', 0)";
                $insertOrderStmt = $connect->prepare($insertOrderSql);
                $insertOrderStmt->bind_param("i", $userID);
                $insertOrderStmt->execute();

                // Lấy OrderID vừa tạo và lưu vào session
                $_SESSION['OrderID'] = $connect->insert_id;
                $insertOrderStmt->close();
            }

            $checkOrderStmt->close();

            echo "Đăng nhập thành công!";
            // Chuyển hướng đến trang chính
            header("Location: index.php");
            exit;
        } else {
            // Mật khẩu không đúng
            echo "<script>alert('Tên đăng nhập hoặc mật khẩu không đúng!'); window.history.back();</script>";
        }
    } else {
        // Không tìm thấy UserName
        echo "<script>alert('Tên đăng nhập hoặc mật khẩu không đúng!'); window.history.back();</script>";
    }

    $stmt->close();
}

$connect->close();
?>