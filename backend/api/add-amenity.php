<?php
require_once "../config/database.php";

$pid  = $_POST['property_id'];
$name = $_POST['name'];

$file = time()."_".$_FILES['image']['name'];
move_uploaded_file(
  $_FILES['image']['tmp_name'],
  "../../uploads/".$file
);

mysqli_query($conn,
"INSERT INTO amenities (property_id, name, image)
 VALUES ('$pid','$name','$file')");

header("Location: ../../admin/edit-property.php?id=$pid");
