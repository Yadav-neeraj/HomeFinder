<?php
include "auth.php";
require_once "../backend/config/database.php";

function ensureColumn($conn, $table, $column, $definition) {
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $existsRes = mysqli_query($conn, "SHOW COLUMNS FROM {$tableSafe} LIKE '{$columnSafe}'");
    if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
        mysqli_query($conn, "ALTER TABLE {$tableSafe} ADD COLUMN {$column} {$definition}");
    }
}

ensureColumn($conn, "properties", "possession_date", "DATE DEFAULT NULL");
ensureColumn($conn, "properties", "agent_id", "INT DEFAULT NULL");
@mysqli_query($conn, "CREATE TABLE IF NOT EXISTS agents ( id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, designation VARCHAR(150) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(150) DEFAULT NULL, facebook VARCHAR(255) DEFAULT NULL, twitter VARCHAR(255) DEFAULT NULL, instagram VARCHAR(255) DEFAULT NULL, linkedin VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");

$agentsRes = mysqli_query($conn, "SELECT id, name, designation FROM agents ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Property - GPS Admin</title>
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavAdd">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavAdd">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link active" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link" href="site-visits.php">Site Visits</a>
                <a class="nav-link admin-nav-link" href="manage-agents.php">Manage Agents</a>
                <a class="nav-link admin-nav-link" href="manage-testimonials.php">Manage Reviews</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
                <a class="nav-link admin-nav-link" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
</div>

<main class="admin-page">
    <div class="container admin-shell">
        <section class="admin-hero mb-4">
            <span class="admin-kicker">Inventory Setup</span>
            <h1 class="admin-hero-title">Add New Property</h1>
            <p class="admin-hero-copy mb-0">Client panel ke visual tone ko match karte hue yahan se new listing ko structured, responsive aur polished form me add kiya ja sakta hai.</p>
        </section>

        <div class="admin-grid-2">
            <section class="admin-panel">
                <div class="mb-4">
                    <h2 class="admin-section-title">Property Details</h2>
                    <p class="admin-muted mb-0">Form fields ko logical groups me arrange kiya gaya hai taaki entry fast aur error-free rahe.</p>
                </div>

                <form method="POST" action="../backend/api/save-property.php" enctype="multipart/form-data" class="admin-stack">
                    <div>
                        <label class="admin-label" for="title">Property Title</label>
                        <input id="title" type="text" name="title" class="form-control" placeholder="e.g. Aman Residency Phase 2" required>
                    </div>

                    <div>
                        <label class="admin-label" for="images">Property Images</label>
                        <input id="images" type="file" name="images[]" class="form-control" multiple required>
                        <div class="admin-file-note mt-2">Multiple gallery images ek saath upload kar sakte hain.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="price">Price</label>
                            <input id="price" type="text" name="price" class="form-control" placeholder="e.g. 85 Lac" required>
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="location">Location</label>
                            <input id="location" type="text" name="location" class="form-control" placeholder="e.g. Noida Extension" required>
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="area">Area</label>
                            <input id="area" type="text" name="area" class="form-control" placeholder="Sqft" required>
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="bedrooms">Bedrooms</label>
                            <input id="bedrooms" type="number" name="bedrooms" class="form-control" placeholder="3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="admin-label" for="bathrooms">Bathrooms</label>
                            <input id="bathrooms" type="number" name="bathrooms" class="form-control" placeholder="2" required>
                        </div>
                    </div>

                    <div>
                        <label class="admin-label" for="status">Project Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="Ready To Move">Ready To Move</option>
                            <option value="Under Construction">Under Construction</option>
                            <option value="Upcoming">Upcoming</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="admin-label" for="possession_date">Possession Date</label>
                            <input id="possession_date" type="date" name="possession_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="admin-label" for="agent_id">Assigned Agent</label>
                            <select id="agent_id" name="agent_id" class="form-select">
                                <option value="">Select Agent</option>
                                <?php if ($agentsRes) : ?>
                                    <?php while ($agent = mysqli_fetch_assoc($agentsRes)) : ?>
                                        <option value="<?= (int) $agent["id"] ?>"><?= htmlspecialchars($agent["name"]) ?><?= !empty($agent["designation"]) ? " - " . htmlspecialchars($agent["designation"]) : "" ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="admin-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" placeholder="Property highlights, nearby landmarks, amenities and sales notes"></textarea>
                    </div>

                    <div class="admin-actions-inline">
                        <button class="btn btn-admin-primary">Save Property</button>
                        <a href="admin.php" class="btn btn-admin-soft">Back to Dashboard</a>
                    </div>
                </form>
            </section>

            <aside class="admin-sidebar-card p-4">
                <span class="admin-kicker">Quick Guide</span>
                <h3 class="admin-section-title mt-3">Before Publishing</h3>
                <p class="admin-muted">Property add karte waqt consistent naming aur strong image set listing quality ko improve karta hai.</p>

                <div class="admin-stats mt-4">
                    <div class="admin-stat">
                        <div class="admin-stat-number">4+</div>
                        <div class="admin-stat-label">Recommended photos</div>
                    </div>
                    <div class="admin-stat">
                        <div class="admin-stat-number">1</div>
                        <div class="admin-stat-label">Clear title format</div>
                    </div>
                </div>

                <div class="admin-divider"></div>

                <div class="admin-stack">
                    <div class="admin-card p-3">
                        <span class="admin-pill"><i class="fa fa-check-circle"></i> Better listing quality</span>
                        <p class="admin-muted mt-3 mb-0">High quality cover images aur clear location naming client panel me zyada trustworthy feel dete hain.</p>
                    </div>
                    <div class="admin-card p-3">
                        <span class="admin-pill"><i class="fa fa-bolt"></i> Faster team workflow</span>
                        <p class="admin-muted mt-3 mb-0">Complete data bharne se later edit workload kam hota hai aur follow-up team ko proper context milta hai.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




