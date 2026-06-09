<!DOCTYPE html>
<html>
	<head>
		<title>2H Secondhand Storage</title>
		<meta charset="utf-8" />
	</head>
	<body>

	<?php
		// Số sản phẩm hiển thị trên mỗi trang
		$products_per_page = 9;

		// Xác định trang hiện tại từ tham số URL, mặc định là trang 1
		$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		if ($current_page < 1) {
			$current_page = 1;
		}

		// Tính toán offset cho truy vấn SQL
		$offset = ($current_page - 1) * $products_per_page;

		// Truy vấn danh sách sản phẩm từ cơ sở dữ liệu
		$sql = "SELECT pro.ProductID, pro.ProductName, pro.CategoryID, pro.Image, pro.Price, pro.Quantity, pro.Description, pro.Config, pro.Discount, pro.View, cate.CategoryID, cate.CategoryName
				FROM (tbl_categories cate INNER JOIN tbl_products pro ON pro.CategoryID=cate.CategoryID)
				ORDER BY View DESC LIMIT $offset, $products_per_page";

		$list = $connect->query($sql);

		// Xuất thông báo lỗi và thoát nếu không thực hiện được câu lệnh SQL
		if (!$list) {
			die("Unable to execute SQL statement: " . $connect->connect_error);
			exit();
		}

		// Đếm tổng số sản phẩm trong cơ sở dữ liệu
		$total_products_sql = "SELECT COUNT(*) AS total FROM tbl_products";
		$total_products_result = $connect->query($total_products_sql);
		$total_products_row = $total_products_result->fetch_assoc();
		$total_products = $total_products_row['total'];

		// Tính tổng số trang
		$total_pages = ceil($total_products / $products_per_page);

		// Hiển thị từng sản phẩm
		while ($row = $list->fetch_array(MYSQLI_ASSOC)) {
			$price = $row['Price'] - (($row['Discount'] / 100) * $row['Price']);
			echo "<div class='productframe'>";
				echo "<div class='card'>";
					echo "<a href='index.php?do=product-details&id_pro=" . $row['ProductID'] . "&id_cate=" . $row['CategoryID'] . "'>";
						echo "<img class='imagebutton' src=images/" . $row["Image"] . " style='width: 190px; height: 140px; ' onerror=\"this.onerror=null; this.src='images/default.jpg';\">";
						echo "<span class='buttonname'></span> <br />";
					echo "</a>";
					echo "<span class=\"view\">" . $row['View'] . " Views: </span><span class=\"saleprice\">" . number_format($price) . " VNĐ</span>";
					echo "<br /><span class=\"view\"></span><span class=\"price\">" . number_format($row['Price']) . " VNĐ</span>";
				echo "</div>";
				echo "<p><a href='index.php?do=product-details&id_pro=" . $row['ProductID'] . "&id_cate=" . $row['CategoryID'] . "'>" . $row['ProductName'] . "</a></p>";
			echo "</div>";
		}

		// Hiển thị phân trang
		echo "<div class='pagination'>";
		if ($current_page > 1) {
			echo "<a href='index.php?do=home&page=" . ($current_page - 1) . "'>Previous</a>";
		}
		for ($i = 1; $i <= $total_pages; $i++) {
			if ($i == $current_page) {
				echo "<span class='current-page'> $i</span>";
			} else {
				echo "<a href='index.php?do=home&page=$i'> $i</a>";
			}
		}
		if ($current_page < $total_pages) {
			echo "<a href='index.php?do=home&page=" . ($current_page + 1) . "'>Next</a>";
		}
		echo "</div>";
	?>
	</body>
</html>
