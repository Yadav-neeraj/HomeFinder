<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
            ) AS display_image,
            a.name AS agent_name,
            a.designation AS agent_designation,
            a.phone AS agent_phone,
            a.email AS agent_email,
            a.image AS agent_image,
            (
                SELECT GROUP_CONCAT(am.name ORDER BY am.position ASC, am.id ASC SEPARATOR '||')
                FROM amenities am
                WHERE am.property_id = p.id
            ) AS amenity_names
        FROM properties p
        LEFT JOIN agents a ON a.id = p.agent_id
        ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([]);
    exit;
}

$properties = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row["amenities"] = !empty($row["amenity_names"]) ? explode("||", $row["amenity_names"]) : [];
    $properties[] = $row;
}

echo json_encode($properties);


