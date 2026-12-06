<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Davies-Bouldin Index';
$basePath = '../../';


/*
|--------------------------------------------------------------------------
| Ambil data hasil clustering
|--------------------------------------------------------------------------
*/

$stmt = $conn->query("
    SELECT
        hc.id_saham,
        hc.id_cluster,
        s.kode_saham,
        s.nama_perusahaan,
        n.per_normalisasi,
        n.pbv_normalisasi
    FROM hasil_cluster hc

    INNER JOIN saham s
        ON hc.id_saham = s.id_saham

    INNER JOIN normalisasi n
        ON hc.id_saham = n.id_saham

    ORDER BY hc.id_cluster ASC
");

$dataHasil = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Kelompokkan data berdasarkan cluster
|--------------------------------------------------------------------------
*/

$clusters = [];

foreach ($dataHasil as $data) {

  $idCluster = (int) $data['id_cluster'];

  if (!isset($clusters[$idCluster])) {
    $clusters[$idCluster] = [];
  }

  $clusters[$idCluster][] = [
    'kode_saham' => $data['kode_saham'],
    'nama_perusahaan' => $data['nama_perusahaan'],
    'point' => [
      (float) $data['per_normalisasi'],
      (float) $data['pbv_normalisasi']
    ]
  ];
}


/*
|--------------------------------------------------------------------------
| Fungsi Euclidean Distance
|--------------------------------------------------------------------------
*/

function jarakEuclidean($point1, $point2)
{
  $selisihPER =
    $point1[0] - $point2[0];

  $selisihPBV =
    $point1[1] - $point2[1];

  return sqrt(
    ($selisihPER * $selisihPER) +
      ($selisihPBV * $selisihPBV)
  );
}


/*
|--------------------------------------------------------------------------
| Hitung centroid setiap cluster
|--------------------------------------------------------------------------
*/

$centroidsDBI = [];

foreach ($clusters as $idCluster => $anggota) {

  $totalPER = 0;
  $totalPBV = 0;

  $jumlahAnggota = count($anggota);


  foreach ($anggota as $data) {

    $totalPER += $data['point'][0];
    $totalPBV += $data['point'][1];
  }


  if ($jumlahAnggota > 0) {

    $centroidsDBI[$idCluster] = [

      $totalPER / $jumlahAnggota,

      $totalPBV / $jumlahAnggota

    ];
  }
}


/*
|--------------------------------------------------------------------------
| Hitung Scatter / S(i)
|--------------------------------------------------------------------------
|
| S(i) = rata-rata jarak data terhadap centroid cluster
|
*/

$scatter = [];

foreach ($clusters as $idCluster => $anggota) {

  $jumlahAnggota = count($anggota);

  if ($jumlahAnggota === 0) {
    continue;
  }


  $totalJarak = 0;


  foreach ($anggota as $data) {

    $totalJarak += jarakEuclidean(
      $data['point'],
      $centroidsDBI[$idCluster]
    );
  }


  $scatter[$idCluster] =
    $totalJarak / $jumlahAnggota;
}


/*
|--------------------------------------------------------------------------
| Hitung Davies-Bouldin Index
|--------------------------------------------------------------------------
*/

$dbiPerCluster = [];

$totalDBI = 0;

$jumlahClusterValid = count($centroidsDBI);


if ($jumlahClusterValid >= 2) {

  foreach ($centroidsDBI as $clusterA => $centroidA) {

    $nilaiTerbesar = 0;


    foreach ($centroidsDBI as $clusterB => $centroidB) {

      if ($clusterA == $clusterB) {
        continue;
      }


      $jarakCentroid = jarakEuclidean(
        $centroidA,
        $centroidB
      );


      /*
             * Jika centroid sama,
             * hindari pembagian dengan nol.
             */

      if ($jarakCentroid == 0) {

        continue;
      }


      $nilaiRasio =
        (
          $scatter[$clusterA]
          +
          $scatter[$clusterB]
        )
        /
        $jarakCentroid;


      if ($nilaiRasio > $nilaiTerbesar) {

        $nilaiTerbesar = $nilaiRasio;
      }
    }


    $dbiPerCluster[$clusterA] =
      $nilaiTerbesar;


    $totalDBI += $nilaiTerbesar;
  }


  $nilaiDBI =
    $totalDBI / $jumlahClusterValid;
} else {

  $nilaiDBI = null;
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
          Davies-Bouldin Index
        </h1>

        <p class="text-gray-500 mt-2">
          Evaluasi kualitas hasil K-Means Clustering.
        </p>

      </div>


      <?php if ($nilaiDBI === null): ?>

        <div class="bg-white border border-gray-200
                            rounded-xl p-10 text-center">

          <h2 class="text-lg font-semibold text-gray-900">
            Data clustering belum mencukupi
          </h2>

          <p class="text-sm text-gray-500 mt-2">
            Jalankan proses K-Means terlebih dahulu
            dengan minimal dua cluster yang memiliki data.
          </p>

          <a
            href="../clustering/index.php"
            class="inline-flex items-center mt-5
                               rounded-lg bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Kembali ke Clustering
          </a>

        </div>

      <?php else: ?>


        <!-- Nilai DBI -->

        <div class="bg-white border border-gray-200
                            rounded-xl p-8 mb-6 text-center">

          <p class="text-sm text-gray-500">
            Nilai Davies-Bouldin Index
          </p>

          <p class="text-5xl font-bold text-gray-900 mt-3">
            <?= formatNumber($nilaiDBI, 6); ?>
          </p>

          <p class="text-sm text-gray-500 mt-4">
            Semakin kecil nilai DBI,
            semakin baik kualitas clustering.
          </p>

        </div>


        <!-- Informasi -->

        <div class="bg-white border border-gray-200
                            rounded-xl p-6 mb-6">

          <h2 class="text-lg font-semibold text-gray-900">
            Interpretasi
          </h2>

          <p class="text-sm text-gray-500 mt-2 leading-6">

            Davies-Bouldin Index mengukur tingkat kemiripan
            antar-cluster berdasarkan jarak antar centroid
            dan jarak data terhadap centroid cluster.
            Nilai DBI yang lebih kecil menunjukkan bahwa
            cluster cenderung lebih kompak dan memiliki
            pemisahan yang lebih baik.

          </p>

        </div>


        <!-- Detail cluster -->

        <div class="bg-white border border-gray-200
                            rounded-xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
              Detail Perhitungan
            </h2>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Cluster
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-center">
                    Jumlah Data
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    Centroid PER
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    Centroid PBV
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    S(i)
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    R(i)
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-200">

                <?php foreach ($centroidsDBI as $idCluster => $centroid): ?>

                  <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 font-semibold text-gray-900">
                      Cluster <?= $idCluster; ?>
                    </td>

                    <td class="px-6 py-4 text-center text-gray-700">
                      <?= count($clusters[$idCluster]); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($centroid[0], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($centroid[1], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($scatter[$idCluster], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($dbiPerCluster[$idCluster], 6); ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>

        </div>


        <!-- Tombol -->

        <div class="flex justify-end mt-6">

          <a
            href="silhouette.php"
            class="inline-flex items-center
                               rounded-lg bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Lanjut ke Silhouette →
          </a>

        </div>

      <?php endif; ?>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>