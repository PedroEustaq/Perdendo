(function () {
    "use strict";

    const STORAGE_KEY = "perdendo-theme";
    const root = document.documentElement;

    function readSavedTheme() {
        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            return saved === "dark" ? "dark" : "light";
        } catch (error) {
            return "light";
        }
    }

    function updateButtons(theme) {
        const dark = theme === "dark";
        const english = (root.lang || "").toLowerCase().startsWith("en");

        document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
            const label = dark
                ? (english ? "Switch to light mode" : "Ativar modo claro")
                : (english ? "Switch to dark mode" : "Ativar modo escuro");

            button.setAttribute("aria-pressed", String(dark));
            button.setAttribute("aria-label", label);
            button.setAttribute("title", label);
        });
    }

    function applyTheme(theme, save = false) {
        const normalized = theme === "dark" ? "dark" : "light";
        root.dataset.theme = normalized;
        updateButtons(normalized);

        if (save) {
            try {
                localStorage.setItem(STORAGE_KEY, normalized);
            } catch (error) {
                // O tema continua funcionando nesta página mesmo sem armazenamento.
            }
        }
    }

    applyTheme(readSavedTheme());

    window.perdendoRefreshThemeLabels = function () {
        updateButtons(root.dataset.theme || "light");
    };

    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-theme-toggle]");
        if (!button) return;

        const nextTheme = root.dataset.theme === "dark" ? "light" : "dark";
        applyTheme(nextTheme, true);
    });

    window.addEventListener("storage", (event) => {
        if (event.key === STORAGE_KEY) {
            applyTheme(event.newValue === "dark" ? "dark" : "light");
        }
    });
})();