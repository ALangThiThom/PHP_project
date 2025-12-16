<?php
session_start();
require_once('../model/connect.php');

if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role_choose = (int)$_POST['role'];

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password=md5('$password')";

    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {

        $row = mysqli_fetch_assoc($res);

        if ((int)$row['role'] !== $role_choose) {
            header("location:login.php?error=role");
            exit();
        }

        $_SESSION['username'] = $row['username'];
        $_SESSION['id-user']  = $row['id'];
        $_SESSION['role']     = (int)$row['role'];

        if ($row['role'] == 0) {
            header("location:../admin/product-list.php");
        } else {
            header("location:../index.php");
        }
        exit();

    } else {
        header("location:login.php?error=wrong");
        exit();
    }
}
?>