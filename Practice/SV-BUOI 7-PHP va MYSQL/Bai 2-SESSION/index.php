<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
</head>
<body>    
    <form action="dangnhap_submit.php" method="POST">
        <table border="1" align="center" cellpadding="5">
            <tr>
                <th colspan="2">ĐĂNG NHẬP HỆ THỐNG</th>
            </tr>
            <tr>
                <td>Tên đăng nhập</td>
                <td><input name="TenDangNhap" type="text" size="25" /></td>
            </tr>
            <tr>
                <td>Mật khẩu</td>
                <td><input name="MatKhau" type="password" size="25" /></td>
            </tr>            
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Đăng nhập" />
                </td>
            </tr>
        </table>        
    </form>
</body>
</html>
