<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Data Saham';
$basePath  = '../../';

// ==========================================
// Ambil Data Saham
// ==========================================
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

// Statistik ringkas untuk kartu info
$totalSaham = count($dataSaham);
$avgPer     = 0.0;
$avgPbv     = 0.0;

if ($totalSaham > 0) {
  $sumPer = 0.0;
  $sumPbv = 0.0;
  foreach ($dataSaham as $row) {
    $sumPer += (float) ($row['per'] ?? 0);
    $sumPbv += (float) ($row['pbv'] ?? 0);
  }
  $avgPer = $sumPer / $totalSaham;
  $avgPbv = $sumPbv / $totalSaham;
}

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="flex-1 min-w-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Header -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 mb-3">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
              Step 01 · Master Data
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Data Saham
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Kelola data emiten serta nilai fitur <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> sebelum masuk ke tahap preprocessing dan clustering.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="import.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              Import CSV
            </a>
            <a
              href="tambah.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
              + Tambah Saham
            </a>
          </div>
        </div>
      </section>

      <!-- Ringkasan Statistik -->
      <section aria-label="Ringkasan Data Saham" class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Total Emiten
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
            Diurutkan berdasarkan kode saham (A–Z)
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Rata-rata PER
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e(formatNumber($avgPer, 2)); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 text-xs font-bold">
              PER
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Price to Earnings Ratio sebelum normalisasi
          </p>
        </div>

        <div class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs">
          <div class="flex items-start justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Rata-rata PBV
              </p>
              <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
                <?= e(formatNumber($avgPbv, 2)); ?>
              </p>
            </div>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 text-xs font-bold">
              PBV
            </span>
          </div>
          <p class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
            Price to Book Value sebelum normalisasi
          </p>
        </div>
      </section>

      <!-- Tabel Data Saham -->
      <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <div>
            <h2 class="text-lg font-bold text-slate-900">
              Daftar Saham
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Menampilkan <span data-stock-visible-count class="font-semibold text-slate-700 tabular-nums"><?= e((string) $totalSaham); ?></span> dari <span class="font-semibold text-slate-700 tabular-nums"><?= e((string) $totalSaham); ?></span> data saham terdaftar.
            </p>
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <?php if ($totalSaham > 0): ?>
              <input
                type="search"
                data-stock-search
                placeholder="Cari kode atau nama emiten..."
                aria-label="Cari kode atau nama emiten"
                class="sc-search-input w-full sm:w-64 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none">

              <a
                href="../preprocessing/index.php"
                class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-semibold px-4 py-2.5 transition shrink-0">
                Lanjut Preprocessing →
              </a>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($totalSaham > 0): ?>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">
                    <button type="button" data-sort-key="kode" data-sort-type="string" data-sort-dir="none" class="sc-sort-btn">
                      <span>Kode Saham</span>
                      <span data-sort-indicator class="sc-sort-indicator">↕</span>
                    </button>
                  </th>
                  <th class="px-6 py-3.5 font-semibold">
                    <button type="button" data-sort-key="nama" data-sort-type="string" data-sort-dir="none" class="sc-sort-btn">
                      <span>Nama Perusahaan</span>
                      <span data-sort-indicator class="sc-sort-indicator">↕</span>
                    </button>
                  </th>
                  <th class="px-6 py-3.5 font-semibold text-right">
                    <button type="button" data-sort-key="per" data-sort-type="number" data-sort-dir="none" class="sc-sort-btn justify-end w-full">
                      <span>PER</span>
                      <span data-sort-indicator class="sc-sort-indicator">↕</span>
                    </button>
                  </th>
                  <th class="px-6 py-3.5 font-semibold text-right">
                    <button type="button" data-sort-key="pbv" data-sort-type="number" data-sort-dir="none" class="sc-sort-btn justify-end w-full">
                      <span>PBV</span>
                      <span data-sort-indicator class="sc-sort-indicator">↕</span>
                    </button>
                  </th>
                  <th class="px-6 py-3.5 font-semibold text-center w-44">Aksi</th>
                </tr>
              </thead>

              <tbody data-stock-tbody class="divide-y divide-slate-200/70">
                <?php foreach ($dataSaham as $index => $saham): ?>
                  <tr
                    data-stock-row
                    data-kode="<?= e($saham['kode_saham']); ?>"
                    data-nama="<?= e($saham['nama_perusahaan']); ?>"
                    data-per="<?= e((string) (float) $saham['per']); ?>"
                    data-pbv="<?= e((string) (float) $saham['pbv']); ?>"
                    data-search-text="<?= e(strtolower($saham['kode_saham'] . ' ' . $saham['nama_perusahaan'])); ?>"
                    class="hover:bg-slate-50/90 transition-colors">
                    <td data-row-number class="px-6 py-4 text-slate-500 tabular-nums">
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

                    <td class="px-6 py-4">
                      <div class="flex items-center justify-center gap-2">
                        <a
                          href="edit.php?id=<?= e((string) $saham['id_saham']); ?>"
                          class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 hover:border-slate-300 transition">
                          Edit
                        </a>

                        <form
                          action="hapus.php"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data saham ini?');">
                          <input
                            type="hidden"
                            name="id_saham"
                            value="<?= e((string) $saham['id_saham']); ?>">
                          <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                            Hapus
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>

                <tr data-stock-empty-filter class="hidden">
                  <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                    Tidak ada data saham yang cocok dengan kata kunci pencarian.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
              ∅
            </div>
            <p class="text-base font-semibold text-slate-800">
              Belum ada data saham
            </p>
            <p class="text-sm text-slate-500 mt-1">
              Tambahkan emiten secara manual atau impor berkas CSV untuk memulai.
            </p>
            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
              <a
                href="import.php"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
                Import CSV
              </a>
              <a
                href="tambah.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
                + Tambah Saham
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
      </div>

    </div>
  </main>
</div>

<?php
require_once '../../includes/footer.php';
?>