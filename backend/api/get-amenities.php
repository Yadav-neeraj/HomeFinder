<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

$result = mysqli_query($conn,
"SELECT * FROM amenities
 WHERE property_id='$id'
 ORDER BY position ASC");

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
  $data[] = $row;
}

echo json_encode($data);
