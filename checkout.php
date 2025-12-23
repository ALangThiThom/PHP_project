<?php
session_start();
require_once('model/connect.php');

// Lấy ID sản phẩm
$id = $_GET['product_id'];
$item = $_SESSION['cart'][$id];

// Xử lý thanh toán
if (isset($_POST['pay'])) {

    $user_id = $_SESSION['id-user'];

    $receiver_name    = $_POST['receiver_name'];
    $receiver_phone   = $_POST['receiver_phone'];
    $receiver_address = $_POST['receiver_address'];

    $total = $item['price'] * $item['qty'];

    // Lưu đơn hàng
    $sql = "INSERT INTO orders
            (total, date_order, status, user_id,
             receiver_name, receiver_phone, receiver_address)
            VALUES
            ('$total', NOW(), 0, '$user_id',
             '$receiver_name', '$receiver_phone', '$receiver_address')";

    mysqli_query($conn, $sql);

    // Xóa khỏi giỏ
    unset($_SESSION['cart'][$id]);

    $paid = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thanh toán</title>
    <link rel="stylesheet"
     href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body class="container" style="margin-top:30px;">

<?php if (isset($paid)) : ?>

    <!-- ===== THANH TOÁN THÀNH CÔNG ===== -->

    <div class="alert alert-success">
        <h3>✔ THANH TOÁN THÀNH CÔNG!</h3>
    </div>

    <div class="panel panel-success">
        <div class="panel-heading"><b><?php echo $item['name']; ?></b></div>
        <div class="panel-body">

            <p>Người nhận: <b><?php echo $receiver_name; ?></b></p>
            <p>SĐT: <b><?php echo $receiver_phone; ?></b></p>
            <p>Địa chỉ: <b><?php echo $receiver_address; ?></b></p>

            <hr>

            <p>Giá: <b><?php echo number_format($item['price']); ?> VNĐ</b></p>
            <p>Số lượng: <b><?php echo $item['qty']; ?></b></p>
            <p>Tổng tiền:
                <b><?php echo number_format($total); ?> VNĐ</b>
            </p>

            <a href="view-cart.php" class="btn btn-primary">Quay lại giỏ hàng</a>
        </div>
    </div>

<?php else : ?>

    <!-- ===== FORM CHECKOUT ===== -->

    <h2>Thanh toán sản phẩm</h2>

    <div class="panel panel-info">
        <div class="panel-heading"><b><?php echo $item['name']; ?></b></div>
        <div class="panel-body">

            <p>Giá: <b><?php echo number_format($item['price']); ?> VNĐ</b></p>
            <p>Số lượng: <b><?php echo $item['qty']; ?></b></p>
            <p>Tổng tiền:
                <b><?php echo number_format($item['price'] * $item['qty']); ?> VNĐ</b>
            </p>

            <form method="POST">

                <div class="form-group">
                    <label>Tên người nhận</label>
                    <input type="text" name="receiver_name"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="receiver_phone"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Địa chỉ nhận hàng</label>
                    <input type="text" name="receiver_address"
                           class="form-control" required>
                </div>

                <button type="submit" name="pay"
                        class="btn btn-success">
                    Xác nhận thanh toán
                </button>

                <a href="view-cart.php" class="btn btn-default">Hủy</a>

            </form>
        </div>
    </div>

<?php endif; ?>

</body>
</html>
