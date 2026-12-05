(function () {
    "use strict";

    const header = document.querySelector(".cabecalho");
    const toggle = document.querySelector(".menu-mobile-toggle");
    const panel = document.getElementById("menuMobile");

    if (!header || !toggle || !panel) return;

    function closeMenu() {
        header.classList.remove("menu-aberto");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Abrir menu");
    }

    toggle.addEventListener("click", function () {
        const isOpen = toggle.getAttribute("aria-expanded") === "true";
        header.classList.toggle("menu-aberto", !isOpen);
        toggle.setAttribute("aria-expanded", String(!isOpen));
        toggle.setAttribute("aria-label", isOpen ? "Abrir menu" : "Fechar menu");
    });

    panel.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", closeMenu);
    });

    panel.querySelectorAll("form").forEach(function (form) {
        form.addEventListener("submit", closeMenu);
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") closeMenu();
    });

    document.addEventListener("click", function (event) {
        if (!header.contains(event.target)) closeMenu();
    });

    const desktopBreakpoint = window.matchMedia("(min-width: 761px)");
    desktopBreakpoint.addEventListener("change", closeMenu);
})();