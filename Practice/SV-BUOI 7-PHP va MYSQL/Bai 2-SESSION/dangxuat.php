<html>
	<body>
	
	<?php
			session_start();
			ob_start();
			//Xóa tất cả các biến trong SESSION
			unset($_SESSION['HoVaTen']);	
			unset($_SESSION['QuyenHan']);
			unset($_SESSION['MaND']);	
			Header("Location: quanly.php"); //Chuyển hướng về trang đăng nhập
	?>
				
	</body>
</html>

