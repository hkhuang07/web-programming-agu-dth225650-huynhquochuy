<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <style>
        #dang_ky_form {
            width: 600px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f4f4f4;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
        }

        h3 {
            margin-bottom: 20px;
        }

        td {
            padding: 10px;
            font-size: 16px;
        }

        input[type="text"],
        input[type="password"] {
            width: 95%;
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1976D2;
        }

        input[type="reset"] {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="reset"]:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

<form id="dang_ky_form" action="dang_ky_xu_ly.php" method="POST">
    <table>
        <tr>
            <td colspan="2" align="center"><h2>Đăng ký</h2></td>
        </tr>
        <tr>
            <td>Họ và tên *:</td>
            <td><input type="text" name="fullname" required></td>
        </tr>
        
        <tr>
            <td>Email **:</td>
            <td><input type="text" name="email"></td>
        </tr>
        <tr>
            <td>Số điện thoại:</td>
            <td><input type="text" name="phone"></td>
        </tr>
        <tr>
            <td>Địa chỉ:</td>
            <td><input type="text" name="address"></td>
        </tr>
        <tr>
            <td>Tên đăng nhập *:</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Mật khẩu *:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td>Nhập lại mật khẩu *:</td>
            <td><input type="password" name="confirm_password" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center"> <input type="submit" value="Đăng ký">
                                            <input type="reset" value="Hủy"></td>
        </tr>
        <tr>
            <td colspan="2">
                <p style="text-align: center;">
                    <i>* Các trường bắt buộc nhập</i><br/>
                <i>** Email xác minh trong trường hợp quên mật khẩu</i>
                </p>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
