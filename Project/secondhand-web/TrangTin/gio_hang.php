<?php
// ... (phần đầu giữ nguyên)
include_once 'config.php'; // Include your database connection file

if (!isset($_SESSION['UserID'])) {
    echo "Bạn cần đăng nhập để xem giỏ hàng.";
    exit;
}

$UserID = $_SESSION['UserID'];

// Fetch user information
$userSql = "SELECT FullName FROM tbl_users WHERE UserID = ?";
$userStmt = $connect->prepare($userSql);
if (!$userStmt) {
    die("SQL error: " . $connect->error);
}
$userStmt->bind_param("i", $UserID);
$userStmt->execute();
$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$FullName = $user['FullName'] ?? 'Khách hàng';

// Fetch orders and order items for the logged-in user with Status = 'Pending'
$sql = "SELECT oi.OrderItemID, oi.ProductID, oi.Quantity, oi.Price, 
               p.ProductName, p.Image, (oi.Price * oi.Quantity) AS ThanhTien
        FROM tbl_orders o
        INNER JOIN tbl_order_items oi ON o.OrderID = oi.OrderID
        INNER JOIN tbl_products p ON oi.ProductID = p.ProductID
        WHERE o.UserID = ? AND o.Status = 'Pending'";
$stmt = $connect->prepare($sql);
if (!$stmt) {
    die("SQL error: " . $connect->error);
}

$stmt->bind_param("i", $UserID);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total amount
$totalAmount = 0;
while ($row = $result->fetch_assoc()) {
    $totalAmount += $row['ThanhTien'];
}
// Reset result pointer for reuse
$result->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        img {
            max-width: 100px;
        }

        h1 {
            text-align: center;
            color: #333;
            font-family: Arial, sans-serif;
            margin-top: 20px;
        }
        p {
            text-align: center;
            font-family: Arial, sans-serif;
            color: #555;
        }
        th {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
        }

        .checkout-button {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 5px;
        }
        .checkout-button:hover {
            background-color: #45a049; /* Darker green */
        }
    </style>
</head>
<body>
    <h1>Shopping cart</h1>
    <p><strong>Full name:</strong> <?php echo htmlspecialchars($FullName); ?></p>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Image</th>
                <th>Product name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $stt = 1;
                $orderIDs = []; // Mảng lưu trữ OrderID
                while ($row = $result->fetch_assoc()) {
                    $orderIDs[] = $row['OrderItemID']; // Lưu OrderItemID vào mảng
                    echo "<tr>";
                        echo "<td>" . $stt++ . "</td>";
                        echo "<td><img src='images/" . htmlspecialchars($row['Image']) . "' alt='Product Image' onerror=\"this.onerror=null; this.src='images/default.jpg';\"></td>";
                        echo "<td>" . htmlspecialchars($row['ProductName']) . "</td>";
                        echo "<td>" . number_format($row['Price'], 0, ',', '.') . " VND</td>";
                        echo "<td>" . htmlspecialchars($row['Quantity']) . "</td>";
                        echo "<td>" . number_format($row['ThanhTien'], 0, ',', '.') . " VND</td>";
                        echo "<td>
                                <a href='edit_item.php?OrderItemID=" . $row['OrderItemID'] . "'> <img src='images/repair_icon.png' alt='repair_icon' width='30'> </a>
                                <a href='delete_item.php?OrderItemID=" . $row['OrderItemID'] . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sản phẩm này?\")'><img src='images/remove_icon.png' alt='remove_icon' width='30'> </a>
                                <a href='checkout.php?OrderItemID=" . $row['OrderItemID'] . "' onclick='return confirm(\"Xác nhận thanh toán cho sản phẩm này?\")'><img src='images/payment_icon.png' alt='payment_icon' width='30'> </a>
                            </td>";
                    echo "</tr>";
                }
                echo "<tr>
                        <td colspan='6'><b>Total amount</b></td>
                        <td>" . number_format($totalAmount, 0, ',', '.') . " VND</td>
                    </tr>";
            } else {
                echo "<tr><td colspan='7'>Giỏ hàng trống.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    

    <?php if (!empty($orderIDs)) : ?>
        <form action="checkout_all.php" method="POST" style="text-align: center; margin-top: 20px;">
            <input type="hidden" name="order_ids" value="<?php echo implode(',', $orderIDs); ?>">
            <input type="hidden" name="user_id" value="<?php echo $UserID; ?>">
            <button onclick="return confirm('Xác nhận thanh toán cho tất cả sản phẩm?')" type="submit" class="checkout-button">
                <img src="images/payment_icon.png" alt="payment_icon" width="30">
                <span>Checkout all</span>
            </button>
        </form>
    <?php endif; ?>
</body>
</html>

<?php
$stmt->close();
$userStmt->close();
$connect->close();
?>
