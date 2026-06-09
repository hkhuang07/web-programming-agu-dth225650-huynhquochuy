<?php
include_once 'config.php';

if (isset($_GET['OrderItemID'])) {
    $orderItemID = intval($_GET['OrderItemID']);

    // B1: Lấy thông tin ProductID và Quantity trước
    $quantityQuery = "SELECT ProductID, Quantity FROM tbl_order_items WHERE OrderItemID = ?";
    $quantityStmt = $connect->prepare($quantityQuery);
    $quantityStmt->bind_param("i", $orderItemID);
    $quantityStmt->execute();
    $result = $quantityStmt->get_result();
    $orderItem = $result->fetch_assoc();
    $quantityStmt->close();

    if ($orderItem) {
        $productID = $orderItem['ProductID'];
        $quantity = $orderItem['Quantity'];

        // B2: Xóa khỏi bảng order_items
        $sql = "DELETE FROM tbl_order_items WHERE OrderItemID = ?";
        $stmt = $connect->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $orderItemID);

            if ($stmt->execute()) {
                // B3: Cập nhật lại số lượng hàng trong tbl_products
                $updateQuery = "UPDATE tbl_products SET Quantity = Quantity + ? WHERE ProductID = ?";
                $updateStmt = $connect->prepare($updateQuery);
                $updateStmt->bind_param("ii", $quantity, $productID);
                $updateStmt->execute();
                $updateStmt->close();

                echo "<script>alert('Item deleted successfully!');</script>";
                echo "<script>window.location.href = 'index.php?do=gio_hang';</script>";
            } else {
                echo "Error deleting item: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $connect->error;
        }
    } else {
        echo "Item not found.";
    }

    $connect->close();
} else {
    echo "OrderItemID not provided.";
}
?>
