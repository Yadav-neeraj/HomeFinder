<?php
require_once "../config/database.php";

$property_id = $_POST['property_id'];

foreach ($_FILES['images']['name'] as $key => $name) {

    $filename = time() . "_" . $name;

    move_uploaded_file(
        $_FILES['images']['tmp_name'][$key],
        "../../uploads/" . $filename
    );

    mysqli_query($conn,
        "INSERT INTO property_images (property_id, image)
         VALUES ('$property_id', '$filename')"
    );
}

header("Location: ../../admin/edit-property.php?id=$property_id");
