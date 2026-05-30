<?php
$host = "sql312.infinityfree.com";
$username = "if0_41079377";
$password = "up665455";
$database = "if0_41079377_realestate";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Live DB connection failed: " . mysqli_connect_error());
}
