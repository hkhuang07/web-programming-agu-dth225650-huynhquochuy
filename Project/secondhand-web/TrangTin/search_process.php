<?php
    // Kiểm tra nếu người dùng đã nhấn nút tìm kiếm (có gửi biến 'ok')
    if (isset($_REQUEST['ok'])) {

        // Lấy dữ liệu từ ô tìm kiếm và dùng addslashes để tránh lỗi SQL Injection
        $search = addslashes($_POST['search']);
        
        // Tạo câu lệnh SQL để tìm sản phẩm theo tên hoặc cấu hình (Config)
        // Sử dụng LIKE với dấu % để tìm kiếm không phân biệt vị trí chuỗi
        $sql = "SELECT * FROM tbl_products WHERE ProductName LIKE '%$search%'";

        // Thực thi truy vấn SQL
        $list = $connect->query($sql);

        // Nếu truy vấn thất bại thì báo lỗi và dừng chương trình
        if (!$list) {
            die("Unable to execute SQL statement: " . $connect->connect_error);
            exit();
        }

        // Đếm số lượng bản ghi trả về từ kết quả tìm kiếm
        $num = mysqli_num_rows($list);

        // Kiểm tra nếu ô tìm kiếm trống thì thông báo yêu cầu nhập dữ liệu
        if (empty($search)) {
            echo "Please enter data in the search box";
        } 
        else {
            // Nếu có dữ liệu tìm kiếm
            if ($num > 0 && $search != "") {

                // Hiển thị số lượng kết quả tìm kiếm được
                echo "<h3>$num result(s) found for keyword <b>$search</b> <br /></h3>";

                // Vòng lặp để hiển thị từng sản phẩm tìm được
                while ($row = $list->fetch_array(MYSQLI_ASSOC)) {	
                    
                    // Tính toán giá sau khi giảm giá (nếu có)
                    $price = $row['Price'] - (($row['Discount'] / 100) * $row['Price']);
                    
                    // Tạo giao diện cho từng sản phẩm tìm thấy
                    echo "<div class='productframe'>";
                        echo "<div class='card'>";
                            // Link tới trang chi tiết sản phẩm
                            echo "<a href='index.php?do=product-details&id_pro=" . $row['ProductID'] . "&id_cate=" . $row['CategoryID'] . "'>";
                                // Hiển thị hình ảnh sản phẩm
                                echo "<img class='imagebutton' src=images/" . $row["Image"] . " style='width: 190px; height: 140px;'>";
                                echo "<span class='buttonname'></span> <br />";
                            echo "</a>";
                            // Hiển thị số lượt xem và giá đã giảm
                            echo "<span class=\"view\">". $row['View'] ." View </span><span class=\"saleprice\">". number_format($price)." VNĐ</span>";
                            // Hiển thị giá gốc
                            echo "<br /><span class=\"view\"></span><span class=\"price\">". number_format($row['Price'])." đ</span>";
                        echo "</div>";

                        // Hiển thị tên sản phẩm dưới hình ảnh
                        echo "<p><a href='index.php?do=product-details&id_pro=" . $row['ProductID'] . "&id_cate=" . $row['CategoryID'] . "'>" . $row['ProductName'] . "</a></p>";
                    echo "</div>";
                }
            } 
            else {
                // Nếu không tìm thấy sản phẩm nào
                echo "No results found!";
            }
        }
    }
?>
