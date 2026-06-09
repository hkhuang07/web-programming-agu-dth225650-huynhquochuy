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
			$MaNV = $_GET['id'];		
			$sql = "SELECT * FROM nhanvien WHERE ID = $MaNV";			
			$nhanvien = mysqli_query($conn, $sql);			
			// Vì chỉ trả về 1 nhân viên nên không cần vòng lặp while
			$dong = mysqli_fetch_array($nhanvien);		
		?>
		<!DOCTYPE html>
		<html>
			<head>
				<title>QL Nhân Viên</title>
				<meta charset="utf-8" />
				<style>			
					table{
						border:1px solid green; 
						box-shadow:4px 4px 4px grey; 
						border-radius:6px;
						padding: 10px; 
						margin: auto;
						font-size: 18px;
						color: blue;
						background:	#FFFFCC;	
					}	
					caption{
						font-size: 26px;
						color: blue;
						font-weight: bold;						
					}
					th{
						font-size: 22px;
					}			
					select
					{
						font-size: 16px;
						color: blue;
					}
					button{
						font-size:18px;
						width:100px;
						border-radius:5px;
						color:blue;
						font-weight:bold;
					}
					a{
						color: blue;
						font-size: 18px;
					}
					
					a:hover{
						color: green;
						font-size: 20px;
					}
					
				</style>
				
				
			</head>
			<body>
				
				<form action="sua_submit.php" method="post">
				<input type="hidden" name="ID" value="<?php echo $dong['ID']; ?>" />
				<table >
					<caption>Sửa thông tin nhân viên</caption>
					<tr>
						<td width="30%">Họ và tên:</td>
						<td><input type="text" name="HoVaTen"
							value="<?php echo $dong['HoVaTen']; ?>" />(*)</td>
					</tr>
					<tr>
						<td>Ngày sinh:</td>
						<td><input type="text" name="NgaySinh" 
				value="<?php echo DinhDangNgay($dong['NgaySinh']); ?>" />(*) (dd/mm/yyyy)</td>
					</tr>
					<tr>
						<td>Giới tính:</td>
						<td>
						<?php
						if($dong['GioiTinh'] == 1) // Nữ
						{
							echo "<input type='radio' name='GioiTinh' value='0'>Nam";
							echo "<input type='radio' name='GioiTinh' checked='checked' value='1'>Nữ";
						}
						else // Nam
						{
							echo "<input type='radio' name='GioiTinh' checked='checked' value='0'>Nam";
							echo "<input type='radio' name='GioiTinh' value='1'>Nữ";
						}
						?>
						</td>
					</tr>
					<tr>
						<td>Địa chỉ:</td>
						<td><input type="text" name="DiaChi"
						value="<?php echo $dong['DiaChi']; ?>" /></td>
					</tr>
					<tr>
						<td>Điện thoại:</td>
						<td><input type="text" name="DienThoai"
						value="<?php echo $dong['DienThoai']; ?>" /></td>
					</tr>
					<tr>						
						<td colspan="2" align="center">
						<input type="submit" value="Cập nhật vào CSDL" />
						</td>
					</tr>
				</table>				
				</form>
			</body>
		</html>
