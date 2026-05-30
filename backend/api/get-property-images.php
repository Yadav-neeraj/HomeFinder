<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

$result = mysqli_query($conn,
    "SELECT * FROM property_images
    WHERE property_id='$id'
    ORDER BY is_primary DESC, position ASC
    "
);

$images = [];
while ($row = mysqli_fetch_assoc($result)) {
    $images[] = $row;
}

echo json_encode($images);
