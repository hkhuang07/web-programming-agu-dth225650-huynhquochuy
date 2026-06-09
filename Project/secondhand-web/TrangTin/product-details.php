<head>
	<style>
		.add-to-cart-button {
			background-color: #4CAF50; /* Màu xanh lá cây */
			color: white; /* Chữ màu trắng */
			padding: 10px 20px; /* Khoảng cách bên trong */
			text-align: center; /* Canh giữa */
			text-decoration: none; /* Không gạch chân */
			display: inline-block; /* Hiển thị như một khối nội tuyến */
			font-size: 16px; /* Kích thước chữ */
			margin: 4px 2px; /* Khoảng cách bên ngoài */
			cursor: pointer; /* Con trỏ chuột dạng tay khi di chuột qua */
		}
		.add-to-cart-button:hover {
			background-color: #45a049; /* Màu xanh lá cây đậm khi hover */
		}

		.add-to-cart-form {
			margin-top: 20px; /* Khoảng cách phía trên */
		}
		.add-to-cart-form label {
			font-size: 20px; /* Kích thước chữ */
			margin-left: 10px; /* Khoảng cách bên phải */
			font-weight: bold; /* Chữ đậm */
		}

		.add-to-cart-form input[type="number"] {
			width: 50px; 
			height: 30px;
			margin-right: 10px;
			margin-left: 10px; 
			padding: 5px; /* Khoảng cách bên trong */
			font-size: 16px; /* Kích thước chữ */
		}
		.add-to-cart-form input[type="hidden"] {
			display: none; /* Ẩn các trường ẩn */
		}

		




	</style>
</head>


<?php
// 1. Lấy ID sản phẩm từ URL.
    // id_pro là tham số trên URL dạng: index.php?do=product-details&id_pro=5
    $ProductID = $_GET['id_pro'];

	// 2. Lấy thông tin chi tiết sản phẩm
    /*
    - Câu lệnh SQL này lấy dữ liệu từ 2 bảng:
        + tbl_product (bảng sản phẩm, alias là P)
        + tbl_categories (bảng danh mục sản phẩm, alias là C)
    - Điều kiện: sản phẩm phải cùng CategoryID với danh mục.
    
    */
	$sql = "SELECT *
			FROM tbl_products P, tbl_categories C
			WHERE P.CategoryID = C.CategoryID AND P.ProductID = $ProductID";

	// 3. Thực thi câu truy vấn
	$list = $connect->query($sql);
    // 4. Kiểm tra nếu truy vấn thất bại thì dừng chương trình và in ra lỗi
	if (!$list) {
		die("Unable to execute SQL statement: " . $connect->connect_error);
		exit();
	}
	// 5. Lấy dữ liệu sản phẩm ra 1 dòng, dạng mảng (associative array)
	$row = $list->fetch_array(MYSQLI_ASSOC); 
	
  	// 6. Tăng lượt xem sản phẩm thêm 1 mỗi lần người dùng vào trang chi tiết
    /*
    - Khi người dùng xem sản phẩm này => cộng 1 vào trường View trong bảng tbl_products.
    */
	$sql = "UPDATE tbl_products SET View = View + 1 WHERE ProductID = $ProductID";
	$view_query = $connect->query($sql);
	
	// 7. Tính giá đã giảm (nếu có Discount).
    /*
    - Discount là phần trăm khuyến mãi.
    - price = giá gốc - (giá gốc * % khuyến mãi).
    */
	//$price = $row['Price'] - (($row['Discount'] /100) * $row['Price']);

	if ($row) {
		$price = $row['Price'] - (($row['Discount'] / 100) * $row['Price']);
	} else {
		// handle error, e.g. show message or set default price
		$price = 0;
		echo "Product not found.";
	}
	
	
?>
<table>
	<tr> 
		<td>            
			<!-- 8. Hiển thị tên sản phẩm -->
			<h2><?php echo $row['ProductName']; ?></h2>           
			 <!-- 9. Hiển thị tên danh mục sản phẩm -->
			<p class="summary">Categories: <?php echo $row['CategoryName']; ?></p>
            <!-- 10. Hiển thị giá gốc -->
			<p class="summary">Original price:<span class="price"><?php echo number_format($row['Price']); ?> VNĐ</span></p>
            <!-- 11. Hiển thị giá đã giảm -->
			<p class="summary">Price: <span class="saleprice"><?php echo number_format($price); ?> VNĐ</p>
            <!-- 12. Hiển thị số lượng tồn kho -->
			<p class="summary">Quantity: <?php echo $row['Quantity']; ?></p>
            <!-- 13. Hiển thị phần trăm giảm giá -->
			<p class="summary">Discount: <?php echo $row['Discount']; ?></p>
			<!-- 14. Hiển thị lượt thích -->
			<p class="summary">Favorite Count: <?php echo $row['FavoriteCount']; ?></p>

			<form action="add_favorite.php" method="POST">
				<input type="hidden" name="ProductID" value="<?php echo $ProductID; ?>">
				<button type="submit" class="add-to-cart-button">Favorite</button>
			</form>
			<!-- 14. Hiển thị lượt xem -->
			<p class="summary">Purchase Count: <?php echo $row['PurchaseCount']; ?></p>

			<p class="summary">View Count: <?php echo $row['View']; ?></p>

            <!-- 15. Hiển thị hình ảnh sản phẩm -->
			<p><?php echo "<img width=\"400\" src=\"images/" . $row["Image"] . "\" onerror=\"this.onerror=null; this.src='images/default.jpg';\">"; ?></p>			
		</td>
		<td>
			<img src="images/muangay.jpg" />
		</td>
		<tr>
			<td>
				<form method="post" action="add-to-cart.php" class="add-to-cart-form">
					<input type="hidden" name="ProductID" value="<?php echo $row['ProductID']; ?>">
					<input type="hidden" name="ProductName" value="<?php echo $row['ProductName']; ?>">
					<input type="hidden" name="Price" value="<?php echo $price; ?>">
					<label for="quantity">Quantity:</label>
					<input type="number" id="quantity" name="Quantity" value="1" min="1" max="<?php echo $row['Quantity']; ?>" required>
					<button type="submit" class="add-to-cart-button">Add to Shopping cart</button>
				</form>
			</td>
		</tr>
		<tr>
            <!-- 16. Hiển thị cấu hình chi tiết sản phẩm -->
			<td colspan="2">
				<h4 >Configuration:</h4>
				<p class="content"><?php echo $row['Config']; ?></p>
			</td>
		</tr>
	</tr>
</table>

<p>..................................................................................................</p>
<h3>Products from the same manufacturer: </h3>
<?php  
	
	include "product-category.php";
?>