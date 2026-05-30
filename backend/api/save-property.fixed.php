<?php
require_once "../config/database.php";

$title = $_POST['title'];
$price = $_POST['price'];
$location = $_POST['location'];
$area = $_POST['area'];
$bedrooms = $_POST['bedrooms'];
$bathrooms = $_POST['bathrooms'];
$status = $_POST['status'];
$description = $_POST['description'];

mysqli_query($conn, "
INSERT INTO properties
(title, price, location, area, bedrooms, bathrooms, status, description)
VALUES
('$title','$price','$location','$area','$bedrooms','$bathrooms','$status','$description')
");

$property_id = mysqli_insert_id($conn);
$primaryImage = null;

if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['name'] as $key => $name) {
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
        $fileName = time() . "_" . $key . "_" . $safeName;
        $tmpName  = $_FILES['images']['tmp_name'][$key];

        move_uploaded_file($tmpName, "../../uploads/" . $fileName);

        if ($primaryImage === null) {
            $primaryImage = $fileName;
        }

        $isPrimary = $key === 0 ? 1 : 0;
        mysqli_query($conn, "
            INSERT INTO property_images (property_id, image, is_primary)
            VALUES ('$property_id', '$fileName', '$isPrimary')
        ");
    }
}

if ($primaryImage !== null) {
    mysqli_query($conn, "UPDATE properties SET image='$primaryImage' WHERE id='$property_id'");
}

header("Location: ../../admin/admin.php");
