<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(150) NOT NULL,
    profession VARCHAR(150) DEFAULT NULL,
    review_text TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    rating TINYINT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY id DESC");
$items = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
}

echo json_encode($items);
