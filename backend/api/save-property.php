<?php
require_once "../config/database.php";

function ensureColumn($conn, $table, $column, $definition) {
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $existsRes = mysqli_query($conn, "SHOW COLUMNS FROM {$tableSafe} LIKE '{$columnSafe}'");
    if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
        mysqli_query($conn, "ALTER TABLE {$tableSafe} ADD COLUMN {$column} {$definition}");
    }
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    price VARCHAR(50) NOT NULL,
    location VARCHAR(150) DEFAULT NULL,
    area VARCHAR(50) DEFAULT NULL,
    bedrooms INT DEFAULT NULL,
    bathrooms INT DEFAULT NULL,
    description TEXT DEFAULT NULL,
    status VARCHAR(50) NOT NULL,
    possession_date DATE DEFAULT NULL,
    agent_id INT DEFAULT NULL,
    brochure VARCHAR(255) DEFAULT NULL,
    meta_title VARCHAR(255) DEFAULT NULL,
    meta_description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

ensureColumn($conn, "properties", "possession_date", "DATE DEFAULT NULL");
ensureColumn($conn, "properties", "agent_id", "INT DEFAULT NULL");
ensureColumn($conn, "properties", "brochure", "VARCHAR(255) DEFAULT NULL");
ensureColumn($conn, "properties", "meta_title", "VARCHAR(255) DEFAULT NULL");
ensureColumn($conn, "properties", "meta_description", "TEXT DEFAULT NULL");

$title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
$price = mysqli_real_escape_string($conn, $_POST['price'] ?? '');
$location = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
$area = mysqli_real_escape_string($conn, $_POST['area'] ?? '');
$bedrooms = (int) ($_POST['bedrooms'] ?? 0);
$bathrooms = (int) ($_POST['bathrooms'] ?? 0);
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Ready To Move');
$description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
$agentId = !empty($_POST['agent_id']) ? (int) $_POST['agent_id'] : "NULL";
$possessionDate = !empty($_POST['possession_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['possession_date']) . "'" : "NULL";

mysqli_query($conn, "
    INSERT INTO properties
    (title, price, location, area, bedrooms, bathrooms, status, description, possession_date, agent_id)
    VALUES
    ('$title', '$price', '$location', '$area', '$bedrooms', '$bathrooms', '$status', '$description', $possessionDate, $agentId)
");

$property_id = mysqli_insert_id($conn);

if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['name'] as $key => $name) {
        $fileName = time() . "_" . basename($name);
        $tmpName = $_FILES['images']['tmp_name'][$key];

        move_uploaded_file($tmpName, "../../uploads/" . $fileName);

        mysqli_query($conn, "
            INSERT INTO property_images (property_id, image)
            VALUES ('$property_id', '$fileName')
        ");
    }
}

header("Location: ../../admin/admin.php");

