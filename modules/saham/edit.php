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


// Jika data tidak ditemukan
if (!$saham) {
  redirect('index.php');
}


// ==========================================
// Nilai Awal Form
// ==========================================

$kode_saham = $saham['kode_saham'];
$nama_perusahaan = $saham['nama_perusahaan'];
$per = $saham['per'];
$pbv = $saham['pbv'];

$error = '';


// ==========================================
// Proses Update
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $kode_saham = strtoupper(trim($_POST['kode_saham'] ?? ''));
  $nama_perusahaan = trim($_POST['nama_perusahaan'] ?? '');
  $per = trim($_POST['per'] ?? '');
  $pbv = trim($_POST['pbv'] ?? '');


  // Validasi field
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

    // Cek apakah kode saham digunakan data lain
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

      // Update data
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
$basePath = '../../';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

?>

<div class="flex">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>


  <!-- Main Content -->
  <main class="flex-1 min-w-0">

    <div class="max-w-3xl mx-auto px-6 py-8">


      <!-- Header -->
      <div class="mb-8">

        <h1 class="text-3xl font-bold text-gray-900">
          Edit Data Saham
        </h1>

        <p class="text-gray-500 mt-2">
          Ubah data saham yang sudah tersimpan.
        </p>

      </div>


      <!-- Form -->
      <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">


        <?php if ($error): ?>

          <div class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3">

            <p class="text-sm text-red-700">
              <?= e($error); ?>
            </p>

          </div>

        <?php endif; ?>


        <form method="POST" class="space-y-6">


          <!-- Kode Saham -->
          <div>

            <label
              for="kode_saham"
              class="block text-sm font-medium text-gray-700 mb-2">
              Kode Saham
            </label>

            <input
              type="text"
              name="kode_saham"
              id="kode_saham"
              value="<?= e($kode_saham); ?>"
              maxlength="10"
              required
              class="w-full rounded-lg border border-gray-300 px-4 py-3
                                   text-sm uppercase outline-none
                                   focus:border-black focus:ring-1 focus:ring-black">

          </div>


          <!-- Nama Perusahaan -->
          <div>

            <label
              for="nama_perusahaan"
              class="block text-sm font-medium text-gray-700 mb-2">
              Nama Perusahaan
            </label>

            <input
              type="text"
              name="nama_perusahaan"
              id="nama_perusahaan"
              value="<?= e($nama_perusahaan); ?>"
              maxlength="255"
              required
              class="w-full rounded-lg border border-gray-300 px-4 py-3
                                   text-sm outline-none
                                   focus:border-black focus:ring-1 focus:ring-black">

          </div>


          <!-- PER -->
          <div>

            <label
              for="per"
              class="block text-sm font-medium text-gray-700 mb-2">
              Price Earning Ratio (PER)
            </label>

            <input
              type="number"
              name="per"
              id="per"
              value="<?= e($per); ?>"
              step="0.000001"
              required
              class="w-full rounded-lg border border-gray-300 px-4 py-3
                                   text-sm outline-none
                                   focus:border-black focus:ring-1 focus:ring-black">

          </div>


          <!-- PBV -->
          <div>

            <label
              for="pbv"
              class="block text-sm font-medium text-gray-700 mb-2">
              Price to Book Value (PBV)
            </label>

            <input
              type="number"
              name="pbv"
              id="pbv"
              value="<?= e($pbv); ?>"
              step="0.000001"
              required
              class="w-full rounded-lg border border-gray-300 px-4 py-3
                                   text-sm outline-none
                                   focus:border-black focus:ring-1 focus:ring-black">

          </div>


          <!-- Buttons -->
          <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4">

            <a
              href="index.php"
              class="inline-flex items-center justify-center rounded-lg
                                   border border-gray-300 px-5 py-3
                                   text-sm font-medium text-gray-700
                                   hover:bg-gray-100 transition">
              Batal
            </a>

            <button
              type="submit"
              class="inline-flex items-center justify-center rounded-lg
                                   bg-black px-5 py-3
                                   text-sm font-medium text-white
                                   hover:bg-gray-800 transition">
              Simpan Perubahan
            </button>

          </div>

        </form>

      </div>


      <!-- Back -->
      <div class="mt-6">

        <a
          href="index.php"
          class="text-sm text-gray-500 hover:text-black">
          ← Kembali ke Data Saham
        </a>

      </div>

    </div>

  </main>

</div>


<?php require_once '../../includes/footer.php'; ?>