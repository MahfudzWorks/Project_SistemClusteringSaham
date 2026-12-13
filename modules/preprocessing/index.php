<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Preprocessing';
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
    ORDER BY kode_saham ASC
");

$dataSaham = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Statistik & validasi data
|--------------------------------------------------------------------------
*/
$totalData      = count($dataSaham);
$dataValid      = 0;
$dataTidakValid = 0;

$rowsWithStatus = [];
foreach ($dataSaham as $saham) {
  $kodeValid = !empty(trim((string) ($saham['kode_saham'] ?? '')));
  $perValid  = $saham['per'] !== null && is_numeric($saham['per']);
  $pbvValid  = $saham['pbv'] !== null && is_numeric($saham['pbv']);
  $isValid   = $kodeValid && $perValid && $pbvValid;

  if ($isValid) {
    $dataValid++;
  } else {
    $dataTidakValid++;
  }

  $saham['_is_valid'] = $isValid;
  $rowsWithStatus[]   = $saham;
}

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
              Step 02 · Data Cleaning
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Preprocessing
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Pemeriksaan kelengkapan kode emiten serta validitas numerik fitur <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> sebelum normalisasi.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../saham/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Data Saham
            </a>
            <?php if ($dataValid > 0): ?>
              <a
                href="../normalisasi/index.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
                Lanjut Normalisasi →
              </a>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- Statistik -->
      <section aria-label="Statistik Preprocessing" class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Total Data
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $totalData); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 text-base font-bold">
              ∑
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Total baris data saham diperiksa
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Data Valid
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $dataValid); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 text-sm font-bold">
              ✓
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Siap masuk tahap normalisasi Min-Max
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Data Tidak Valid
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e((string) $dataTidakValid); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 text-sm font-bold">
              !
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Perlu dicek atau diperbaiki di Data Saham
          </p>
        </div>
      </section>

      <!-- Informasi Tahap Preprocessing -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">
          Tahap Preprocessing
        </h2>
        <p class="text-sm text-slate-500 mt-1">
          Setiap baris data saham diperiksa pada tiga aspek utama sebelum digunakan pada tahap normalisasi.
        </p>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
            <div class="flex items-center gap-2 mb-1.5">
              <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-slate-900 text-white text-xs font-bold">
                1
              </span>
              <p class="text-sm font-semibold text-slate-900">
                Kode Saham
              </p>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">
              Memastikan kode emiten tersedia dan tidak kosong.
            </p>
          </div>

          <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
            <div class="flex items-center gap-2 mb-1.5">
              <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-slate-900 text-white text-xs font-bold">
                2
              </span>
              <p class="text-sm font-semibold text-slate-900">
                Fitur PER
              </p>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">
              Memastikan nilai PER tidak null dan berformat numerik.
            </p>
          </div>

          <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-4">
            <div class="flex items-center gap-2 mb-1.5">
              <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-slate-900 text-white text-xs font-bold">
                3
              </span>
              <p class="text-sm font-semibold text-slate-900">
                Fitur PBV
              </p>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">
              Memastikan nilai PBV tidak null dan berformat numerik.
            </p>
          </div>
        </div>
      </section>

      <!-- Tabel Hasil Preprocessing -->
      <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Data Hasil Preprocessing
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Menampilkan status kelayakan <span class="font-semibold text-slate-700 tabular-nums"><?= e((string) $totalData); ?></span> data saham untuk normalisasi.
            </p>
          </div>

          <?php if ($dataValid > 0): ?>
            <a
              href="../normalisasi/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold px-4 py-2.5 transition self-start sm:self-auto">
              Lanjut ke Normalisasi →
            </a>
          <?php endif; ?>
        </div>

        <?php if ($totalData > 0): ?>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Kode Saham</th>
                  <th class="px-6 py-3.5 font-semibold">Nama Perusahaan</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PER</th>
                  <th class="px-6 py-3.5 font-semibold text-right">PBV</th>
                  <th class="px-6 py-3.5 font-semibold text-center w-36">Status</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($rowsWithStatus as $index => $saham): ?>
                  <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-6 py-4 text-slate-500 tabular-nums">
                      <?= e((string) ($index + 1)); ?>
                    </td>

                    <td class="px-6 py-4">
                      <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-900 tracking-wide">
                        <?= e($saham['kode_saham']); ?>
                      </span>
                    </td>

                    <td class="px-6 py-4 font-medium text-slate-700">
                      <?= e($saham['nama_perusahaan']); ?>
                    </td>

                    <td class="px-6 py-4 text-slate-700 text-right tabular-nums">
                      <?= e(formatNumber($saham['per'], 2)); ?>
                    </td>

                    <td class="px-6 py-4 text-slate-700 text-right tabular-nums">
                      <?= e(formatNumber($saham['pbv'], 2)); ?>
                    </td>

                    <td class="px-6 py-4 text-center">
                      <?php if ($saham['_is_valid']): ?>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200/70">
                          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                          Valid
                        </span>
                      <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200/70">
                          <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                          Tidak Valid
                        </span>
                      <?php endif; ?>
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
              Belum ada data saham untuk diproses
            </p>
            <p class="text-sm text-slate-500 mt-1">
              Tambahkan data emiten terlebih dahulu melalui menu Data Saham.
            </p>
            <div class="mt-5">
              <a
                href="../saham/tambah.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
                + Tambah Data Saham
              </a>
            </div>
          </div>
        <?php endif; ?>
      </section>

      <!-- Navigasi Bawah -->
      <div class="flex items-center justify-between pt-1">
        <a
          href="../dashboard/index.php"
          class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
          <span>←</span>
          <span>Kembali ke Dashboard</span>
        </a>

        <?php if ($dataValid > 0): ?>
          <a
            href="../normalisasi/index.php"
            class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
            Lanjut ke Normalisasi →
          </a>
        <?php endif; ?>
      </div>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>