<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once '../model/connect.php';

// === Gọi PHPMailer ===
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer-master/src/Exception.php';
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';

if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];
    $address  = $_POST['address'];
    $phone    = $_POST['phone'];

    // Lưu DB
    $sql = "INSERT INTO users (fullname, username, password, email, phone, address, role)
            VALUES ('$fullname', '$username', md5('$password'), '$email', $phone, '$address', 1)";

    $res = mysqli_query($conn,$sql);

    if ($res) {

        // ======== Gửi Email Xác Nhận ========
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'alangthithom202@gmail.com';     // Email gửi
            $mail->Password   = 'dmah buhp oxze spba';         // App Password
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            // Người gửi
            $mail->setFrom('alangthithom202@gmail.com', 'MyLiShop');

            // Người nhận
            $mail->addAddress($email, $fullname);

            // Nội dung email
            $mail->isHTML(true);
            $mail->Subject = 'XAC NHAN DANG KY TAI KHOAN MyLiShop';

            $mail->Body = "
                <h3>Chào bạn, <b>$fullname</b></h3>
                <p>Bạn đã đăng ký tài khoản MyLiShop thành công!</p>
                <p><b>Thông tin đăng ký:</b></p>
                <p>Username: $username</p>
                <p>Email: $email</p>
                <p>Cảm ơn bạn đã sử dụng dịch vụ ❤️</p>
            ";

            $mail->send();

        } catch (Exception $e) {
            // echo "Mailer Error: {$mail->ErrorInfo}";
        }

        header("location:../index.php?rs=success");
        exit();
    } 
    else {
        header("location:login.php?rf=fail");
        exit();
    }
}
?>
