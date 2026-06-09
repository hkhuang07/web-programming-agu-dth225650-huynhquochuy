<!DOCTYPE html>
<html>
	<head>
		<title>Trang Tin Điện Tử</title>
		<meta charset="utf-8" />
	</head>
	<body>
		<table border="0" cellspacing="0" width="590" align="center" valign="top">
		<tr>
			<td>
				<?php include 'jquery.php'; ?>
			</td>
		</tr>
<?php

$sql = "select t.MaBaiViet, t.TieuDe, t.NgayDang, t.TomTat, t.MaChuDe, t.HinhAnh, t.ChuThichAnh, l.MaChuDe, l.TenChuDe
        from (tbl_chude l inner join tbl_noidungtin t on t.MaChuDe=l.MaChuDe)
        group by t.MaChuDe, t.MaBaiViet, t.TieuDe, t.NgayDang, t.TomTat
        having (t.NgayDang >= all (select NgayDang from tbl_noidungtin where MaChuDe=l.MaChuDe))";
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) 		
		{
			
			echo "<tr>";
			echo "<td colspan = 2 ><a href='index.php?do=baiviet_chude&id=" . $row['MaChuDe'] . "'>" . $row['TenChuDe'] . "</a></td>";   
			echo "</tr>";
			echo "<tr>";
			echo "<td colspan = 2 ><a href='index.php?do=baiviet_chitiet&id=" . $row['MaBaiViet'] . "'>" . $row['TieuDe'] . "</a></td>";
			echo "</tr>";
			echo "<tr>";
			echo    "<td colspan=\"2\" class=\"ngay\">" . $row["NgayDang"] . "</td>";
			echo "</tr>";
			
			echo "<tr>";
			echo    "<td colspan=\"2\"><img width=\"100\" src=" . $row["HinhAnh"] . "></br>" . $row['ChuThichAnh'] . "</td>";
			echo "</tr>";
			
			echo "<tr>";
			echo    "<td colspan=2>" . $row["TomTat"] . "</td>";
			echo "</tr>";
			echo "<tr>";
			echo    "<td colspan=\"2\" align=\"right\">
					<a href='index.php?do=baiviet_chitiet&id=" . $row['MaBaiViet'] . "'>Chi tiết</a></td>";
			echo "<tr>";
		}

?>
</table>

		
	</body>
</html>