

<?php
include_once "cauhinh.php";
//Mã KH cần xóa từ thanh địa chỉ
$id = $_GET['id'];
$sql = "DELETE FROM `khachhang` WHERE MaKH = $id";
$danhsach = $connect->query($sql);

if ($connect->query($sql) === TRUE) {
    //Chuyển hướng về danh sách nhân viên
    header("Location: danhsachkhachhang.php");
} else {
    echo "Error: " . $sql . "<br>" . $connect->error;
}
//Close database 
$connect->close();
?>




