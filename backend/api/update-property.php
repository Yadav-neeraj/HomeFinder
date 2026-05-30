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

ensureColumn($conn, "properties", "possession_date", "DATE DEFAULT NULL");
ensureColumn($conn, "properties", "agent_id", "INT DEFAULT NULL");
ensureColumn($conn, "properties", "brochure", "VARCHAR(255) DEFAULT NULL");
ensureColumn($conn, "properties", "meta_title", "VARCHAR(255) DEFAULT NULL");
ensureColumn($conn, "properties", "meta_description", "TEXT DEFAULT NULL");

$id = (int) ($_POST['id'] ?? 0);
$agentId = !empty($_POST['agent_id']) ? (int) $_POST['agent_id'] : "NULL";
$possessionDate = !empty($_POST['possession_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['possession_date']) . "'" : "NULL";
$metaTitle = mysqli_real_escape_string($conn, $_POST['meta_title'] ?? '');
$metaDescription = mysqli_real_escape_string($conn, $_POST['meta_description'] ?? '');

$sql = "UPDATE properties SET
title='" . mysqli_real_escape_string($conn, $_POST['title'] ?? '') . "',
price='" . mysqli_real_escape_string($conn, $_POST['price'] ?? '') . "',
location='" . mysqli_real_escape_string($conn, $_POST['location'] ?? '') . "',
area='" . mysqli_real_escape_string($conn, $_POST['area'] ?? '') . "',
bedrooms='" . (int) ($_POST['bedrooms'] ?? 0) . "',
bathrooms='" . (int) ($_POST['bathrooms'] ?? 0) . "',
status='" . mysqli_real_escape_string($conn, $_POST['status'] ?? 'Ready To Move') . "',
description='" . mysqli_real_escape_string($conn, $_POST['description'] ?? '') . "',
possession_date={$possessionDate},
agent_id={$agentId},
meta_title='{$metaTitle}',
meta_description='{$metaDescription}'
WHERE id='$id'";

mysqli_query($conn, $sql);

if (!empty($_FILES['brochure']['name'])) {
    $pdf = time() . '_' . basename($_FILES['brochure']['name']);

    move_uploaded_file(
        $_FILES['brochure']['tmp_name'],
        "../../uploads/" . $pdf
    );

    mysqli_query($conn, "UPDATE properties SET brochure='$pdf' WHERE id='$id'");
}

header("Location: ../../admin/edit-property.php?id=$id");
