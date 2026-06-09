<?php
// Kết nối đến cơ sở dữ liệu
include_once 'config.php';



// Lấy ProductID từ form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ProductID'])) {
    $productID = $_POST['ProductID'];

    // Tăng lượt yêu thích lên 1
    $sql = "UPDATE tbl_products SET FavoriteCount = FavoriteCount + 1 WHERE ProductID = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("i", $productID);

    if ($stmt->execute()) {
        echo "<script>alert('Thêm vào danh sách yêu thích thành công!');</script>";
        echo "<script>window.location.href = 'index.php?do=product-details&id_pro=$productID';</script>"; // Chuyển hướng về trang chi tiết sản phẩm
    } else {
        echo "Lỗi: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Dữ liệu không hợp lệ.";
}

$connect->close();
?>