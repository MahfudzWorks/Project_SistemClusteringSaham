<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();


/*
|--------------------------------------------------------------------------
| Cek hasil K-Means
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['kmeans'])) {

  redirect('index.php');
}


$kmeans = $_SESSION['kmeans'];

$k = $kmeans['k'];

$iteration = $kmeans['iteration'];

$centroids = $kmeans['centroids'];

$clusterAnggota = $kmeans['cluster_anggota'];


/*
|--------------------------------------------------------------------------
| Ambil hasil clustering dari database
|--------------------------------------------------------------------------
*/

$stmt = $conn->query("
    SELECT
        hc.id_hasil,
        hc.id_saham,
        s.kode_saham,
        s.nama_perusahaan,
        s.per,
        s.pbv,
        n.per_normalisasi,
        n.pbv_normalisasi,
        c.id_cluster,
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
        c.id_cluster ASC,
        s.kode_saham ASC
");

$dataHasil = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Kelompokkan data berdasarkan cluster
|--------------------------------------------------------------------------
*/

$dataPerCluster = [];

foreach ($dataHasil as $data) {

  $idCluster = $data['id_cluster'];

  if (!isset($dataPerCluster[$idCluster])) {

    $dataPerCluster[$idCluster] = [];
  }

  $dataPerCluster[$idCluster][] = $data;
}


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

?>

<div class="flex">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">

    <div class="max-w-7xl mx-auto px-6 py-8">

      <!-- Header -->

      <div class="flex flex-col md:flex-row
                        md:items-center md:justify-between
                        gap-4 mb-8">

        <div>

          <h1 class="text-3xl font-bold text-gray-900">
            Detail K-Means Clustering
          </h1>

          <p class="text-gray-500 mt-2">
            Hasil pengelompokan saham berdasarkan nilai PER dan PBV.
          </p>

        </div>

        <a
          href="index.php"
          class="inline-flex items-center justify-center
                           rounded-lg border border-gray-300
                           bg-white px-5 py-3
                           text-sm font-medium text-gray-700
                           hover:bg-gray-100 transition">
          Kembali
        </a>

      </div>


      <!-- Statistik -->

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Jumlah Cluster
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            K = <?= $k; ?>
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Iterasi
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= $iteration; ?>
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-6">

          <p class="text-sm text-gray-500">
            Total Saham
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= count($dataHasil); ?>
          </p>

        </div>

      </div>


      <!-- Centroid -->

      <div class="bg-white border border-gray-200
                        rounded-xl overflow-hidden mb-6">

        <div class="px-6 py-5 border-b border-gray-200">

          <h2 class="text-lg font-semibold text-gray-900">
            Centroid Akhir
          </h2>

          <p class="text-sm text-gray-500 mt-1">
            Nilai titik pusat masing-masing cluster setelah proses K-Means.
          </p>

        </div>


        <div class="overflow-x-auto">

          <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 border-b border-gray-200">

              <tr>

                <th class="px-6 py-4 font-semibold text-gray-700">
                  Cluster
                </th>

                <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                  Centroid PER
                </th>

                <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                  Centroid PBV
                </th>

              </tr>

            </thead>


            <tbody class="divide-y divide-gray-200">

              <?php for ($i = 0; $i < $k; $i++): ?>

                <tr class="hover:bg-gray-50">

                  <td class="px-6 py-4 font-semibold text-gray-900">
                    Cluster <?= $i; ?>
                  </td>

                  <td class="px-6 py-4 text-right text-gray-700">
                    <?= formatNumber($centroids[$i][0], 6); ?>
                  </td>

                  <td class="px-6 py-4 text-right text-gray-700">
                    <?= formatNumber($centroids[$i][1], 6); ?>
                  </td>

                </tr>

              <?php endfor; ?>

            </tbody>

          </table>

        </div>

      </div>


      <!-- Hasil setiap cluster -->

      <?php for ($i = 0; $i < $k; $i++): ?>

        <?php

        $idClusterDatabase = null;
        $dataClusterSaatIni = [];

        foreach ($dataHasil as $hasil) {

          if (
            (int) $hasil['id_cluster']
            ===
            (int) ($i + 1)
          ) {

            $dataClusterSaatIni[] = $hasil;

            $idClusterDatabase =
              $hasil['id_cluster'];
          }
        }

        ?>

        <div class="bg-white border border-gray-200
                            rounded-xl overflow-hidden mb-6">

          <div class="px-6 py-5 border-b border-gray-200">

            <div class="flex flex-col sm:flex-row
                                    sm:items-center sm:justify-between gap-3">

              <div>

                <h2 class="text-lg font-semibold text-gray-900">
                  Cluster <?= $i; ?>
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                  <?= count($dataClusterSaatIni); ?>
                  saham berada pada cluster ini.
                </p>

              </div>

              <span class="text-sm text-gray-500">
                Centroid:
                <?= formatNumber($centroids[$i][0], 4); ?>,
                <?= formatNumber($centroids[$i][1], 4); ?>
              </span>

            </div>

          </div>


          <?php if (count($dataClusterSaatIni) > 0): ?>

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
                      PBV
                    </th>

                    <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                      PER Norm.
                    </th>

                    <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                      PBV Norm.
                    </th>

                  </tr>

                </thead>


                <tbody class="divide-y divide-gray-200">

                  <?php foreach ($dataClusterSaatIni as $index => $hasil): ?>

                    <tr class="hover:bg-gray-50">

                      <td class="px-6 py-4 text-gray-600">
                        <?= $index + 1; ?>
                      </td>

                      <td class="px-6 py-4 font-semibold text-gray-900">
                        <?= e($hasil['kode_saham']); ?>
                      </td>

                      <td class="px-6 py-4 text-gray-700">
                        <?= e($hasil['nama_perusahaan']); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-gray-700">
                        <?= formatNumber($hasil['per'], 2); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-gray-700">
                        <?= formatNumber($hasil['pbv'], 2); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-gray-700">
                        <?= formatNumber($hasil['per_normalisasi'], 6); ?>
                      </td>

                      <td class="px-6 py-4 text-right text-gray-700">
                        <?= formatNumber($hasil['pbv_normalisasi'], 6); ?>
                      </td>

                    </tr>

                  <?php endforeach; ?>

                </tbody>

              </table>

            </div>

          <?php else: ?>

            <div class="px-6 py-8">

              <p class="text-sm text-gray-500">
                Tidak ada saham pada cluster ini.
              </p>

            </div>

          <?php endif; ?>

        </div>

      <?php endfor; ?>


      <!-- Tombol evaluasi -->

      <div class="flex flex-col sm:flex-row
                        justify-end gap-3 mt-6">

        <a
          href="../evaluasi/dbi.php"
          class="inline-flex items-center justify-center
                           rounded-lg border border-gray-300
                           bg-white px-5 py-3
                           text-sm font-medium text-gray-700
                           hover:bg-gray-100 transition">
          Evaluasi DBI
        </a>

        <a
          href="../evaluasi/silhouette.php"
          class="inline-flex items-center justify-center
                           rounded-lg bg-black px-5 py-3
                           text-sm font-medium text-white
                           hover:bg-gray-800 transition">
          Evaluasi Silhouette
        </a>

      </div>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>