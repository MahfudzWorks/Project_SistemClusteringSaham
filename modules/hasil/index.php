<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Hasil Clustering';
$basePath = '../../';

/*
|--------------------------------------------------------------------------
| Ambil hasil clustering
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
        c.id_cluster ASC,
        s.kode_saham ASC
");

$dataHasil = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Kelompokkan berdasarkan cluster
|--------------------------------------------------------------------------
*/

$dataCluster = [];

foreach ($dataHasil as $data) {

  $idCluster = $data['id_cluster'];

  if (!isset($dataCluster[$idCluster])) {
    $dataCluster[$idCluster] = [
      'nama_cluster' => $data['nama_cluster'],
      'keterangan' => $data['keterangan'],
      'data' => []
    ];
  }

  $dataCluster[$idCluster]['data'][] = $data;
}

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$totalSaham = count($dataHasil);
$totalCluster = count($dataCluster);

?>

<?php require_once '../../includes/header.php'; ?>

<?php require_once '../../includes/navbar.php'; ?>

<div class="flex">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">

    <div class="p-6">

      <!-- Header -->

      <div class="mb-6">

        <h1 class="text-2xl font-semibold text-gray-900">
          Hasil Clustering
        </h1>

        <p class="text-sm text-gray-500 mt-1">
          Hasil pengelompokan saham berdasarkan nilai PER dan PBV.
        </p>

      </div>


      <!-- Statistik -->

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        <div class="bg-white border border-gray-200 rounded-xl p-5">

          <p class="text-sm text-gray-500">
            Total Saham
          </p>

          <p class="text-2xl font-semibold text-gray-900 mt-1">
            <?= $totalSaham; ?>
          </p>

        </div>


        <div class="bg-white border border-gray-200 rounded-xl p-5">

          <p class="text-sm text-gray-500">
            Cluster Aktif
          </p>

          <p class="text-2xl font-semibold text-gray-900 mt-1">
            <?= $totalCluster; ?>
          </p>

        </div>

      </div>


      <!-- Tombol evaluasi -->

      <div class="flex flex-wrap gap-3 mb-6">

        <a
          href="../evaluasi/dbi.php"
          class="inline-flex items-center rounded-lg
                           bg-black px-4 py-2.5 text-sm font-medium
                           text-white hover:bg-gray-800 transition">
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
          href="../clustering/detail.php"
          class="inline-flex items-center rounded-lg
                           border border-gray-300 px-4 py-2.5
                           text-sm font-medium text-gray-700
                           hover:bg-gray-50 transition">
          Detail Clustering
        </a>

      </div>


      <!-- Jika belum ada hasil -->

      <?php if (empty($dataHasil)): ?>

        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center">

          <p class="text-gray-500">
            Belum ada hasil clustering.
          </p>

          <a
            href="../clustering/index.php"
            class="inline-block mt-4 rounded-lg
                               bg-black px-4 py-2.5
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Proses Clustering
          </a>

        </div>

      <?php else: ?>


        <!-- Ringkasan setiap cluster -->

        <div class="mb-6">

          <h2 class="text-lg font-semibold text-gray-900 mb-4">
            Ringkasan Cluster
          </h2>


          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            <?php foreach ($dataCluster as $cluster): ?>

              <div class="bg-white border border-gray-200 rounded-xl p-5">

                <div class="flex items-center justify-between mb-3">

                  <h3 class="font-semibold text-gray-900">
                    <?= e($cluster['nama_cluster']); ?>
                  </h3>

                  <span class="text-xs bg-gray-100 text-gray-600
                                                 px-2.5 py-1 rounded-full">
                    <?= count($cluster['data']); ?> saham
                  </span>

                </div>

                <p class="text-sm text-gray-500">
                  <?= e($cluster['keterangan']); ?>
                </p>

              </div>

            <?php endforeach; ?>

          </div>

        </div>


        <!-- Tabel hasil -->

        <div class="bg-white border border-gray-200 rounded-xl">

          <div class="p-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
              Data Hasil Clustering
            </h2>

            <p class="text-sm text-gray-500 mt-1">
              Daftar saham beserta cluster hasil proses K-Means.
            </p>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-5 py-3 text-left font-semibold text-gray-600">
                    No
                  </th>

                  <th class="px-5 py-3 text-left font-semibold text-gray-600">
                    Kode
                  </th>

                  <th class="px-5 py-3 text-left font-semibold text-gray-600">
                    Perusahaan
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

                  <th class="px-5 py-3 text-center font-semibold text-gray-600">
                    Cluster
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-100">

                <?php foreach ($dataHasil as $index => $data): ?>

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


                    <td class="px-5 py-3 text-center">

                      <span
                        class="inline-flex items-center
                                                       rounded-full bg-gray-100
                                                       px-3 py-1 text-xs
                                                       font-medium text-gray-700">
                        <?= e($data['nama_cluster']); ?>
                      </span>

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