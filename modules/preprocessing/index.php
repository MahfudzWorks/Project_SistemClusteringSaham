<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Preprocessing';
$basePath = '../../';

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
| Statistik data
|--------------------------------------------------------------------------
*/

$totalData = count($dataSaham);
$dataValid = 0;
$dataTidakValid = 0;

foreach ($dataSaham as $saham) {

  if (
    $saham['per'] !== null &&
    $saham['pbv'] !== null &&
    is_numeric($saham['per']) &&
    is_numeric($saham['pbv'])
  ) {
    $dataValid++;
  } else {
    $dataTidakValid++;
  }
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
          Preprocessing
        </h1>

        <p class="text-gray-500 mt-2">
          Pemeriksaan dan persiapan data saham sebelum proses normalisasi.
        </p>

      </div>


      <!-- Statistik -->

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Total Data
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= $totalData; ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Data saham
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Data Valid
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= $dataValid; ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Siap diproses
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Data Tidak Valid
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= $dataTidakValid; ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Perlu diperiksa
          </p>

        </div>

      </div>


      <!-- Informasi preprocessing -->

      <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

        <h2 class="text-lg font-semibold text-gray-900">
          Tahap Preprocessing
        </h2>

        <p class="text-sm text-gray-500 mt-2">
          Data saham diperiksa untuk memastikan nilai PER dan PBV
          tersedia serta memiliki format numerik sebelum digunakan
          pada tahap normalisasi.
        </p>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">

          <div class="border border-gray-200 rounded-lg p-4">

            <p class="text-sm font-medium text-gray-900">
              1. Kode Saham
            </p>

            <p class="text-xs text-gray-500 mt-1">
              Memastikan kode saham tersedia.
            </p>

          </div>


          <div class="border border-gray-200 rounded-lg p-4">

            <p class="text-sm font-medium text-gray-900">
              2. PER
            </p>

            <p class="text-xs text-gray-500 mt-1">
              Memastikan nilai PER berupa angka.
            </p>

          </div>


          <div class="border border-gray-200 rounded-lg p-4">

            <p class="text-sm font-medium text-gray-900">
              3. PBV
            </p>

            <p class="text-xs text-gray-500 mt-1">
              Memastikan nilai PBV berupa angka.
            </p>

          </div>

        </div>

      </div>


      <!-- Tabel data -->

      <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">

          <h2 class="text-lg font-semibold text-gray-900">
            Data Hasil Preprocessing
          </h2>

          <p class="text-sm text-gray-500 mt-1">
            Data saham yang akan digunakan pada tahap normalisasi.
          </p>

        </div>


        <?php if ($totalData > 0): ?>

          <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    No
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Kode Saham
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Nama Perusahaan
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PER
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PBV
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-center">
                    Status
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-200">

                <?php foreach ($dataSaham as $index => $saham): ?>

                  <?php

                  $valid = (
                    $saham['per'] !== null &&
                    $saham['pbv'] !== null &&
                    is_numeric($saham['per']) &&
                    is_numeric($saham['pbv'])
                  );

                  ?>

                  <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 text-gray-600">
                      <?= $index + 1; ?>
                    </td>

                    <td class="px-6 py-4">

                      <span class="font-semibold text-gray-900">
                        <?= e($saham['kode_saham']); ?>
                      </span>

                    </td>

                    <td class="px-6 py-4 text-gray-700">
                      <?= e($saham['nama_perusahaan']); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($saham['per'], 2); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($saham['pbv'], 2); ?>
                    </td>

                    <td class="px-6 py-4 text-center">

                      <?php if ($valid): ?>

                        <span class="inline-flex px-3 py-1 rounded-full
                                                             bg-gray-100 text-gray-700
                                                             text-xs font-medium">
                          Valid
                        </span>

                      <?php else: ?>

                        <span class="inline-flex px-3 py-1 rounded-full
                                                             bg-red-50 text-red-600
                                                             text-xs font-medium">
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

            <p class="text-gray-500">
              Belum ada data saham untuk diproses.
            </p>

            <a
              href="../saham/tambah.php"
              class="inline-block mt-4 text-sm font-medium
                                   text-black hover:underline">
              Tambahkan data saham
            </a>

          </div>

        <?php endif; ?>

      </div>


      <!-- Tombol lanjut -->

      <?php if ($dataValid > 0): ?>

        <div class="flex justify-end mt-6">

          <a
            href="../normalisasi/index.php"
            class="inline-flex items-center rounded-lg
                               bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Lanjut ke Normalisasi →
          </a>

        </div>

      <?php endif; ?>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>