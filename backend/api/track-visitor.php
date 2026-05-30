<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS visitor_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_token VARCHAR(120) NOT NULL,
    ip_address VARCHAR(64) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    page_url VARCHAR(255) DEFAULT NULL,
    referrer_url VARCHAR(255) DEFAULT NULL,
    screen_width INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_visitor_token (visitor_token),
    INDEX idx_created_at (created_at)
)");

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    $data = $_POST;
}

$visitorToken = trim($data["visitor_token"] ?? "");
$pageUrl = trim($data["page_url"] ?? "");
$referrer = trim($data["referrer"] ?? "");
$screenWidth = isset($data["screen_width"]) ? (int) $data["screen_width"] : null;

if ($visitorToken === "") {
    http_response_code(422);
    echo json_encode(["error" => "missing-visitor-token"]);
    exit;
}

$ipAddress = $_SERVER["REMOTE_ADDR"] ?? "";
$userAgent = substr($_SERVER["HTTP_USER_AGENT"] ?? "", 0, 255);
$pageUrl = substr($pageUrl, 0, 255);
$referrer = substr($referrer, 0, 255);

$visitorTokenEscaped = mysqli_real_escape_string($conn, $visitorToken);
$ipAddressEscaped = mysqli_real_escape_string($conn, $ipAddress);
$userAgentEscaped = mysqli_real_escape_string($conn, $userAgent);
$pageUrlEscaped = mysqli_real_escape_string($conn, $pageUrl);
$referrerEscaped = mysqli_real_escape_string($conn, $referrer);
$screenWidthValue = $screenWidth !== null ? $screenWidth : "NULL";

$lastVisitRes = mysqli_query(
    $conn,
    "SELECT id FROM visitor_logs
     WHERE visitor_token = '{$visitorTokenEscaped}'
       AND page_url = '{$pageUrlEscaped}'
       AND created_at >= (NOW() - INTERVAL 30 MINUTE)
     ORDER BY id DESC
     LIMIT 1"
);

if ($lastVisitRes && mysqli_num_rows($lastVisitRes) > 0) {
    echo json_encode(["status" => "duplicate-skipped"]);
    exit;
}

mysqli_query(
    $conn,
    "INSERT INTO visitor_logs (visitor_token, ip_address, user_agent, page_url, referrer_url, screen_width)
     VALUES ('{$visitorTokenEscaped}', '{$ipAddressEscaped}', '{$userAgentEscaped}', '{$pageUrlEscaped}', '{$referrerEscaped}', {$screenWidthValue})"
);

echo json_encode(["status" => "tracked"]);
