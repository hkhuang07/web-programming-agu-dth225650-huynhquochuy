
<?php
	
	
	$sql="select SUM(acount) as all_total from CauTraLoi";
	
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	
	
	
	$row2=mysqli_num_rows($danhsach);
	$total=$row2["all_total"];
	echo "<h3>Kết quả bình chọn</h3>";	
	$sql="select NoiDung, acount from CauTraLoi";
	
	
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	echo "<ul id=\"binhchon\">";
	if(mysqli_num_rows($danhsach) > 0)
	{
		while ($row1 = $danhsach->fetch_array(MYSQLI_ASSOC))
		{
			if($total > 0)
			{
				$percent=round(($row1["acount"]/$total)*100,2);
			}
			
			echo "<li >$row1[NoiDung] : $row1[acount]  ( %) </li>";
		}
	}
	echo "</ul>";

?>

</body>
</html>