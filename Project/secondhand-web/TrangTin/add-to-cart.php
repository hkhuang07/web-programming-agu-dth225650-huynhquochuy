<?php
session_start();
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['UserID']) || empty($_SESSION['UserID'])) {
        echo "<script>alert('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!'); window.history.back();</script>";
        exit;
    }

    $productID = intval($_POST['ProductID']);
    $price = floatval($_POST['Price']);
    $quantity = intval($_POST['Quantity']);
    $userID = $_SESSION['UserID'];

    if ($productID <= 0 || $quantity <= 0 || $price <= 0) {
        die("Dữ liệu không hợp lệ.");
    }

    //Tạo đơn hàng nếu chưa có
    if (!isset($_SESSION['OrderID'])) {
        $orderDate = date('Y-m-d');
        $status = 'Pending';
        $totalAmount = 0;

        $insertOrderQuery = $connect->prepare("INSERT INTO tbl_orders (OrderDate, UserID, Status, TotalAmount) VALUES (?, ?, ?, ?)");
        $insertOrderQuery->bind_param("sisi", $orderDate, $userID, $status, $totalAmount);
        $insertOrderQuery->execute();

        $_SESSION['OrderID'] = $connect->insert_id;
    }

    $orderID = $_SESSION['OrderID'];

    // Kiểm tra sản phẩm có tồn tại không
    $productQuery = $connect->prepare("SELECT ProductName FROM tbl_products WHERE ProductID = ?");
    $productQuery->bind_param("i", $productID);
    $productQuery->execute();
    $productResult = $productQuery->get_result();

    if ($productResult->num_rows === 0) {
        die("Không tìm thấy sản phẩm.");
    }

    $product = $productResult->fetch_assoc();
    $productName = $product['ProductName'];

    // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
    $checkItemQuery = $connect->prepare("SELECT Quantity FROM tbl_order_items WHERE OrderID = ? AND ProductID = ?");
    $checkItemQuery->bind_param("ii", $orderID, $productID);
    $checkItemQuery->execute();
    $checkItemResult = $checkItemQuery->get_result();

    if ($checkItemResult->num_rows > 0) {
        echo "<script>alert('Sản phẩm đã có trong giỏ hàng!'); window.history.back();</script>";
    } else {
        // Thêm sản phẩm vào chi tiết đơn hàng
        $insertItemQuery = $connect->prepare("INSERT INTO tbl_order_items (OrderID, ProductID, Price, Quantity) VALUES (?, ?, ?, ?)");
        $insertItemQuery->bind_param("iisi", $orderID, $productID, $price, $quantity);
        $insertItemQuery->execute();

        // Update the total amount in tbl_orders
        $updateTotalQuery = $connect->prepare("UPDATE tbl_orders SET TotalAmount = TotalAmount + ? WHERE OrderID = ?");
        $totalPrice = $price * $quantity;
        $updateTotalQuery->bind_param("si", $totalPrice, $orderID);
        $updateTotalQuery->execute();

        

        if ($updateStmt->affected_rows === 0) {
            echo "<script>alert('Không thể cập nhật số lượng sản phẩm!'); window.history.back();</script>";
            exit;
        }

        echo "<script>alert('Đã thêm sản phẩm \"$productName\" vào giỏ hàng!'); window.history.back();</script>";
    }
}
?>
