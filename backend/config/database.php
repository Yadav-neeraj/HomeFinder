<?php
$hostName = $_SERVER['HTTP_HOST'] ?? '';

if ($hostName === 'localhost' || strpos($hostName, '127.0.0.1') !== false) {
    require_once __DIR__ . "/database.local.php";
} else {
    require_once __DIR__ . "/database.live.php";
}
