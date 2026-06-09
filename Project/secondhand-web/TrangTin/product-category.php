<?php
// Lấy mã lĩnh vực
$CategoryID = $_GET["id_cate"];

// Xác định số sản phẩm trên mỗi trang
$productsPerPage = 6;

// Xác định trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính toán vị trí bắt đầu cho LIMIT
$start = ($page - 1) * $productsPerPage;

// Lấy thông tin danh mục sản phẩm từ cơ sở dữ liệu
$selectCate = "SELECT * FROM tbl_categories WHERE CategoryID='" . $CategoryID . "'";
$list1 = $connect->query($selectCate);
$row1 = $list1->fetch_array(MYSQLI_ASSOC);

// Lấy danh sách sản phẩm của danh mục theo số lượng giới hạn
$selectProDESC = "SELECT * FROM tbl_products WHERE CategoryID='" . $CategoryID . "' ORDER BY `ProductID` DESC LIMIT $start, $productsPerPage";
$list = $connect->query($selectProDESC);

// Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
if (!$list) {
	die("Unable to execute SQL statement: " . $connect->connect_error);
	exit();
}

// Lấy tổng số sản phẩm trong danh mục
$selectPro = "SELECT COUNT(*) AS total FROM tbl_products WHERE CategoryID='" . $CategoryID . "'";
$list2 = $connect->query($selectPro);
$row2 = $list2->fetch_array(MYSQLI_ASSOC);
$totalProducts = $row2['total'];

// Tính tổng số trang
$totalPages = ceil($totalProducts / $productsPerPage);

// Hiển thị danh sách sản phẩm của danh mục đó
while ($row = $list->fetch_array(MYSQLI_ASSOC)) {
	$price = $row['Price'] - (($row['Discount'] / 100) * $row['Price']);
	echo "<div class='productframe'>";
	echo "<div class='card'>";
	echo "<a href='index.php?do=product-details&id_pro=" . $row['ProductID'] . "&id_cate=" . $row['CategoryID'] . "'>";
	echo "<img class='imagebutton' src='images/" . $row["Image"] . "' style='width: 190px; height: 140px;' onerror=\"this.onerror=null; this.src='images/default.jpg';\">";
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
if ($page > 1) {
	echo "<a href='index.php?do=product-category&id_cate=" . $CategoryID . "&page=" . ($page - 1) . "'>&laquo; Previous</a>";
}
for ($i = 1; $i <= $totalPages; $i++) {
	if ($i == $page) {
		echo "<span class='current-page'> $i</span>";
	} else {
		echo "<a href='index.php?do=product-category&id_cate=" . $CategoryID . "&page=$i'> $i</a>";
	}
}
if ($page < $totalPages) {
	echo "<a href='index.php?do=product-category&id_cate=" . $CategoryID . "&page=" . ($page + 1) . "'>Next &raquo;</a>";
}
echo "</div>";
?>
