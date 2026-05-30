<?php
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: ../../admin/admin.php");
    exit;
}

$propertyRes = mysqli_query($conn, "SELECT brochure FROM properties WHERE id='$id'");
$property = mysqli_fetch_assoc($propertyRes);

if ($property && !empty($property["brochure"])) {
    $brochurePath = "../../uploads/" . $property["brochure"];
    if (file_exists($brochurePath)) {
        unlink($brochurePath);
    }
}

$imagesRes = mysqli_query($conn, "SELECT image FROM property_images WHERE property_id='$id'");
while ($image = mysqli_fetch_assoc($imagesRes)) {
    if (!empty($image["image"])) {
        $imagePath = "../../uploads/" . $image["image"];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
}

$amenitiesRes = mysqli_query($conn, "SELECT image FROM amenities WHERE property_id='$id'");
while ($amenity = mysqli_fetch_assoc($amenitiesRes)) {
    if (!empty($amenity["image"])) {
        $amenityPath = "../../uploads/" . $amenity["image"];
        if (file_exists($amenityPath)) {
            unlink($amenityPath);
        }
    }
}

mysqli_query($conn, "DELETE FROM property_images WHERE property_id='$id'");
mysqli_query($conn, "DELETE FROM amenities WHERE property_id='$id'");
mysqli_query($conn, "DELETE FROM properties WHERE id='$id'");

header("Location: ../../admin/admin.php");
exit;
