<?php
include "auth.php";
require_once "../backend/config/database.php";

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(150) NOT NULL,
    profession VARCHAR(150) DEFAULT NULL,
    review_text TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    rating TINYINT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$editId = isset($_GET["edit"]) ? (int) $_GET["edit"] : 0;
$editing = null;

if ($editId > 0) {
    $editRes = mysqli_query($conn, "SELECT * FROM testimonials WHERE id = $editId LIMIT 1");
    if ($editRes && mysqli_num_rows($editRes) > 0) {
        $editing = mysqli_fetch_assoc($editRes);
    }
}

$reviewsRes = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Testimonials - GPS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="admin-theme.css">
</head>
<body class="admin-body">
<div class="container admin-shell admin-topbar-wrap">
    <nav class="navbar navbar-expand-lg admin-topbar">
        <a href="admin.php" class="admin-brand">
            <span class="admin-brand-icon"><i class="fa fa-home"></i></span>
            <span class="admin-brand-text">GPS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavTestimonials">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavTestimonials">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link" href="site-visits.php">Site Visits</a>
                <a class="nav-link admin-nav-link" href="manage-agents.php">Manage Agents</a>
                <a class="nav-link admin-nav-link active" href="manage-testimonials.php">Manage Reviews</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
            </div>
        </div>
    </nav>
</div>

<main class="admin-page">
    <div class="container admin-shell">
        <section class="admin-hero mb-4">
            <span class="admin-kicker">Client Voice</span>
            <h1 class="admin-hero-title">Client reviews ko dynamic aur editable bana dein</h1>
            <p class="admin-hero-copy mb-0">Yahan add kiye gaye reviews homepage aur testimonial page dono par automatically show honge.</p>
        </section>

        <div class="admin-grid-2">
            <section class="admin-panel">
                <div class="admin-toolbar mb-4">
                    <h2 class="admin-section-title mb-0"><?= $editing ? "Edit Review" : "Add New Review" ?></h2>
                    <?php if ($editing) : ?>
                        <a href="manage-testimonials.php" class="btn btn-admin-soft">Cancel Edit</a>
                    <?php endif; ?>
                </div>
                <form method="POST" action="../backend/api/save-testimonial.php" enctype="multipart/form-data" class="admin-stack">
                    <input type="hidden" name="id" value="<?= $editing ? (int) $editing["id"] : 0 ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="client_name">Client Name</label>
                            <input id="client_name" type="text" name="client_name" class="form-control" value="<?= htmlspecialchars($editing["client_name"] ?? "") ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="profession">Profession</label>
                            <input id="profession" type="text" name="profession" class="form-control" value="<?= htmlspecialchars($editing["profession"] ?? "") ?>" placeholder="Business Owner">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="rating">Rating</label>
                            <select id="rating" name="rating" class="form-select">
                                <?php for ($i = 5; $i >= 1; $i--) : ?>
                                    <option value="<?= $i ?>" <?= ((int) ($editing["rating"] ?? 5) === $i) ? "selected" : "" ?>><?= $i ?> Star</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="image">Client Image</label>
                            <input id="image" type="file" name="image" class="form-control" accept="image/*">
                            <?php if (!empty($editing["image"])) : ?>
                                <div class="admin-file-note mt-2">Current: <?= htmlspecialchars($editing["image"]) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <label class="admin-label" for="review_text">Review</label>
                        <textarea id="review_text" name="review_text" class="form-control" required><?= htmlspecialchars($editing["review_text"] ?? "") ?></textarea>
                    </div>
                    <button class="btn btn-admin-primary"><?= $editing ? "Update Review" : "Save Review" ?></button>
                </form>
            </section>

            <aside class="admin-panel">
                <h2 class="admin-section-title mb-4">Current Reviews</h2>
                <div class="admin-stack">
                    <?php if (!$reviewsRes || mysqli_num_rows($reviewsRes) === 0) : ?>
                        <div class="admin-card p-3">
                            <p class="mb-0 admin-muted">Abhi tak koi review add nahi hua hai.</p>
                        </div>
                    <?php else : ?>
                        <?php while ($review = mysqli_fetch_assoc($reviewsRes)) : ?>
                            <div class="admin-list-card admin-list-card-wrap">
                                <img class="admin-mini-thumb" src="<?= !empty($review['image']) ? '../uploads/' . htmlspecialchars($review['image']) : '../img/testimonial-1.jpg' ?>" alt="<?= htmlspecialchars($review['client_name']) ?>">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($review['client_name']) ?></div>
                                    <div class="admin-muted small mb-1"><?= htmlspecialchars($review['profession'] ?: 'Client') ?></div>
                                    <div class="admin-muted small"><?= htmlspecialchars(strlen($review['review_text']) > 80 ? substr($review['review_text'], 0, 80) . '...' : $review['review_text']) ?></div>
                                </div>
                                <div class="admin-actions-inline">
                                    <a href="manage-testimonials.php?edit=<?= (int) $review['id'] ?>" class="btn btn-admin-soft btn-sm">Edit</a>
                                    <a href="../backend/api/delete-testimonial.php?id=<?= (int) $review['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this review?')">Delete</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
