<html>
<head>
<link rel="stylesheet" type="text/css" href="styles/style11.css" />
</head>
<body>
	<?php
	
	?>

	    <form action="suakhachhang_submit.php" method="post">
	     <table class="Form" border="0" width="450" cellpadding="3">
		<tr>
			<td colspan="2" class="tieude1">Đăng ký khách hàng thân thiết</td>			
		</tr>		
		<input type="hidden" name="MaKH" value="<?php  ?>" />		
		<tr>
			<td>Họ và tên:</td>
			<td><input type="text" name="HoTen" value="<?php  ?>" /><span class="requirefield">*</span></td>
		</tr>
		<tr>
			<td>Năm sinh: (YYYY)</td>
			<td><input type="text" name="NamSinh" value="<?php  ?>" /><span class="requirefield">*</span></td>
		</tr>
		<tr>
			<td>Giới tính:</td>
			<td>
				<?php
					
				?>
			</td>
		</tr>
		<tr>
			<td>Điểm mua hàng:</td>
			<td><input type="text" name="DiemMuaHang" value="<?php ; ?>" /><span class="requirefield">*</span></td>
		</tr>
		<tr>
			<td>Ghi chú:</td>
			<td><textarea name="GhiChu"><?php  ?></textarea></td>
		</tr>
		<tr>
			<td colspan="2" align="center">(*): Các trường bắt buộc nhập thông tin.
			<input type="submit" value="Cập nhật" />
			</td>
			
		</tr>
	</table>
	
	</form>
</body>
</html>