<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/Normalization.php';

requireLogin();

$pageTitle = 'Normalisasi';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Ambil data saham
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT
        id_saham,
        kode_saham,
        nama_perusahaan,
        per,
        pbv
    FROM saham
    WHERE per IS NOT NULL
      AND pbv IS NOT NULL
    ORDER BY kode_saham ASC
");

$dataSaham = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Proses normalisasi
|--------------------------------------------------------------------------
*/
$hasilNormalisasi = normalizeMinMax($dataSaham);

$dataNormalisasi = $hasilNormalisasi['data'];

$minPER = $hasilNormalisasi['minPER'];
$maxPER = $hasilNormalisasi['maxPER'];

$minPBV = $hasilNormalisasi['minPBV'];
$maxPBV = $hasilNormalisasi['maxPBV'];

/*
|--------------------------------------------------------------------------
| Simpan hasil normalisasi
|--------------------------------------------------------------------------
*/
$pesan     = '';
$statusPesan = 'info'; // info | success | error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (count($dataNormalisasi) === 0) {
    $pesan       = 'Tidak ada data yang dapat dinormalisasi.';
    $statusPesan = 'error';
  } else {
    try {
      $conn->beginTransaction();

      /*
       * Hapus hasil normalisasi sebelumnya agar data tetap sinkron
       * apabila proses normalisasi dijalankan ulang.
       */
      $conn->exec("DELETE FROM normalisasi");

      $stmtInsert = $conn->prepare("
          INSERT INTO normalisasi
          (
              id_saham,
              per_normalisasi,
              pbv_normalisasi
          )
          VALUES (?, ?, ?)
      ");

      foreach ($dataNormalisasi as $data) {
        $stmtInsert->execute([
          $data['id_saham'],
          $data['per_normalisasi'],
          $data['pbv_normalisasi']
        ]);
      }

      $conn->commit();

      $pesan       = 'Normalisasi berhasil disimpan ke database.';
      $statusPesan = 'success';
    } catch (PDOException $e) {
      $conn->rollBack();

      $pesan       = 'Normalisasi gagal: ' . $e->getMessage();
      $statusPesan = 'error';
    }
  }
}

/*
|--------------------------------------------------------------------------
| Cek jumlah data yang sudah tersimpan
|--------------------------------------------------------------------------
*/
$stmt = $conn->query("
    SELECT COUNT(*) AS total
    FROM normalisasi
");

$totalNormalisasi = (int) ($stmt->fetch()['total'] ?? 0);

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
              Step 03 · Min-Max Scaling
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Normalisasi
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Skala ulang nilai fitur <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> ke rentang <span class="font-medium text-slate-700">0–1</span> menggunakan metode Min-Max Normalization.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../preprocessing/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Preprocessing
            </a>
            <?php if (count($dataNormalisasi) > 0): ?>
              <form method="POST">
                <button
                  type="submit"
                  class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition cursor-pointer">
                  Proses Normalisasi
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- Pesan Status -->
      <?php if ($pesan !== ''): ?>
        <?php
        $alertClasses = match ($statusPesan) {
          'success' => 'bg-emerald-50/90 border-emerald-200 text-emerald-800',
          'error'   => 'bg-rose-50/90 border-rose-200 text-rose-800',
          default   => 'bg-white border-slate-200 text-slate-700',
        };
        ?>
        <div class="rounded-2xl border px-5 py-4 shadow-xs <?= e($alertClasses); ?>">
          <p class="text-sm font-medium">
            <?= e($pesan); ?>
          </p>
        </div>
      <?php endif; ?>

      <!-- Rumus Min-Max Normalization -->
      <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">
          Rumus Min-Max Normalization
        </h2>
        <p class="text-sm text-slate-500 mt-1">
          Normalisasi dilakukan agar nilai PER dan PBV berada pada rentang 0 sampai 1 sehingga setara saat dihitung jarak Euclidean pada K-Means Clustering.
        </p>

        <div class="mt-4 rounded-xl border border-slate-200/90 bg-slate-50/80 p-5 text-center">
          <p class="text-base sm:text-lg font-semibold text-slate-900">
            X' = (X - X<sub>min</sub>) / (X<sub>max</sub> - X<sub>min</sub>)
          </p>
        </div>
      </section>

      <!-- Nilai Min & Max -->
      <section aria-label="Nilai Minimum dan Maksimum" class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">
              Nilai PER
            </h3>
            <span class="inline-flex items-center rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200/70">
              PER
            </span>
          </div>

          <div class="grid grid-cols-2 gap-4 mt-4">
            <div class="rounded-xl border border-slate-200/70 bg-slate-50/80 p-4">
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Minimum
              </p>
              <p class="text-xl font-bold text-slate-900 mt-1.5 tabular-nums">
                <?= $minPER !== null ? e(formatNumber($minPER, 4)) : '-'; ?>
              </p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-slate-50/80 p-4">
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Maximum
              </p>
              <p class="text-xl font-bold text-slate-900 mt-1.5 tabular-nums">
                <?= $maxPER !== null ? e(formatNumber($maxPER, 4)) : '-'; ?>
              </p>
            </div>
          </div>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">
              Nilai PBV
            </h3>
            <span class="inline-flex items-center rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700 ring-1 ring-amber-200/70">
              PBV
            </span>
          </div>

          <div class="grid grid-cols-2 gap-4 mt-4">
            <div class="rounded-xl border border-slate-200/70 bg-slate-50/80 p-4">
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Minimum
              </p>
              <p class="text-xl font-bold text-slate-900 mt-1.5 tabular-nums">
                <?= $minPBV !== null ? e(formatNumber($minPBV, 4)) : '-'; ?>
              </p>
            </div>

            <div class="rounded-xl border border-slate-200/70 bg-slate-50/80 p-4">
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Maximum
              </p>
              <p class="text-xl font-bold text-slate-900 mt-1.5 tabular-nums">
                <?= $maxPBV !== null ? e(formatNumber($maxPBV, 4)) : '-'; ?>
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Tabel Hasil Normalisasi -->
      <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Hasil Normalisasi
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Total data: <span class="font-semibold text-slate-700 tabular-nums"><?= e((string) count($dataNormalisasi)); ?></span> saham
            </p>
          </div>

          <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
            Tersimpan di DB: <?= e((string) $totalNormalisasi); ?>
          </span>
        </div>

        <?php if (count($dataNormalisasi) > 0): ?>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Kode</th>
                  <th class="px-6 py-3.5 font-semibold">Nama Perusahaan</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER Normalisasi</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PBV</th>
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

                    <td class="px-6 py-4 text-slate-700 text-right tabular-nums">
                      <?= e(formatNumber($data['per'], 2)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($data['per_normalisasi'], 6)); ?>
                    </td>

                    <td class="px-6 py-4 text-slate-700 text-right tabular-nums">
                      <?= e(formatNumber($data['pbv'], 2)); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($data['pbv_normalisasi'], 6)); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
              ∅
            </div>
            <p class="text-base font-semibold text-slate-800">
              Belum ada data untuk dinormalisasi
            </p>
            <p class="text-sm text-slate-500 mt-1">
              Pastikan data saham memiliki nilai PER dan PBV yang valid.
            </p>
          </div>
        <?php endif; ?>
      </section>

      <!-- Footer Navigasi & Status Database -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
        <p class="text-sm text-slate-500">
          Data tersimpan di database:
          <span class="font-semibold text-slate-900 tabular-nums"><?= e((string) $totalNormalisasi); ?></span>
        </p>

        <?php if ($totalNormalisasi > 0): ?>
          <a
            href="../elbow/index.php"
            class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-3 shadow-xs transition">
            Lanjut ke Metode Elbow →
          </a>
        <?php endif; ?>
      </div>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>