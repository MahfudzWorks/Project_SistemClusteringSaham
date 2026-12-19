<?php

// Path dasar dan URI aktif untuk menandai menu
$basePath = $basePath ?? '../../';
$currentUri = $_SERVER['REQUEST_URI'] ?? '';

// Menu alur utama clustering
$mainMenu = [
  ['label' => 'Dashboard', 'step' => '00', 'href' => $basePath . 'modules/dashboard/index.php', 'match' => '/modules/dashboard/'],
  ['label' => 'Data Saham', 'step' => '01', 'href' => $basePath . 'modules/saham/index.php', 'match' => '/modules/saham/'],
  ['label' => 'Preprocessing', 'step' => '02', 'href' => $basePath . 'modules/preprocessing/index.php', 'match' => '/modules/preprocessing/'],
  ['label' => 'Normalisasi', 'step' => '03', 'href' => $basePath . 'modules/normalisasi/index.php', 'match' => '/modules/normalisasi/'],
  ['label' => 'Metode Elbow', 'step' => '04', 'href' => $basePath . 'modules/elbow/index.php', 'match' => '/modules/elbow/'],
  ['label' => 'K-Means Clustering', 'step' => '05', 'href' => $basePath . 'modules/clustering/index.php', 'match' => '/modules/clustering/'],
];

// Menu evaluasi metrik dan hasil akhir
$evalMenu = [
  ['label' => 'Davies-Bouldin Index', 'href' => $basePath . 'modules/evaluasi/dbi.php', 'match' => '/modules/evaluasi/dbi.php'],
  ['label' => 'Silhouette Coefficient', 'href' => $basePath . 'modules/evaluasi/silhouette.php', 'match' => '/modules/evaluasi/silhouette.php'],
  ['label' => 'Hasil Clustering', 'href' => $basePath . 'modules/hasil/index.php', 'match' => '/modules/hasil/'],
];
?>

<!-- Backdrop drawer mobile -->
<div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

<!-- Sidebar navigasi -->
<aside
  id="mainSidebar"
  class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full border-r border-slate-200 bg-white transition-transform duration-200 ease-out lg:static lg:z-auto lg:w-64 lg:translate-x-0 lg:shrink-0">

  <div class="flex h-full flex-col justify-between p-5">
    <div class="space-y-6">

      <!-- Header drawer mobile -->
      <div class="flex items-center justify-between lg:hidden border-b border-slate-100 pb-4">
        <span class="text-sm font-bold text-slate-900">Navigasi Pipeline</span>
        <button
          type="button"
          id="closeSidebarBtn"
          aria-label="Tutup menu"
          class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-800">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Navigasi pipeline -->
      <div>
        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">
          Alur Clustering
        </p>
        <nav class="space-y-1">
          <?php foreach ($mainMenu as $item):
            $isActive = strpos($currentUri, $item['match']) !== false;
          ?>
            <a
              href="<?= $item['href']; ?>"
              class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition <?= $isActive
                                                                                                                  ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/25'
                                                                                                                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'; ?>">
              <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              <span class="text-[11px] font-mono <?= $isActive ? 'text-indigo-200' : 'text-slate-400'; ?>">
                <?= $item['step']; ?>
              </span>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <div class="border-t border-slate-200/80"></div>

      <!-- Navigasi evaluasi -->
      <div>
        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">
          Evaluasi &amp; Output
        </p>
        <nav class="space-y-1">
          <?php foreach ($evalMenu as $item):
            $isActive = strpos($currentUri, $item['match']) !== false;
          ?>
            <a
              href="<?= $item['href']; ?>"
              class="flex items-center rounded-xl px-3.5 py-2.5 text-sm font-medium transition <?= $isActive
                                                                                                  ? 'bg-brand-50 text-brand-700 ring-1 ring-inset ring-brand-600/20'
                                                                                                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'; ?>">
              <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

    </div>

    <!-- Ringkasan metode -->
    <div class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50 p-3.5 text-xs text-slate-500">
      <p class="font-semibold text-slate-700">Metode Aktif</p>
      <p class="mt-1">Min-Max &bull; Elbow &bull; K-Means &bull; DBI &amp; Silhouette</p>
    </div>
  </div>

</aside>