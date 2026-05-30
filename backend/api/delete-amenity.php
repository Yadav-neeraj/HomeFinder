<?php
require_once "../config/database.php";

$id = $_GET['id'];
$pid = $_GET['property_id'];

mysqli_query($conn, "DELETE FROM amenities WHERE id='$id'");

header("Location: ../../admin/edit-property.php?id=$pid");
