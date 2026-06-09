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
			$sql = "SELECT * FROM nhanvien";
			$danhsach = mysqli_query($conn, $sql);		
			
		?>
		<!DOCTYPE html>
		<html>
			<head>
				<title>QL Nhân Viên</title>
				<meta charset="utf-8" />
				<style>
					table {border-collapse:collapse;width:720px;margin:auto;border:solid green 1px;}
					th, td {font-size: 16px;text-align: left;padding: 8px; border-bottom:solid green 1px; color: #000080;}
					th{color: blue;background-color:#F0FFF0;}
		
					tr:hover{background-color: #FFFACD;}
					caption{
						font-size: 24px;
						color: blue;
						text-align:left;
						font-weight: bold;
					}
				</style>
				
			</head>
			<body>				
				<table >
					<caption>Danh sách nhân viên</caption>
					<tr>
						<th>STT</th>
						<th>Họ và tên</th>
						<th>Ngày sinh</th>
						<th>Giới tính</th>
						<th>Địa chỉ</th>
						<th>Điện thoại</th>
						<th>Sửa</th>
						<th>Xóa</th>
					</tr>
					<?php
						if (mysqli_num_rows($danhsach) > 0) {
						$stt = 1;
						while($dong = mysqli_fetch_assoc($danhsach)) {						
							echo "<tr>";
								echo "<td>{$stt}</td>";
								echo "<td>{$dong['HoVaTen']}</td>";
								echo "<td>" . DinhDangNgay($dong['NgaySinh']) . "</td>";
								
								echo "<td>";
									if($dong['GioiTinh'] == 0)
										echo "Nam";
									else
										echo "Nữ";
								echo "</td>";
								
								echo "<td>{$dong['DiaChi']}</td>";
								echo "<td>{$dong['DienThoai']}</td>";
							
								echo "<td><a href='sua.php?id={$dong['ID']}'>Sửa</a></td>";
								echo "<td><a href='xoa.php?id={$dong['ID']}' 
									onclick='return confirm(\"Bạn có muốn xóa 
									nhân viên {$dong['HoVaTen']} không?\")'>Xóa</a></td>";
							echo "</tr>";							
							$stt++;
						}
						}
						?>
						<tr>
							<td colspan="8">
								<a href="nhanvien.php">Thêm nhân viên</a>
							</td>
						</tr>
						</table>				
						
				
				
				
			</body>
		</html>
