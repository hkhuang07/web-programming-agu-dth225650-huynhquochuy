<html>
	<body>
	
	<?php
		session_start();
		
		//HỦy bỏ SESSION
		unset($_SESSION['HoVaTen']);
		unset($_SESSION['QuyenHan']);	
		
		Header("Location: quanly.php");		
	?>
	

				
	</body>
</html>

