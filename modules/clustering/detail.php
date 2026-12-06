```php
<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Detail K-Means Clustering';
$basePath = '../../';


/*
|--------------------------------------------------------------------------
| Pastikan hasil K-Means tersedia
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['kmeans'])) {

  redirect('index.php');
}


$kmeans = $_SESSION['kmeans'];

$k = $kmeans['k'];

$iteration = $kmeans['iteration'];

$centroids = $kmeans['centroids'];


/*
|--------------------------------------------------------------------------
| Ambil hasil clustering dari database
|--------------------------------------------------------------------------
*/

$stmt = $conn->query("
    SELECT
        hc.id_hasil,
        hc.id_saham,
        hc.id_cluster,

        s.kode_saham,
        s.nama_perusahaan,
        s.per,
        s.pbv,

        n.per_normalisasi,
        n.pbv_normalisasi,

        c.nama_cluster,
        c.keterangan

    FROM hasil_cluster hc

    INNER JOIN saham s
        ON hc.id_saham = s.id_saham

    INNER JOIN normalisasi n
        ON hc.id_saham = n.id_saham

    INNER JOIN cluster c
        ON hc.id_cluster = c.id_cluster

    ORDER BY
        hc.id_cluster ASC,
        s.kode_saham ASC
");

$dataHasil = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Kelompokkan data berdasarkan ID cluster sebenarnya
|--------------------------------------------------------------------------
*/

$dataCluster = [];

foreach ($dataHasil as $data) {

  $idCluster = $data['id_cluster'];


  if (!isset($dataCluster[$idCluster])) {

    $dataCluster[$idCluster] = [

      'nama_cluster' =>
      $data['nama_cluster'],

      'keterangan' =>
      $data['keterangan'],

      'data' => []

    ];
  }


  $dataCluster[$idCluster]['data'][] =
    $data;
}


/*
|--------------------------------------------------------------------------
| Ambil daftar cluster dari database
|--------------------------------------------------------------------------
|
| Kita mengambil cluster berdasarkan ID sebenarnya,
| bukan berdasarkan angka 1, 2, 3.
|
*/

$stmtCluster = $conn->query("
    SELECT
        id_cluster,
        nama_cluster,
        keterangan
    FROM cluster
    ORDER BY id_cluster ASC
");

$dataClusterDB = $stmtCluster->fetchAll();


/*
|--------------------------------------------------------------------------
| Buat mapping centroid
|--------------------------------------------------------------------------
|
| Centroid di session menggunakan index:
|
| 0 = Cluster 0
| 1 = Cluster 1
| 2 = Cluster 2
|
| Sedangkan database mempunyai id_cluster sendiri.
|
| Kita hubungkan berdasarkan urutan cluster database.
|
*/

$clusterDenganCentroid = [];

foreach ($dataClusterDB as $index => $cluster) {

  $clusterDenganCentroid[] = [

    'id_cluster' =>
    $cluster['id_cluster'],

    'nama_cluster' =>
    $cluster['nama_cluster'],

    'keterangan' =>
    $cluster['keterangan'],

    'centroid' =>
    $centroids[$index] ?? [0, 0]

  ];
}


$totalSaham = count($dataHasil);

?>

<?php require_once '../../includes/header.php'; ?>

<?php require_once '../../includes/navbar.php'; ?>


<div class="flex">

  <?php require_once '../../includes/sidebar.php'; ?>


  <main class="flex-1 min-w-0">

    <div class="p-6">


      <!-- Header -->

      <div class="mb-6">

        <div class="flex flex-wrap items-center justify-between gap-4">

          <div>

            <h1 class="text-2xl font-semibold text-gray-900">
              Detail K-Means Clustering
            </h1>

            <p class="text-sm text-gray-500 mt-1">
              Hasil pengelompokan saham berdasarkan nilai PER dan PBV.
            </p>

          </div>


          <a
            href="index.php"
            class="inline-flex items-center rounded-lg
                               border border-gray-300 px-4 py-2.5
                               text-sm font-medium text-gray-700
                               hover:bg-gray-50 transition">
            Kembali
          </a>

        </div>

      </div>


      <!-- Statistik -->

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">


        <div class="bg-white border border-gray-200 rounded-xl p-5">

          <p class="text-sm text-gray-500">
            Jumlah Cluster
          </p>

          <p class="text-2xl font-semibold text-gray-900 mt-1">
            K = <?= $k; ?>
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-5">

          <p class="text-sm text-gray-500">
            Iterasi
          </p>

          <p class="text-2xl font-semibold text-gray-900 mt-1">
            <?= $iteration; ?>
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-5">

          <p class="text-sm text-gray-500">
            Total Saham
          </p>

          <p class="text-2xl font-semibold text-gray-900 mt-1">
            <?= $totalSaham; ?>
          </p>

        </div>

      </div>


      <!-- Centroid -->

      <div class="bg-white border border-gray-200 rounded-xl mb-6">

        <div class="p-5 border-b border-gray-200">

          <h2 class="text-lg font-semibold text-gray-900">
            Centroid Akhir
          </h2>

          <p class="text-sm text-gray-500 mt-1">
            Nilai titik pusat masing-masing cluster setelah proses K-Means.
          </p>

        </div>


        <div class="overflow-x-auto">

          <table class="w-full text-sm">

            <thead class="bg-gray-50 border-b border-gray-200">

              <tr>

                <th class="px-5 py-3 text-left font-semibold text-gray-600">
                  Cluster
                </th>

                <th class="px-5 py-3 text-right font-semibold text-gray-600">
                  Centroid PER
                </th>

                <th class="px-5 py-3 text-right font-semibold text-gray-600">
                  Centroid PBV
                </th>

              </tr>

            </thead>


            <tbody class="divide-y divide-gray-100">

              <?php foreach ($clusterDenganCentroid as $cluster): ?>

                <tr>

                  <td class="px-5 py-3 font-medium text-gray-900">
                    <?= e($cluster['nama_cluster']); ?>
                  </td>

                  <td class="px-5 py-3 text-right text-gray-700">
                    <?= formatNumber($cluster['centroid'][0], 6); ?>
                  </td>

                  <td class="px-5 py-3 text-right text-gray-700">
                    <?= formatNumber($cluster['centroid'][1], 6); ?>
                  </td>

                </tr>

              <?php endforeach; ?>

            </tbody>

          </table>

        </div>

      </div>


      <!-- Detail setiap cluster -->

      <?php foreach ($clusterDenganCentroid as $cluster): ?>

        <?php

        $idCluster =
          $cluster['id_cluster'];

        $anggota =
          $dataCluster[$idCluster]['data']
          ?? [];

        ?>

        <div class="bg-white border border-gray-200 rounded-xl mb-6">


          <!-- Header cluster -->

          <div class="p-5 border-b border-gray-200">

            <div class="flex flex-wrap items-center justify-between gap-3">

              <div>

                <h2 class="text-lg font-semibold text-gray-900">
                  <?= e($cluster['nama_cluster']); ?>
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                  <?= count($anggota); ?>
                  saham berada pada cluster ini.
                </p>

              </div>


              <span
                class="inline-flex items-center rounded-full
                                       bg-gray-100 px-3 py-1
                                       text-xs font-medium text-gray-700">
                Centroid:
                <?= formatNumber($cluster['centroid'][0], 4); ?>,
                <?= formatNumber($cluster['centroid'][1], 4); ?>
              </span>

            </div>

          </div>


          <!-- Jika tidak ada anggota -->

          <?php if (empty($anggota)): ?>

            <div class="p-6">

              <p class="text-sm text-gray-500">
                Tidak ada saham pada cluster ini.
              </p>

            </div>


          <?php else: ?>


            <!-- Tabel anggota -->

            <div class="overflow-x-auto">

              <table class="w-full text-sm">

                <thead class="bg-gray-50 border-b border-gray-200">

                  <tr>

                    <th class="px-5 py-3 text-left font-semibold text-gray-600">
                      No
                    </th>

                    <th class="px-5 py-3 text-left font-semibold text-gray-600">
                      Kode Saham
                    </th>

                    <th class="px-5 py-3 text-left font-semibold text-gray-600">
                      Nama Perusahaan
                    </th>

                    <th class="px-5 py-3 text-right font-semibold text-gray-600">
                      PER
                    </th>

                    <th class="px-5 py-3 text-right font-semibold text-gray-600">
                      PBV
                    </th>

                    <th class="px-5 py-3 text-right font-semibold text-gray-600">
                      PER Normalisasi
                    </th>

                    <th class="px-5 py-3 text-right font-semibold text-gray-600">
                      PBV Normalisasi
                    </th>

                  </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                  <?php foreach ($anggota as $index => $data): ?>

                    <tr class="hover:bg-gray-50">

                      <td class="px-5 py-3 text-gray-500">
                        <?= $index + 1; ?>
                      </td>


                      <td class="px-5 py-3 font-medium text-gray-900">
                        <?= e($data['kode_saham']); ?>
                      </td>


                      <td class="px-5 py-3 text-gray-700">
                        <?= e($data['nama_perusahaan']); ?>
                      </td>


                      <td class="px-5 py-3 text-right text-gray-700">
                        <?= formatNumber($data['per'], 2); ?>
                      </td>


                      <td class="px-5 py-3 text-right text-gray-700">
                        <?= formatNumber($data['pbv'], 2); ?>
                      </td>


                      <td class="px-5 py-3 text-right text-gray-700">
                        <?= formatNumber($data['per_normalisasi'], 4); ?>
                      </td>


                      <td class="px-5 py-3 text-right text-gray-700">
                        <?= formatNumber($data['pbv_normalisasi'], 4); ?>
                      </td>

                    </tr>

                  <?php endforeach; ?>

                </tbody>

              </table>

            </div>

          <?php endif; ?>

        </div>

      <?php endforeach; ?>


      <!-- Navigasi -->

      <div class="flex flex-wrap gap-3 mt-6">

        <a
          href="../evaluasi/dbi.php"
          class="inline-flex items-center rounded-lg
                           bg-black px-4 py-2.5
                           text-sm font-medium text-white
                           hover:bg-gray-800 transition">
          Davies-Bouldin Index
        </a>


        <a
          href="../evaluasi/silhouette.php"
          class="inline-flex items-center rounded-lg
                           border border-gray-300 px-4 py-2.5
                           text-sm font-medium text-gray-700
                           hover:bg-gray-50 transition">
          Silhouette Coefficient
        </a>


        <a
          href="../hasil/index.php"
          class="inline-flex items-center rounded-lg
                           border border-gray-300 px-4 py-2.5
                           text-sm font-medium text-gray-700
                           hover:bg-gray-50 transition">
          Hasil Clustering
        </a>

      </div>


    </div>

  </main>

</div>


<?php require_once '../../includes/footer.php'; ?>