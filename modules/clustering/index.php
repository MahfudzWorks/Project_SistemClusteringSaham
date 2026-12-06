<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'K-Means Clustering';
$basePath = '../../';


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
| Jumlah data
|--------------------------------------------------------------------------
*/

$totalData = count($dataNormalisasi);


/*
|--------------------------------------------------------------------------
| Nilai K default
|--------------------------------------------------------------------------
*/

$defaultK = 3;


/*
|--------------------------------------------------------------------------
| Ambil K dari parameter URL jika ada
|--------------------------------------------------------------------------
*/

$selectedK = isset($_GET['k'])
  ? (int) $_GET['k']
  : $defaultK;


/*
|--------------------------------------------------------------------------
| Validasi K
|--------------------------------------------------------------------------
*/

if ($selectedK < 2) {
  $selectedK = 2;
}

if ($selectedK > 10) {
  $selectedK = 10;
}


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

?>

<div class="flex">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">

    <div class="max-w-7xl mx-auto px-6 py-8">

      <!-- Header -->

      <div class="mb-8">

        <h1 class="text-3xl font-bold text-gray-900">
          K-Means Clustering
        </h1>

        <p class="text-gray-500 mt-2">
          Mengelompokkan saham berdasarkan nilai PER dan PBV
          yang telah dinormalisasi.
        </p>

      </div>


      <!-- Informasi -->

      <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

        <h2 class="text-lg font-semibold text-gray-900">
          Proses K-Means
        </h2>

        <p class="text-sm text-gray-500 mt-2 leading-6">

          Proses clustering menggunakan data PER dan PBV
          yang telah dinormalisasi. Jumlah cluster (K)
          digunakan sebagai jumlah kelompok saham yang
          akan dibentuk.

        </p>

      </div>


      <?php if ($totalData < 2): ?>

        <!-- Data belum cukup -->

        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

          <h2 class="text-lg font-semibold text-gray-900">
            Data belum mencukupi
          </h2>

          <p class="text-sm text-gray-500 mt-2">
            Minimal diperlukan 2 data saham yang telah dinormalisasi.
          </p>

          <a
            href="../normalisasi/index.php"
            class="inline-flex items-center mt-5
                               rounded-lg bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Kembali ke Normalisasi
          </a>

        </div>

      <?php else: ?>

        <!-- Form K -->

        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

          <div class="flex flex-col md:flex-row
                                md:items-end md:justify-between gap-6">

            <div>

              <h2 class="text-lg font-semibold text-gray-900">
                Jumlah Cluster
              </h2>

              <p class="text-sm text-gray-500 mt-1">
                Tentukan nilai K yang akan digunakan.
              </p>

            </div>


            <form
              action="proses.php"
              method="POST"
              class="flex flex-col sm:flex-row gap-3">

              <div>

                <label
                  for="k"
                  class="block text-sm font-medium
                                           text-gray-700 mb-2">
                  Nilai K
                </label>

                <select
                  name="k"
                  id="k"
                  class="w-full sm:w-40 rounded-lg
                                           border border-gray-300
                                           bg-white px-4 py-3
                                           text-sm text-gray-700
                                           focus:border-black
                                           focus:outline-none"
                  required>

                  <?php for ($k = 2; $k <= min(10, $totalData); $k++): ?>

                    <option
                      value="<?= $k; ?>"
                      <?= $selectedK == $k ? 'selected' : ''; ?>>
                      K = <?= $k; ?>
                    </option>

                  <?php endfor; ?>

                </select>

              </div>


              <button
                type="submit"
                class="inline-flex items-center justify-center
                                       rounded-lg bg-black px-5 py-3
                                       text-sm font-medium text-white
                                       hover:bg-gray-800 transition">
                Jalankan K-Means
              </button>

            </form>

          </div>

        </div>


        <!-- Data normalisasi -->

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
              Data yang Digunakan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
              Total:
              <?= $totalData; ?> data saham
            </p>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    No
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Kode
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Nama Perusahaan
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PER Normalisasi
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PBV Normalisasi
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-200">

                <?php foreach ($dataNormalisasi as $index => $data): ?>

                  <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 text-gray-600">
                      <?= $index + 1; ?>
                    </td>

                    <td class="px-6 py-4 font-semibold text-gray-900">
                      <?= e($data['kode_saham']); ?>
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                      <?= e($data['nama_perusahaan']); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($data['per_normalisasi'], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($data['pbv_normalisasi'], 6); ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>

        </div>

      <?php endif; ?>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>