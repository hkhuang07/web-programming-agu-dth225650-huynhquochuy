<!DOCTYPE HTML>
<html>
	<head>
		<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />
		<title></title>		
	</head>
	<body>		
		<?php

        session_start();
        include_once 'config.php';

        $UserID = $_SESSION['UserID'];

		if($_FILES['taptin1']['error'] > 0) {
			echo "<script>alert('Lỗi: " . $_FILES['taptin1']['error'] . "');</script>";
			echo "<script>window.history.back();</script>";
		} else {
			$ten = $_FILES['taptin1']['name'];

            $sql = "UPDATE tbl_users SET Avatar = ? WHERE UserID = ?";
            $stmt = $connect->prepare($sql);
            $stmt->bind_param("si", $ten, $UserID);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                echo "<script>alert('Cập nhật avatar thành công!');</script>";
                echo "<script>window.location.href='index.php?do=tai_khoan';</script>";
            } else {
                echo "<script>alert('Cập nhật avatar thất bại');</script>";
                echo "<script>window.history.back();</script>";
            }
            $stmt->close();

			if (file_exists("upload/" . $_FILES['taptin1']['name'])) {
				echo $_FILES['taptin1']['name'] . " already exists. ";
			} else {
				move_uploaded_file($_FILES['taptin1']['tmp_name'], "upload/" . $_FILES['taptin1']['name']);
				echo "Địa chỉ file đã upload: " . "upload/" . $_FILES['taptin1']['name'];
			}
		}
		?>
	</body>
</html>