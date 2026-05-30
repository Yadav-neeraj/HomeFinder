<?php
session_start();
require_once "../config/database.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM admin_users WHERE username = '$username' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {

    // ✅ SECURE PASSWORD CHECK
    if (password_verify($password, $row['password'])) {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $row['username'];

        header("Location: ../../admin/admin.php");
        exit;

    } else {
        echo "Invalid login";
    }

} else {
    echo "Invalid login";
}
