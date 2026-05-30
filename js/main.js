// alert("main.js loaded");

(function ($) {
    "use strict";

    new WOW().init();

    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.nav-bar').addClass('sticky-top');
        } else {
            $('.nav-bar').removeClass('sticky-top');
        }
    });

    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });

    $('.back-to-top').click(function () {
        $('html, body').animate({ scrollTop: 0 }, 1500, 'easeInOutExpo');
        return false;
    });

    $(".header-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        items: 1,
        dots: true,
        loop: true,
        nav: true,
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });

    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 24,
        dots: false,
        loop: true,
        nav: true,
        navText: [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsive: {
            0: {
                items: 1
            },
            992: {
                items: 2
            }
        }
    });
})(jQuery);

function whatsappLead() {
    let name = document.getElementById("name")?.value.trim();
    let phone = document.getElementById("phone")?.value.trim();
    let email = document.getElementById("email")?.value.trim() || "";
    let property = document.getElementById("propertyTitle")?.innerText || "Contact Page";

    if (!name || !phone) {
        alert("Please enter your Name and Phone Number before WhatsApp enquiry.");
        return;
    }

    let formData = new FormData();
    formData.append("name", name);
    formData.append("phone", phone);
    formData.append("email", email);
    formData.append("property", property);
    formData.append("source", "WhatsApp");

    fetch("/real-estate/backend/api/save-lead.php", {
        method: "POST",
        body: formData
    });

    let adminNumber = "918591370788";
    let message =
`New Property Enquiry
Property: ${property}
Name: ${name}
Phone: ${phone}`;

    let url = "https://wa.me/" + adminNumber + "?text=" + encodeURIComponent(message);
    window.open(url, "_blank");
}

document.addEventListener("DOMContentLoaded", function () {
    let form = document.getElementById("leadForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        let name = document.getElementById("name").value.trim();
        let phone = document.getElementById("phone").value.trim();
        let email = document.getElementById("email").value.trim();
        let subject = document.getElementById("subject")?.value.trim() || "";
        let message = document.getElementById("message")?.value.trim() || "";
        let visitDate = document.getElementById("visitDate")?.value || "";
        let visitTime = document.getElementById("visitTime")?.value || "";

        if (!name || !phone) {
            alert("Name and phone required");
            return;
        }

        let propertyTitle = document.getElementById("propertyTitle")?.innerText || "Contact Page";
        let source = propertyTitle === "Contact Page" ? "Contact Page" : "Property Page";

        let formData = new FormData();
        formData.append("name", name);
        formData.append("phone", phone);
        formData.append("email", email);
        formData.append("property", propertyTitle);
        formData.append("source", source);
        formData.append("subject", subject);
        formData.append("message", message);
        formData.append("visit_date", visitDate);
        formData.append("visit_time", visitTime);

        fetch("/real-estate/backend/api/save-lead.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                form.reset();
            });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("propertyList");
    if (!container) {
        return;
    }

    // Dedicated property-list page has its own advanced listing logic.
    if (document.getElementById("propertySearchInput")) {
        return;
    }

    const browseMoreBtn = document.getElementById("browseMoreBtn");
    const defaultVisibleCount = 3;
    let expanded = false;
    let allProperties = [];

    function setActiveStatus(status) {
        document.querySelectorAll("[data-property-status]").forEach((button) => {
            const buttonStatus = (button.getAttribute("data-property-status") || "").trim().toLowerCase();
            button.classList.toggle("active", buttonStatus === status.trim().toLowerCase());
        });
    }

    function renderProperties(status) {
        setActiveStatus(status);
        container.innerHTML = "";

        const filtered = allProperties.filter(
            (p) => p.status && p.status.trim().toLowerCase() === status.trim().toLowerCase()
        );

        if (!filtered.length) {
            container.innerHTML = `
                <div class="col-12 text-center">
                    <p>No properties found.</p>
                </div>`;
            if (browseMoreBtn) {
                browseMoreBtn.style.display = "none";
            }
            return;
        }

        const visibleProperties = expanded ? filtered : filtered.slice(0, defaultVisibleCount);

        visibleProperties.forEach((property, index) => {
            const image = property.display_image || property.image;
            container.innerHTML += `
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="${(0.1 + (index % 3) * 0.15).toFixed(2)}s">
                    <div class="property-item rounded overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <a href="property-detail.html?id=${property.id}">
                                <img class="img-fluid" src="${image ? 'uploads/' + image : 'img/property-1.jpg'}" alt="${property.title}">
                            </a>
                            <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">
                                For Sell
                            </div>
                            <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">
                                ${property.status}
                            </div>
                        </div>
                        <div class="p-4 pb-0">
                            <h5 class="text-primary mb-3">${property.price}</h5>
                            <a class="d-block h5 mb-2" href="property-detail.html?id=${property.id}">
                                ${property.title}
                            </a>
                            <p>
                                <i class="fa fa-map-marker-alt text-primary me-2"></i>
                                ${property.location ?? "Location, City"}
                            </p>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-ruler-combined text-primary me-2"></i>
                                ${property.area ?? "NA"}
                            </small>
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-bed text-primary me-2"></i>
                                ${property.bedrooms ?? 0} BHK
                            </small>
                            <small class="flex-fill text-center py-2">
                                <i class="fa fa-bath text-primary me-2"></i>
                                ${property.bathrooms ?? 0} Bathroom
                            </small>
                        </div>
                    </div>
                </div>`;
        });

        if (typeof WOW === "function") {
            new WOW().init();
        }

        if (browseMoreBtn) {
            const shouldShow = filtered.length > defaultVisibleCount;
            browseMoreBtn.style.display = shouldShow ? "inline-block" : "none";
            browseMoreBtn.textContent = expanded ? "Show Less Property" : "Browse More Property";
        }
    }

    fetch("backend/api/get-properties.php")
        .then(res => res.json())
        .then(data => {
            allProperties = data;
            renderProperties("Ready To Move");
        })
        .catch(err => {
            console.error("Property fetch error:", err);
        });

    window.showReady = () => {
        expanded = false;
        renderProperties("Ready To Move");
    };
    window.showUnder = () => {
        expanded = false;
        renderProperties("Under Construction");
    };
    window.showUpcoming = () => {
        expanded = false;
        renderProperties("Upcoming");
    };

    if (browseMoreBtn) {
        browseMoreBtn.addEventListener("click", function () {
            const activeStatus =
                document.querySelector("[data-property-status].active")?.getAttribute("data-property-status") ||
                "Ready To Move";
            expanded = !expanded;
            renderProperties(activeStatus);
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const agentContainers = document.querySelectorAll("[data-agent-list]");
    if (!agentContainers.length) {
        return;
    }

    fetch("backend/api/get-agents.php")
        .then((res) => res.json())
        .then((agents) => {
            agentContainers.forEach((container) => {
                container.innerHTML = "";

                if (!agents.length) {
                    container.innerHTML = `
                        <div class="col-12 text-center">
                            <p>No agents available right now.</p>
                        </div>`;
                    return;
                }

                agents.forEach((agent, index) => {
                    const image = agent.image ? `uploads/${agent.image}` : "img/team-1.jpg";
                    const delay = (0.1 + (index % 4) * 0.2).toFixed(1);

                    container.innerHTML += `
                        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="${delay}s">
                            <div class="team-item rounded overflow-hidden">
                                <div class="position-relative">
                                    <img class="img-fluid" src="${image}" alt="${agent.name}">
                                    <div class="position-absolute start-50 top-100 translate-middle d-flex align-items-center">
                                        ${agent.facebook ? `<a class="btn btn-square mx-1" href="${agent.facebook}" target="_blank" rel="noreferrer"><i class="fab fa-facebook-f"></i></a>` : ""}
                                        ${agent.twitter ? `<a class="btn btn-square mx-1" href="${agent.twitter}" target="_blank" rel="noreferrer"><i class="fab fa-twitter"></i></a>` : ""}
                                        ${agent.instagram ? `<a class="btn btn-square mx-1" href="${agent.instagram}" target="_blank" rel="noreferrer"><i class="fab fa-instagram"></i></a>` : ""}
                                        ${agent.linkedin ? `<a class="btn btn-square mx-1" href="${agent.linkedin}" target="_blank" rel="noreferrer"><i class="fab fa-linkedin-in"></i></a>` : ""}
                                    </div>
                                </div>
                                <div class="text-center p-4 mt-3">
                                    <h5 class="fw-bold mb-0">${agent.name}</h5>
                                    <small>${agent.designation || "Property Consultant"}</small>
                                </div>
                            </div>
                        </div>`;
                });
            });

            if (typeof WOW === "function") {
                new WOW().init();
            }
        })
        .catch((error) => {
            console.error("Agent fetch error:", error);
        });
});

document.addEventListener("DOMContentLoaded", function () {
    const storageKey = "gps_visitor_token";
    let visitorToken = localStorage.getItem(storageKey);

    if (!visitorToken) {
        visitorToken = `gps_${Date.now()}_${Math.random().toString(36).slice(2, 10)}`;
        localStorage.setItem(storageKey, visitorToken);
    }

    const payload = JSON.stringify({
        visitor_token: visitorToken,
        page_url: window.location.pathname + window.location.search,
        referrer: document.referrer || "",
        screen_width: window.screen?.width || 0
    });

    if (navigator.sendBeacon) {
        const blob = new Blob([payload], { type: "application/json" });
        navigator.sendBeacon("/real-estate/backend/api/track-visitor.php", blob);
        return;
    }

    fetch("/real-estate/backend/api/track-visitor.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: payload,
        keepalive: true
    }).catch(() => {
        // Tracking should never block the UI.
    });
});
