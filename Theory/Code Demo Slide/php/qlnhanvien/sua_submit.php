		<?php
			include_once "thuvien.php";			
			$servername = "localhost";
			$username = "root";
			$password = "vertrigo";
			$dbname = "qlnhanvien";
			$conn = mysqli_connect($servername, $username, $password, $dbname);			
			if (!$conn) {
				die("Lỗi: " . mysqli_connect_error());
			}				
			$ID = $_POST['ID'];
			$HoVaTen = $_POST['HoVaTen'];
			$NgaySinh = $_POST['NgaySinh'];
			$GioiTinh = $_POST['GioiTinh'];
			$DiaChi = $_POST['DiaChi'];
			$DienThoai = $_POST['DienThoai'];		
			if(trim($HoVaTen) == "")
			{
				echo "Họ và tên không được bỏ trống!";
			}
			elseif(trim($NgaySinh) == "" || KiemTraNgay($NgaySinh) == false)
			{
				echo "Ngày sinh không hợp lệ!";
			}
			else
			{
				$sql = "UPDATE nhanvien	SET HoVaTen = '$HoVaTen',
					NgaySinh = '$NgaySinh',	GioiTinh = '$GioiTinh',
					DiaChi = '$DiaChi',	DienThoai = '$DienThoai' 
					WHERE ID = $ID";					
				$kq = mysqli_query($conn, $sql);				
				if($kq)
				{
					Header("Location: nhanvien.php");
				}
				else
					echo mysql_error();
			}
			?>
