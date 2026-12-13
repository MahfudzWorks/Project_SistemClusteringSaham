<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Detail K-Means Clustering';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Pastikan hasil K-Means tersedia
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['kmeans'])) {
  redirect('index.php');
}

$kmeans    = $_SESSION['kmeans'];
$k         = $kmeans['k'];
$iteration = $kmeans['iteration'];
$centroids = $kmeans['centroids'];

/*
|--------------------------------------------------------------------------
| Ambil hasil clustering dari database
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT
        hc.id_hasil,
        hc.id_saham,
        hc.id_cluster,

        s.kode_saham,
        s.nama_perusahaan,
        s.per,
        s.pbv,

        n.per_normalisasi,
        n.pbv_normalisasi,

        c.nama_cluster,
        c.keterangan

    FROM hasil_cluster hc

    INNER JOIN saham s
        ON hc.id_saham = s.id_saham

    INNER JOIN normalisasi n
        ON hc.id_saham = n.id_saham

    INNER JOIN cluster c
        ON hc.id_cluster = c.id_cluster

    ORDER BY
        hc.id_cluster ASC,
        s.kode_saham ASC
");

$dataHasil = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Kelompokkan data berdasarkan ID cluster sebenarnya
|--------------------------------------------------------------------------
*/
$dataCluster = [];

foreach ($dataHasil as $data) {
  $idCluster = $data['id_cluster'];

  if (!isset($dataCluster[$idCluster])) {
    $dataCluster[$idCluster] = [
      'nama_cluster' => $data['nama_cluster'],
      'keterangan'   => $data['keterangan'],
      'data'         => []
    ];
  }

  $dataCluster[$idCluster]['data'][] = $data;
}

/*
|--------------------------------------------------------------------------
| Ambil daftar cluster dari database
|--------------------------------------------------------------------------
*/
$stmtCluster = $conn->query("
    SELECT
        id_cluster,
        nama_cluster,
        keterangan
    FROM cluster
    ORDER BY id_cluster ASC
");

$dataClusterDB = $stmtCluster->fetchAll();

/*
|--------------------------------------------------------------------------
| Buat mapping centroid berdasarkan urutan cluster database
|--------------------------------------------------------------------------
*/
$clusterDenganCentroid = [];

foreach ($dataClusterDB as $index => $cluster) {
  $clusterDenganCentroid[] = [
    'id_cluster'   => $cluster['id_cluster'],
    'nama_cluster' => $cluster['nama_cluster'],
    'keterangan'   => $cluster['keterangan'],
    'centroid'     => $centroids[$index] ?? [0, 0]
  ];
}

$totalSaham = count($dataHasil);

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">
    <?php
    if (file_exists('../../includes/navbar.php')) {
      require_once '../../includes/navbar.php';
    }
    ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Header -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 mb-3">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
              Step 05 · Detail K-Means
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Detail K-Means Clustering
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Hasil pengelompokan emiten, titik centroid akhir, serta anggota tiap cluster berdasarkan fitur <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span>.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Kembali
            </a>
            <a
              href="../hasil/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
              Hasil Clustering →
            </a>
          </div>
        </div>
      </section>

      <!-- Statistik -->
      <section aria-label="Statistik K-Means" class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Jumlah Cluster
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                K = <?= e((string) $k); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 text-sm font-bold">
              K
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Jumlah kelompok cluster aktif
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Iterasi
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $iteration); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 text-sm font-bold">
              ↻
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Siklus pembaruan centroid hingga konvergen
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Total Saham
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalSaham); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 text-sm font-bold">
              ∑
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Emiten terpetakan ke dalam cluster
          </p>
        </div>
      </section>

      <!-- Centroid Akhir -->
      <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200/80">
          <h2 class="text-lg font-bold text-slate-900">
            Centroid Akhir
          </h2>
          <p class="text-sm text-slate-500 mt-0.5">
            Nilai titik pusat masing-masing cluster pada ruang fitur ternormalisasi.
          </p>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th class="px-6 py-3.5 font-semibold">Cluster</th>
                <th class="px-6 py-3.5 font-semibold text-right">Centroid PER</th>
                <th class="px-6 py-3.5 font-semibold text-right">Centroid PBV</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-slate-200/70">
              <?php foreach ($clusterDenganCentroid as $cluster): ?>
                <tr class="hover:bg-slate-50/90 transition-colors">
                  <td class="px-6 py-4 font-semibold text-slate-900">
                    <?= e($cluster['nama_cluster']); ?>
                  </td>

                  <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                    <?= e(formatNumber($cluster['centroid'][0], 6)); ?>
                  </td>

                  <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                    <?= e(formatNumber($cluster['centroid'][1], 6)); ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Detail Setiap Cluster -->
      <?php foreach ($clusterDenganCentroid as $cluster): ?>
        <?php
        $idCluster = $cluster['id_cluster'];
        $anggota   = $dataCluster[$idCluster]['data'] ?? [];
        ?>

        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                <?= e($cluster['nama_cluster']); ?>
              </h2>
              <p class="text-sm text-slate-500 mt-0.5 tabular-nums">
                <span class="font-semibold text-slate-700"><?= e((string) count($anggota)); ?></span> saham berada pada cluster ini.
              </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 self-start sm:self-auto tabular-nums">
              Centroid: <?= e(formatNumber($cluster['centroid'][0], 4)); ?>, <?= e(formatNumber($cluster['centroid'][1], 4)); ?>
            </span>
          </div>

          <?php if (empty($anggota)): ?>
            <div class="px-6 py-12 text-center">
              <p class="text-sm font-medium text-slate-500">
                Tidak ada saham pada cluster ini.
              </p>
            </div>
          <?php else: ?>
            <div class="overflow-x-auto">
              <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                  <tr>
                    <th class="px-6 py-3.5 font-semibold w-16">No</th>
                    <th class="px-6 py-3.5 font-semibold">Kode Saham</th>
                    <th class="px-6 py-3.5 font-semibold">Nama Perusahaan</th>
                    <th class="px-6 py-3.5 font-semibold text-right">PER</th>
                    <th class="px-6 py-3.5 font-semibold text-right">PBV</th>
                    <th class="px-6 py-3.5 font-semibold text-right">PER Normalisasi</th>
                    <th class="px-6 py-3.5 font-semibold text-right">PBV Normalisasi</th>
                  </tr>
                </thead>

                <tbody class="divide-y divide-slate-200/70">
                  <?php foreach ($anggota as $index => $data): ?>
                    <tr class="hover:bg-slate-50/90 transition-colors">
                      <td class="px-6 py-4 text-slate-500 tabular-nums">
                        <?= e((string) ($index + 1)); ?>
                      </td>

                      <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-900 tracking-wide">
                          <?= e($data['kode_saham']); ?>
                        </span>
                      </td>

                      <td class="px-6 py-4 font-medium text-slate-700">
                        <?= e($data['nama_perusahaan']); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                        <?= e(formatNumber($data['per'], 2)); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                        <?= e(formatNumber($data['pbv'], 2)); ?>
                      </td>

                      <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                        <?= e(formatNumber($data['per_normalisasi'], 4)); ?>
                      </td>

                      <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                        <?= e(formatNumber($data['pbv_normalisasi'], 4)); ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <!-- Navigasi Evaluasi & Hasil -->
      <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
        <a
          href="index.php"
          class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
          <span>←</span>
          <span>Kembali ke K-Means</span>
        </a>

        <div class="flex flex-wrap items-center gap-3">
          <a
            href="../evaluasi/dbi.php"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
            Davies-Bouldin Index
          </a>

          <a
            href="../evaluasi/silhouette.php"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
            Silhouette Coefficient
          </a>

          <a
            href="../hasil/index.php"
            class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
            Hasil Clustering →
          </a>
        </div>
      </div>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>