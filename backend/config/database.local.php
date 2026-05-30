<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "gps_realestate";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Local DB connection failed: " . mysqli_connect_error());
}
