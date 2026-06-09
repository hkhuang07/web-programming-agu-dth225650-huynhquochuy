<?php
// Kết nối cơ sở dữ liệu
include_once 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Lấy ID sản phẩm từ query string và đảm bảo là số nguyên

    // Câu lệnh SQL để xóa sản phẩm khỏi bảng gio_hang
    $sql = "DELETE FROM gio_hang WHERE id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Xóa sản phẩm thành công!'); window.history.back();</script>";
        Header("Location: index.php?do=gio_hang"); // Chuyển hướng về trang giỏ hàng
    } else {
        echo "<script>alert('Lỗi khi xóa sản phẩm: " . $stmt->error . "'); window.history.back();</script>";
        Header("Location: index.php?do=gio_hang"); // Chuyển hướng về trang giỏ hàng
    }

    $stmt->close();
} else {
    echo "Không tìm thấy ID sản phẩm.";
}

$conn->close();
?>