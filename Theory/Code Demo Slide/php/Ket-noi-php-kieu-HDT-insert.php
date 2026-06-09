     <?php
	$username = "user_tintuc"; // Khai báo username
	$password = "123456";      // Khai báo password
	$server   = "localhost";   // Khai báo server
	$dbname   = "tintuc";      // Khai báo database
	// Kết nối database tintuc
	$connect = new mysqli($server, $username, $password, $dbname);
	//Nếu kết nối bị lỗi thì xuất báo lỗi và thoát.
	if ($connect->connect_error) {
	    die("Không kết nối :" . $conn->connect_error);
	    exit();
	}
	//Code xử lý, insert dữ liệu vào table
	$sql = "INSERT INTO tin_xahoi (title, date, description, content)
	VALUES ('Tin hot', '2016-10-24', 'Đây là mô tả cho tin hot', 
	'Đây là nội dung của tin hot')";
	if ($connect->query($sql) === TRUE) {
	    echo "Thêm dữ liệu thành công";
	} else {
	    echo "Error: " . $sql . "<br>" . $connect->error;
	}
	//Đóng database
	$connect->close();
    ?>
    
    
    
