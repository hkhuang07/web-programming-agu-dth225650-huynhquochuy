<?php
	session_start();
	
	include_once "cauhinh.php";
	
	include_once "thuvien.php";
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Trang Tin Điện Tử</title>
		<meta charset="utf-8" />
		<link rel="stylesheet" type="text/css" href="css/style.css" />
	
		<script type="text/javascript" src="scripts/jquery-1.4.1.js"></script>
		<script type="text/javascript" src="scripts/basic.js"></script>
		
		<script type="text/javascript" src="scripts/ckeditor/ckeditor.js"></script>
		<script type="text/javascript" src="scripts/ckfinder/ckfinder.js"></script>
		
		
		
	</head>
	<body onload="htGio()">
		<div id="TrangWeb">
			<div id="PhanDau">
				
			</div>
			<div id="PhanMenu1">
				<a class = "menu" href="index.php?do=home">Trang chủ</a> | 
				<a class = "menu" href="index.php?do=like_video">Video giới thiệu </a> 
		
			</div>
			<div id="PhanMenu2">
				
		
			</div>
			
			<div id="PhanMenu3">
				<form action="index.php?do=search_xuly" method="post">
					Tìm kiếm: <input type="text" name="search" />
					<input type="submit" name="ok" value="search" />
				</form>
			</div>
			<div id="PhanGiua">
				<div id="BenTrai">
					<h3>Quản lý</h3>
					<ul>
						<li><a href="index.php?do=gioithieu">Giới thiệu</a></li>
						<li><a href="index.php?do=jquery">Hình ảnh hoạt động</a></li>
						<li><a href="index.php?do=like_video">Video giới thiệu</a></li>
						<li><a href="index.php?do=lienhe">Liên hệ</a></li>	
						<li><a href="index.php?do=lienhe">...........</a></li>							
						<li><a href="index.php?do=lienhe">...........</a></li>	
						<li><a href="index.php?do=lienhe">...........</a></li>	
						<li><a href="index.php?do=lienhe">...........</a></li>	
						<li><a href="index.php?do=lienhe">...........</a></li>	
					</ul>
					
					<h3>Chuyên mục</h3>
					
					<?php

						$sql = "SELECT * FROM `tbl_chude` WHERE 1";
						$danhsach = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$danhsach) {
							die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
							exit();
						}
					?>
					<div id="menudung">
					  <ul>						
						<li><a href="#"> Tin tức</a>
						  <ul class="sub-menu">
							<?php
							
								while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) 
								{
    								echo "<li><a href='index.php?do=baiviet_chude&id=" . $row['MaChuDe'] . "'>" . $row['TenChuDe'] . "</a></li>";   
  								}
							?>  
						  
						  </ul>
						</li>
						<li><a href="#"> Giải trí </a>
						   <ul class="sub-menu">
							<li><a href="index.php?do=haikich">Hài kịch</a></li>
							<li><a href="#">Phim ảnh</a></li>
							<li><a href="#">Truyện cười</a></li>							
						  </ul>
						
						</li>
						<li><a href="#"> Liên hệ</a></li>
						
					  </ul>
					</div>				
					
					
					<h3>Bình chọn</h3>
					<ul>
						<li>Bạn thấy trang web này như thế nào?</li>
						<form action="#" method="post">
						<?php											
							
							if(isset($_POST['ok_binhchon']))
							{
								if(isset($_POST['answer']))
								{
									$id=$_POST['answer'];								
									$sql="update CauTraLoi set acount=acount + 1 where MaCauTraLoi='".$id."'";
									$danhsach = $connect->query($sql);
									//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
									if (!$danhsach) {
										die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
										exit();
									}
							
								}								
							}

							
							$sql="select * from cautraloi where 1";
							$danhsach = $connect->query($sql);
							//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
							if (!$danhsach) {
								die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
								exit();
							}		

							if(mysqli_num_rows($danhsach) > 0)
							{
								while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) 		
								{
									echo "<tr><td style=\"color:red; font:18px Time New Roman; \"><input type=radio name=answer value=$row[MaCauTraLoi]>$row[NoiDung]<br /</td></tr>";
								}
							}
							echo "</table>";
							echo "<input type=submit name=ok_binhchon value=\"Bình Chọn\">";
							
																				
							echo '</br ><a href="index.php?do=ketqua_binhchon">Xem Kết Quả</a>';
						
						?>
						
						</form>
						
					</ul>
					
					<h3>Quản lý văn bản</h3>
					<ul>
						<li>
						<?php
							echo '<a href="index.php?do=file_danhsach">Quan lý các file</a>';
						?>
						</li>
						<li>
						<?php
							echo '<a href="index.php?do=upload_file">Upload file lên</a>';
						?>
						</li>
					</ul>
					
					
					<h3>Thống kê</h3>
					<ul>
						<li>
						<?php
							include "user_online_xuly.php";
						?>
						</li>
						<li>Tổng lượt xem: 125689</li>
					</ul>
				</div>	
				
				<div id="Giua">
					<?php
						
						$do = isset($_GET['do']) ? $_GET['do'] : "home";
						
						include $do . ".php";
					?>
				</div>
				<div id="BenPhai">
					<h3>Tin mới nhất</h3>
					<marquee onmouseover="this.stop()" onmouseout="this.start()" scrollamount="2" direction="down" width="100%" height="200" align="center">
					<?php
							include "news.php";
					?>
					</marquee>	
					
					<img src="images/quangcao1.jpg" width="185" />
					<img src="images/quangcao2.jpg" width="185" />
					
			</div>
			<div id="PhanCuoi">
				<table>
					<tr align="left">
						<td width = "25%"> Giới thiệu công ty <br>
						Câu hỏi thường gặp mua hàng <br>
						Chính sách bảo mật<br>
						Quy chế hoạt động <br>
						Kiểm tra hóa đơn điện tử
						
						</td width = "25%">
						<td>Tin tuyển dụng <br>
						Tin khuyến mãi <br>
						Hướng dẫn mua online<br>
						Hướng dẫn mua trả góp <br>
						Chính sách trả góp
						</td>
						
						<td width = "25%"> <img src="images/quangcao.jpg" width="300px" height="95px">
						</td>
					</tr>
				</table>
			</div>
		</div>
	</body>
</html>