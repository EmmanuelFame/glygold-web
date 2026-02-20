(function () {
  const KEY = "gg-theme";

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-gg-theme", theme);
    localStorage.setItem(KEY, theme);
  }

  function init() {
    const saved = localStorage.getItem(KEY) || "midnight";
    applyTheme(saved);

    document.addEventListener("click", function (e) {
      const btn = e.target.closest("[data-gg-toggle]");
      if (!btn) return;
      const next = btn.getAttribute("data-gg-toggle");
      applyTheme(next);
    });
  }

  document.addEventListener("DOMContentLoaded", init);
})();
