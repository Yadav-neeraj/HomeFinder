<?php
include "auth.php";
require_once "../backend/config/database.php";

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

$editId = isset($_GET["edit"]) ? (int) $_GET["edit"] : 0;
$editing = null;

if ($editId > 0) {
    $editRes = mysqli_query($conn, "SELECT * FROM agents WHERE id = $editId LIMIT 1");
    if ($editRes && mysqli_num_rows($editRes) > 0) {
        $editing = mysqli_fetch_assoc($editRes);
    }
}

$agentsRes = mysqli_query($conn, "SELECT * FROM agents ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Agents - GPS Admin</title>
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavAgents">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavAgents">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link" href="site-visits.php">Site Visits</a>
                <a class="nav-link admin-nav-link active" href="manage-agents.php">Manage Agents</a>
                <a class="nav-link admin-nav-link" href="manage-testimonials.php">Manage Reviews</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
            </div>
        </div>
    </nav>
</div>

<main class="admin-page">
    <div class="container admin-shell">
        <section class="admin-hero mb-4">
            <span class="admin-kicker">Team Management</span>
            <h1 class="admin-hero-title">Property Agents ko dynamic bana dein</h1>
            <p class="admin-hero-copy mb-0">Yahan se agents add ya edit honge aur Home / About / Property Agent pages par automatically show honge.</p>
        </section>

        <div class="admin-grid-2">
            <section class="admin-panel">
                <div class="admin-toolbar mb-4">
                    <h2 class="admin-section-title mb-0"><?= $editing ? "Edit Agent" : "Add New Agent" ?></h2>
                    <?php if ($editing) : ?>
                        <a href="manage-agents.php" class="btn btn-admin-soft">Cancel Edit</a>
                    <?php endif; ?>
                </div>
                <form method="POST" action="../backend/api/save-agent.php" enctype="multipart/form-data" class="admin-stack">
                    <input type="hidden" name="id" value="<?= $editing ? (int) $editing["id"] : 0 ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="name">Full Name</label>
                            <input id="name" type="text" name="name" class="form-control" value="<?= htmlspecialchars($editing["name"] ?? "") ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="designation">Designation</label>
                            <input id="designation" type="text" name="designation" class="form-control" value="<?= htmlspecialchars($editing["designation"] ?? "") ?>" placeholder="Senior Property Consultant">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="phone">Phone</label>
                            <input id="phone" type="text" name="phone" class="form-control" value="<?= htmlspecialchars($editing["phone"] ?? "") ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="email">Email</label>
                            <input id="email" type="email" name="email" class="form-control" value="<?= htmlspecialchars($editing["email"] ?? "") ?>">
                        </div>
                    </div>
                    <div>
                        <label class="admin-label" for="image">Agent Image</label>
                        <input id="image" type="file" name="image" class="form-control" accept="image/*">
                        <?php if (!empty($editing["image"])) : ?>
                            <div class="admin-file-note mt-2">Current: <?= htmlspecialchars($editing["image"]) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="facebook">Facebook URL</label>
                            <input id="facebook" type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($editing["facebook"] ?? "") ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="twitter">Twitter URL</label>
                            <input id="twitter" type="url" name="twitter" class="form-control" value="<?= htmlspecialchars($editing["twitter"] ?? "") ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="instagram">Instagram URL</label>
                            <input id="instagram" type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($editing["instagram"] ?? "") ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="linkedin">LinkedIn URL</label>
                            <input id="linkedin" type="url" name="linkedin" class="form-control" value="<?= htmlspecialchars($editing["linkedin"] ?? "") ?>">
                        </div>
                    </div>
                    <button class="btn btn-admin-primary"><?= $editing ? "Update Agent" : "Save Agent" ?></button>
                </form>
            </section>

            <aside class="admin-panel">
                <h2 class="admin-section-title mb-4">Current Agents</h2>
                <div class="admin-stack">
                    <?php if (!$agentsRes || mysqli_num_rows($agentsRes) === 0) : ?>
                        <div class="admin-card p-3">
                            <p class="mb-0 admin-muted">Abhi tak koi agent add nahi hua hai.</p>
                        </div>
                    <?php else : ?>
                        <?php while ($agent = mysqli_fetch_assoc($agentsRes)) : ?>
                            <div class="admin-list-card admin-list-card-wrap">
                                <img class="admin-mini-thumb" src="<?= !empty($agent['image']) ? '../uploads/' . htmlspecialchars($agent['image']) : '../img/team-1.jpg' ?>" alt="<?= htmlspecialchars($agent['name']) ?>">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($agent['name']) ?></div>
                                    <div class="admin-muted small"><?= htmlspecialchars($agent['designation'] ?: 'Property Consultant') ?></div>
                                </div>
                                <div class="admin-actions-inline">
                                    <a href="manage-agents.php?edit=<?= (int) $agent['id'] ?>" class="btn btn-admin-soft btn-sm">Edit</a>
                                    <a href="../backend/api/delete-agent.php?id=<?= (int) $agent['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this agent?')">Delete</a>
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
