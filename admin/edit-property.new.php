<?php
include "auth.php";
require_once "../backend/config/database.php";

$id = $_GET['id'] ?? 0;

$property = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM properties WHERE id='$id'")
);

if (!$property) {
    die("Property not found");
}

$images = mysqli_query(
    $conn,
    "SELECT * FROM property_images WHERE property_id='$id' ORDER BY position ASC"
);

$amenities = mysqli_query(
    $conn,
    "SELECT * FROM amenities WHERE property_id='$id' ORDER BY position ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property - GPS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-theme.css">
    <style>
        .sortable-grid .ui-sortable-helper,
        .sortable-list .ui-sortable-helper {
            box-shadow: 0 18px 35px rgba(14, 46, 80, 0.18);
        }
    </style>
</head>
<body class="admin-body">
<div class="container admin-shell admin-topbar-wrap">
    <nav class="navbar navbar-expand-lg admin-topbar">
        <a href="admin.php" class="admin-brand">
            <span class="admin-brand-icon"><i class="fa fa-home"></i></span>
            <span class="admin-brand-text">GPS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavEdit">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavEdit">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
                <a class="nav-link admin-nav-link" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
</div>

<main class="admin-page">
    <div class="container admin-shell">
        <section class="admin-hero mb-4">
            <span class="admin-kicker">Property Editor</span>
            <h1 class="admin-hero-title">Edit Property: <?= htmlspecialchars($property['title']) ?></h1>
            <p class="admin-hero-copy mb-0">Images, amenities, brochure, SEO aur base information ko ek organized responsive workspace me manage kijiye.</p>
        </section>

        <div class="admin-stats mb-4">
            <div class="admin-stat">
                <div class="admin-stat-number"><?= (int) mysqli_num_rows($images) ?></div>
                <div class="admin-stat-label">Gallery Images</div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-number"><?= (int) mysqli_num_rows($amenities) ?></div>
                <div class="admin-stat-label">Amenities Added</div>
            </div>
        </div>

        <?php mysqli_data_seek($images, 0); ?>
        <?php mysqli_data_seek($amenities, 0); ?>

        <section class="admin-panel mb-4">
            <div class="admin-toolbar mb-4">
                <div>
                    <h2 class="admin-section-title">Property Images</h2>
                    <p class="admin-muted mb-0">Drag and drop order, replace, delete aur primary image control.</p>
                </div>
                <span class="admin-pill"><i class="fa fa-images"></i> Visual Gallery</span>
            </div>

            <div id="sortable" class="admin-media-grid sortable-grid">
                <?php while ($img = mysqli_fetch_assoc($images)) : ?>
                    <div class="admin-media-card" data-id="<?= $img['id'] ?>">
                        <div class="admin-drop-hint"><i class="fa fa-grip-lines"></i> Drag to reorder</div>
                        <img src="../uploads/<?= htmlspecialchars($img['image']) ?>" class="admin-media-thumb" alt="Property image">

                        <form method="POST" action="../backend/api/replace-image.php" enctype="multipart/form-data" class="admin-stack">
                            <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                            <input type="hidden" name="property_id" value="<?= $id ?>">
                            <input type="file" name="image" class="form-control" required onchange="this.closest('.admin-media-card').querySelector('img').src = window.URL.createObjectURL(this.files[0])">
                            <button class="btn btn-warning btn-sm">Replace Image</button>
                        </form>

                        <div class="admin-actions-inline mt-3">
                            <a href="../backend/api/delete-property-image.php?id=<?= $img['id'] ?>&property_id=<?= $id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this image?')">Delete</a>
                            <form method="POST" action="../backend/api/set-primary-image.php" class="flex-grow-1">
                                <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                                <input type="hidden" name="property_id" value="<?= $id ?>">
                                <button class="btn btn-admin-soft btn-sm w-100">Make Primary</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <div class="admin-grid-2">
            <section class="admin-panel">
                <div class="admin-toolbar mb-4">
                    <div>
                        <h2 class="admin-section-title">Media & Amenities</h2>
                        <p class="admin-muted mb-0">Gallery expand kijiye aur listing ke selling points add kijiye.</p>
                    </div>
                </div>

                <div class="admin-card p-4 mb-4">
                    <h3 class="h5 mb-3">Add More Images</h3>
                    <form method="POST" action="../backend/api/add-property-images.php" enctype="multipart/form-data" class="admin-stack">
                        <input type="hidden" name="property_id" value="<?= $id ?>">
                        <input type="file" name="images[]" class="form-control" multiple required>
                        <button class="btn btn-admin-primary">Upload Images</button>
                    </form>
                </div>

                <div class="admin-card p-4 mb-4">
                    <h3 class="h5 mb-3">Add Amenity</h3>
                    <form method="POST" action="../backend/api/add-amenity.php" enctype="multipart/form-data" class="admin-stack">
                        <input type="hidden" name="property_id" value="<?= $id ?>">
                        <input type="text" name="name" class="form-control" placeholder="Amenity name (e.g. Swimming Pool)" required>
                        <input type="file" name="image" class="form-control" required>
                        <button class="btn btn-admin-primary">Add Amenity</button>
                    </form>
                </div>

                <div>
                    <div class="admin-toolbar mb-3">
                        <h3 class="h5 mb-0">Amenities List</h3>
                        <span class="admin-pill"><i class="fa fa-grip-lines"></i> Reorder Enabled</span>
                    </div>

                    <div id="amenitiesSortable" class="admin-stack sortable-list">
                        <?php while ($a = mysqli_fetch_assoc($amenities)) : ?>
                            <div class="admin-list-card" data-id="<?= $a['id'] ?>">
                                <span class="admin-drop-hint mb-0"><i class="fa fa-grip-lines"></i></span>
                                <img src="../uploads/<?= htmlspecialchars($a['image']) ?>" alt="<?= htmlspecialchars($a['name']) ?>" class="admin-mini-thumb">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($a['name']) ?></div>
                                    <div class="admin-muted small">Visible on client-facing property details</div>
                                </div>
                                <a href="../backend/api/delete-amenity.php?id=<?= $a['id'] ?>&property_id=<?= $id ?>" onclick="return confirm('Delete this amenity?')" class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>

            <aside class="admin-panel">
                <div class="admin-toolbar mb-4">
                    <div>
                        <h2 class="admin-section-title">Edit Details</h2>
                        <p class="admin-muted mb-0">Listing content aur SEO metadata ko yahin update karein.</p>
                    </div>
                    <span class="admin-pill"><i class="fa fa-edit"></i> Content Editor</span>
                </div>

                <form method="POST" action="../backend/api/update-property.php" enctype="multipart/form-data" class="admin-stack">
                    <input type="hidden" name="id" value="<?= $property['id'] ?>">

                    <div>
                        <label class="admin-label" for="title">Title</label>
                        <input id="title" type="text" name="title" class="form-control" value="<?= htmlspecialchars($property['title']) ?>">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="price">Price</label>
                            <input id="price" type="text" name="price" class="form-control" value="<?= htmlspecialchars($property['price']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="location">Location</label>
                            <input id="location" type="text" name="location" class="form-control" value="<?= htmlspecialchars($property['location']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="area">Area</label>
                            <input id="area" type="text" name="area" class="form-control" value="<?= htmlspecialchars($property['area']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="bedrooms">Bedrooms</label>
                            <input id="bedrooms" type="number" name="bedrooms" class="form-control" value="<?= $property['bedrooms'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="bathrooms">Bathrooms</label>
                            <input id="bathrooms" type="number" name="bathrooms" class="form-control" value="<?= $property['bathrooms'] ?>">
                        </div>
                    </div>

                    <div>
                        <label class="admin-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($property['description']) ?></textarea>
                    </div>

                    <div>
                        <label class="admin-label" for="brochure">Property Brochure (PDF)</label>
                        <input id="brochure" type="file" name="brochure" class="form-control" accept="application/pdf">
                        <div class="admin-file-note mt-2">
                            <?php if (!empty($property['brochure'])) : ?>
                                Current brochure: <?= htmlspecialchars($property['brochure']) ?>
                            <?php else : ?>
                                No brochure uploaded yet.
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="admin-divider"></div>

                    <div>
                        <h3 class="h5 mb-3">SEO Settings</h3>
                        <div class="admin-stack">
                            <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($property['meta_title'] ?? '') ?>" placeholder="Meta Title">
                            <textarea name="meta_description" class="form-control" placeholder="Meta Description"><?= htmlspecialchars($property['meta_description'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="admin-actions-inline">
                        <button class="btn btn-admin-primary">Update Property</button>
                        <a href="admin.php" class="btn btn-admin-soft">Back to Dashboard</a>
                    </div>
                </form>
            </aside>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$("#sortable").sortable({
    items: "> div",
    update: function () {
        let order = [];
        $("#sortable > div").each(function () {
            order.push($(this).data("id"));
        });

        fetch("../backend/api/save-image-order.php", {
            method: "POST",
            body: JSON.stringify(order)
        });
    }
});

$("#amenitiesSortable").sortable({
    items: "> div",
    update: function () {
        let order = [];
        $("#amenitiesSortable > div").each(function () {
            order.push($(this).data("id"));
        });

        fetch("../backend/api/save-amenity-order.php", {
            method: "POST",
            body: JSON.stringify(order)
        });
    }
});
</script>
</body>
</html>
