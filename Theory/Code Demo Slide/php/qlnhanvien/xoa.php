		<?php
			$servername = "localhost";
			$username = "root";
			$password = "vertrigo";
			$dbname = "qlnhanvien";

			$conn = mysqli_connect($servername, $username, $password, $dbname);
			
			if (!$conn) {
				die("Lỗi: " . mysqli_connect_error());
			}
			$MaNV = $_GET['id'];			
		
			$sql = "DELETE FROM nhanvien WHERE ID = $MaNV";			
			$kq = mysqli_query($conn, $sql);			
			if($kq)
				Header("Location: hienthi.php");
			else
				echo mysql_error();
		?>
