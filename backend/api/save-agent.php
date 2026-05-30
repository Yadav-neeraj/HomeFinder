<?php
require_once "../config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    designation VARCHAR(150) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    facebook VARCHAR(255) DEFAULT NULL,
    twitter VARCHAR(255) DEFAULT NULL,
    instagram VARCHAR(255) DEFAULT NULL,
    linkedin VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function esc($conn, $value)
{
    return mysqli_real_escape_string($conn, trim((string) $value));
}

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$name = esc($conn, $_POST["name"] ?? "");
$designation = esc($conn, $_POST["designation"] ?? "");
$phone = esc($conn, $_POST["phone"] ?? "");
$email = esc($conn, $_POST["email"] ?? "");
$facebook = esc($conn, $_POST["facebook"] ?? "");
$twitter = esc($conn, $_POST["twitter"] ?? "");
$instagram = esc($conn, $_POST["instagram"] ?? "");
$linkedin = esc($conn, $_POST["linkedin"] ?? "");
$existingImage = "";

if ($name === "") {
    header("Location: ../../admin/manage-agents.php?error=missing-name");
    exit;
}

if ($id > 0) {
    $existingRes = mysqli_query($conn, "SELECT image FROM agents WHERE id = $id LIMIT 1");
    if ($existingRes && mysqli_num_rows($existingRes) > 0) {
        $existingRow = mysqli_fetch_assoc($existingRes);
        $existingImage = (string) ($existingRow["image"] ?? "");
    }
}

$image = $existingImage;

if (!empty($_FILES["image"]["name"])) {
    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES["image"]["name"]);
    $image = time() . "_agent_" . $safeName;
    move_uploaded_file($_FILES["image"]["tmp_name"], "../../uploads/" . $image);

    if ($existingImage !== "" && file_exists("../../uploads/" . $existingImage)) {
        @unlink("../../uploads/" . $existingImage);
    }
}

if ($id > 0) {
    mysqli_query($conn, "
        UPDATE agents
        SET
            name = '$name',
            designation = '$designation',
            image = '$image',
            phone = '$phone',
            email = '$email',
            facebook = '$facebook',
            twitter = '$twitter',
            instagram = '$instagram',
            linkedin = '$linkedin'
        WHERE id = $id
    ");
} else {
    mysqli_query($conn, "
        INSERT INTO agents (name, designation, image, phone, email, facebook, twitter, instagram, linkedin)
        VALUES ('$name', '$designation', '$image', '$phone', '$email', '$facebook', '$twitter', '$instagram', '$linkedin')
    ");
}

header("Location: ../../admin/manage-agents.php?success=1");
exit;
