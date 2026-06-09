<?php
	$sql = "SELECT * FROM `file` WHERE 1";
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
?>
<h3>Danh sách chủ đề</h3>
<table class="DanhSach">
	<tr>
		
		<th width="60%">Tên file</th>
		<th width="20%" >Ngày đăng</th>
		<th width="20%" >Link file</th>
	</tr>
	<?php
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) 
		{
			echo "<tr  bgcolor='#ffffff' onmouseover='this.style.background=\"#dee3e7\"' onmouseout='this.style.background=\"#ffffff\"'>";
				echo "<td><a href='" . $dong["Link_file"] . "'>" . $dong["ten_file"] . "</a></td>";
				echo "<td>" . $dong["Ngay_Dang"] . "</td>";
				echo "<td>" . $dong["Link_file"] . "</td>";
				echo "</tr>";
		}
	?>
</table>
	

</form>