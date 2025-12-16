<?php
session_start();
require_once("model/connect.php");

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$p = mysqli_fetch_assoc($q);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'name' => $p['name'],
        'price' => $p['price'],
        'qty' => 1,
        'image' => $p['image']
    ];
}

header("Location: view-cart.php"); 
exit;
?>
