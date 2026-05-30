<?php
header("Content-Type: application/json");

require_once "../config/database.php";

$id = $_POST['id'] ?? 0;

if ($id) {
    mysqli_query($conn, "DELETE FROM leads WHERE id=$id");
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
