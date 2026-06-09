<!DOCTYPE html>
		<html>
			<head>
				<title>QL Nhân Viên</title>
				<meta charset="utf-8" />
			</head>
			<body>
			<?php
			include_once "thuvien.php";			
			$servername = "localhost";
			$username = "root";
			$password = "vertrigo";
			$dbname = "qlnhanvien";
			$HoVaTen = $_POST['HoVaTen'];
			$NgaySinh = $_POST['NgaySinh'];
			$GioiTinh = $_POST['GioiTinh'];
			$DiaChi = $_POST['DiaChi'];
			$DienThoai = $_POST['DienThoai'];				
			if(trim($HoVaTen) == "")
				echo "Họ và tên không được bỏ trống!";
			else if(trim($NgaySinh) == "" || KiemTraNgay($NgaySinh) == false)
				echo "Ngày sinh không hợp lệ!";
			else
			{
				$conn = mysqli_connect($servername, $username, $password, $dbname);				
				if (!$conn) {
					die("Lỗi: " . mysqli_connect_error());
				}
				
				$sql = "INSERT INTO nhanvien(HoVaTen, NgaySinh, GioiTinh, DiaChi, DienThoai)
							VALUES('$HoVaTen', '$NgaySinh', $GioiTinh, '$DiaChi', '$DienThoai')";
				if (mysqli_query($conn, $sql)) {
					// Chuyển hướng về danh sách nhân viên
					Header("Location: nhanvien.php");
				} else {
					echo "Lỗi: " . $sql . "<br>" . mysqli_error($conn);
				}				
			}
			mysqli_close($conn);
		?>
	<a href="form.php">Thêm </s>	
	</body>
</html>
