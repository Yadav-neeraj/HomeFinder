<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/database.php";

if (!isset($conn) || !$conn) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT
            p.*,
            COALESCE(
                (
                    SELECT pi.image
                    FROM property_images pi
                    WHERE pi.property_id = p.id
                    ORDER BY pi.is_primary DESC, pi.position ASC, pi.id ASC
                    LIMIT 1
                ),
                p.image
            ) AS display_image
        FROM properties p
        ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([]);
    exit;
}

$properties = [];
while ($row = mysqli_fetch_assoc($result)) {
    $properties[] = $row;
}

echo json_encode($properties);
