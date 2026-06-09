<?php
    session_start();
    include_once 'config.php';
    $UserID = $_SESSION['UserID'];

    $FullName = $_POST['fullname'];
    $Phone = $_POST['phone'];
    $Email = $_POST['email'];
    $Address = $_POST['address'];
    $UserName = $_POST['username'];



    // Update user information in the database
    $sql = "UPDATE tbl_users SET FullName = ?, Phone = ?, Email = ?, Address = ?, UserName = ? WHERE UserID = ?";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        die("SQL error: " . $connect->error);
    }
    $stmt->bind_param("sssssi", $FullName, $Phone, $Email, $Address, $UserName, $UserID);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Cập nhật thông tin tài khoản thành công!');</script>";
        echo "<script>window.location.href='index.php?do=tai_khoan';</script>";
    } else {
        echo "<script>alert('Cập nhật thông tin tài khoản thất bại');</script>";
        echo "<script>window.history.back();</script>";
    }
?>