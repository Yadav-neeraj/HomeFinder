<?php
header("Content-Type: application/json");

require_once "../models/LeadModel.php";

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$property = $_POST['property'] ?? '';
$source = $_POST['source'] ?? 'Website';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';
$visitDate = $_POST['visit_date'] ?? '';
$visitTime = $_POST['visit_time'] ?? '';

if ($name && $phone) {
    $saved = saveLead($name, $phone, $email, $property, $source, $subject, $message, $visitDate, $visitTime);

    if ($saved) {
        echo json_encode([
            "status" => "success",
            "message" => "Lead saved successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database insert failed"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Name and phone are required"
    ]);
}
