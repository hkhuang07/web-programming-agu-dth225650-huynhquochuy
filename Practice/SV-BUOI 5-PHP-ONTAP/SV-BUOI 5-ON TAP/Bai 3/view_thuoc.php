<html>

<head>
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
			font-size: 20px;
		}

		.capnhat {
			text-align: center;
		}

		input[type="submit"] {
			color: red;
		}

		img {
			width: 150px;
		}
	</style>

</head>

<body>
	<?php
	$servername = "localhost";
	$username = "root";
	$password = "vertrigo";
	$dbname = "hdthuoc";
	//Create connection
	$conn = mysqli_connect($servername, $username, $password, $dbname);
	//Check connection
	if (!$conn) {
		die("Error: " . mysqli_connect_error());
	}

	$bien = $_GET['id'];
	$sql = "SELECT * FROM thuoc WHERE mathuoc=" . $bien . "";
	$danhsach = mysqli_query($conn, $sql);

	$row = mysqli_fetch_assoc($danhsach)
	?>

	<form action="" method="post">
		<table class="Form" border="0" width="450" cellpadding="3">
			<tr>
				<th colspan="2" class="tieude1">Thông tin mua thuốc</th>
			</tr>
			<tr>
				<td>Tên thuốc</td>
				<td><?php echo $row['tenthuoc']; ?></td>
			</tr>
			<tr>
				<td>Hoạt chất</td>
				<td><?php echo $row['hoatchat']; ?></td>
			</tr>
			<tr>
				<td>Đơn giá</td>
				<td><?php echo $row['dongia']; ?></td>
			</tr>
			<tr>
				<td>Số lượng</td>
				<td><?php echo $row['soluong']; ?></td>
			</tr>


		</table>

	</form>
</body>

</html>