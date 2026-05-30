<?php
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    $res = mysqli_query($conn, "SELECT image FROM agents WHERE id='$id'");
    $agent = mysqli_fetch_assoc($res);

    if (!empty($agent["image"])) {
        $path = "../../uploads/" . $agent["image"];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    mysqli_query($conn, "DELETE FROM agents WHERE id='$id'");
}

header("Location: ../../admin/manage-agents.php");
exit;
