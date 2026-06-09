<!DOCTYPE html>
<html>
	<head>
		<title>Bài 02</title>
		<meta charset="utf-8" />
	</head>
	<body>
		<?php
			if(isset($_POST['btnTong']))
			{
				$a = $_POST['txtSo1'];
				$b = $_POST['txtSo2'];
				if(is_numeric($a) && is_numeric($b))
				{
					$c = $a + $b;
					echo "Tổng $a + $b = $c";
				}
				else
				{
					echo "Giá trị nhập vào phải là số!";
				}
			}
		?>
		<form method="POST" action="Bai02.php">
			Số thứ 1: 
			<input type="text" name="txtSo1" />
			Số thứ 2: 
			<input type="text" name="txtSo2" />
			<input type="submit" name="btnTong" value="Tổng" />
		</form>
	</body>
</html>