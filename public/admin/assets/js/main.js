/**
 * AMD Sidebar - Ultimate Fixed Controller
 * - Default close on mobile
 * - Outside click to close (mobile)
 * - Close button fixed
 * - Desktop/Mobile toggle logic
 */

document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("amdSidebar");
    const toggleBtn = document.getElementById("toggleSidebar");
    const overlay = document.getElementById("amdSidebarOverlay");

    // --- 1. FUNCTIONS ---

    const openMobileSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.add("mobile-open");
        if (overlay) overlay.classList.remove("d-none");
        document.body.style.overflow = "hidden"; // Background scroll stop
    };

    const closeMobileSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.remove("mobile-open");
        if (overlay) overlay.classList.add("d-none");
        document.body.style.overflow = ""; // Background scroll enable
    };

    const toggleDesktopSidebar = () => {
        if (sidebar.classList.contains("collapsed")) {
            sidebar.classList.replace("collapsed", "expanded");
        } else {
            sidebar.classList.add("collapsed");
            sidebar.classList.remove("expanded");
        }
    };

    // --- 2. GLOBAL CLICK LISTENER (Delegation) ---

    document.addEventListener("click", (e) => {
        // A. Toggle Button Click
        if (e.target.closest("#toggleSidebar")) {
            e.preventDefault();
            if (window.innerWidth <= 768) {
                sidebar.classList.contains("mobile-open") ? closeMobileSidebar() : openMobileSidebar();
            } else {
                toggleDesktopSidebar();
            }
            return;
        }

        // B. Close Button Click (ID: closeSidebar)
        if (e.target.closest("#closeSidebar")) {
            closeMobileSidebar();
            return;
        }

        // C. Outside Click Logic (For Mobile Only)
        if (window.innerWidth <= 768 && sidebar.classList.contains("mobile-open")) {
            // Yadi click Sidebar bhanda bahira ra Toggle button bhanda bahira bhayo vane
            if (!sidebar.contains(e.target) && !e.target.closest("#toggleSidebar")) {
                closeMobileSidebar();
            }
        }
    });

    // --- 3. RESPONSIVE RESET ---

    const handleResponsiveLayout = () => {
        if (window.innerWidth > 768) {
            // Desktop Mode
            closeMobileSidebar();
            if (!sidebar.classList.contains("collapsed")) {
                sidebar.classList.add("expanded");
            }
        } else {
            // Mobile Mode: Ensure it starts closed
            sidebar.classList.remove("expanded", "collapsed", "mobile-open");
            if (overlay) overlay.classList.add("d-none");
            document.body.style.overflow = "";
        }
    };

    window.addEventListener("resize", handleResponsiveLayout);
    handleResponsiveLayout(); // Run immediately on load
});

// --- 4. DROPDOWNS & UI (jQuery) ---

$(document).ready(function() {
    const profileDropdown = $("#profileDropdown");
    const notifPanel = $("#notificationPanel");

    // Profile Dropdown Toggle
    $("#profileToggle").on("click", function (e) {
        e.stopPropagation();
        const isHidden = profileDropdown.css("display") === "none";
        profileDropdown.css("display", isHidden ? "flex" : "none");
    });

    // Notification Panel Toggle
    $("#notifBell").on("click", function (e) {
        e.stopPropagation();
        notifPanel.toggleClass("show");
    });

    // Global Click to close Dropdowns
    $(document).on("click", function (e) {
        if (!$(e.target).closest("#profileToggle, #profileDropdown").length) {
            profileDropdown.hide();
        }
        if (!$(e.target).closest("#notifBell, #notificationPanel").length) {
            notifPanel.removeClass("show");
        }
    });
});

/**
 * Scroll to Top Function
 */
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
}
