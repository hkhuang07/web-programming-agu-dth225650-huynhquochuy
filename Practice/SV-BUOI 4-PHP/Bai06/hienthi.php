<!DOCTYPE html>	
		<html>
			<head>
				<title>Trang Tin</title>
				<meta charset="utf-8" />
				<style>
					table {border-collapse:collapse;width:400px;margin:auto;border:solid green 1px;}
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
				<?php	
					/*Hướng thủ tục
					$servername = "localhost";
					$username = "root";
					$password = "vertrigo";
					$dbname = "quanly_tin";
					$conn= mysqli_connect($servername, $username,$password,$dbname);

					if(!$conn){
						die("Lỗi: " . mysqli_connect_error());
					}
					$sql = "SELECT * FROM linhvuc";
					$danhsach = mysqli_query($conn,$sql);*/

					/*Hướng đối tượng*/ 
					$servername = "localhost";
					$username = "root";
					$password = "vertrigo";
					$dbname = "quanly_tin";

					//Kết nối database quanly_tin
					$connect= new mysqli($servername, $username,$password,$dbname);
					//Nếu kết nối bị lỗi thì xuất báo lỗi và thoát.
					if($connect->connect_error){
						die("Không có kết nối: " . $connect->connect_error);
						exit();
					}
					$sql = "select * from linhvuc";
					$danhsach = $connect->query($sql);
					//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
					if(!$danhsach)
					{
						die('Không thể thực hiện câu lệnh SQL: '. $connect->connect_error);
						exit();
					}

					/*PDO*/
					$servername = "localhost";
					$username = "root";
					$password = "vertrigo";
					$dbname = "quanly_tin";

					//Kết nối database quanly_tin
					$connect= new PDO("mysql:host=$servername;dbname=$dbname", $username,$password);
					$connect->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
					$sql="select * from linhvuc";
					$danhsach = $connect->prepare($sql);
					//Thiết lập kiểu dữ liệu trả về
					$danhsach->setFetchMode(PDO::FETCH_ASSOC);
					//Gán giá trị và thực thi
					$danhsach->execute(array('name'=>'a'));
				?>					
				<table >
					<caption>Danh sách lĩnh vực</caption>
					<tr>
						<th>STT</th>
						<th>Mã Lĩnh Vực</th>
						<th>Tên Lĩnh Vực</th>						
					</tr>
					<?php
						/*Hướng thủ tục
						if (mysqli_num_rows($danhsach) > 0)
						{
							$stt = 1;
							while($dong = mysqli_fetch_assoc($danhsach)){
								echo "<tr>";
									echo"<td>{$stt}</td>";
									echo"<td>{$dong['MaLinhVuc']}</td>";
									echo"<td>{$dong['TenLinhVuc']}</td>";
								echo "</tr>";
								$stt++;
							}
						}*/

						/*Hướng đối tượng
						$stt = 1;
						//Use loop while to access elements in table
						while($row = $danhsach->fetch_array(MYSQLI_ASSOC)){
							echo "<tr>";
								echo "<td>{$stt}</td>";
								echo "<td>{$row['MaLinhVuc']}</td>";
								echo "<td>{$row['TenLinhVuc']}</td>";
							echo "</tr>";
							$stt++;
						}
						//Close connection
						$connect->close();*/

						/*PDO*/
						$stt=1;
						while($row = $danhsach->fetch()){
							echo "<tr>";
								echo "<td>".$stt."</td>";
								echo "<td>".$row['MaLinhVuc']."</td>";
								echo "<td>".$row['TenLinhVuc']."</td>";
							echo "</tr>";
							$stt++;
						}
					?>
					<tr>
						<td colspan="8">
							<a href="formlinhvuc.php">Thêm lĩnh vực</a>
						</td>
					</tr>
				</table>				
			</body>
		</html>
	
	
	
	