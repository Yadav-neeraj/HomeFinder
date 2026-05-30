<?php
header("Content-Type: application/json");
require_once "../config/database.php";

function ensureColumn($conn, $table, $column, $definition) {
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $existsRes = mysqli_query($conn, "SHOW COLUMNS FROM {$tableSafe} LIKE '{$columnSafe}'");
    if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
        mysqli_query($conn, "ALTER TABLE {$tableSafe} ADD COLUMN {$column} {$definition}");
    }
}

ensureColumn($conn, "leads", "status", "VARCHAR(50) DEFAULT 'New'");
ensureColumn($conn, "leads", "subject", "VARCHAR(255) DEFAULT NULL");
ensureColumn($conn, "leads", "message", "TEXT DEFAULT NULL");
ensureColumn($conn, "leads", "visit_date", "DATE DEFAULT NULL");
ensureColumn($conn, "leads", "visit_time", "VARCHAR(50) DEFAULT NULL");

$page = isset($_GET["page"]) ? max(1, (int) $_GET["page"]) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$search = trim($_GET["search"] ?? "");
$status = trim($_GET["status"] ?? "");
$source = trim($_GET["source"] ?? "");

$conditions = [];

if ($search !== "") {
    $escapedSearch = mysqli_real_escape_string($conn, $search);
    $conditions[] = "(name LIKE '%$escapedSearch%' OR phone LIKE '%$escapedSearch%' OR email LIKE '%$escapedSearch%' OR property LIKE '%$escapedSearch%')";
}

if ($status !== "") {
    $escapedStatus = mysqli_real_escape_string($conn, $status);
    $conditions[] = "status = '$escapedStatus'";
}

if ($source !== "") {
    $escapedSource = mysqli_real_escape_string($conn, $source);
    $conditions[] = "source = '$escapedSource'";
}

$where = empty($conditions) ? "" : "WHERE " . implode(" AND ", $conditions);

$countSql = "SELECT COUNT(*) AS total FROM leads $where";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$totalLeads = (int) ($countRow["total"] ?? 0);
$totalPages = max(1, (int) ceil($totalLeads / $limit));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

$summarySql = "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN status='New' THEN 1 ELSE 0 END) AS new_count,
    SUM(CASE WHEN status='Contacted' THEN 1 ELSE 0 END) AS contacted_count,
    SUM(CASE WHEN status='Closed' THEN 1 ELSE 0 END) AS closed_count
    FROM leads
    $where";
$summaryRes = mysqli_query($conn, $summarySql);
$summaryRow = mysqli_fetch_assoc($summaryRes);

$sql = "SELECT id, name, phone, email, property, source, status, subject, message, visit_date, visit_time, created_at
        FROM leads
        $where
        ORDER BY created_at DESC
        LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

$leads = [];
while ($row = mysqli_fetch_assoc($result)) {
    $leads[] = $row;
}

$sources = [];
$sourceRes = mysqli_query($conn, "SELECT DISTINCT source FROM leads WHERE source IS NOT NULL AND source <> '' ORDER BY source ASC");
while ($row = mysqli_fetch_assoc($sourceRes)) {
    $sources[] = $row["source"];
}

echo json_encode([
    "leads" => $leads,
    "totalPages" => $totalPages,
    "currentPage" => $page,
    "sources" => $sources,
    "summary" => [
        "total" => (int) ($summaryRow["total"] ?? 0),
        "new" => (int) ($summaryRow["new_count"] ?? 0),
        "contacted" => (int) ($summaryRow["contacted_count"] ?? 0),
        "closed" => (int) ($summaryRow["closed_count"] ?? 0),
    ],
]);
