<html>
	<head>
	</head>
	<body>
	
	<?php
		/* Hướng thủ tục
		$servername = "localhost";
		$username="root";
		$password="vertrigo";
		$dbname="quanly_tin";
		$malv = $_POST['txtMaLinhVuc'];
		$tenlv = $_POST['txtTenLinhVuc'];
		if((trim($malv)=="") || (trim($tenlv)==""))
		{
			echo "Phải nhập tên lĩnh vực và mã lĩnh vực";
		}
		else{
			if(isset($malv) && isset($tenlv))
			{
				$conn = mysqli_connect($servername, $username, $password, $dbname);
					if (!$conn) {
						die("Lỗi: " . mysqli_connect_error());
					}
					$sql = "INSERT INTO linhvuc(MaLinhVuc,TenLinhVuc)
						values('$malv','$tenlv')";
					if (mysqli_query($conn,$sql)){
						//Chuyển hướng về danh sách nhân viên
						Header("Location: hienthi.php");
					}else{
						echo "Lỗi: " . $sql . "<br>" .mysqli_error($conn);
					}
				mysqli_close($conn);
			}
		}*/

		/*Hướng đối tượng
		$servername = "localhost";
		$username = "root";
		$password = "vertrigo";
		$dbname = "quanly_tin";
		$malv = $_POST['txtMaLinhVuc'];
		$tenlv = $_POST['txtTenLinhVuc'];
		if((trim($malv)=="") || (trim($tenlv)==""))
		{
			echo "Phải nhập tên lĩnh vực và mã lĩnh vực";
		}
		else{
			if(isset($malv) && isset($tenlv))
			{
				//Kết nối database tintuc
				$connect = new mysqli($servername,$username,$password,$dbname);
				//Nếu kết nối bị lỗi thì xuất báo lỗi và thoát.
				if($connect->connect_error)
				{
					die("Không kết nối: ".$conn->connect_error);
					exit();
				}
				//Code xử lý, insery dữ liệu vào table
				$sql = "INSERT INTO linhvuc(MaLinhVuc,TenLinhVuc) 
									values ('$malv','$tenlv')";
				if($connect->query($sql)===TRUE){
					//Chuyển hướng về danh sách lĩnh vực
					Header("Location: hienthi.php");
				}else{
					echo "lỗi: " . $sql . "<br>" . $connect->error;
				}
				//Đóng database
				$connect->close();
			}
		}*/

		/*PDO*/
		$servername = "localhost";
		$username = "root";
		$password = "vertrigo";
		$dbname = "quanly_tin";

		$malv = $_POST['txtMaLinhVuc'];
		$tenlv = $_POST['txtTenLinhVuc'];

		if((trim($malv)=="")||(trim($tenlv)==""))
		{
			echo "Phải nhập tên lĩnh vực và mã lĩnh vực";
		}
		else{
			if(isset($malv) && isset($tenlv))
			{
				try{
					$connect = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);
					$connect->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
					//In thông tin Host
					echo "Kết nối thành công. Host: ".
					$connect->getAttribute(constant("PDO::ATTR_CONNECTION_STATUS"));
				}catch(PDOException $e){
					die("ERROR: Không thể kết nối.". $e->getMessage());
				}
				$sql = "insert into linhvuc(MaLinhVuc,TenLinhVuc) values ('$malv','$tenlv')";
				if($connect->exec($sql))
				{
					//Chuyển hướng về danh sách nhân viên
					Header("Location: hienthi.php");
				}
				unset($pdo);
			}
		}
	?> 
	<p><a href="formlinhvuc.php">Nhập mới</a></p>
	</body>
</html>
