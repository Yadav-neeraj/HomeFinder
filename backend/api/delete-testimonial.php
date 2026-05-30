<?php
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    $res = mysqli_query($conn, "SELECT image FROM testimonials WHERE id = $id");
    $row = $res ? mysqli_fetch_assoc($res) : null;

    if (!empty($row["image"])) {
        $path = "../../uploads/" . $row["image"];
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    mysqli_query($conn, "DELETE FROM testimonials WHERE id = $id");
}

header("Location: ../../admin/manage-testimonials.php");
exit;
