<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/Silhouette.php';

requireLogin();

$pageTitle = 'Silhouette Coefficient';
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

    'id_saham' => $data['id_saham'],

    'kode_saham' => $data['kode_saham'],

    'nama_perusahaan' =>
    $data['nama_perusahaan'],

    'point' => [

      (float) $data['per_normalisasi'],

      (float) $data['pbv_normalisasi']

    ]

  ];
}

/*
|--------------------------------------------------------------------------
| Proses Silhouette Coefficient
|--------------------------------------------------------------------------
*/

$hasilSilhouetteData =
  calculateSilhouette($clusters);

$hasilSilhouette =
  $hasilSilhouetteData['hasilSilhouette'];

$nilaiSilhouette =
  $hasilSilhouetteData['nilaiSilhouette'];

$interpretasi =
  $hasilSilhouetteData['interpretasi'];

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
          Silhouette Coefficient
        </h1>

        <p class="text-gray-500 mt-2">
          Evaluasi kualitas pemisahan data pada setiap cluster.
        </p>

      </div>


      <?php if ($nilaiSilhouette === null): ?>

        <div class="bg-white border border-gray-200
                            rounded-xl p-10 text-center">

          <h2 class="text-lg font-semibold text-gray-900">
            Data clustering belum tersedia
          </h2>

          <p class="text-sm text-gray-500 mt-2">
            Jalankan proses K-Means terlebih dahulu.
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


        <!-- Nilai Silhouette -->

        <div class="bg-white border border-gray-200
                            rounded-xl p-8 mb-6 text-center">

          <p class="text-sm text-gray-500">
            Nilai Silhouette Coefficient
          </p>

          <p class="text-5xl font-bold text-gray-900 mt-3">
            <?= formatNumber($nilaiSilhouette, 6); ?>
          </p>

          <p class="text-sm text-gray-500 mt-4">
            <?= e($interpretasi); ?>
          </p>

        </div>


        <!-- Informasi -->

        <div class="bg-white border border-gray-200
                            rounded-xl p-6 mb-6">

          <h2 class="text-lg font-semibold text-gray-900">
            Interpretasi
          </h2>

          <p class="text-sm text-gray-500 mt-2 leading-6">

            Silhouette Coefficient digunakan untuk mengukur
            seberapa dekat suatu data dengan data lain di
            dalam cluster yang sama dibandingkan dengan
            cluster lainnya.

          </p>

          <div class="mt-5 grid grid-cols-1
                                md:grid-cols-3 gap-4">

            <div class="border border-gray-200
                                    rounded-lg p-4">

              <p class="font-semibold text-gray-900">
                Mendekati 1
              </p>

              <p class="text-xs text-gray-500 mt-1">
                Data berada pada cluster yang sesuai.
              </p>

            </div>


            <div class="border border-gray-200
                                    rounded-lg p-4">

              <p class="font-semibold text-gray-900">
                Mendekati 0
              </p>

              <p class="text-xs text-gray-500 mt-1">
                Data berada di antara dua cluster.
              </p>

            </div>


            <div class="border border-gray-200
                                    rounded-lg p-4">

              <p class="font-semibold text-gray-900">
                Nilai Negatif
              </p>

              <p class="text-xs text-gray-500 mt-1">
                Data kemungkinan berada pada cluster yang kurang sesuai.
              </p>

            </div>

          </div>

        </div>


        <!-- Detail -->

        <div class="bg-white border border-gray-200
                            rounded-xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
              Detail Silhouette
            </h2>

            <p class="text-sm text-gray-500 mt-1">
              Nilai a(i), b(i), dan silhouette setiap saham.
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

                  <th class="px-6 py-4 font-semibold text-gray-700 text-center">
                    Cluster
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    a(i)
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    b(i)
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    Silhouette
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-200">

                <?php foreach ($hasilSilhouette as $index => $hasil): ?>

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

                    <td class="px-6 py-4 text-center">
                      Cluster <?= $hasil['cluster']; ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($hasil['a'], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($hasil['b'], 6); ?>
                    </td>

                    <td class="px-6 py-4 text-right font-medium text-gray-900">
                      <?= formatNumber($hasil['silhouette'], 6); ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>

        </div>


        <!-- Tombol hasil -->

        <div class="flex justify-end mt-6">

          <a
            href="../hasil/index.php"
            class="inline-flex items-center
                               rounded-lg bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Lihat Hasil Clustering →
          </a>

        </div>

      <?php endif; ?>

    </div>

  </main>

</div>

<?php require_once '../../includes/footer.php'; ?>