<!DOCTYPE html>
<html>

<head>
	<title>Buổi 5 Bài tập 3 </title>
	<meta charset="utf-8">
	<style>
		table {
			border-collapse: collapse;
			width: 500px;
			margin: auto;
			border: solid darkgreen 1px;
		}

		th,
		td {
			text-align: left;
			padding: 8px;
			border-bottom: solid darkgreen 1px;
		}

		th {
			color: white;
			background-color: blue;
		}

		/*tr{border-bottom: dotted darkgreen 1px;}*/

		tr:hover {
			background-color: #FFFACD;
		}

		img {
			height: 80px;
			border-radius: 5px;
		}
	</style>
</head>

<body>
	<table>
		<tr>
			<th>Tên Thuốc</th>
			<th>Đơn giá</th>
			<th>Số lượng</th>
			<th>Thành tiền</th>
		</tr>

		<?php
		$servername = "localhost";
		$username = "root";
		$password = "vertrigo";
		$dbname = "hdthuoc";

		//Connect database hdthuoc
		$connect = new mysqli($servername, $username, $password, $dbname);
		//If connect faild, it will message error and exit
		if ($connect->connect_error) {
			die("There is not connected!" . $connect->connect_error);
			exit();
		}

		$sql = "SELECT * FROM thuoc";
		$danhsach = $connect->query($sql);

		if (!$danhsach) {
			die("Cannot excute sql command: " . $connect->connect_error);
			exit();
		}
		if (mysqli_num_rows($danhsach) > 0) {
			while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) {
				echo "<tr><td><a href='view_thuoc.php ? id=" . $row['mathuoc'] . "'>" . $row["tenthuoc"] .   "</a></td>";
				//echo "<tr><td>" . $row["tenthuoc"] .   "</td>";
				echo "<td>" . $row["dongia"] .  "</td>";
				echo "<td>" . $row["soluong"] .  "</td>";
				echo "<td>" . number_format($row["dongia"] * $row["soluong"], 0) . "</td></tr>";
			}
		} else {
			echo "List item not found!";
		}
		$connect->close();




		?>
	</table>

</body>

</html>

<?php
//câu b
//echo "<td><a href='view_thuoc.php?id=" . $row['mathuoc'] . "'>" . $row["tenthuoc"]. "</a></td>";
?>