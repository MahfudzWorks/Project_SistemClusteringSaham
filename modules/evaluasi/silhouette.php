<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/Silhouette.php';

requireLogin();

$pageTitle = 'Silhouette Coefficient';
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
    'id_saham'        => $data['id_saham'],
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
| Proses Silhouette Coefficient
|--------------------------------------------------------------------------
*/
$hasilSilhouetteData = calculateSilhouette($clusters);

$hasilSilhouette = $hasilSilhouetteData['hasilSilhouette'];
$nilaiSilhouette = $hasilSilhouetteData['nilaiSilhouette'];
$interpretasi    = $hasilSilhouetteData['interpretasi'];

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
              Step 06 · Evaluasi Silhouette
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Silhouette Coefficient
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Evaluasi kualitas pemisahan tiap emiten terhadap cluster sendiri dibandingkan cluster terdekat lainnya.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="dbi.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Evaluasi DBI
            </a>
            <?php if ($nilaiSilhouette !== null): ?>
              <a
                href="../hasil/index.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
                Lihat Hasil Clustering →
              </a>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <?php if ($nilaiSilhouette === null): ?>

        <!-- Data Belum Tersedia -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
            ∅
          </div>
          <h2 class="text-lg font-bold text-slate-900">
            Data clustering belum tersedia
          </h2>
          <p class="text-sm text-slate-500 mt-1.5">
            Jalankan proses K-Means terlebih dahulu untuk menghitung nilai Silhouette Coefficient.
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

        <!-- Skor Utama Silhouette -->
        <section class="sc-card relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white p-8 shadow-xs border border-slate-800 text-center">
          <div class="sc-hero-glow" aria-hidden="true"></div>
          <div class="relative max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-indigo-200 ring-1 ring-inset ring-white/15">
              Skor Evaluasi Pemisahan Cluster
            </span>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-300 mt-4">
              Nilai Silhouette Coefficient
            </p>
            <p class="text-4xl sm:text-5xl font-bold tracking-tight text-white mt-2 tabular-nums">
              <?= e(formatNumber($nilaiSilhouette, 6)); ?>
            </p>
            <p class="text-sm text-indigo-200 font-medium mt-3">
              <?= e($interpretasi); ?>
            </p>
          </div>
        </section>

        <!-- Interpretasi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
          <h2 class="text-lg font-bold text-slate-900">
            Interpretasi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
            Silhouette Coefficient membandingkan rata-rata jarak data ke anggota cluster sendiri (<span class="font-medium text-slate-700">a(i)</span>) dengan jarak rata-rata ke cluster terdekat lainnya (<span class="font-medium text-slate-700">b(i)</span>).
          </p>

          <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
              <div class="flex items-center gap-2 mb-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                <p class="text-sm font-semibold text-slate-900">
                  Mendekati +1
                </p>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed">
                Data berada pada cluster yang sesuai dan terpisah jelas dari cluster lain.
              </p>
            </div>

            <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
              <div class="flex items-center gap-2 mb-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                <p class="text-sm font-semibold text-slate-900">
                  Mendekati 0
                </p>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed">
                Data berada di batas atau di antara dua cluster yang berdekatan.
              </p>
            </div>

            <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
              <div class="flex items-center gap-2 mb-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                <p class="text-sm font-semibold text-slate-900">
                  Nilai Negatif
                </p>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed">
                Data kemungkinan lebih dekat ke cluster tetangga dibanding cluster saat ini.
              </p>
            </div>
          </div>
        </section>

        <!-- Detail Perhitungan per Saham -->
        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Detail Silhouette
              </h2>
              <p class="text-sm text-slate-500 mt-0.5">
                Nilai <span class="font-medium text-slate-700">a(i)</span>, <span class="font-medium text-slate-700">b(i)</span>, dan koefisien Silhouette untuk setiap saham.
              </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
              <?= e((string) count($hasilSilhouette)); ?> Data Saham
            </span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Kode</th>
                  <th class="px-6 py-3.5 font-semibold">Nama Perusahaan</th>
                  <th class="px-6 py-3.5 font-semibold text-center">Cluster</th>
                  <th class="px-6 py-3.5 font-semibold text-right">a(i)</th>
                  <th class="px-6 py-3.5 font-semibold text-right">b(i)</th>
                  <th class="px-6 py-3.5 font-semibold text-right">Silhouette</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($hasilSilhouette as $index => $hasil): ?>
                  <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-6 py-4 text-slate-500 tabular-nums">
                      <?= e((string) ($index + 1)); ?>
                    </td>

                    <td class="px-6 py-4">
                      <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-900 tracking-wide">
                        <?= e($hasil['kode_saham']); ?>
                      </span>
                    </td>

                    <td class="px-6 py-4 font-medium text-slate-700">
                      <?= e($hasil['nama_perusahaan']); ?>
                    </td>

                    <td class="px-6 py-4 text-center">
                      <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 tabular-nums">
                        Cluster <?= e((string) $hasil['cluster']); ?>
                      </span>
                    </td>

                    <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                      <?= e(formatNumber($hasil['a'], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-slate-700 tabular-nums">
                      <?= e(formatNumber($hasil['b'], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($hasil['silhouette'], 6)); ?>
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
            href="dbi.php"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
            <span>←</span>
            <span>Kembali ke Evaluasi DBI</span>
          </a>

          <a
            href="../hasil/index.php"
            class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-3 shadow-xs transition">
            Lihat Hasil Clustering →
          </a>
        </div>

      <?php endif; ?>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>