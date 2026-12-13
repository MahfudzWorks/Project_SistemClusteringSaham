<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/DaviesBouldin.php';

requireLogin();

$pageTitle = 'Davies-Bouldin Index';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Ambil data hasil clustering
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT
        hc.id_saham,
        hc.id_cluster,
        s.kode_saham,
        s.nama_perusahaan,
        n.per_normalisasi,
        n.pbv_normalisasi
    FROM hasil_cluster hc

    INNER JOIN saham s
        ON hc.id_saham = s.id_saham

    INNER JOIN normalisasi n
        ON hc.id_saham = n.id_saham

    ORDER BY hc.id_cluster ASC
");

$dataHasil = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Kelompokkan data berdasarkan cluster
|--------------------------------------------------------------------------
*/
$clusters = [];

foreach ($dataHasil as $data) {
  $idCluster = (int) $data['id_cluster'];

  if (!isset($clusters[$idCluster])) {
    $clusters[$idCluster] = [];
  }

  $clusters[$idCluster][] = [
    'kode_saham'      => $data['kode_saham'],
    'nama_perusahaan' => $data['nama_perusahaan'],
    'point'           => [
      (float) $data['per_normalisasi'],
      (float) $data['pbv_normalisasi']
    ]
  ];
}

/*
|--------------------------------------------------------------------------
| Proses Davies-Bouldin Index
|--------------------------------------------------------------------------
*/
$hasilDBI = calculateDaviesBouldin($clusters);

$centroidsDBI  = $hasilDBI['centroids'];
$scatter       = $hasilDBI['scatter'];
$dbiPerCluster = $hasilDBI['dbiPerCluster'];
$nilaiDBI      = $hasilDBI['nilaiDBI'];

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
              Step 06 · Evaluasi DBI
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Davies-Bouldin Index
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Evaluasi kualitas hasil <span class="font-medium text-slate-700">K-Means Clustering</span> berdasarkan kekompakan cluster dan jarak antar-centroid.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../hasil/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Hasil Clustering
            </a>
            <?php if ($nilaiDBI !== null): ?>
              <a
                href="silhouette.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
                Lanjut ke Silhouette →
              </a>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <?php if ($nilaiDBI === null): ?>

        <!-- Data Belum Mencukupi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
            ∅
          </div>
          <h2 class="text-lg font-bold text-slate-900">
            Data clustering belum mencukupi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5">
            Jalankan proses K-Means terlebih dahulu dengan minimal dua cluster yang memiliki data.
          </p>
          <div class="mt-5">
            <a
              href="../clustering/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
              Kembali ke Clustering
            </a>
          </div>
        </section>

      <?php else: ?>

        <!-- Skor Utama DBI -->
        <section class="sc-card relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white p-8 shadow-xs border border-slate-800 text-center">
          <div class="sc-hero-glow" aria-hidden="true"></div>
          <div class="relative max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-indigo-200 ring-1 ring-inset ring-white/15">
              Skor Evaluasi Validitas Cluster
            </span>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-300 mt-4">
              Nilai Davies-Bouldin Index (DBI)
            </p>
            <p class="text-4xl sm:text-5xl font-bold tracking-tight text-white mt-2 tabular-nums">
              <?= e(formatNumber($nilaiDBI, 6)); ?>
            </p>
            <p class="text-sm text-slate-300 mt-3">
              Semakin kecil nilai DBI, semakin baik kualitas pemisahan dan kekompakan cluster.
            </p>
          </div>
        </section>

        <!-- Interpretasi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
          <h2 class="text-lg font-bold text-slate-900">
            Interpretasi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
            Davies-Bouldin Index mengukur rasio sebaran internal tiap cluster (<span class="font-medium text-slate-700">S(i)</span>) terhadap jarak antar-centroid cluster (<span class="font-medium text-slate-700">R(i)</span>). Nilai DBI yang lebih rendah menandakan anggota di dalam cluster saling berdekatan sementara antar-cluster terpisah dengan baik.
          </p>
        </section>

        <!-- Detail Perhitungan per Cluster -->
        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Detail Perhitungan
              </h2>
              <p class="text-sm text-slate-500 mt-0.5">
                Rincian centroid, scatter <span class="font-medium text-slate-700">S(i)</span>, dan rasio <span class="font-medium text-slate-700">R(i)</span> per cluster.
              </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
              <?= e((string) count($centroidsDBI)); ?> Cluster Dievaluasi
            </span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold">Cluster</th>
                  <th class="px-6 py-3.5 font-semibold text-center">Jumlah Data</th>
                  <th class="px-6 py-3.5 font-semibold text-right">Centroid PER</th>
                  <th class="px-6 py-3.5 font-semibold text-right">Centroid PBV</th>
                  <th class="px-6 py-3.5 font-semibold text-right">S(i)</th>
                  <th class="px-6 py-3.5 font-semibold text-right">R(i)</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($centroidsDBI as $idCluster => $centroid): ?>
                  <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-6 py-4">
                      <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-900 tabular-nums">
                        Cluster <?= e((string) $idCluster); ?>
                      </span>
                    </td>

                    <td class="px-6 py-4 text-center text-slate-700 tabular-nums">
                      <?= e((string) count($clusters[$idCluster])); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                      <?= e(formatNumber($centroid[0], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                      <?= e(formatNumber($centroid[1], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-slate-800 tabular-nums">
                      <?= e(formatNumber($scatter[$idCluster], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($dbiPerCluster[$idCluster], 6)); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Navigasi Bawah -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
          <a
            href="../hasil/index.php"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
            <span>←</span>
            <span>Kembali ke Hasil Clustering</span>
          </a>

          <a
            href="silhouette.php"
            class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-3 shadow-xs transition">
            Lanjut ke Silhouette →
          </a>
        </div>

      <?php endif; ?>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>