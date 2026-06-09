<?php
// Include database connection
include_once 'config.php'; // Include your database connection file

if (isset($_GET['OrderItemID'])) {
    $orderItemID = intval($_GET['OrderItemID']);

    // Start a transaction
    $connect->begin_transaction();

    try {
        // Get the order item details
        $query = "SELECT ProductID, Quantity FROM tbl_order_items WHERE OrderItemID = ?";
        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $orderItemID);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $orderItem = $result->fetch_assoc();
            $productID = $orderItem['ProductID'];
            $quantity = $orderItem['Quantity'];

            // Update the quantity in tbl_products
            $updateQuery = "UPDATE tbl_products SET PurchaseCount = PurchaseCount + ? WHERE ProductID = ?";
            $updateStmt = $connect->prepare($updateQuery);
            $updateStmt->bind_param("ii", $quantity, $productID);
            $updateStmt->execute();

            // Trừ số lượng sản phẩm trong tbl_products
            $updateQuery = "UPDATE tbl_products SET Quantity = Quantity - ? WHERE ProductID = ?";
            $updateStmt = $connect->prepare($updateQuery);
            $updateStmt->bind_param("ii", $quantity, $productID);
            $updateStmt->execute();

            

            // Delete the order item from tbl_order_items
            $deleteQuery = "DELETE FROM tbl_order_items WHERE OrderItemID = ?";
            $deleteStmt = $connect->prepare($deleteQuery);
            $deleteStmt->bind_param("i", $orderItemID);
            $deleteStmt->execute();

            // Commit the transaction
            $connect->commit();

            echo "<script>alert('Order item processed successfully!');</script>";
            echo "<script>window.location.href = 'index.php?do=gio_hang';</script>"; // Redirect to cart page
        } else {
            echo "<script>alert('Order item not found!');</script>";
            echo "<script>window.location.href = 'index.php?do=gio_hang';</script>"; // Redirect to cart page
        }
    } catch (Exception $e) {
        // Rollback the transaction in case of error
        $connect->rollback();
        echo "Error processing order item: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>