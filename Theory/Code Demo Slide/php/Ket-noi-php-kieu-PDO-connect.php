
     <?php
	/* Cố gắng kết nối máy chủ MySQL. Giả sử bạn đang chạy MySQL
	Máy chủ có cài đặt mặc định (user là 'root' và không có mật khẩu) */
	try{
	    $pdo = new PDO("mysql:host=localhost", "root", "");
	    
	    // Thiết lập PHP erorr thành Ngoại lệ
	    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);    
	    // In thông tin Host
	    echo "Kết nối thành công. Host: " . 
	$pdo->getAttribute(constant("PDO::ATTR_CONNECTION_STATUS"));
	} catch(PDOException $e){
	    die("ERROR: Không thể kết nối. " . $e->getMessage());
	}
     ?>
     
     
     


