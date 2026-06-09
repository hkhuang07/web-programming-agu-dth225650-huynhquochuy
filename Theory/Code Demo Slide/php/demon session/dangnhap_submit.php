<html>
	<body>
	<?php
		session_start();
		$TenDN = $_POST['TenDangNhap'];
		$MKhau = $_POST['MatKhau'];
		if(trim($TenDN) == "")
			echo "Vui lòng nhập tên đăng nhập!";
		else if(trim($MKhau) == "")
			echo "Vui lòng nhập mật khẩu!";
		else if($TenDN == "demo" && $MKhau == "123456")
		{
			//thiết lập SESSION mã người dùng
			$_SESSION['MaND'] = "ND001";			
			//thiết lập SESSION họ và tên
			$_SESSION['HoVaTen'] = "Trần Văn A";			
			//Thiết lập SESSION quyền hạn, 1: admin, 2: user
			$_SESSION['QuyenHan'] = 1;			
			Header("Location:quanly.php");
		}
		else
		{
			echo "Tên đăng nhập/mật khẩu không đúng <br />";
			echo "<a href = 'dangnhap.php'>Đăng nhập </a> <br />";
		}			
	?>	
	
	

				
	</body>
</html>

