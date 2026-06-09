<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

        .quen_mat_khau_form {
            width: 500px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
        }
        td {
            padding: 10px;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"],
        input[type="reset"] {
            width: 100px;
            padding: 10px;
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
    <form action="quen_mat_khau_xy_ly.php" class="quen_mat_khau_form" method="post">
        <table>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <h2>Quên Mật Khẩu</h2>
                </td>
            </tr>
            <tr>
                <td style="text-align: right;">Email xác minh:</td>
                <td><input type="text" name="email" required></td>
            </tr>
            <tr>
                <td style="text-align: right;">Mật khẩu mới:</td>
                <td><input type="password" name="new_password" required></td>
            </tr>
            <tr>
                <td style="text-align: right;">Nhập lại mật khẩu mới:</td>
                <td><input type="password" name="confirm_password" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" value="Xác nhận">
                    <input type="reset" value="Hủy">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>