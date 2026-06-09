	
	<?php
	include_once "cauhinh.php";
	//Lấy dữ liệu từ FORM
	$HoTen = $_POST['HoTen'];
	$NamSinh = $_POST['NamSinh'];
	$GioiTinh = $_POST['GioiTinh'];
	$DiemMuaHang = $_POST['DiemMuaHang'];
	$GhiChu = $_POST['GhiChu'];
	//Kiểm tra 
	if (trim($HoTen) == "")
		echo "FullName cannot be left blank!";
	elseif (trim($NamSinh) == "" || !is_numeric($NamSinh))
		echo "Birth year cannot be left blank and must be number!";
	elseif (trim($DiemMuaHang) == "" || !is_numeric($DiemMuaHang))
		echo "Buy Poitn cannot be left blank! and must be number!";
	else {
		//Save
		$sql =  "INSERT INTO `khachhang`(`HoVaTen`,`NamSinh`,`GioiTinh`,`DiemMuaHang`,`GhiChu`)
		VALUES ('$HoTen','$NamSinh',$GioiTinh,$DiemMuaHang,'$GhiChu')";
		if ($connect->query($sql) === TRUE) {
			//Chuyển hướng về trang danh sách nhân viên
			header("Location: danhsachkhachhang.php");
		} else {
			echo "Error: " . $sql . "</br>" . $connect->error;
		}

		//Close database
		$connect->close();
	}
	?>
	
	

	
	
