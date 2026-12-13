<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

// ==========================================
// Ambil ID Saham
// ==========================================
$id_saham = $_GET['id'] ?? '';

if (!is_numeric($id_saham)) {
  redirect('index.php');
}

$id_saham = (int) $id_saham;

// ==========================================
// Ambil Data Saham
// ==========================================
$stmt = $conn->prepare("
    SELECT
        id_saham,
        kode_saham,
        nama_perusahaan,
        per,
        pbv
    FROM saham
    WHERE id_saham = ?
    LIMIT 1
");

$stmt->execute([$id_saham]);
$saham = $stmt->fetch();

if (!$saham) {
  redirect('index.php');
}

// ==========================================
// Nilai Awal Form
// ==========================================
$kode_saham      = (string) $saham['kode_saham'];
$nama_perusahaan = (string) $saham['nama_perusahaan'];
$per             = (string) $saham['per'];
$pbv             = (string) $saham['pbv'];

$error = '';

// ==========================================
// Proses Update
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode_saham      = strtoupper(trim((string) ($_POST['kode_saham'] ?? '')));
  $nama_perusahaan = trim((string) ($_POST['nama_perusahaan'] ?? ''));
  $per             = trim((string) ($_POST['per'] ?? ''));
  $pbv             = trim((string) ($_POST['pbv'] ?? ''));

  if (
    $kode_saham === '' ||
    $nama_perusahaan === '' ||
    $per === '' ||
    $pbv === ''
  ) {
    $error = 'Semua field wajib diisi.';
  } elseif (!is_numeric($per) || !is_numeric($pbv)) {
    $error = 'Nilai PER dan PBV harus berupa angka.';
  } else {
    $stmt = $conn->prepare("
        SELECT id_saham
        FROM saham
        WHERE kode_saham = ?
          AND id_saham != ?
        LIMIT 1
    ");

    $stmt->execute([
      $kode_saham,
      $id_saham
    ]);

    if ($stmt->fetch()) {
      $error = 'Kode saham tersebut sudah digunakan oleh data lain.';
    } else {
      $stmt = $conn->prepare("
          UPDATE saham
          SET
              kode_saham = ?,
              nama_perusahaan = ?,
              per = ?,
              pbv = ?
          WHERE id_saham = ?
      ");

      $stmt->execute([
        $kode_saham,
        $nama_perusahaan,
        $per,
        $pbv,
        $id_saham
      ]);

      redirect('index.php');
    }
  }
}

$pageTitle = 'Edit Data Saham';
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
              Step 01 · Master Data
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Edit Data Saham
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Perbarui informasi emiten <span class="font-semibold text-slate-800"><?= e((string) $saham['kode_saham']); ?></span> serta nilai <span class="font-medium text-slate-700">PER</span> dan <span class="font-medium text-slate-700">PBV</span>.
            </p>
          </div>

          <a
            href="index.php"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition self-start sm:self-auto shrink-0">
            ← Daftar Saham
          </a>
        </div>
      </section>

      <!-- Form Card -->
      <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs">
        <?php if ($error !== ''): ?>
          <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-rose-800">
            <p class="text-sm font-medium">
              <?= e($error); ?>
            </p>
          </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">

          <!-- Kode Saham -->
          <div>
            <label
              for="kode_saham"
              class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
              Kode Saham
            </label>
            <input
              type="text"
              name="kode_saham"
              id="kode_saham"
              value="<?= e($kode_saham); ?>"
              maxlength="10"
              required
              class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm font-semibold uppercase text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
            <p class="text-xs text-slate-400 mt-2">
              Kode emiten sesuai daftar perdagangan BEI.
            </p>
          </div>

          <!-- Nama Perusahaan -->
          <div>
            <label
              for="nama_perusahaan"
              class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
              Nama Perusahaan
            </label>
            <input
              type="text"
              name="nama_perusahaan"
              id="nama_perusahaan"
              value="<?= e($nama_perusahaan); ?>"
              maxlength="255"
              required
              class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
          </div>

          <!-- Grid PER & PBV -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label
                for="per"
                class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                Price Earning Ratio (PER)
              </label>
              <input
                type="number"
                name="per"
                id="per"
                value="<?= e($per); ?>"
                step="any"
                required
                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 tabular-nums placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
              <p class="text-xs text-slate-400 mt-2">
                Nilai PER sebelum normalisasi.
              </p>
            </div>

            <div>
              <label
                for="pbv"
                class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                Price to Book Value (PBV)
              </label>
              <input
                type="number"
                name="pbv"
                id="pbv"
                value="<?= e($pbv); ?>"
                step="any"
                required
                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 tabular-nums placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
              <p class="text-xs text-slate-400 mt-2">
                Nilai PBV sebelum normalisasi.
              </p>
            </div>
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
              Simpan Perubahan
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