<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Hasil Clustering';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Ambil hasil clustering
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
        c.id_cluster ASC,
        s.kode_saham ASC
");

$dataHasil = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Kelompokkan berdasarkan cluster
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
| Statistik
|--------------------------------------------------------------------------
*/
$totalSaham   = count($dataHasil);
$totalCluster = count($dataCluster);

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Header -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 mb-3">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
              Step 07 · Hasil Clustering
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Hasil Clustering
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Rekap anggota saham per cluster beserta nilai <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> hasil proses K-Means.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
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
              href="../clustering/detail.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
              Detail Clustering
            </a>
          </div>
        </div>
      </section>

      <!-- Statistik -->
      <section aria-label="Statistik Hasil Clustering" class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 text-base font-bold">
              ∑
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Saham terpetakan ke hasil clustering
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Cluster Aktif
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalCluster); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 text-sm font-bold">
              K
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Jumlah kelompok cluster terbentuk
          </p>
        </div>
      </section>

      <?php if (empty($dataHasil)): ?>

        <!-- Belum Ada Hasil -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
            ∅
          </div>
          <p class="text-base font-semibold text-slate-800">
            Belum ada hasil clustering
          </p>
          <p class="text-sm text-slate-500 mt-1">
            Jalankan proses K-Means terlebih dahulu untuk melihat pengelompokan saham.
          </p>
          <div class="mt-5">
            <a
              href="../clustering/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
              Proses Clustering
            </a>
          </div>
        </section>

      <?php else: ?>

        <!-- Ringkasan Setiap Cluster -->
        <section class="space-y-4">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Ringkasan Cluster
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Jumlah anggota emiten di masing-masing cluster.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <?php foreach ($dataCluster as $cluster): ?>
              <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
                <div class="flex items-center justify-between gap-2 mb-3">
                  <h3 class="text-base font-bold text-slate-900">
                    <?= e($cluster['nama_cluster']); ?>
                  </h3>
                  <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 tabular-nums">
                    <?= e((string) count($cluster['data'])); ?> saham
                  </span>
                </div>

                <p class="text-sm text-slate-500 leading-relaxed">
                  <?= e($cluster['keterangan']); ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Tabel Hasil Clustering -->
        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Data Hasil Clustering
              </h2>
              <p class="text-sm text-slate-500 mt-0.5">
                Daftar emiten beserta nilai awal dan nilai ternormalisasi di tiap cluster.
              </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
              Total: <?= e((string) $totalSaham); ?> Saham
            </span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Kode</th>
                  <th class="px-6 py-3.5 font-semibold">Perusahaan</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PBV</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER Normalisasi</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PBV Normalisasi</th>
                  <th class="px-6 py-3.5 font-semibold text-center">Cluster</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($dataHasil as $index => $data): ?>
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

                    <td class="px-6 py-4 text-center">
                      <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70">
                        <?= e($data['nama_cluster']); ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

      <?php endif; ?>

      <!-- Navigasi Bawah -->
      <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
        <a
          href="../dashboard/index.php"
          class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
          <span>←</span>
          <span>Kembali ke Dashboard</span>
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
        </div>
      </div>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>