<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$error   = '';
$success = '';

// ==========================================
// Proses Import
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (
    !isset($_FILES['file_csv']) ||
    $_FILES['file_csv']['error'] !== UPLOAD_ERR_OK
  ) {
    $error = 'Silakan pilih file CSV terlebih dahulu.';
  } else {
    $file      = $_FILES['file_csv'];
    $extension = strtolower(
      pathinfo((string) $file['name'], PATHINFO_EXTENSION)
    );

    if ($extension !== 'csv') {
      $error = 'File yang digunakan harus berformat CSV.';
    } else {
      $handle = fopen($file['tmp_name'], 'r');

      if ($handle === false) {
        $error = 'File CSV tidak dapat dibaca.';
      } else {
        $rowNumber    = 0;
        $successCount = 0;
        $skipCount    = 0;

        try {
          $conn->beginTransaction();

          while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $rowNumber++;

            // Lewati baris kosong
            if (count($row) === 1 && trim((string) ($row[0] ?? '')) === '') {
              continue;
            }

            // Lewati header
            if ($rowNumber === 1) {
              continue;
            }

            // Pastikan jumlah kolom benar
            if (count($row) < 4) {
              $skipCount++;
              continue;
            }

            $kode_saham      = strtoupper(trim((string) $row[0]));
            $nama_perusahaan = trim((string) $row[1]);
            $per             = trim((string) $row[2]);
            $pbv             = trim((string) $row[3]);

            if (
              $kode_saham === '' ||
              $nama_perusahaan === '' ||
              $per === '' ||
              $pbv === ''
            ) {
              $skipCount++;
              continue;
            }

            if (!is_numeric($per) || !is_numeric($pbv)) {
              $skipCount++;
              continue;
            }

            $stmtCheck = $conn->prepare("
                SELECT id_saham
                FROM saham
                WHERE kode_saham = ?
                LIMIT 1
            ");
            $stmtCheck->execute([$kode_saham]);

            if ($stmtCheck->fetch()) {
              $skipCount++;
              continue;
            }

            $stmtInsert = $conn->prepare("
                INSERT INTO saham
                (
                    kode_saham,
                    nama_perusahaan,
                    per,
                    pbv
                )
                VALUES (?, ?, ?, ?)
            ");
            $stmtInsert->execute([
              $kode_saham,
              $nama_perusahaan,
              $per,
              $pbv
            ]);

            $successCount++;
          }

          fclose($handle);
          $conn->commit();

          $success = 'Import selesai. ' . $successCount . ' data berhasil ditambahkan.';

          if ($skipCount > 0) {
            $success .= ' ' . $skipCount . ' data dilewati karena tidak valid atau sudah tersedia.';
          }
        } catch (Exception $e) {
          if ($conn->inTransaction()) {
            $conn->rollBack();
          }

          if (is_resource($handle)) {
            fclose($handle);
          }

          $error = 'Import gagal. Silakan periksa format file CSV.';
        }
      }
    }
  }
}

$pageTitle = 'Import Data Saham';
$basePath  = '../../';

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>

  <!-- Main Content -->
  <main class="flex-1 min-w-0">
    <?php
    if (file_exists('../../includes/navbar.php')) {
      require_once '../../includes/navbar.php';
    }
    ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Header -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 mb-3">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
              Step 01 · Import CSV
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Import Data Saham
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Tambahkan banyak data emiten sekaligus menggunakan berkas <span class="font-medium text-slate-700">CSV</span>.
            </p>
          </div>

          <a
            href="index.php"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition self-start sm:self-auto shrink-0">
            ← Daftar Saham
          </a>
        </div>
      </section>

      <!-- Alert Error -->
      <?php if ($error !== ''): ?>
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-rose-800 shadow-xs">
          <p class="text-sm font-medium">
            <?= e($error); ?>
          </p>
        </div>
      <?php endif; ?>

      <!-- Alert Success -->
      <?php if ($success !== ''): ?>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/90 px-5 py-4 text-emerald-800 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <p class="text-sm font-medium">
            <?= e($success); ?>
          </p>
          <a
            href="index.php"
            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold px-4 py-2 transition shrink-0">
            Lihat Data Saham →
          </a>
        </div>
      <?php endif; ?>

      <!-- Upload Card -->
      <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs">
        <form
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

          <!-- File Input -->
          <div>
            <label
              for="file_csv"
              class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
              Berkas CSV
            </label>
            <input
              type="file"
              name="file_csv"
              id="file_csv"
              accept=".csv"
              required
              class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-700 file:mr-4 file:border-0 file:bg-indigo-600 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500 file:cursor-pointer transition">
            <p class="text-xs text-slate-400 mt-2">
              Format berkas yang didukung: <span class="font-medium text-slate-600">.csv</span> (pemisah koma).
            </p>
          </div>

          <!-- Format CSV -->
          <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-5 space-y-3">
            <h2 class="text-sm font-bold text-slate-900">
              Format Kolom CSV
            </h2>
            <p class="text-sm text-slate-500">
              Baris pertama digunakan sebagai header dengan urutan kolom sebagai berikut:
            </p>

            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
              <code class="text-xs sm:text-sm font-semibold text-indigo-700">
                kode_saham,nama_perusahaan,per,pbv
              </code>
            </div>

            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                Contoh Isi File
              </p>
              <pre class="rounded-xl border border-slate-200 bg-white p-4 overflow-x-auto text-xs text-slate-700 leading-relaxed">kode_saham,nama_perusahaan,per,pbv
BBCA,Bank Central Asia Tbk,18.52,3.21
BBRI,Bank Rakyat Indonesia Tbk,15.34,2.87
BMRI,Bank Mandiri Tbk,12.76,2.15</pre>
            </div>
          </div>

          <!-- Catatan -->
          <div class="rounded-xl border border-slate-200/80 bg-white p-5">
            <p class="text-sm font-bold text-slate-900 mb-2">
              Catatan Import
            </p>
            <ul class="text-sm text-slate-500 space-y-1.5 list-disc list-inside">
              <li>Kode saham yang sudah terdaftar di database akan otomatis dilewati.</li>
              <li>Nilai <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span> wajib berupa angka.</li>
              <li>Baris dengan kolom tidak lengkap akan dilewati tanpa membatalkan baris valid lainnya.</li>
              <li>Gunakan koma (<code class="text-xs font-semibold text-slate-700">,</code>) sebagai pemisah antar-kolom.</li>
            </ul>
          </div>

          <!-- Tombol Aksi -->
          <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-slate-100">
            <a
              href="index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-5 py-2.5 transition">
              Batal
            </a>
            <button
              type="submit"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition cursor-pointer">
              Import Data
            </button>
          </div>

        </form>
      </section>

      <!-- Navigasi Bawah -->
      <div class="flex items-center justify-between pt-1">
        <a
          href="index.php"
          class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
          <span>←</span>
          <span>Kembali ke Data Saham</span>
        </a>
      </div>

    </div>
  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>