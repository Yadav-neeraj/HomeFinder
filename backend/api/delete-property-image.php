<?php
require_once "../config/database.php";

$id = $_GET['id'];

$res = mysqli_query($conn,
    "SELECT image FROM property_images WHERE id='$id'"
);
$row = mysqli_fetch_assoc($res);

unlink("../../uploads/" . $row['image']);

mysqli_query($conn,
    "DELETE FROM property_images WHERE id='$id'"
);

header("Location: ../../admin/edit-property.php?id=" . $_GET['property_id']);
