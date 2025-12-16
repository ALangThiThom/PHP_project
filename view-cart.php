<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm</title>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    <?php
session_start();
?>

<div class="container my-5">
    <a href="index.php" class="btn btn-sm btn-danger">Trang chủ</a>
    <h2 class="text-center mb-4">🛒 Giỏ hàng của bạn</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-warning">
                <tr class="text-center">
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Xóa</th>
                    <th>Thanh toán</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;

                foreach ($_SESSION['cart'] as $id => $item):
                    $subtotal = $item['price'] * $item['qty'];
                    $total += $subtotal;
                ?>
                    <td class="text-center">
                        <img src="<?php echo $item['image']; ?>" class="img-thumbnail" style="width: 90px; height: 90px; object-fit: cover;">
                    </td>

                    <td><?php echo $item['name']; ?></td>

                    <td class="text-center">
                        <?php echo number_format($item['price']); ?> đ
                    </td>

                    <td class="text-center">
                        <?php echo $item['qty']; ?>
                    </td>

                    <td class="text-center">
                        <?php echo number_format($subtotal); ?> đ
                    </td>

                    <td class="text-center">
                        <a href="delete-cart.php?product_id=<?php echo $id; ?>" class="btn btn-sm btn-danger">Xóa</a>
                </td>
                   <td class="text-center">
                   <a href="checkout.php?product_id=<?php echo $id; ?>" class="btn btn-primary btn-sm">Thanh toán</a>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
