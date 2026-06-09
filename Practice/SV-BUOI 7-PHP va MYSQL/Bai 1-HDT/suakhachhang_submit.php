<?php
include_once "cauhinh.php";
//Lấy dữ liệu từ form
$MaKH = $_POST['MaKH'];
$HoTen = $_POST['HoTen'];
$NamSinh = $_POST['NamSinh'];
$GioiTinh = $_POST['GioiTinh'];
$DiemMuaHang = $_POST['DiemMuaHang'];
$GhiChu = $_POST['GhiChu'];
//Kiểm tra
if (trim($HoTen) == "")
    echo "Full Name cannot be left blank";
elseif (trim($NamSinh) == "" || !is_numeric($NamSinh))
    echo "Birth Year cannot be left blank and must is number!";
elseif (trim($DiemMuaHang) == "" || !is_numeric($DiemMuaHang))
    echo "Buy Point cannot be left blank and must is number!";
else {
    //Cập nhật dữ liệu vào bảng khachhang
    $sql = "UPDATE khachhang
            SET HoVaTen = '$HoTen',
                NamSinh = '$NamSinh',
                GioiTinh = '$GioiTinh',   
                DiemMuaHang = '$DiemMuaHang',
                GhiChu = '$GhiChu'         
            WHERE MaKH = $MaKH";
    $danhsach = $connect->query($sql);

    if ($connect->query($sql) === TRUE) {
        //Chuyển hướng về danh sách nhân viên
        header("Location: danhsachkhachhang.php");
    } else {
        echo "Error: " . $sql . "<br>" . $connect->error;
    }
    //Đóng database
    $connect->close();
}
