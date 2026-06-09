<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="css/style.css">
<style type="text/css">
table{
	border: 1px groove maroon;
	font-family: Arial;
	font-size: 10pt;
	border-collapse: separate; 
	border-spacing: 0px; 	
	width: 1200px;
	color: black;
	
}
td{
	border: thin dotted maroon;
	padding: 5px;	
	text-align: justify;
}

th{ 
	color: #FFFFFF;	
	font-size: 11pt;
	font-weight:bold;
	text-align:center;
	background-color: #FF0000;
	border: thin solid #FFFFFF;
}
</style>
</head>
<body>
		<p align="right" style="font-size:9pt;font-weight:bold;padding:5px;">
		<a href="trangtin.html">Trang chủ</a> | 
		<a href="dangtin.htm">Đăng tin</a>
		</p>
		
		<?php
			//viết code theo hướng đối tượng	
			$servername = "localhost";
			$username = "root";
			$password = "vertrigo";
			$dbname = "qltin";
			$conn = mysqli_connect($servername, $username, $password, $dbname);
			if(!$conn) {
				die("Lỗi: " .mysqli_connect_error());
			}

			// Lấy dữ liệu từ form và chống SQL Injection
			$chuyenmuc = mysqli_real_escape_string($conn, $_POST["oCM"]);
			$noidung = mysqli_real_escape_string($conn, $_POST["tND"]);
			$diadiem = mysqli_real_escape_string($conn, $_POST["oDD"]);
			$email = mysqli_real_escape_string($conn, $_POST["tEM"]);

			$sql = "insert into baidang (chuyenmuc, noidung, diadiem, email) values(
				'$chuyenmuc',
				'$noidung',
				'$diadiem',
				'$email'
				)";
			//echo $sql;
		if (mysqli_query($conn,$sql)){
			$sql = "select * from baidang order by maso desc";
			$danhsach = mysqli_query($conn,$sql);
			if(mysqli_num_rows($danhsach)>0){
				echo "<table>";
				echo ("<tr>");
					echo ("<th width=\"200px\">Chuyên mục</th>"); 
					echo ("<th width=\"500px\">Nội dung</th>"); 
					echo ("<th width=\"200px\">Địa điểm</th>"); 
					echo ("<th width=\"120px\">Email: </th>"); 
				echo ("</tr>");
				while($dong = mysqli_fetch_assoc($danhsach)){
					echo("<tr>");
						echo("<td>".$dong["chuyenmuc"]. "</td>");
						echo("<td>".$dong["noidung"]. "</td>");
						echo("<td>".$dong["diadiem"]. "</td>");
						echo("<td>".$dong["email"]. "</td>");
					echo("</tr>");
				}
				echo "</table>";
			} else {
				echo "Lỗi: " .$sql . "<br>" .mysqli_error($conn);
			}
		}
		mysqli_close($conn);
		?>
		

</body>
<html>