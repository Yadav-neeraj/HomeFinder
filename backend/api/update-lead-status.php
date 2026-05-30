<?php
require_once "../config/database.php";

$id = $_POST['id'];
$status = $_POST['status'];

$sql = "UPDATE leads SET status=? WHERE id=?";
$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param($stmt,"si",$status,$id);
mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success"]);