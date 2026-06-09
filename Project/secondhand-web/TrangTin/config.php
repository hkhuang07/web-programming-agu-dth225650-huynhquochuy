<?php
	header("Content-type: text/html; charset=utf-8");
	$servername = "localhost";
	$username = "root";
	$password = "vertrigo";
	$dbname = "secondhand-store";	
	
	$connect = new mysqli($servername, $username, $password, $dbname);	
	mysqli_set_charset($connect, 'UTF8');
	//Nếu kết nối không thành công thì thông báo lỗi và thoát khỏi chương trình.
	if ($connect->connect_error) {
	    die("Not connected :" . $conn->connect_error);
	    exit();
	}	
	//Nếu kết nối thành công thì thông báo kết nối thành công.
	/*else {
	    echo "Connected successfully";
	}*/

?>