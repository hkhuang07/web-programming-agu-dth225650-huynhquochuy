<?php


// Check if UserID exists in session
if (!isset($_SESSION['UserID'])) {
    echo "Bạn cần đăng nhập để xem thông tin tài khoản.";
    exit;
}
// Get UserID from session
$userID = $_SESSION['UserID'];
// Query to fetch user information
$sql = "SELECT FullName, Phone, Email, Address, UserName FROM tbl_users WHERE UserID = ?";
$stmt = $connect->prepare($sql);
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
// Check if user exists
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Không tìm thấy thông tin tài khoản.";
    exit;
}

    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>


        .cap_nhat_tai_khoan_form {
            width: 500px;
            margin: 50px auto;
            padding: 20px;
            border: 2px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            margin: 0 auto;
            border-collapse: collapse;
            border-radius: 10px;
        }

        th {
            background-color: #f2f2f2;
        }
        input[type="text"] {
            width: calc(100% - 20px);
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"],
        input[type="reset"] {
            padding: 10px 20px;
            border-radius: 5px;
            border: none;
            color: white;
            cursor: pointer;
        }
        input[type="submit"] {
            background-color: #28a745;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        input[type="reset"] {
            background-color: #dc3545;
        }
        input[type="reset"]:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <form action="cap_nhat_tai_khoan_xu_ly.php" class="cap_nhat_tai_khoan_form" method="post">
        <table>
            <tr>
                <td colspan="2">
                    <h2 style="text-align: center;">Cập Nhật Tài Khoản</h2>
                </td>
            </tr>
            <tr>
                <td>Họ và tên *:</td>
                <td><input type="text" name="fullname" value="<?php echo htmlspecialchars($user['FullName'])?>" required></td>
            </tr>
            <tr>
                <td>Số điện thoại:</td>
                <td><input type="text" name="phone" value="<?php echo htmlspecialchars($user['Phone']); ?>"></td>
            </tr>
            <tr>
                <td>Email **:</td>
                <td><input type="text" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>"></td>
            </tr>
            <tr>
                <td>Địa chỉ:</td>
                <td><input type="text" name="address" value="<?php echo htmlspecialchars($user['Address']); ?>"></td>
            </tr>
            <tr>
                <td>Tên đăng nhập *:</td>
                <td><input type="text" name="username" value="<?php echo htmlspecialchars($user['UserName']); ?>" required></td>
            </tr>
            <tr>
                <td>
                    
                </td>
                <td>
                    <input type="submit" value="Cập nhật">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <i><p style="text-align: center;">* Là thông tin bắt buộc</p>
                    <p style="text-align: center;">** Dùng để xác minh khi quên mật khẩu</p></i>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>