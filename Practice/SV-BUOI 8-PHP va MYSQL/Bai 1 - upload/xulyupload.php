<!DOCTYPE HTML>
<html>
	<head>
		<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />
		<title></title>		
	</head>
	<body>		
		<?php
				if ($_FILES["taptin1"]["error"]>0)
				{
					echo "Error: " .$_FILES["taptin1"]["error"]. "<br/>";
				}
				else
				{
					echo "File name: " .$_FILES["taptin1"]["name"]. "<br/>"; 
					echo "Type: " .$_FILES["taptin1"]["type"]. "<br/>";
					echo "Size: " .($_FILES["taptin1"]["size"]/ 1024). "Kb<br/>";
					echo "Temp file: " .$_FILES["taptin1"]["tmp_name"]. "<br/>";
					//Nếu trùng tên file, thông báo file đã tồn tại
					if(file_exists("upload/".$_FILES["taptin1"]["name"]))
					{
						echo $_FILES["taptin1"]["name"]. " đã tồn tại";  
					}
					else{
						move_uploaded_file($_FILES["taptin1"]["tmp_name"], "upload/".$_FILES["taptin"]["name"]);
						echo "Địa chỉ file đã upload: "."upload/".$_FILES["taptin1"]["name"];
					}
				}
		?>
	</body>
</html>