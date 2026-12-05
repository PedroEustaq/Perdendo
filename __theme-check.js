document.querySelector("[data-theme-toggle]").click();

window.addEventListener("load", function () {
    const selectors = [".pesquisa", ".login", ".Market .filtros", ".Market .card", ".cabecalho .tema-toggle", "body", ".cabecalho"];
    const values = selectors.map(function (selector) {
        const element = document.querySelector(selector);
        if (!element) return selector + ":missing";
        const style = getComputedStyle(element);
        return selector + "=" + style.backgroundColor + "/" + style.color;
    });
    const sheet = Array.from(document.styleSheets).find(function (item) {
        return item.href && item.href.indexOf("tema.css") !== -1;
    });
    let rules = [];
    try {
        rules = Array.from(sheet.cssRules)
            .map(function (rule) { return rule.selectorText || rule.cssText; })
            .filter(function (selector) {
                return selector && (selector.indexOf("Market") !== -1 || selector.indexOf(".pesquisa") !== -1 || selector.indexOf(".cabecalho") !== -1);
            });
    } catch (error) {
        rules = ["ERROR " + error.message];
    }
    document.body.setAttribute("data-theme-check", JSON.stringify({
        theme: document.documentElement.dataset.theme,
        ruleCount: sheet ? sheet.cssRules.length : -1,
        rules: rules,
        values: values
    }));
});