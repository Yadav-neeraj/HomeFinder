<?php
require_once "../config/database.php";

$image_id = $_POST['image_id'];
$pid = $_POST['property_id'];

$old = mysqli_fetch_assoc(
  mysqli_query($conn,
  "SELECT image FROM property_images WHERE id='$image_id'")
);

if ($old && file_exists("../../uploads/".$old['image'])) {
  unlink("../../uploads/".$old['image']);
}

$name = time()."_".$_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'],
"../../uploads/".$name);

mysqli_query($conn,
"UPDATE property_images SET image='$name' WHERE id='$image_id'");

header("Location: ../../admin/edit-property.php?id=$pid");
