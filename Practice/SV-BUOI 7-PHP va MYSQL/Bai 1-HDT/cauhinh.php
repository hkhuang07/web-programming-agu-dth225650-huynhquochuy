<?php
header("Content-type: text/html; charset=utf-8");
$servername = "localhost";
$username = "root";
$password = "vertrigo";
$dbname = "qlkhtt";
$connect = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($connect, "utf8");
//Nếu kết nối bị lỗi thì xuất báo lỗi và thoát
if ($connect->connect_error) {
    die("Unconnected :" . $connect->connect_error);
    exit();
}
?>
