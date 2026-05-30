<?php
require_once "../config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(150) NOT NULL,
    profession VARCHAR(150) DEFAULT NULL,
    review_text TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    rating TINYINT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function esc($conn, $value)
{
    return mysqli_real_escape_string($conn, trim((string) $value));
}

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$clientName = esc($conn, $_POST["client_name"] ?? "");
$profession = esc($conn, $_POST["profession"] ?? "");
$reviewText = esc($conn, $_POST["review_text"] ?? "");
$rating = isset($_POST["rating"]) ? (int) $_POST["rating"] : 5;
$rating = max(1, min(5, $rating));
$existingImage = "";

if ($clientName === "" || $reviewText === "") {
    header("Location: ../../admin/manage-testimonials.php?error=missing-fields");
    exit;
}

if ($id > 0) {
    $existingRes = mysqli_query($conn, "SELECT image FROM testimonials WHERE id = $id LIMIT 1");
    if ($existingRes && mysqli_num_rows($existingRes) > 0) {
        $existingRow = mysqli_fetch_assoc($existingRes);
        $existingImage = (string) ($existingRow["image"] ?? "");
    }
}

$image = $existingImage;

if (!empty($_FILES["image"]["name"])) {
    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES["image"]["name"]);
    $image = time() . "_testimonial_" . $safeName;
    move_uploaded_file($_FILES["image"]["tmp_name"], "../../uploads/" . $image);

    if ($existingImage !== "" && file_exists("../../uploads/" . $existingImage)) {
        @unlink("../../uploads/" . $existingImage);
    }
}

if ($id > 0) {
    mysqli_query($conn, "
        UPDATE testimonials
        SET
            client_name = '$clientName',
            profession = '$profession',
            review_text = '$reviewText',
            image = '$image',
            rating = $rating
        WHERE id = $id
    ");
} else {
    mysqli_query($conn, "
        INSERT INTO testimonials (client_name, profession, review_text, image, rating)
        VALUES ('$clientName', '$profession', '$reviewText', '$image', $rating)
    ");
}

header("Location: ../../admin/manage-testimonials.php?success=1");
exit;
