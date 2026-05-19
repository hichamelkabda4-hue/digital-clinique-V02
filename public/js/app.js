// 🔹 Toggle sidebar et sauvegarder l'état
window.toggleSidebar = function () {
    const sidebar = document.getElementById("sidebar");
    if (!sidebar) return;

    // On toggle la classe sur l'élément et sur le document pour le CSS préventif
    const isCollapsed = sidebar.classList.toggle("collapsed");
    document.documentElement.classList.toggle("sidebar-collapsed", isCollapsed);

    // Sauvegarder l'état dans localStorage
    localStorage.setItem("sidebarCollapsed", isCollapsed ? "yes" : "no");
}

// 🔹 Dropdown toggle
window.toggleDropdown = function (e) {
    if (e) e.preventDefault();
    const dropdown = document.getElementById("dropdownMenu");
    if (dropdown) dropdown.classList.toggle("show");
}

// 🔹 Mobile menu toggle
window.toggleMobileMenu = function () {
    const mobileMenu = document.getElementById("mobileMenu");
    if (mobileMenu) mobileMenu.classList.toggle("show");
}

// 🔹 Fermer dropdown et mobile menu quand on clique à l'extérieur
document.addEventListener("click", function (e) {
    const dropdown = document.getElementById("dropdownMenu");
    const mobileMenu = document.getElementById("mobileMenu");
    if (
        !e.target.closest(".dropdown") &&
        !e.target.closest(".hamburger") &&
        !e.target.closest("#mobileMenu") &&
        !e.target.closest(".close-btn")
    ) {
        if (dropdown) dropdown.classList.remove("show");
        if (mobileMenu) mobileMenu.classList.remove("show");
    }
});

// 🔹 Activer transition après le chargement complet pour animation fluide
document.addEventListener("DOMContentLoaded", function () {
    // Restaurer l'état du sidebar immédiatement
    const sidebar = document.getElementById("sidebar");
    const isCollapsed = localStorage.getItem("sidebarCollapsed") === "yes";
    
    if (sidebar) {
        if (isCollapsed) {
            sidebar.classList.add("collapsed");
            document.documentElement.classList.add("sidebar-collapsed");
        }
    }

    // Ajouter une petite tempo pour laisser le layout se poser sans transitions
    setTimeout(() => {
        document.body.classList.add("loaded");
    }, 50);
});
