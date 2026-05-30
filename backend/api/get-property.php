<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/database.php";

function ensureColumn($conn, $table, $column, $definition) {
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $existsRes = mysqli_query($conn, "SHOW COLUMNS FROM {$tableSafe} LIKE '{$columnSafe}'");
    if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
        mysqli_query($conn, "ALTER TABLE {$tableSafe} ADD COLUMN {$column} {$definition}");
    }
}

@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS agents ( id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, designation VARCHAR(150) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(150) DEFAULT NULL, facebook VARCHAR(255) DEFAULT NULL, twitter VARCHAR(255) DEFAULT NULL, instagram VARCHAR(255) DEFAULT NULL, linkedin VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");
ensureColumn($conn, "properties", "possession_date", "DATE DEFAULT NULL");
ensureColumn($conn, "properties", "agent_id", "INT DEFAULT NULL");

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    echo json_encode(["error" => "Invalid property id"]);
    exit;
}

$propertySql = "SELECT
                    p.*,
                    a.name AS agent_name,
                    a.designation AS agent_designation,
                    a.phone AS agent_phone,
                    a.email AS agent_email,
                    a.image AS agent_image,
                    a.facebook AS agent_facebook,
                    a.twitter AS agent_twitter,
                    a.instagram AS agent_instagram,
                    a.linkedin AS agent_linkedin,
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
                LEFT JOIN agents a ON a.id = p.agent_id
                WHERE p.id = $id
                LIMIT 1";
$propertyRes = mysqli_query($conn, $propertySql);
$property = $propertyRes ? mysqli_fetch_assoc($propertyRes) : null;

if (!$property) {
    echo json_encode(["error" => "Property not found"]);
    exit;
}

$images = [];
$imageRes = mysqli_query(
    $conn,
    "SELECT id, image, is_primary, position
     FROM property_images
     WHERE property_id = $id
     ORDER BY is_primary DESC, position ASC, id ASC"
);
while ($row = mysqli_fetch_assoc($imageRes)) {
    $images[] = $row;
}

$amenities = [];
$amenityRes = mysqli_query(
    $conn,
    "SELECT id, name, image, position
     FROM amenities
     WHERE property_id = $id
     ORDER BY position ASC, id ASC"
);
while ($row = mysqli_fetch_assoc($amenityRes)) {
    $amenities[] = $row;
}

echo json_encode([
    "property" => $property,
    "images" => $images,
    "amenities" => $amenities,
]);


