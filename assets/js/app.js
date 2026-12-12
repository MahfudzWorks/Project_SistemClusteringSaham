// StockCluster UI Interactions

document.addEventListener("DOMContentLoaded", () => {
  initModuleFilter();
});

function initModuleFilter() {
  const filterButtons = document.querySelectorAll("[data-filter-module]");
  const moduleCards = document.querySelectorAll("[data-module-ready]");

  if (!filterButtons.length || !moduleCards.length) return;

  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const mode = btn.getAttribute("data-filter-module");

      filterButtons.forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");

      moduleCards.forEach((card) => {
        const isReady = card.getAttribute("data-module-ready") === "1";
        const shouldShow = mode === "all" || (mode === "ready" && isReady);

        card.classList.toggle("hidden", !shouldShow);
      });
    });
  });
}
