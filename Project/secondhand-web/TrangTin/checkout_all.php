<?php
// Kết nối cơ sở dữ liệu
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $orderIDs = isset($_POST['order_ids']) ? explode(',', $_POST['order_ids']) : [];
    $userID = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

    if (!empty($orderIDs) && $userID > 0) {
        try {
            // Bắt đầu transaction
            $connect->begin_transaction();

            // --- Lấy thông tin sản phẩm từ tbl_order_items ---
            $placeholders = implode(',', array_fill(0, count($orderIDs), '?'));
            $types = str_repeat('i', count($orderIDs));
            $query = "SELECT ProductID, Quantity FROM tbl_order_items WHERE OrderItemID IN ($placeholders)";
            $stmt = $connect->prepare($query);
            $stmt->bind_param($types, ...$orderIDs);
            $stmt->execute();
            $result = $stmt->get_result();
            $orderItems = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            // --- Cập nhật PurchaseCount và Quantity trong tbl_products ---
            $query = "UPDATE tbl_products 
                      SET PurchaseCount = PurchaseCount + ?, 
                          Quantity = Quantity - ? 
                      WHERE ProductID = ?";
            $stmt = $connect->prepare($query);
            foreach ($orderItems as $item) {
                $productID = $item['ProductID'];
                $quantity = $item['Quantity'];
                $stmt->bind_param('iii', $quantity, $quantity, $productID);
                $stmt->execute();
            }
            $stmt->close();

            // --- Xóa các sản phẩm khỏi tbl_order_items ---
            $query = "DELETE FROM tbl_order_items WHERE OrderItemID IN ($placeholders)";
            $stmt = $connect->prepare($query);
            $stmt->bind_param($types, ...$orderIDs);
            $stmt->execute();
            $stmt->close();

            // --- Cập nhật trạng thái đơn hàng trong tbl_orders thành 'Resolved' thông qua UserID ---
            $stmt = $connect->prepare("UPDATE tbl_orders SET Status = 'Resolved' WHERE UserID = ?");
            $stmt->bind_param('i', $userID);
            $stmt->execute();
            $stmt->close();

            // Commit transaction
            $connect->commit();

            unset($_SESSION['OrderID']); // Xóa OrderID khỏi session

            echo "<script>alert('Thanh toán thành công!');</script>";
            echo "<script>window.location.href = 'index.php?do=gio_hang';</script>";
        } catch (Exception $e) {
            $connect->rollback();
            echo "Lỗi khi xử lý thanh toán: " . $e->getMessage();
        }
    } else {
        echo "Dữ liệu không hợp lệ.";
    }
} else {
    echo "Phương thức không được hỗ trợ.";
}
?>
