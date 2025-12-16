<?php
session_start();

// Nếu không có product_id → quay lại
if (!isset($_GET['product_id'])) {
    header("Location: view-cart.php");
    exit();
}

$product_id = $_GET['product_id'];

// Nếu giỏ hàng tồn tại và sản phẩm có trong giỏ → xoá
if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
}

// Xoá xong quay lại trang giỏ hàng
header("Location: view-cart.php");
exit();
?>
