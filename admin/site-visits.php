<?php
include "auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Visits - GPS Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-theme.css">
    <style>
        .visit-shell {
            padding: 2rem 0 3rem;
        }
        .visit-panel {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(14, 46, 80, 0.10);
            padding: 1.5rem;
        }
        .visit-toolbar {
            display: grid;
            grid-template-columns: minmax(240px, 1.5fr) minmax(180px, 0.8fr) auto;
            gap: 1rem;
            align-items: end;
        }
        .visit-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
        .visit-stat-card {
            background: linear-gradient(180deg, #fff 0%, #fbfffc 100%);
            border: 1px solid var(--admin-border);
            border-radius: 20px;
            padding: 1.15rem 1.25rem;
        }
        .visit-stat-value {
            font-size: 2rem;
            line-height: 1;
            font-weight: 800;
            color: var(--admin-dark);
            margin-bottom: 0.4rem;
        }
        .visit-table-wrap {
            overflow-x: auto;
            border: 1px solid #edf2f7;
            border-radius: 20px;
        }
        .visit-table {
            margin-bottom: 0;
        }
        .visit-table thead th {
            background: linear-gradient(180deg, #fff7ed 0%, #fffbf5 100%);
            color: var(--admin-dark);
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }
        .visit-table > :not(caption) > * > * {
            padding: 16px 14px;
            border-color: #edf2f7;
            vertical-align: middle;
        }
        .visit-primary {
            font-weight: 700;
            color: var(--admin-dark);
        }
        .visit-secondary {
            color: var(--admin-muted);
            font-size: 13px;
            margin: 0;
        }
        .visit-pill {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: var(--admin-dark);
        }
        .visit-empty {
            padding: 44px 18px;
            text-align: center;
            color: var(--admin-muted);
        }
        .visit-pagination {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .visit-pagination .btn.active {
            background: var(--admin-primary);
            color: #fff;
            border-color: var(--admin-primary);
        }
        @media (max-width: 991.98px) {
            .visit-toolbar,
            .visit-stat-grid {
                grid-template-columns: 1fr;
            }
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavVisits">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavVisits">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link admin-nav-link" href="admin.php">Dashboard</a>
                <a class="nav-link admin-nav-link" href="add-property.php">Add Property</a>
                <a class="nav-link admin-nav-link active" href="site-visits.php">Site Visits</a>
                <a class="nav-link admin-nav-link" href="manage-agents.php">Manage Agents</a>
                <a class="nav-link admin-nav-link" href="manage-testimonials.php">Manage Reviews</a>
                <a class="nav-link admin-nav-link" href="../index.html" target="_blank" rel="noreferrer">View Site</a>
                <a class="nav-link admin-nav-link" href="login.php">Logout</a>
            </div>
        </div>
    </nav>
</div>

<main class="visit-shell">
    <div class="container admin-shell">
        <section class="admin-hero mb-4">
            <span class="admin-kicker">Visit Planner</span>
            <h1 class="admin-hero-title">Scheduled Site Visits ko alag clean table me dekhiye</h1>
            <p class="admin-hero-copy mb-0">Yahan sirf wahi leads dikhengi jinhone property visit date aur time schedule kiya hai, taaki follow-up workflow aur team coordination easy rahe.</p>
        </section>

        <section class="visit-panel mb-4">
            <div class="visit-stat-grid mb-4">
                <div class="visit-stat-card">
                    <div class="admin-muted">Total Scheduled Visits</div>
                    <div class="visit-stat-value" id="visitTotalStat">0</div>
                </div>
                <div class="visit-stat-card">
                    <div class="admin-muted">New Visit Leads</div>
                    <div class="visit-stat-value" id="visitNewStat">0</div>
                </div>
                <div class="visit-stat-card">
                    <div class="admin-muted">Contacted Visits</div>
                    <div class="visit-stat-value" id="visitContactedStat">0</div>
                </div>
            </div>

            <div class="visit-toolbar mb-4">
                <div>
                    <label class="admin-label" for="visitSearchInput">Search Site Visits</label>
                    <input type="text" id="visitSearchInput" class="form-control" placeholder="Name, phone, email ya property search karein">
                </div>
                <div>
                    <label class="admin-label" for="visitStatusFilter">Status</label>
                    <select id="visitStatusFilter" class="form-select">
                        <option value="">All statuses</option>
                        <option value="New">New</option>
                        <option value="Contacted">Contacted</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div>
                    <label class="admin-label d-block">&nbsp;</label>
                    <button type="button" id="visitResetBtn" class="btn btn-admin-soft w-100">Reset Filters</button>
                </div>
            </div>

            <div class="visit-table-wrap">
                <table class="table visit-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Lead</th>
                            <th>Property</th>
                            <th>Visit Schedule</th>
                            <th>Requested On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="siteVisitTable">
                        <tr><td colspan="7" class="visit-empty">Scheduled site visits load ho rahi hain...</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
                <div class="admin-muted">Visible visits <strong id="visitVisibleCount">0</strong></div>
                <div id="visitPagination" class="visit-pagination"></div>
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentVisitPage = 1;
    let totalVisitPages = 1;

    function visitEscape(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function renderVisitTable(leads = []) {
        const table = document.getElementById("siteVisitTable");
        if (!table) return;

        if (!leads.length) {
            table.innerHTML = '<tr><td colspan="7" class="visit-empty">Abhi tak koi scheduled site visit available nahi hai.</td></tr>';
            return;
        }

        table.innerHTML = leads.map((lead) => {
            const createdDate = new Date(lead.created_at);
            const visitDate = lead.visit_date
                ? new Date(lead.visit_date + "T00:00:00").toLocaleDateString("en-IN", { day: "2-digit", month: "short", year: "numeric" })
                : "Not set";

            return `
                <tr>
                    <td><span class="visit-pill">#${visitEscape(lead.id)}</span></td>
                    <td>
                        <div class="visit-primary">${visitEscape(lead.name || "Unknown")}</div>
                        <p class="visit-secondary mb-1">${visitEscape(lead.phone || "-")}</p>
                        <p class="visit-secondary mb-0">${visitEscape(lead.email || "No email")}</p>
                    </td>
                    <td>
                        <div class="visit-primary">${visitEscape(lead.property || "General enquiry")}</div>
                        <p class="visit-secondary mb-1"><strong>Subject:</strong> ${visitEscape(lead.subject || "Schedule Site Visit")}</p>
                        <p class="visit-secondary mb-0">${visitEscape(lead.message || "User requested a scheduled site visit.")}</p>
                    </td>
                    <td>
                        <div class="visit-primary">${visitDate}</div>
                        <p class="visit-secondary mb-0">${visitEscape(lead.visit_time || "Flexible Time")}</p>
                    </td>
                    <td>
                        <div class="visit-primary">${createdDate.toLocaleDateString("en-IN", { day: "2-digit", month: "short", year: "numeric" })}</div>
                        <p class="visit-secondary mb-0">${createdDate.toLocaleTimeString("en-IN", { hour: "2-digit", minute: "2-digit" })}</p>
                    </td>
                    <td>
                        <select class="form-select form-select-sm" onchange="updateVisitStatus(${Number(lead.id)}, this.value)">
                            <option value="New" ${lead.status === "New" ? "selected" : ""}>New</option>
                            <option value="Contacted" ${lead.status === "Contacted" ? "selected" : ""}>Contacted</option>
                            <option value="Closed" ${lead.status === "Closed" ? "selected" : ""}>Closed</option>
                        </select>
                    </td>
                    <td><button class="btn btn-danger btn-sm" onclick="deleteVisitLead(${Number(lead.id)})">Delete</button></td>
                </tr>
            `;
        }).join("");
    }

    function renderVisitPagination() {
        const container = document.getElementById("visitPagination");
        if (!container) return;
        container.innerHTML = "";

        if (totalVisitPages <= 1) {
            return;
        }

        for (let page = 1; page <= totalVisitPages; page++) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = `btn btn-outline-secondary ${page === currentVisitPage ? "active" : ""}`;
            button.textContent = String(page);
            button.addEventListener("click", () => loadSiteVisits(page));
            container.appendChild(button);
        }
    }

    function updateVisitStats(summary = {}, visible = 0) {
        document.getElementById("visitTotalStat").textContent = summary.total ?? 0;
        document.getElementById("visitNewStat").textContent = summary.new ?? 0;
        document.getElementById("visitContactedStat").textContent = summary.contacted ?? 0;
        document.getElementById("visitVisibleCount").textContent = visible;
    }

    function getVisitFilters() {
        return {
            search: document.getElementById("visitSearchInput")?.value.trim() ?? "",
            status: document.getElementById("visitStatusFilter")?.value ?? ""
        };
    }

    function loadSiteVisits(page = 1) {
        const { search, status } = getVisitFilters();
        const params = new URLSearchParams({
            page: String(page),
            source: "Site Visit",
            search,
            status
        });

        fetch(`../backend/api/get-leads.php?${params.toString()}`)
            .then((res) => res.json())
            .then((data) => {
                currentVisitPage = Number(data.currentPage || 1);
                totalVisitPages = Math.max(1, Number(data.totalPages || 1));
                renderVisitTable(data.leads || []);
                renderVisitPagination();
                updateVisitStats(data.summary || {}, (data.leads || []).length);
            })
            .catch(() => {
                document.getElementById("siteVisitTable").innerHTML = '<tr><td colspan="7" class="visit-empty">Site visits load nahi ho pa rahi hain.</td></tr>';
            });
    }

    function deleteVisitLead(id) {
        if (!confirm("Delete this site visit lead?")) return;

        fetch("../backend/api/delete-lead.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + encodeURIComponent(id)
        })
            .then((res) => res.json())
            .then(() => loadSiteVisits(currentVisitPage))
            .catch(() => alert("Visit lead delete nahi ho saki."));
    }

    function updateVisitStatus(id, status) {
        fetch("../backend/api/update-lead-status.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + encodeURIComponent(id) + "&status=" + encodeURIComponent(status)
        })
            .then((res) => res.json())
            .then(() => loadSiteVisits(currentVisitPage))
            .catch(() => alert("Visit status update nahi hua."));
    }

    document.addEventListener("DOMContentLoaded", function () {
        loadSiteVisits();

        let searchTimer;
        document.getElementById("visitSearchInput").addEventListener("input", function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadSiteVisits(1), 250);
        });

        document.getElementById("visitStatusFilter").addEventListener("change", function () {
            loadSiteVisits(1);
        });

        document.getElementById("visitResetBtn").addEventListener("click", function () {
            document.getElementById("visitSearchInput").value = "";
            document.getElementById("visitStatusFilter").value = "";
            loadSiteVisits(1);
        });
    });
</script>
</body>
</html>
