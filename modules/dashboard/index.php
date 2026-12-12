<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Dashboard';
$basePath  = '../../';

// ==========================================
// Statistik Data
// ==========================================
$totalSaham    = (int) ($conn->query("SELECT COUNT(*) AS total FROM saham")->fetch()['total'] ?? 0);
$totalCluster  = (int) ($conn->query("SELECT COUNT(*) AS total FROM cluster")->fetch()['total'] ?? 0);
$totalHasil    = (int) ($conn->query("SELECT COUNT(*) AS total FROM hasil_cluster")->fetch()['total'] ?? 0);

// Status kelengkapan pipeline (opsional, aman walau tabel kosong)
$pipelineSteps = [
  [
    'step'  => '01',
    'title' => 'Data Saham',
    'desc'  => 'Kode, nama emiten, PER, PBV, dan sektor.',
    'url'   => '../saham/index.php',
    'badge' => $totalSaham . ' data',
    'ready' => $totalSaham > 0,
  ],
  [
    'step'  => '02',
    'title' => 'Preprocessing',
    'desc'  => 'Cek data kosong, nilai negatif, dan tidak valid.',
    'url'   => '../preprocessing/index.php',
    'badge' => 'Validasi',
    'ready' => $totalSaham > 0,
  ],
  [
    'step'  => '03',
    'title' => 'Normalisasi',
    'desc'  => 'Skala ulang PER dan PBV dengan metode Min-Max.',
    'url'   => '../normalisasi/index.php',
    'badge' => 'Min-Max',
    'ready' => $totalSaham > 0,
  ],
  [
    'step'  => '04',
    'title' => 'Metode Elbow',
    'desc'  => 'Evaluasi WCSS/SSE untuk menentukan nilai K optimal.',
    'url'   => '../elbow/index.php',
    'badge' => 'Cari K',
    'ready' => $totalSaham > 0,
  ],
  [
    'step'  => '05',
    'title' => 'K-Means Clustering',
    'desc'  => 'Hitung centroid, jarak Euclidean, dan iterasi cluster.',
    'url'   => '../clustering/index.php',
    'badge' => $totalCluster . ' cluster',
    'ready' => $totalCluster > 0,
  ],
  [
    'step'  => '06',
    'title' => 'Evaluasi DBI & Silhouette',
    'desc'  => 'Ukur kualitas cluster dengan DBI dan Silhouette.',
    'url'   => '../evaluasi/dbi.php',
    'badge' => 'DBI / Sil',
    'ready' => $totalHasil > 0,
  ],
  [
    'step'  => '07',
    'title' => 'Hasil Clustering',
    'desc'  => 'Lihat rekap anggota saham per cluster.',
    'url'   => '../hasil/index.php',
    'badge' => $totalHasil . ' hasil',
    'ready' => $totalHasil > 0,
  ],
];

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="flex-1 min-w-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Hero Header -->
      <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800">
        <div class="sc-hero-glow" aria-hidden="true"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-indigo-200 ring-1 ring-inset ring-white/15 mb-3">
              <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
              K-Means Stock Analytics
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
              Dashboard Clustering Saham
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mt-2 leading-relaxed">
              Kelola data emiten, bersihkan anomali, normalisasi fitur PER &amp; PBV, tentukan jumlah cluster optimal, dan evaluasi hasil pengelompokan.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../saham/tambah.php"
              class="inline-flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/15 text-white text-sm font-medium px-4 py-2.5 ring-1 ring-inset ring-white/20 transition">
              + Tambah Saham
            </a>
            <a
              href="../clustering/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold px-5 py-2.5 shadow-sm transition">
              Jalankan K-Means →
            </a>
          </div>
        </div>
      </section>

      <!-- KPI Statistics -->
      <section aria-label="Statistik Utama" class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Data Saham -->
        <a
          href="../saham/index.php"
          class="sc-card group bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:border-indigo-300 hover:shadow-md transition-all">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Total Data Saham
              </p>
              <p class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalSaham); ?>
              </p>
            </div>
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors text-lg font-bold">
              ∑
            </span>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Emiten siap diproses</span>
            <span class="font-medium text-indigo-600 group-hover:translate-x-0.5 transition-transform">Kelola data →</span>
          </div>
        </a>

        <!-- Cluster -->
        <a
          href="../clustering/index.php"
          class="sc-card group bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:border-emerald-300 hover:shadow-md transition-all">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Jumlah Cluster (K)
              </p>
              <p class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalCluster); ?>
              </p>
            </div>
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-colors text-lg font-bold">
              K
            </span>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Centroid &amp; model aktif</span>
            <span class="font-medium text-emerald-600 group-hover:translate-x-0.5 transition-transform">Lihat proses →</span>
          </div>
        </a>

        <!-- Hasil Clustering -->
        <a
          href="../hasil/index.php"
          class="sc-card group bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:border-amber-300 hover:shadow-md transition-all">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Hasil Clustering
              </p>
              <p class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalHasil); ?>
              </p>
            </div>
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 group-hover:bg-amber-600 group-hover:text-white transition-colors text-lg font-bold">
              #
            </span>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Saham terpetakan ke cluster</span>
            <span class="font-medium text-amber-600 group-hover:translate-x-0.5 transition-transform">Buka hasil →</span>
          </div>
        </a>
      </section>

      <!-- Alur Proses & Menu Sistem -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Alur Proses &amp; Modul Sistem
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Ikuti tahapan dari persiapan data hingga evaluasi dan hasil akhir cluster.
            </p>
          </div>

          <!-- Filter cepat di sisi klien (diatur via assets/js/app.js) -->
          <div class="inline-flex rounded-xl bg-slate-100 p-1 self-start" role="group" aria-label="Filter Modul">
            <button
              type="button"
              data-filter-module="all"
              class="sc-filter-btn is-active px-3 py-1.5 text-xs font-semibold rounded-lg transition">
              Semua (7)
            </button>
            <button
              type="button"
              data-filter-module="ready"
              class="sc-filter-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition">
              Siap / Aktif
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
          <?php foreach ($pipelineSteps as $item): ?>
            <a
              href="<?= e($item['url']); ?>"
              data-module-ready="<?= $item['ready'] ? '1' : '0'; ?>"
              class="sc-module-card group relative flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition-all">
              <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                  <span class="inline-flex items-center justify-center rounded-lg bg-slate-900 text-white text-xs font-bold px-2.5 py-1 tabular-nums group-hover:bg-indigo-600 transition-colors">
                    STEP <?= e($item['step']); ?>
                  </span>
                  <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium <?= $item['ready'] ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200'; ?>">
                    <span class="h-1.5 w-1.5 rounded-full <?= $item['ready'] ? 'bg-emerald-500' : 'bg-slate-400'; ?>"></span>
                    <?= e($item['badge']); ?>
                  </span>
                </div>

                <h3 class="text-base font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors">
                  <?= e($item['title']); ?>
                </h3>

                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                  <?= e($item['desc']); ?>
                </p>
              </div>

              <div class="mt-4 pt-3 border-t border-slate-200/70 flex items-center justify-between text-xs font-medium text-slate-600 group-hover:text-indigo-600">
                <span>Masuk modul</span>
                <span class="group-hover:translate-x-1 transition-transform">→</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

    </div>
  </main>
</div>

<?php
require_once '../../includes/footer.php';
?>