<!--1. Phần khởi tạo phiên (session) và cấu hình
session_start(): Mở phiên làm việc với người dùng – cần thiết để lưu biến phiên như giỏ hàng, user login, v.v.

include_once: Nhúng các file cấu hình và thư viện:

config.php: Thường chứa thông tin kết nối CSDL.

library.php: Chứa các hàm tiện ích dùng chung.-->
<?php
	session_start(); // Bắt đầu phiên làm việc với người dùng 
	

	include_once "config.php";
	include_once "library.php";
?>
<!DOCTYPE html>
<html>
	<!--  2. Phần head – cấu hình tài nguyên
	CSS giao diện.

	jQuery 1.4.1 (đã cũ nhưng vẫn dùng được cho ứng dụng đơn giản).

	basic.js: có thể chứa các script do bạn viết.

	ckeditor + ckfinder: hỗ trợ chỉnh sửa văn bản như Word (đặc biệt hữu ích cho admin quản lý mô tả sản phẩm).
 -->
	<head>
		<title>2H Secondhand Storage</title>
		<meta charset="utf-8" />
		<link rel="stylesheet" type="text/css" href="css/style.css" />

		
		<script type="text/javascript" src="scripts/jquery-1.4.1.js"></script>

		<!--Bootstrap-->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" /> -->
	<!--Jquery-->
	<!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->
	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
		
		
		<style>

			body{
				font-family: Arial, Helvetica, sans-serif;
			}



			#use_menu ul li{
				margin-bottom: 10px;
				margin-top: 5px;
			}

			#use_menu ul{
				width: 199px;
			}

			#Header {
				width: 1030px;
				height: 220px;
				background-image: url(images/banner2h.png);
				background-repeat: no-repeat;
				background-size: cover; /* hoặc contain, tùy ý */
				background-position: center;
				text-align: right;
				vertical-align: middle;
				color: white;
				font-size: 16px;
				font-weight: bold;
			}

			#Header h3{
				margin: 0;
				padding: 10px;
			}


			#WebPage{
				width: 1030px;
				margin: auto;
				background-color: #FFFFFF; /* màu trắng */
			}

			#Footer{
				height: max-content;
				width: 1000px;
				background-color: #191970; /* màu xanh đậm */
				text-align: center;
			}

			#Footer a{
				color: white;
			}

			#Left{
				width: 200px;
				border: #FFFFFF;
				margin-left: 5px;
				margin-top: 5px;
			}

			#Left h3{
				background-color: #191970;
				
			}

			#Middle{
				border: #FFFFFF;
				margin-top: 10px;
			}

			#menu3 {
				background-color: #13126d; /* màu xanh đậm */
				padding: 10px;
				width: 340px;
				text-align: left;
				height: 60px;
				border-bottom: 2px solid #000;
				box-sizing: border-box;
			}

			#menu3 form {
				display: flex;
				align-items: center;
				justify-content: center;
				height: 100%;
				margin: 0;
			}

			#menu3 form label {
				color: white;
				font-weight: bold;
				font-size: 15px;
			}

			#menu3 form input[type="text"] {
				padding: 6px 8px;
				font-size: 14px;
				border: 1px solid #ccc;
				border-radius: 2px;
				width: 170px;
			}

			#PhanMenu2{
				width: 490px;
				background-color: #191970; /* màu xanh đậm */
				padding: 10px;
				text-align: left;
				height: 60px;
				border-bottom: 2px solid #000;
				box-sizing: border-box;
			}

			#menu3 form input[type="submit"] {
				padding: 6px 12px;
				background-color: white;
				color: black;
				font-weight: bold;
				border: 2px solid #000;
				border-radius: 20px;
				cursor: pointer;
				transition: background-color 0.3s;
			}

			#menu3 form input[type="submit"]:hover {
				background-color: #ffeb3b; 
			}

			#menu1 {
				background-color: #191970;
				width: 180px;  
				height: 50px;            
				display: flex;
				align-items: center;       
				padding-left: 20px;   
				height: 60px;      
			}

			#menu1 .menu{
				font-size: 25px;
			}


			.pagination {
				clear: both;
				text-align: center;
				margin: 30px 0;
			}

			.pagination a, .pagination span {
				padding: 6px 10px;
				margin: 0 3px;
				text-decoration: none;
				border: 1px solid #ccc;
				border-radius: 4px;
				color: #333;
			}

			.pagination .current-page {
				background-color: #007bff;
				color: white;
				border: 1px solid #007bff;
			}

			.logo{
				text-align: center;
				margin-top: 20px;
			}
			
		</style>
		
		
	</head>
	<!-- 3. Thân trang – mở đầu với onload="ShowTime()"-->
	<!-- htGio -->
	<body onload="htGio()"> 
		<!-- TrangWeb Toàn bộ trang web-->
		<div id="WebPage">
			<!--PhanDau Phần đầu trang -->
			<div id="Header">
				<?php
					if (isset($_SESSION['FullName'])) {
						echo "<h3>Xin chào " . $_SESSION['FullName'] . "<a href='dang_xuat_xu_ly.php'> | Đăng xuất</a></h3>";
					} else {
						echo "Chưa đăng nhập";
					}
				?>
			</div>
			<!--PhanMenu1  Đây là thanh menu ngang  -->
			<div class="MenuNgang">
				<div id="menu1">
					<a class = "menu" href="index.php?do=home">Homepage</a>  
					
				</div>
				<!--PhanMenu2  Dành cho submenu-->
				<div id="PhanMenu2">
					
				</div>
				<!-- PhanMenu3 Thanh tìm kiếm khi người dùng nhập từ khóa vào thanh thì gọ hàm search_process.php -->
				<div id="menu3">
					<!--  search_xuly-->
					<form action="index.php?do=search_process" method="post">
						Find: <input type="text" name="search" />
						<input type="submit" name="ok" value="search" />
					</form>
				</div>
			</div>
			<!--  PhanGiua phần giữa trang-->
			<div id="MiddlePart">
				<!-- BenTrai  cột trái của phần giữa dùng để chứa các chức năng tùy chọn -->
				<div id="Left">

				<h3>System</h3>
				<?php
				if (!isset($_SESSION['UserID'])) {
					echo '<ul>
							<li><a href="index.php?do=dang_nhap">Sign In</a></li><br/>
							<li><a href="index.php?do=dang_ky">Sign Up</a></li><br/>
						  </ul>';
				} else {
					echo '<ul>
							<li><a href="index.php?do=doi_mat_khau">Change Password</a></li><br/>
							<li><a href="index.php?do=tai_khoan">Pofile Information</a></li><br/>
							<li><a href="dang_xuat_xu_ly.php">Log Out</a></li><br/>
						  </ul>';
				}
				?>


				<h3>Categories</h3>
					<!-- Hiển thị toàn bộ danh mục sản phẩm từ bảng tbl_categories -->
					<?php
						$sql = "SELECT * FROM `tbl_categories` WHERE 1";
						$list = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$list) {
							die("Unable to execute SQL statement: " . $connect->connect_error);
							exit();
						}
						
					?>
					<!--menudung  Hiển thị danh mục sản phẩm tương tự như một menu đọc. Trong đó khi nhấp vào thì sẽ lọc sản phẩm theo danh mục Categories -->
					<div id="use_menu">
					  <ul>						
						
							<?php
							
								while ($row = $list->fetch_array(MYSQLI_ASSOC)) 
								{
									
									echo "<li><a href='index.php?do=product-category&id_cate=" . $row['CategoryID'] . "'>" . $row['CategoryName'] . "</a></li>";   
									//echo "<li><a href='index.php?do=sanpham_nhasanxuat&id_nsx=" . $row['IdNhaSanXuat'] . "'>" . $row['TenNhaSanXuat'] . "</a></li>";   
  								}
							?>  
						  
					   </ul>
						
					</div>	
					<!--  -->
					<h3>More Function</h3>
					  <ul>						
							<li><a href='index.php?do=gio_hang'>Shopping Cart</a></li>
							<br/>
							<li><a href='#'>Help</a></li>  
							<br/>
					   </ul>
			</div>		
					
								
					
					
					
				</div>	
				<!--Giua Phần chính của phần giữa trang -->
				<div id="Middle">
					<!-- <table border="0" cellspacing="0" width="750" align="center" valign="top">
						<tr>
							<td>
								
								<?php include 'jquery.php'; ?>
							</td>
						</tr>
					</table> -->
				
					<!--Chứa layout hiển thị danh sách các sản phẩm qua file jquery.php
								 	Đây là phần quan trọng nhất
										Dựa vào tham số do trong URL, tải file PHP tương ứng 
									-	?do=home → home.php
									-	?do=product-category → product-category.php
									-	?do=search_process → search_process.php
									Nếu không có do mặc định sẽ là trang home.php-->
					<?php
						
						$do = isset($_GET['do']) ? $_GET['do'] : "home";
						
						include $do . ".php";
					?>
					
					
				</div>
			<!--PhanCuoi  Chân trang footer-->	
			<!-- Footer -->

<footer id="Footer">

    <p>Copyright &copy; 2025 by <strong>HKHuang</strong>. All rights reserved.</p>

    <p>
        Country & Region:
        <a href="#">Singapore</a> |
        <a href="#">Indonesia</a> |
        <a href="#">Chinese</a> |
        <a href="#">Malaysia</a> |
        <a href="#">Vietnam</a> |
        <a href="#">Philippines</a> |
        <a href="#">Brazil</a> |
        <a href="#">Mexico</a> |
        <a href="#">Colombia</a> |
        <a href="#">Chile</a> |
        <a href="#">Taiwan</a>
    </p>

    <p>
        <a href="#">Company Introduction</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Privacy Policy</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Store system</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Job posting</a>
    </p>

    <p>
        <a href="#">Operating regulations</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Online shopping guide</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Warranty system</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Installment purchase guide</a>
    </p>

    <p>
        <a href="#">Return policy</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Customer Feedback Installment Policy</a> &nbsp;&nbsp;&nbsp;
        <a href="#">Frequently Asked Questions about purchasing</a>
    </p>

    <div class="logo" style="margin: 20px 0;">
        <img src="images/logoHKHuang01.jpg" alt="Logo 1" style="height: 60px; margin: 0 10px;">
        <img src="images/logoHKHuang02.jpg" alt="Logo 2" style="height: 60px; margin: 0 10px;">
        <img src="images/thanhtoan.jpg" alt="Payment Methods" style="height: 60px; margin: 0 10px;">
    </div>

    <p><strong>HK.Huang Company Limited</strong></p>

    <p>
        Contact: Nguyen Phuoc Huy. Email:
        <a href="mailto:huy_dth225654@agu.edu.vn" style="color: lightblue;">huy_dth225654@agu.edu.vn</a><br>
        Contact: Huynh Quoc Huy. Email:
        <a href="mailto:huy_dth225650@agu.edu.vn" style="color: lightblue;">huy_dth225650@agu.edu.vn</a>
    </p>

</footer>

		</div>

		

		<script type="text/javascript" src="scripts/basic.js"></script>
		
		<script type="text/javascript" src="scripts/ckeditor/ckeditor.js"></script>
		<!-- <script type="text/javascript" src="scripts/ckfinder/ckfinder.js"></script> -->
	
		
	</body>
</html>