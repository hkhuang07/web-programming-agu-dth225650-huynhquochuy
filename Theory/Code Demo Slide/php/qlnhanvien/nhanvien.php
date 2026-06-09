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
				
				<form action="them_submit.php" method="post">
				<table >
				<caption>Thêm nhân viên</caption>
					<tr>
						<td width="30%">Họ và tên:</td>
						<td><input type="text" name="HoVaTen" />(*)</td>
					</tr>
					<tr>
						<td>Ngày sinh:</td>
						<td><input type="text" name="NgaySinh" />(*) (dd/mm/yyyy)</td>
					</tr>
					<tr>
						<td>Giới tính:</td>
						<td>
							<input type="radio" name="GioiTinh" checked="checked" value="0">Nam
							<input type="radio" name="GioiTinh" value="1">Nữ
						</td>
					</tr>
					<tr>
						<td>Địa chỉ:</td>
						<td><input type="text" name="DiaChi" /></td>
					</tr>
					<tr>
						<td>Điện thoại:</td>
						<td><input type="text" name="DienThoai" /></td>
					</tr>
					<tr>						
						<td colspan="2" align="center"><input type="submit" value="Thêm vào CSDL" /></td>
					</tr>
				</table>				
				</form>
				<p align = "center">
					<a href="hienthi.php">Xem danh sách nhân viên</a>
				</p>
				
			</body>
		</html>
