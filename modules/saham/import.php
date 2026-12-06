<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$error = '';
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

    $file = $_FILES['file_csv'];

    $extension = strtolower(
      pathinfo($file['name'], PATHINFO_EXTENSION)
    );


    // Cek extension
    if ($extension !== 'csv') {

      $error = 'File yang digunakan harus berformat CSV.';
    } else {

      $handle = fopen($file['tmp_name'], 'r');


      if ($handle === false) {

        $error = 'File CSV tidak dapat dibaca.';
      } else {

        $rowNumber = 0;
        $successCount = 0;
        $skipCount = 0;

        try {

          $conn->beginTransaction();


          // ==========================================
          // Baca setiap baris CSV
          // ==========================================

          while (($row = fgetcsv($handle, 1000, ',')) !== false) {

            $rowNumber++;


            // Lewati baris kosong
            if (
              count($row) === 1 &&
              trim($row[0]) === ''
            ) {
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


            // Ambil data
            $kode_saham = strtoupper(trim($row[0]));
            $nama_perusahaan = trim($row[1]);
            $per = trim($row[2]);
            $pbv = trim($row[3]);


            // Validasi
            if (
              $kode_saham === '' ||
              $nama_perusahaan === '' ||
              $per === '' ||
              $pbv === ''
            ) {

              $skipCount++;

              continue;
            }


            if (
              !is_numeric($per) ||
              !is_numeric($pbv)
            ) {

              $skipCount++;

              continue;
            }


            // Cek kode saham
            $stmtCheck = $conn->prepare("
                            SELECT id_saham
                            FROM saham
                            WHERE kode_saham = ?
                            LIMIT 1
                        ");

            $stmtCheck->execute([
              $kode_saham
            ]);


            // Jika sudah ada, lewati
            if ($stmtCheck->fetch()) {

              $skipCount++;

              continue;
            }


            // Insert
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


          $success =
            'Import selesai. ' .
            $successCount .
            ' data berhasil ditambahkan.';


          if ($skipCount > 0) {

            $success .=
              ' ' .
              $skipCount .
              ' data dilewati karena tidak valid atau sudah tersedia.';
          }
        } catch (Exception $e) {

          if ($conn->inTransaction()) {
            $conn->rollBack();
          }

          if (is_resource($handle)) {
            fclose($handle);
          }

          $error =
            'Import gagal. Silakan periksa format file CSV.';
        }
      }
    }
  }
}


$pageTitle = 'Import Data Saham';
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
          Import Data Saham
        </h1>

        <p class="text-gray-500 mt-2">
          Tambahkan data saham dalam jumlah banyak menggunakan file CSV.
        </p>

      </div>


      <!-- Alert Error -->
      <?php if ($error): ?>

        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3">

          <p class="text-sm text-red-700">
            <?= e($error); ?>
          </p>

        </div>

      <?php endif; ?>


      <!-- Alert Success -->
      <?php if ($success): ?>

        <div class="mb-6 rounded-lg border border-gray-300 bg-gray-50 px-4 py-3">

          <p class="text-sm text-gray-700">
            <?= e($success); ?>
          </p>

        </div>

      <?php endif; ?>


      <!-- Upload Card -->
      <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">


        <form
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">


          <!-- File -->
          <div>

            <label
              for="file_csv"
              class="block text-sm font-medium text-gray-700 mb-2">
              File CSV
            </label>

            <input
              type="file"
              name="file_csv"
              id="file_csv"
              accept=".csv"
              required
              class="block w-full rounded-lg border border-gray-300
                                   text-sm text-gray-700
                                   file:mr-4 file:border-0
                                   file:bg-black file:px-4 file:py-3
                                   file:text-sm file:font-medium
                                   file:text-white
                                   hover:file:bg-gray-800">

            <p class="text-xs text-gray-400 mt-2">
              Format file yang diperbolehkan: CSV.
            </p>

          </div>


          <!-- Format -->
          <div class="rounded-lg bg-gray-50 border border-gray-200 p-5">

            <h3 class="text-sm font-semibold text-gray-900 mb-3">
              Format CSV
            </h3>

            <p class="text-sm text-gray-500 mb-3">
              Baris pertama digunakan sebagai header.
              Urutan kolom harus:
            </p>

            <div class="bg-white border border-gray-200 rounded-lg p-4">

              <code class="text-sm text-gray-800">
                kode_saham,nama_perusahaan,per,pbv
              </code>

            </div>


            <div class="mt-4 text-sm text-gray-500">

              <p class="mb-1">
                Contoh:
              </p>

              <pre class="bg-white border border-gray-200 rounded-lg p-4 overflow-x-auto text-xs text-gray-700">kode_saham,nama_perusahaan,per,pbv
BBCA,Bank Central Asia Tbk,18.52,3.21
BBRI,Bank Rakyat Indonesia Tbk,15.34,2.87
BMRI,Bank Mandiri Tbk,12.76,2.15</pre>

            </div>

          </div>


          <!-- Information -->
          <div class="rounded-lg border border-gray-200 p-5">

            <p class="text-sm font-medium text-gray-900 mb-2">
              Catatan
            </p>

            <ul class="text-sm text-gray-500 space-y-1 list-disc list-inside">

              <li>
                Kode saham yang sudah ada akan dilewati.
              </li>

              <li>
                PER dan PBV harus berupa angka.
              </li>

              <li>
                Data yang tidak lengkap akan dilewati.
              </li>

              <li>
                Gunakan tanda koma sebagai pemisah kolom CSV.
              </li>

            </ul>

          </div>


          <!-- Buttons -->
          <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">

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
              Import Data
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