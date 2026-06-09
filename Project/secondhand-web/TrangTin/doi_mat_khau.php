<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    #doi_mat_khau  {
        width: 600px;
        margin: 50px auto;
        padding: 30px;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px;
        font-size: 16px;
    }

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
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    input[type="reset"] {
        padding: 10px 20px;
        font-size: 16px;
        background-color:rgb(189, 25, 25);
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="reset"]:hover {
        background-color:rgb(96, 17, 17);
        border: #FFFFFF;
    }

</style>

</head>
<body>
    <form id="doi_mat_khau" action="doi_mat_khau_xu_ly.php" method="POST">
        <table>
            <tr>
                <td colspan="2" align="center"><h2>Đổi mật khẩu</h2></td>
            </tr>
            <tr>
                <td>Mật khẩu cũ:</td>
                <td><input type="password" name="old_password" required></td>
            </tr>
            <tr>
                <td>Mật khẩu mới:</td>
                <td><input type="password" name="new_password" required></td>
            </tr>
            <tr>
                <td>Nhập lại mật khẩu mới:</td>
                <td><input type="password" name="confirm_new_password" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center"> <input type="submit" value="Đổi mật khẩu">
                                                <input type="reset" value="Hủy"></td>
            </tr>
        </table>
    </form>
</body>
</html>