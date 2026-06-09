<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        #form_dang_nhap {
            width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 10px;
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

        input[type="submit"],
        input[type="reset"] {
            padding: 10px 20px;
            font-size: 16px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
        }

        input[type="reset"] {
            background-color: #f44336;
            color: white;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        input[type="reset"]:hover {
            background-color: #d32f2f;
        }

        a {
            text-decoration: none;
            color: #2196F3;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<form id="form_dang_nhap" action="dang_nhap_xu_ly.php" method="POST">
    <table>
        <tr>
            <td colspan="2" align="center"><h2>Đăng nhập</h2></td>
        </tr>
        <tr>
            <td>Tên đăng nhập:</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Mật khẩu:</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Đăng nhập">
                <input type="reset" value="Hủy">
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <a href="index.php?do=quen_mat_khau">Quên mật khẩu?</a>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
