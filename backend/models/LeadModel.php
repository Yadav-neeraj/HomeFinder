<?php
require_once __DIR__ . "/../config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    property VARCHAR(150) DEFAULT NULL,
    source VARCHAR(50) DEFAULT NULL,
    status VARCHAR(50) DEFAULT 'New',
    subject VARCHAR(255) DEFAULT NULL,
    message TEXT DEFAULT NULL,
    visit_date DATE DEFAULT NULL,
    visit_time VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function ensureLeadColumn($conn, $column, $definition) {
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $existsRes = mysqli_query($conn, "SHOW COLUMNS FROM leads LIKE '{$columnSafe}'");
    if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
        mysqli_query($conn, "ALTER TABLE leads ADD COLUMN {$column} {$definition}");
    }
}

ensureLeadColumn($conn, "status", "VARCHAR(50) DEFAULT 'New'");
ensureLeadColumn($conn, "subject", "VARCHAR(255) DEFAULT NULL");
ensureLeadColumn($conn, "message", "TEXT DEFAULT NULL");
ensureLeadColumn($conn, "visit_date", "DATE DEFAULT NULL");
ensureLeadColumn($conn, "visit_time", "VARCHAR(50) DEFAULT NULL");

function saveLead(
    $name,
    $phone,
    $email,
    $property,
    $source,
    $subject = '',
    $message = '',
    $visitDate = '',
    $visitTime = ''
) {
    global $conn;

    $sql = "INSERT INTO leads
        (name, phone, email, property, source, status, subject, message, visit_date, visit_time)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    $status = "New";
    $visitDateValue = !empty($visitDate) ? $visitDate : null;
    $visitTimeValue = !empty($visitTime) ? $visitTime : null;

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssss",
        $name,
        $phone,
        $email,
        $property,
        $source,
        $status,
        $subject,
        $message,
        $visitDateValue,
        $visitTimeValue
    );

    return mysqli_stmt_execute($stmt);
}
