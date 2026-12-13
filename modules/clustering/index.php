<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'K-Means Clustering';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Ambil data normalisasi
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT
        n.id_saham,
        s.kode_saham,
        s.nama_perusahaan,
        n.per_normalisasi,
        n.pbv_normalisasi
    FROM normalisasi n
    INNER JOIN saham s
        ON n.id_saham = s.id_saham
    ORDER BY s.kode_saham ASC
");

$dataNormalisasi = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Ambil cluster yang sudah tersedia
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT
        id_cluster,
        nama_cluster,
        keterangan
    FROM cluster
    ORDER BY id_cluster ASC
");

$dataCluster = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Jumlah data & validasi nilai K
|--------------------------------------------------------------------------
*/
$totalData = count($dataNormalisasi);
$defaultK  = 3;

$selectedK = isset($_GET['k']) ? (int) $_GET['k'] : $defaultK;

if ($selectedK < 2) {
  $selectedK = 2;
}

if ($selectedK > 10) {
  $selectedK = 10;
}

if ($totalData >= 2 && $selectedK > $totalData) {
  $selectedK = min(10, $totalData);
}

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
              Step 05 · K-Means Clustering
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              K-Means Clustering
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Kelompokkan emiten berdasarkan nilai <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> yang telah dinormalisasi.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../elbow/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Metode Elbow
            </a>
            <a
              href="../hasil/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              Lihat Hasil
            </a>
          </div>
        </div>
      </section>

      <!-- Informasi Proses K-Means -->
      <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Proses K-Means
            </h2>
            <p class="text-sm text-slate-500 mt-1 leading-relaxed">
              Proses clustering menggunakan fitur PER Normalisasi dan PBV Normalisasi. Nilai K menentukan jumlah kelompok (centroid) yang akan dibentuk dari data emiten.
            </p>
          </div>

          <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
            Cluster Tersimpan: <?= e((string) count($dataCluster)); ?>
          </span>
        </div>
      </section>

      <?php if ($totalData < 2): ?>

        <!-- Data Belum Mencukupi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
            ∅
          </div>
          <h2 class="text-lg font-bold text-slate-900">
            Data belum mencukupi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5">
            Minimal diperlukan 2 data saham yang telah dinormalisasi untuk menjalankan K-Means Clustering.
          </p>
          <div class="mt-5">
            <a
              href="../normalisasi/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
              Kembali ke Normalisasi
            </a>
          </div>
        </section>

      <?php else: ?>

        <!-- Form Penentuan Nilai K -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
          <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Pengaturan Jumlah Cluster (K)
              </h2>
              <p class="text-sm text-slate-500 mt-1">
                Pilih jumlah cluster berdasarkan pertimbangan grafik Elbow atau kebutuhan analisis.
              </p>
            </div>

            <form
              action="proses.php"
              method="POST"
              class="flex flex-col sm:flex-row sm:items-end gap-3">
              <div>
                <label
                  for="k"
                  class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                  Nilai K
                </label>
                <select
                  name="k"
                  id="k"
                  class="w-full sm:w-40 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-800 focus:bg-white focus:border-indigo-500 focus:outline-none transition"
                  required>
                  <?php for ($k = 2; $k <= min(10, $totalData); $k++): ?>
                    <option
                      value="<?= e((string) $k); ?>"
                      <?= (int) $selectedK === $k ? 'selected' : ''; ?>>
                      K = <?= e((string) $k); ?>
                    </option>
                  <?php endfor; ?>
                </select>
              </div>

              <button
                type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition cursor-pointer">
                Jalankan K-Means
              </button>
            </form>
          </div>
        </section>

        <!-- Tabel Data Normalisasi -->
        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Data yang Digunakan
              </h2>
              <p class="text-sm text-slate-500 mt-0.5">
                Total: <span class="font-semibold text-slate-700 tabular-nums"><?= e((string) $totalData); ?></span> data saham ternormalisasi
              </p>
            </div>

            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 self-start sm:self-auto tabular-nums">
              K Terpilih: <?= e((string) $selectedK); ?>
            </span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Kode</th>
                  <th class="px-6 py-3.5 font-semibold">Nama Perusahaan</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER Normalisasi</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PBV Normalisasi</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($dataNormalisasi as $index => $data): ?>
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

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($data['per_normalisasi'], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($data['pbv_normalisasi'], 6)); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

      <?php endif; ?>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>