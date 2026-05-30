let currentPage = 1;
let totalPages = 1;
let lastSourceOptions = [];

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function getFilters() {
    return {
        search: document.getElementById("searchInput")?.value.trim() ?? "",
        status: document.getElementById("statusFilter")?.value ?? "",
        source: document.getElementById("sourceFilter")?.value ?? ""
    };
}

function setLoadingState() {
    const table = document.getElementById("leadTable");
    if (!table) return;

    table.innerHTML = `
        <tr>
            <td colspan="7" class="loading-state">Leads load ho rahi hain...</td>
        </tr>
    `;
}

function updateSummary(summary = {}) {
    document.getElementById("totalLeadsStat").textContent = summary.total ?? 0;
    document.getElementById("newLeadsStat").textContent = summary.new ?? 0;
    document.getElementById("contactedLeadsStat").textContent = summary.contacted ?? 0;
    document.getElementById("closedLeadsStat").textContent = summary.closed ?? 0;
}

function updateMeta(data) {
    document.getElementById("currentPageLabel").textContent = data.currentPage ?? 1;
    document.getElementById("totalPagesLabel").textContent = data.totalPages ?? 1;
    document.getElementById("visibleLeadsLabel").textContent = data.leads?.length ?? 0;
    document.getElementById("updatedAtLabel").textContent = new Date().toLocaleTimeString("en-IN", {
        hour: "2-digit",
        minute: "2-digit"
    });
}

function renderSourceOptions(sources = []) {
    const select = document.getElementById("sourceFilter");
    if (!select) return;

    const unique = sources.filter(Boolean);
    const newSignature = JSON.stringify(unique);
    const oldSignature = JSON.stringify(lastSourceOptions);
    const currentValue = select.value;

    if (newSignature === oldSignature) {
        return;
    }

    lastSourceOptions = unique;
    select.innerHTML = `<option value="">All sources</option>`;

    unique.forEach((source) => {
        const option = document.createElement("option");
        option.value = source;
        option.textContent = source;
        select.appendChild(option);
    });

    if (unique.includes(currentValue)) {
        select.value = currentValue;
    }
}

function renderPagination() {
    const pagination = document.getElementById("pagination");
    if (!pagination) return;

    pagination.innerHTML = "";

    if (totalPages <= 1) {
        return;
    }

    const items = [];
    const start = Math.max(1, currentPage - 2);
    const end = Math.min(totalPages, currentPage + 2);

    if (currentPage > 1) {
        items.push({ label: "Prev", page: currentPage - 1, active: false });
    }

    for (let page = start; page <= end; page++) {
        items.push({ label: String(page), page, active: page === currentPage });
    }

    if (currentPage < totalPages) {
        items.push({ label: "Next", page: currentPage + 1, active: false });
    }

    items.forEach((item) => {
        const li = document.createElement("li");
        li.className = `page-item${item.active ? " active" : ""}`;

        const button = document.createElement("button");
        button.type = "button";
        button.className = "page-link";
        button.textContent = item.label;
        button.disabled = item.active;
        button.addEventListener("click", () => loadLeads(item.page));

        li.appendChild(button);
        pagination.appendChild(li);
    });
}

function leadRowTemplate(lead) {
    const phone = escapeHtml(lead.phone || "-");
    const email = escapeHtml(lead.email || "No email");
    const property = escapeHtml(lead.property || "General enquiry");
    const source = escapeHtml(lead.source || "Website Form");
    const name = escapeHtml(lead.name || "Unknown");
    const status = lead.status || "New";
    const subject = escapeHtml(lead.subject || "");
    const message = escapeHtml(lead.message || "");
    const visitDate = lead.visit_date
        ? new Date(lead.visit_date).toLocaleDateString("en-IN", {
            day: "2-digit",
            month: "short",
            year: "numeric"
        })
        : "Not scheduled";
    const visitTime = escapeHtml(lead.visit_time || "");
    const scheduleInfo = lead.visit_date
        ? `<div class="lead-primary">${visitDate}</div><p class="lead-secondary mb-0">${visitTime || "Flexible Time"}</p>`
        : `<div class="lead-secondary mb-0">No site visit yet</div>`;
    const propertyBlock = `
        <div class="lead-primary">${property}</div>
        ${subject ? `<p class="lead-secondary mb-1"><strong>Subject:</strong> ${subject}</p>` : ""}
        ${message ? `<p class="lead-secondary mb-0">${message}</p>` : ""}
    `;

    return `
        <tr>
            <td><span class="data-pill">#${escapeHtml(lead.id)}</span></td>
            <td>
                <div class="lead-primary">${name}</div>
                <p class="lead-secondary mb-1"><a href="tel:${phone}" class="text-decoration-none">${phone}</a></p>
                <p class="lead-secondary mb-0"><a href="mailto:${email}" class="text-decoration-none">${email}</a></p>
            </td>
            <td>${propertyBlock}</td>
            <td>${scheduleInfo}</td>
            <td>
                <div class="lead-primary">${new Date(lead.created_at).toLocaleDateString("en-IN", {
                    day: "2-digit",
                    month: "short",
                    year: "numeric"
                })}</div>
                <p class="lead-secondary mb-0">${new Date(lead.created_at).toLocaleTimeString("en-IN", {
                    hour: "2-digit",
                    minute: "2-digit"
                })}</p>
            </td>
            <td><span class="data-pill">${source}</span></td>
            <td>
                <select class="form-select form-select-sm" onchange="updateStatus(${Number(lead.id)}, this.value)">
                    <option value="New" ${status === "New" ? "selected" : ""}>New</option>
                    <option value="Contacted" ${status === "Contacted" ? "selected" : ""}>Contacted</option>
                    <option value="Closed" ${status === "Closed" ? "selected" : ""}>Closed</option>
                </select>
            </td>
            <td><button class="btn btn-danger btn-sm" onclick="deleteLead(${Number(lead.id)})">Delete</button></td>
        </tr>
    `;
}

function renderLeads(leads = []) {
    const table = document.getElementById("leadTable");
    if (!table) return;

    if (!leads.length) {
        table.innerHTML = `
            <tr>
                <td colspan="8" class="empty-state">Koi lead match nahi hui. Search ya filters reset karke dobara try karein.</td>
            </tr>
        `;
        return;
    }

    table.innerHTML = leads.map(leadRowTemplate).join("");
}

function loadLeads(page = 1) {
    const { search, status, source } = getFilters();
    const params = new URLSearchParams({
        page: String(page),
        search,
        status,
        source
    });

    setLoadingState();

    fetch(`../backend/api/get-leads.php?${params.toString()}`)
        .then((res) => res.json())
        .then((data) => {
            currentPage = Number(data.currentPage || 1);
            totalPages = Math.max(1, Number(data.totalPages || 1));
            updateSummary(data.summary || {});
            updateMeta(data);
            renderSourceOptions(data.sources || []);
            renderLeads(data.leads || []);
            renderPagination();
        })
        .catch(() => {
            const table = document.getElementById("leadTable");
            if (!table) return;

            table.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state">Leads load nahi ho payin. Thodi der baad phir try karein.</td>
                </tr>
            `;
        });
}

function deleteLead(id) {
    if (!confirm("Delete this lead?")) return;

    fetch("../backend/api/delete-lead.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(id)
    })
        .then((res) => res.json())
        .then(() => loadLeads(currentPage))
        .catch(() => alert("Lead delete nahi ho saki."));
}

function updateStatus(id, status) {
    fetch("../backend/api/update-lead-status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(id) + "&status=" + encodeURIComponent(status)
    })
        .then((res) => res.json())
        .then(() => loadLeads(currentPage))
        .catch(() => alert("Status update nahi hua."));
}

document.addEventListener("DOMContentLoaded", function () {
    if (!document.getElementById("leadTable")) {
        return;
    }

    loadLeads();

    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");
    const sourceFilter = document.getElementById("sourceFilter");
    const resetFilters = document.getElementById("resetFilters");
    let searchTimer;

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(() => loadLeads(1), 250);
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener("change", () => loadLeads(1));
    }

    if (sourceFilter) {
        sourceFilter.addEventListener("change", () => loadLeads(1));
    }

    if (resetFilters) {
        resetFilters.addEventListener("click", () => {
            if (searchInput) searchInput.value = "";
            if (statusFilter) statusFilter.value = "";
            if (sourceFilter) sourceFilter.value = "";
            loadLeads(1);
        });
    }
});
