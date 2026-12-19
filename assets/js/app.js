// Inisialisasi interaksi UI tabel dan filter modul
document.addEventListener("DOMContentLoaded", () => {
  initModuleFilter();
  initStockTableSearch();
  initStockTableSort();
});

// Filter kartu modul berdasarkan status siap pakai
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

// Susun ulang nomor urut baris yang sedang terlihat
function refreshVisibleRowNumbers(tableBody) {
  const visibleRows = Array.from(
    tableBody.querySelectorAll("tr[data-stock-row]:not(.hidden)")
  );

  visibleRows.forEach((row, idx) => {
    const noCell = row.querySelector("[data-row-number]");
    if (noCell) {
      noCell.textContent = String(idx + 1);
    }
  });
}

// Pencarian real-time pada tabel saham
function initStockTableSearch() {
  const searchInput =
    document.querySelector("[data-stock-search]") ||
    document.getElementById("stockSearch");
  const tableBody =
    document.querySelector("[data-stock-tbody]") ||
    document.querySelector("table tbody");
  const emptyFilterRow = document.querySelector("[data-stock-empty-filter]");
  const countLabel = document.querySelector("[data-stock-visible-count]");

  if (!searchInput || !tableBody) return;

  const rows = Array.from(tableBody.querySelectorAll("tr[data-stock-row]"));
  if (!rows.length) return;

  const applyFilter = () => {
    const query = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    rows.forEach((row) => {
      const attrText = row.getAttribute("data-search-text");
      const haystack = (attrText || row.textContent || "").toLowerCase();
      const matches = !query || haystack.includes(query);

      row.classList.toggle("hidden", !matches);
      if (matches) {
        visibleCount += 1;
      }
    });

    refreshVisibleRowNumbers(tableBody);

    if (countLabel) {
      countLabel.textContent = String(visibleCount);
    }

    if (emptyFilterRow) {
      emptyFilterRow.classList.toggle("hidden", visibleCount > 0);
    }
  };

  searchInput.addEventListener("input", applyFilter);
  searchInput.addEventListener("search", applyFilter);
}

// Sorting kolom tabel saham (numerik maupun teks)
function initStockTableSort() {
  const sortButtons = document.querySelectorAll("[data-sort-key]");
  const tableBody =
    document.querySelector("[data-stock-tbody]") ||
    document.querySelector("table tbody");

  if (!sortButtons.length || !tableBody) return;

  sortButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const key = btn.getAttribute("data-sort-key");
      const type = btn.getAttribute("data-sort-type") || "string";
      const currentDir = btn.getAttribute("data-sort-dir") || "none";
      const nextDir = currentDir === "asc" ? "desc" : "asc";

      // Reset indikator sorting pada tombol lain
      sortButtons.forEach((otherBtn) => {
        otherBtn.setAttribute("data-sort-dir", "none");
        otherBtn.classList.remove("text-indigo-600");
        const indicator = otherBtn.querySelector("[data-sort-indicator]");
        if (indicator) indicator.textContent = "↕";
      });

      btn.setAttribute("data-sort-dir", nextDir);
      btn.classList.add("text-indigo-600");
      const activeIndicator = btn.querySelector("[data-sort-indicator]");
      if (activeIndicator) {
        activeIndicator.textContent = nextDir === "asc" ? "↑" : "↓";
      }

      const rows = Array.from(tableBody.querySelectorAll("tr[data-stock-row]"));
      rows.sort((a, b) => {
        const valA = a.getAttribute(`data-${key}`) ?? "";
        const valB = b.getAttribute(`data-${key}`) ?? "";

        let cmp = 0;
        if (type === "number") {
          cmp = parseFloat(valA || "0") - parseFloat(valB || "0");
        } else {
          cmp = valA.localeCompare(valB, "id", { sensitivity: "base" });
        }

        return nextDir === "asc" ? cmp : -cmp;
      });

      rows.forEach((row) => {
        tableBody.appendChild(row);
      });

      // Pertahankan baris kosong di posisi paling bawah
      const emptyRow = tableBody.querySelector("[data-stock-empty-filter]");
      if (emptyRow) {
        tableBody.appendChild(emptyRow);
      }

      refreshVisibleRowNumbers(tableBody);
    });
  });
}