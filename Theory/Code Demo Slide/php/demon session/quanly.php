<?php
		session_start();
		ob_start();
?>
<!DOCTYPE html>
<html>
	<body>
	
	<?php		
		//dung $_SESSION để lấy $_SESSION đã thiết lập
		if(isset($_SESSION['QuyenHan']) && $_SESSION['QuyenHan'] == 1)//Admin
		{
			echo "Xin chào: ".$_SESSION['HoVaTen']."<br />";
			echo "<a href = 'dangxuat.php'>Đăng xuất </a> <br />";
			echo "<a href = '#'> Quản lý người dùng </a> <br />";
			echo "<a href = '#'> Quản lý bài viết </a> <br />";
			echo "<a href = '#'> Quản lý thay đổi hồ sơ </a> <br />";
			echo "<a href = '#'> Sao lưu & Phục hồi CSDL </a> <br />";
		}
		else if(isset($_SESSION['QuyenHan']) && $_SESSION['QuyenHan'] == 2)//User
		{
			echo "Xin chào: ".$_SESSION['HoVaTen']."<br />";
			echo "<a href = 'dangxuat.php'>Đăng xuất </a> <br />";
			echo "<a href = '#'> Đăng bài viết </a> <br />";
			echo "<a href = '#'> Thay đổi hồ sơ </a> <br />";
		}
		else //chưa đăng nhập
		{
			echo "Xin chào khách <br />";
			echo "<a href = 'dangnhap.php'>Đăng nhập </a> <br />";
		}		
	?>	
	
	

				
	</body>
</html>

