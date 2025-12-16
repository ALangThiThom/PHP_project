<?php
session_start();

// Lấy ID sản phẩm gửi sang
$id = $_GET['product_id'];

// Lấy sản phẩm từ giỏ hàng (Không kiểm tra gì)
$item = $_SESSION['cart'][$id];

// Nếu nhấn nút thanh toán
if (isset($_POST['pay'])) {

    // Xóa khỏi giỏ
    unset($_SESSION['cart'][$id]);

    // Lưu sản phẩm đã thanh toán (tùy bạn có cần hay không)
    $_SESSION['paid'][] = $item;

    $paid = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thanh toán</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body class="container" style="margin-top:30px;">

<?php if (isset($paid)) : ?>

    <!-- ========================= -->
    <!--     GIAO DIỆN THÀNH CÔNG  -->
    <!-- ========================= -->

    <div class="alert alert-success">
        <h3>✔ THANH TOÁN THÀNH CÔNG!</h3>
        <p>Bạn vừa thanh toán sản phẩm:</p>
    </div>

    <div class="panel panel-success">
        <div class="panel-heading"><b><?php echo $item['name']; ?></b></div>
        <div class="panel-body">
            <img src="<?php echo $item['image']; ?>" width="150"><br><br>
            <p>Giá: <b><?php echo number_format($item['price']); ?> VNĐ</b></p>
            <p>Số lượng: <b><?php echo $item['qty']; ?></b></p>
            <p>Tổng tiền: 
                <b><?php echo number_format($item['price'] * $item['qty']); ?> VNĐ</b>
            </p>
            <a href="view-cart.php" class="btn btn-primary">quay lại giỏ hàng</a>
        </div>
    </div>

<?php else : ?>

    <!-- ========================= -->
    <!--     GIAO DIỆN CHECKOUT     -->
    <!-- ========================= -->

    <h2>Thanh toán sản phẩm</h2>

    <div class="panel panel-info">
        <div class="panel-heading"><b><?php echo $item['name']; ?></b></div>
        <div class="panel-body">
            <img src="<?php echo $item['image']; ?>" width="150"><br><br>
            <p>Giá: <b><?php echo number_format($item['price']); ?> VNĐ</b></p>
            <p>Số lượng: <b><?php echo $item['qty']; ?></b></p>
            <p>Tổng tiền: 
                <b><?php echo number_format($item['price'] * $item['qty']); ?> VNĐ</b>
            </p>

            <form method="POST">
                <button type="submit" name="pay" class="btn btn-success">
                    Xác nhận thanh toán
                </button>
                <a href="view-cart.php" class="btn btn-default">Hủy</a>
            </form>
        </div>
    </div>

<?php endif; ?>

</body>
</html>

