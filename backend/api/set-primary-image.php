<?php
require_once "../config/database.php";

$image_id = $_POST['image_id'];
$pid = $_POST['property_id'];

mysqli_query($conn,
"UPDATE property_images SET is_primary=0 WHERE property_id='$pid'");

mysqli_query($conn,
"UPDATE property_images SET is_primary=1 WHERE id='$image_id'");

header("Location: ../../admin/edit-property.php?id=$pid");
