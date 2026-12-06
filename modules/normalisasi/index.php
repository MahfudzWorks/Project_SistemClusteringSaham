<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Normalisasi';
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
    WHERE per IS NOT NULL
      AND pbv IS NOT NULL
    ORDER BY kode_saham ASC
");

$dataSaham = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Hitung nilai minimum dan maksimum
|--------------------------------------------------------------------------
*/

$minPER = null;
$maxPER = null;
$minPBV = null;
$maxPBV = null;

if (count($dataSaham) > 0) {

  $nilaiPER = array_column($dataSaham, 'per');
  $nilaiPBV = array_column($dataSaham, 'pbv');

  $minPER = min($nilaiPER);
  $maxPER = max($nilaiPER);

  $minPBV = min($nilaiPBV);
  $maxPBV = max($nilaiPBV);
}


/*
|--------------------------------------------------------------------------
| Proses normalisasi
|--------------------------------------------------------------------------
*/

$dataNormalisasi = [];

foreach ($dataSaham as $saham) {

  /*
     * Jika nilai minimum dan maksimum sama,
     * maka nilai normalisasi dibuat 0.
     */

  if ($maxPER == $minPER) {
    $perNormalisasi = 0;
  } else {
    $perNormalisasi =
      ($saham['per'] - $minPER)
      / ($maxPER - $minPER);
  }


  if ($maxPBV == $minPBV) {
    $pbvNormalisasi = 0;
  } else {
    $pbvNormalisasi =
      ($saham['pbv'] - $minPBV)
      / ($maxPBV - $minPBV);
  }


  $dataNormalisasi[] = [
    'id_saham' => $saham['id_saham'],
    'kode_saham' => $saham['kode_saham'],
    'nama_perusahaan' => $saham['nama_perusahaan'],
    'per' => $saham['per'],
    'pbv' => $saham['pbv'],
    'per_normalisasi' => $perNormalisasi,
    'pbv_normalisasi' => $pbvNormalisasi
  ];
}


/*
|--------------------------------------------------------------------------
| Simpan hasil normalisasi
|--------------------------------------------------------------------------
*/

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (count($dataNormalisasi) === 0) {

    $pesan = 'Tidak ada data yang dapat dinormalisasi.';
  } else {

    try {

      $conn->beginTransaction();

      /*
             * Hapus hasil normalisasi sebelumnya.
             *
             * Hal ini membuat data tetap sinkron
             * apabila proses normalisasi dijalankan ulang.
             */

      $conn->exec("
                DELETE FROM normalisasi
            ");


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

      $pesan = 'Normalisasi berhasil disimpan ke database.';
    } catch (PDOException $e) {

      $conn->rollBack();

      $pesan = 'Normalisasi gagal: ' . $e->getMessage();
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

$totalNormalisasi = $stmt->fetch()['total'];


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

?>

<div class="flex">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">

    <div class="max-w-7xl mx-auto px-6 py-8">

      <!-- Header -->

      <div class="flex flex-col md:flex-row md:items-center
                        md:justify-between gap-4 mb-8">

        <div>

          <h1 class="text-3xl font-bold text-gray-900">
            Normalisasi
          </h1>

          <p class="text-gray-500 mt-2">
            Normalisasi nilai PER dan PBV menggunakan metode Min-Max.
          </p>

        </div>

        <?php if (count($dataNormalisasi) > 0): ?>

          <form method="POST">

            <button
              type="submit"
              class="inline-flex items-center rounded-lg
                                   bg-black px-5 py-3
                                   text-sm font-medium text-white
                                   hover:bg-gray-800 transition">
              Proses Normalisasi
            </button>

          </form>

        <?php endif; ?>

      </div>


      <!-- Pesan -->

      <?php if ($pesan !== ''): ?>

        <div class="mb-6 rounded-lg border border-gray-200
                            bg-white px-5 py-4">

          <p class="text-sm text-gray-700">
            <?= e($pesan); ?>
          </p>

        </div>

      <?php endif; ?>


      <!-- Rumus -->

      <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

        <h2 class="text-lg font-semibold text-gray-900">
          Rumus Min-Max Normalization
        </h2>

        <div class="mt-4 bg-gray-50 border border-gray-200
                            rounded-lg p-5 text-center">

          <p class="text-lg font-medium text-gray-900">
            X' = (X - X<sub>min</sub>) /
            (X<sub>max</sub> - X<sub>min</sub>)
          </p>

        </div>

        <p class="text-sm text-gray-500 mt-4">
          Normalisasi dilakukan agar nilai PER dan PBV berada
          pada rentang 0 sampai 1 sehingga dapat digunakan
          dalam proses K-Means Clustering.
        </p>

      </div>


      <!-- Nilai min max -->

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <h3 class="font-semibold text-gray-900">
            Nilai PER
          </h3>

          <div class="grid grid-cols-2 gap-4 mt-4">

            <div class="bg-gray-50 rounded-lg p-4">

              <p class="text-xs text-gray-500">
                Minimum
              </p>

              <p class="text-xl font-bold text-gray-900 mt-1">
                <?= $minPER !== null
                  ? formatNumber($minPER, 4)
                  : '-'; ?>
              </p>

            </div>

            <div class="bg-gray-50 rounded-lg p-4">

              <p class="text-xs text-gray-500">
                Maximum
              </p>

              <p class="text-xl font-bold text-gray-900 mt-1">
                <?= $maxPER !== null
                  ? formatNumber($maxPER, 4)
                  : '-'; ?>
              </p>

            </div>

          </div>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <h3 class="font-semibold text-gray-900">
            Nilai PBV
          </h3>

          <div class="grid grid-cols-2 gap-4 mt-4">

            <div class="bg-gray-50 rounded-lg p-4">

              <p class="text-xs text-gray-500">
                Minimum
              </p>

              <p class="text-xl font-bold text-gray-900 mt-1">
                <?= $minPBV !== null
                  ? formatNumber($minPBV, 4)
                  : '-'; ?>
              </p>

            </div>

            <div class="bg-gray-50 rounded-lg p-4">

              <p class="text-xs text-gray-500">
                Maximum
              </p>

              <p class="text-xl font-bold text-gray-900 mt-1">
                <?= $maxPBV !== null
                  ? formatNumber($maxPBV, 4)
                  : '-'; ?>
              </p>

            </div>

          </div>

        </div>

      </div>


      <!-- Tabel -->

      <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">

          <h2 class="text-lg font-semibold text-gray-900">
            Hasil Normalisasi
          </h2>

          <p class="text-sm text-gray-500 mt-1">
            Total data:
            <?= count($dataNormalisasi); ?> saham
          </p>

        </div>


        <?php if (count($dataNormalisasi) > 0): ?>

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
                    PER
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PER Normalisasi
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    PBV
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
                      <?= formatNumber($data['per'], 2); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-medium text-gray-900">
                      <?= formatNumber($data['per_normalisasi'], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($data['pbv'], 2); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-medium text-gray-900">
                      <?= formatNumber($data['pbv_normalisasi'], 6); ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>

        <?php else: ?>

          <div class="px-6 py-16 text-center">

            <p class="text-gray-500">
              Belum ada data untuk dinormalisasi.
            </p>

          </div>

        <?php endif; ?>

      </div>


      <!-- Status database -->

      <div class="mt-6 flex flex-col sm:flex-row
                        sm:items-center sm:justify-between gap-4">

        <p class="text-sm text-gray-500">

          Data tersimpan di database:

          <span class="font-medium text-gray-900">
            <?= $totalNormalisasi; ?>
          </span>

        </p>

        <?php if ($totalNormalisasi > 0): ?>

          <a
            href="../elbow/index.php"
            class="inline-flex items-center justify-center
                               rounded-lg bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Lanjut ke Metode Elbow →
          </a>

        <?php endif; ?>

      </div>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>