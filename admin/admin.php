<?php
include "auth.php";
require_once "../backend/config/database.php";

$propertyRes = mysqli_query($conn, "SELECT id, title, price, status, created_at FROM properties ORDER BY id DESC");
$properties = [];
$propertyStats = [
    "total" => 0,
    "ready" => 0,
    "under_construction" => 0,
    "upcoming" => 0,
];

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS visitor_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_token VARCHAR(120) NOT NULL,
    ip_address VARCHAR(64) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    page_url VARCHAR(255) DEFAULT NULL,
    referrer_url VARCHAR(255) DEFAULT NULL,
    screen_width INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_visitor_token (visitor_token),
    INDEX idx_created_at (created_at)
)");

while ($row = mysqli_fetch_assoc($propertyRes)) {
    $properties[] = $row;
    $propertyStats["total"]++;

    if ($row["status"] === "Ready To Move") {
        $propertyStats["ready"]++;
    } elseif ($row["status"] === "Under Construction") {
        $propertyStats["under_construction"]++;
    } elseif ($row["status"] === "Upcoming") {
        $propertyStats["upcoming"]++;
    }
}

$visitorStats = [
    "total_visits" => 0,
    "unique_visitors" => 0,
    "repeat_visitors" => 0,
    "today_visits" => 0,
    "yesterday_visits" => 0,
];

$visitorSummaryRes = mysqli_query($conn, "
    SELECT
        COUNT(visitor_logs.id) AS total_visits,
        COUNT(DISTINCT visitor_logs.visitor_token) AS unique_visitors,
        COUNT(DISTINCT CASE WHEN visitor_summary.visit_count > 1 THEN visitor_logs.visitor_token END) AS repeat_visitors
    FROM (
        SELECT visitor_token, COUNT(*) AS visit_count
        FROM visitor_logs
        GROUP BY visitor_token
    ) AS visitor_summary
    JOIN visitor_logs ON visitor_logs.visitor_token = visitor_summary.visitor_token
");

if ($visitorSummaryRes && ($visitorSummary = mysqli_fetch_assoc($visitorSummaryRes))) {
    $visitorStats["total_visits"] = (int) ($visitorSummary["total_visits"] ?? 0);
    $visitorStats["unique_visitors"] = (int) ($visitorSummary["unique_visitors"] ?? 0);
    $visitorStats["repeat_visitors"] = (int) ($visitorSummary["repeat_visitors"] ?? 0);
}

$todayVisitsRes = mysqli_query($conn, "SELECT COUNT(*) AS today_visits FROM visitor_logs WHERE DATE(created_at) = CURDATE()");
if ($todayVisitsRes && ($todayVisits = mysqli_fetch_assoc($todayVisitsRes))) {
    $visitorStats["today_visits"] = (int) ($todayVisits["today_visits"] ?? 0);
}

$yesterdayVisitsRes = mysqli_query($conn, "SELECT COUNT(*) AS yesterday_visits FROM visitor_logs WHERE DATE(created_at) = CURDATE() - INTERVAL 1 DAY");
if ($yesterdayVisitsRes && ($yesterdayVisits = mysqli_fetch_assoc($yesterdayVisitsRes))) {
    $visitorStats["yesterday_visits"] = (int) ($yesterdayVisits["yesterday_visits"] ?? 0);
}

$topPages = [];
$topPagesRes = mysqli_query($conn, "
    SELECT page_url, COUNT(*) AS total_hits, COUNT(DISTINCT visitor_token) AS unique_hits
    FROM visitor_logs
    GROUP BY page_url
    ORDER BY total_hits DESC, unique_hits DESC
    LIMIT 5
");
if ($topPagesRes) {
    while ($page = mysqli_fetch_assoc($topPagesRes)) {
        $topPages[] = $page;
    }
}

$lastSevenDays = [];
$lastSevenDaysMap = [];
$sevenDayRes = mysqli_query($conn, "
    SELECT DATE(created_at) AS visit_day, COUNT(*) AS total_visits
    FROM visitor_logs
    WHERE created_at >= CURDATE() - INTERVAL 6 DAY
    GROUP BY DATE(created_at)
    ORDER BY visit_day ASC
");
if ($sevenDayRes) {
    while ($day = mysqli_fetch_assoc($sevenDayRes)) {
        $lastSevenDaysMap[$day["visit_day"]] = (int) $day["total_visits"];
    }
}

for ($i = 6; $i >= 0; $i--) {
    $dateKey = date("Y-m-d", strtotime("-{$i} day"));
    $lastSevenDays[] = [
        "label" => date("d M", strtotime($dateKey)),
        "value" => $lastSevenDaysMap[$dateKey] ?? 0,
    ];
}

$maxSevenDayValue = 0;
foreach ($lastSevenDays as $day) {
    if ($day["value"] > $maxSevenDayValue) {
        $maxSevenDayValue = $day["value"];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - GPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-theme.css">
    <style>
        :root {
            --brand: #f97316;
            --brand-dark: #c2410c;
            --brand-soft: #fff1e8;
            --ink: #102a43;
            --muted: #627d98;
            --line: #d9e2ec;
            --panel: rgba(255, 255, 255, 0.92);
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
            --success-soft: #ecfdf3;
        }

        body {
            min-height: 100vh;
            font-family: "Heebo", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(249, 115, 22, 0.20), transparent 32%),
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.14), transparent 28%),
                linear-gradient(180deg, #f8fafc 0%, #eefbf3 100%);
        }

        .admin-shell { max-width: 1440px; }
        .hero-card, .surface-card {
            background: var(--panel);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 24px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(14px);
        }
        .hero-card { padding: 32px; position: relative; overflow: hidden; }
        .hero-card::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.20), transparent 68%);
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--brand-soft);
            color: var(--brand-dark);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .hero-title, .section-title, .stat-value { font-family: "Inter", sans-serif; }
        .hero-title { font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.05; font-weight: 800; margin: 18px 0 10px; }
        .hero-copy, .section-copy { color: var(--muted); max-width: 760px; }
        .stat-card {
            height: 100%;
            padding: 22px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(217, 226, 236, 0.9);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }
        .stat-label { color: var(--muted); font-size: 14px; margin-bottom: 8px; }
        .stat-value { font-size: clamp(1.8rem, 3vw, 2.6rem); line-height: 1; font-weight: 800; margin: 0; }
        .stat-note { color: var(--muted); font-size: 13px; margin-top: 10px; }
        .section-head, .sticky-actions {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            flex-wrap: wrap;
        }
        .section-title { font-size: 1.35rem; font-weight: 800; margin: 0; }
        .toolbar-grid {
            display: grid;
            grid-template-columns: minmax(250px, 2fr) repeat(2, minmax(180px, 1fr)) auto auto;
            gap: 14px;
            align-items: end;
        }
        .form-label-lite {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .form-control, .form-select {
            border-radius: 14px;
            border-color: var(--line);
            min-height: 48px;
        }
        .form-control:focus, .form-select:focus {
            border-color: rgba(249, 115, 22, 0.45);
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.16);
        }
        .btn { border-radius: 14px; font-weight: 700; min-height: 46px; }
        .btn-brand {
            background: linear-gradient(135deg, var(--brand) 0%, #fb923c 100%);
            color: #fff;
            border: 0;
            box-shadow: 0 14px 28px rgba(249, 115, 22, 0.28);
        }
        .btn-brand:hover, .btn-brand:focus { color: #fff; background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); }
        .btn-soft { background: #fff; border: 1px solid var(--line); color: var(--ink); }
        .table-wrap { overflow-x: auto; border: 1px solid #edf2f7; border-radius: 20px; }
        .table { margin-bottom: 0; }
        .table thead th {
            background: linear-gradient(180deg, #fff7ed 0%, #fffbf5 100%);
            color: var(--ink);
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }
        .table > :not(caption) > * > * { padding: 16px 14px; border-color: #edf2f7; vertical-align: middle; }
        .lead-primary { font-weight: 700; margin-bottom: 2px; }
        .lead-secondary { color: var(--muted); font-size: 13px; margin: 0; }
        .data-pill, .property-status {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #e2e8f0;
        }
        .data-pill { background: #f8fafc; color: var(--ink); }
        .property-status { gap: 8px; }
        .status-ready { background: var(--success-soft); color: #15803d; }
        .status-under { background: #eff6ff; color: #1d4ed8; }
        .status-upcoming { background: #fff7ed; color: #c2410c; }
        .summary-inline { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; color: var(--muted); font-size: 14px; }
        .summary-inline strong { color: var(--ink); }
        .mini-actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .mini-actions .btn { min-height: 36px; padding: 6px 12px; }
        .empty-state, .loading-state { padding: 44px 18px; text-align: center; color: var(--muted); }
        .insight-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 18px; }
        .insight-card {
            height: 100%;
            padding: 22px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(217, 226, 236, 0.92);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }
        .insight-title { font-size: 1rem; font-weight: 800; margin: 0 0 16px; }
        .insight-list { display: grid; gap: 12px; }
        .insight-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf2f7;
        }
        .insight-row:last-child { border-bottom: 0; padding-bottom: 0; }
        .insight-meta { color: var(--muted); font-size: 13px; }
        .compare-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .compare-tile {
            border-radius: 18px;
            padding: 18px;
            background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
            border: 1px solid #fde7d7;
        }
        .compare-label { color: var(--muted); font-size: 13px; margin-bottom: 8px; }
        .compare-value { font-size: 2rem; font-weight: 800; line-height: 1; }
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 10px;
            align-items: end;
            min-height: 220px;
        }
        .chart-bar-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .chart-bar-value { font-size: 12px; font-weight: 700; color: var(--ink); }
        .chart-bar {
            width: 100%;
            max-width: 42px;
            border-radius: 999px 999px 12px 12px;
            background: linear-gradient(180deg, #fb923c 0%, #f97316 100%);
            min-height: 16px;
            box-shadow: 0 10px 18px rgba(249, 115, 22, 0.24);
        }
        .chart-label { color: var(--muted); font-size: 12px; font-weight: 700; }
        .pagination { gap: 8px; flex-wrap: wrap; }
        .page-link { border-radius: 12px; border-color: var(--line); color: var(--ink); min-width: 42px; text-align: center; }
        .page-item.active .page-link { background: var(--brand); border-color: var(--brand); }

        @media (max-width: 1199px) {
            .toolbar-grid { grid-template-columns: 1fr 1fr; }
            .insight-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 767px) {
            .hero-card, .surface-card { border-radius: 20px; }
            .hero-card { padding: 24px; }
            .toolbar-grid { grid-template-columns: 1fr; }
            .section-head, .sticky-actions { flex-direction: column; align-items: stretch; }
            .compare-box { grid-template-columns: 1fr; }
            .chart-grid { min-height: 180px; }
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavDashboard">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavDashboard">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link active" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link" href="site-visits.php">Site Visits</a>
                <a class="nav-link admin-nav-link" href="manage-agents.php">Manage Agents</a>
                <a class="nav-link admin-nav-link" href="manage-testimonials.php">Manage Reviews</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
                <a class="nav-link admin-nav-link" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
</div>
<div class="container py-4 py-lg-5 admin-shell">
    <section class="hero-card mb-4">
        <span class="eyebrow">GPS Admin Workspace</span>
        <h1 class="hero-title">Lead management ko ek clean, conversion-focused dashboard me laayein.</h1>
        <p class="hero-copy mb-0">Search, filter, export aur status tracking sab ek hi jagah. Neeche leads aur properties dono sections ko professional workflow ke hisaab se organize kiya gaya hai.</p>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Total Leads</div><p class="stat-value" id="totalLeadsStat">0</p><div class="stat-note">Filtered result ke hisaab se live update hota hai.</div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">New Leads</div><p class="stat-value" id="newLeadsStat">0</p><div class="stat-note">Fresh follow-up ke liye ready queue.</div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Contacted</div><p class="stat-value" id="contactedLeadsStat">0</p><div class="stat-note">Team ne touchpoint initiate kar diya hai.</div></div></div>
        <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Closed</div><p class="stat-value" id="closedLeadsStat">0</p><div class="stat-note">Converted ya successfully concluded leads.</div></div></div>
    </div>

    <section class="surface-card p-4 mb-4">
        <div class="section-head mb-4">
            <div>
                <h2 class="section-title">Visitor Insights</h2>
                <p class="section-copy mb-0">Website par kitne log aaye, kitne unique hain aur kitne repeat visitors hain uska quick live snapshot.</p>
            </div>
            <div class="summary-inline">
                <span>Tracking <strong>Active</strong></span>
                <span>Scope <strong>All frontend pages</strong></span>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Total Visits</div><p class="stat-value"><?= (int) $visitorStats["total_visits"] ?></p><div class="stat-note">Har tracked page visit ka aggregate count.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Unique Visitors</div><p class="stat-value"><?= (int) $visitorStats["unique_visitors"] ?></p><div class="stat-note">Distinct browser visitors local token ke basis par.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Repeat Visitors</div><p class="stat-value"><?= (int) $visitorStats["repeat_visitors"] ?></p><div class="stat-note">Jo users ek se zyada baar website par aaye.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Today's Visits</div><p class="stat-value"><?= (int) $visitorStats["today_visits"] ?></p><div class="stat-note">Aaj ke din record huye visits.</div></div></div>
        </div>

        <div class="insight-grid mt-4">
            <div class="insight-card">
                <h3 class="insight-title">Top Visited Pages</h3>
                <div class="insight-list">
                    <?php if (empty($topPages)) : ?>
                        <div class="empty-state py-3">Abhi tak enough visitor data available nahi hai.</div>
                    <?php else : ?>
                        <?php foreach ($topPages as $page) : ?>
                            <div class="insight-row">
                                <div>
                                    <div class="lead-primary"><?= htmlspecialchars($page["page_url"] ?: "/") ?></div>
                                    <div class="insight-meta"><?= (int) $page["unique_hits"] ?> unique visitors</div>
                                </div>
                                <span class="data-pill"><?= (int) $page["total_hits"] ?> visits</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="insight-card">
                <h3 class="insight-title">Today Vs Yesterday</h3>
                <div class="compare-box">
                    <div class="compare-tile">
                        <div class="compare-label">Today</div>
                        <div class="compare-value"><?= (int) $visitorStats["today_visits"] ?></div>
                    </div>
                    <div class="compare-tile">
                        <div class="compare-label">Yesterday</div>
                        <div class="compare-value"><?= (int) $visitorStats["yesterday_visits"] ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="insight-card mt-4">
            <div class="section-head mb-4">
                <div>
                    <h3 class="insight-title mb-1">Last 7 Days Traffic</h3>
                    <p class="section-copy mb-0">Daily visit trend ko quick visual graph me dekhiye.</p>
                </div>
                <div class="data-pill">Peak <?= (int) $maxSevenDayValue ?> visits</div>
            </div>
            <div class="chart-grid">
                <?php foreach ($lastSevenDays as $day) : ?>
                    <?php
                        $height = $maxSevenDayValue > 0 ? max(16, (int) round(($day["value"] / $maxSevenDayValue) * 160)) : 16;
                    ?>
                    <div class="chart-bar-wrap">
                        <div class="chart-bar-value"><?= (int) $day["value"] ?></div>
                        <div class="chart-bar" style="height: <?= $height ?>px;"></div>
                        <div class="chart-label"><?= htmlspecialchars($day["label"]) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="surface-card p-4 mb-4">
        <div class="section-head mb-4">
            <div>
                <h2 class="section-title">Leads Overview</h2>
                <p class="section-copy mb-0">Fast search, quick filters, export, pagination aur inline status management ek hi workflow me.</p>
            </div>
            <div class="summary-inline">
                <span>Page <strong id="currentPageLabel">1</strong></span>
                <span>Total pages <strong id="totalPagesLabel">1</strong></span>
                <span>Updated <strong id="updatedAtLabel">-</strong></span>
            </div>
        </div>

        <div class="toolbar-grid mb-4">
            <div>
                <label class="form-label-lite" for="searchInput">Search</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Name, phone, email ya property search karein">
            </div>
            <div>
                <label class="form-label-lite" for="statusFilter">Lead Status</label>
                <select id="statusFilter" class="form-select">
                    <option value="">All statuses</option>
                    <option value="New">New</option>
                    <option value="Contacted">Contacted</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div>
                <label class="form-label-lite" for="sourceFilter">Lead Source</label>
                <select id="sourceFilter" class="form-select"><option value="">All sources</option></select>
            </div>
            <div>
                <label class="form-label-lite d-block">&nbsp;</label>
                <a href="../backend/api/export-leads.php" class="btn btn-brand w-100">Export Leads Excel</a>
            </div>
            <div>
                <label class="form-label-lite d-block">&nbsp;</label>
                <button type="button" id="resetFilters" class="btn btn-soft w-100">Reset Filters</button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lead</th>
                        <th>Property</th>
                        <th>Schedule</th>
                        <th>Date</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="leadTable">
                    <tr><td colspan="8" class="loading-state">Leads load ho rahi hain...</td></tr>
                </tbody>
            </table>
        </div>

        <div class="sticky-actions mt-4">
            <div class="summary-inline"><span>Visible leads <strong id="visibleLeadsLabel">0</strong></span></div>
            <nav aria-label="Lead pagination"><ul class="pagination justify-content-center mb-0" id="pagination"></ul></nav>
        </div>
    </section>

    <section class="surface-card p-4">
        <div class="section-head mb-4">
            <div>
                <h2 class="section-title">Properties Snapshot</h2>
                <p class="section-copy mb-0">Active inventory ko quickly scan, edit aur manage karne ke liye compact table aur summary cards.</p>
            </div>
            <div><a href="add-property.php" class="btn btn-brand">+ Add Property</a></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Total Properties</div><p class="stat-value"><?= (int) $propertyStats["total"] ?></p><div class="stat-note">Dashboard me listed complete inventory.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Ready To Move</div><p class="stat-value"><?= (int) $propertyStats["ready"] ?></p><div class="stat-note">Immediate handover wali properties.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Under Construction</div><p class="stat-value"><?= (int) $propertyStats["under_construction"] ?></p><div class="stat-note">Ongoing development inventory.</div></div></div>
            <div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><div class="stat-label">Upcoming</div><p class="stat-value"><?= (int) $propertyStats["upcoming"] ?></p><div class="stat-note">Launch-ready pipeline items.</div></div></div>
        </div>

        <div class="table-wrap">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Property</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($properties)) : ?>
                        <tr><td colspan="6" class="empty-state">Abhi tak koi property add nahi hui hai.</td></tr>
                    <?php else : ?>
                        <?php foreach ($properties as $row) : ?>
                            <?php
                            $statusClass = "status-upcoming";
                            if ($row["status"] === "Ready To Move") {
                                $statusClass = "status-ready";
                            } elseif ($row["status"] === "Under Construction") {
                                $statusClass = "status-under";
                            }
                            ?>
                            <tr>
                                <td><?= (int) $row["id"] ?></td>
                                <td><div class="lead-primary"><?= htmlspecialchars($row["title"]) ?></div><p class="lead-secondary mb-0">Inventory ID #<?= (int) $row["id"] ?></p></td>
                                <td><span class="data-pill"><?= htmlspecialchars($row["price"]) ?></span></td>
                                <td><span class="property-status <?= $statusClass ?>"><?= htmlspecialchars($row["status"]) ?></span></td>
                                <td><?= htmlspecialchars(date("d M Y, h:i A", strtotime($row["created_at"]))) ?></td>
                                <td>
                                    <div class="mini-actions">
                                        <a href="edit-property.php?id=<?= (int) $row["id"] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="../backend/api/delete-property.php?id=<?= (int) $row["id"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this property and its related media?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="admin.js"></script>
</body>
</html>


