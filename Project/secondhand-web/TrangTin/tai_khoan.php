<?php

// Include database connection file
include_once 'config.php';
include_once 'library.php';

// Check if UserID exists in session
if (!isset($_SESSION['UserID'])) {
    echo "Bạn cần đăng nhập để xem thông tin tài khoản.";
    exit;
}

// Get UserID from session
$userID = $_SESSION['UserID'];

// Query to fetch user information
$sql = "SELECT FullName, Phone, Email, Address, Avatar, UserName FROM tbl_users WHERE UserID = ?";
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
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Tin Tài Khoản</title>
    <style>
        table {
            width: 85%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        img {
            border: 2px solid #ddd;
            border-radius: 4px;
        }
        form {
            text-align: center;
        }
        input[type="file"] {
            margin: 10px 0;
        }
        input[type="file"]{
            padding: 5px;
            border: 2px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        h2 {
            text-align: center;
            font-family: Arial, sans-serif;
            margin-top: 20px;
        }

    </style>
</head>
<body>

    <h2 style="text-align: center;">Pofile Information</h2>
    <table>
        <tr>
            <th>Avatar</th>
            <td><img src="upload/<?php echo htmlspecialchars($user['Avatar']); ?>" alt="Avatar" style="width: 100px; height: 100px;">
                
            </td>
        
        </tr>
        <tr>
            <td>

            </td>
            <td>
                <form action="doi_avatar_xuly.php" method="post" enctype="multipart/form-data">
			        Change Avatar: <input type="file" name="taptin1"/>
			        <input type="submit" name="submit" value="Upload"/>
		        </form>
            </td>
        </tr>
        <tr>
            <th>Full name</th>
            <td><?php echo htmlspecialchars($user['FullName']); ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?php echo htmlspecialchars($user['Phone']); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($user['Email']); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo htmlspecialchars($user['Address']); ?></td>
        </tr>
        <tr>
            <th>Username</th>
            <td><?php echo htmlspecialchars($user['UserName']); ?></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <form action="index.php?do=cap_nhat_tai_khoan" method="post">
                    <input type="submit" value="Update Pofile" />
                </form>
            </td>
        </tr>
    </table>
</body>
</html>