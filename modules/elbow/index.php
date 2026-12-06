<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Metode Elbow';
$basePath = '../../';


/*
|--------------------------------------------------------------------------
| Ambil data hasil normalisasi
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

$data = $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| Fungsi Euclidean Distance
|--------------------------------------------------------------------------
*/

function euclideanDistance($data1, $data2)
{
  $per = $data1[0] - $data2[0];
  $pbv = $data1[1] - $data2[1];

  return sqrt(
    ($per * $per) +
      ($pbv * $pbv)
  );
}


/*
|--------------------------------------------------------------------------
| K-Means sederhana untuk Elbow
|--------------------------------------------------------------------------
*/

function calculateSSE($data, $k, $maxIteration = 100)
{
  $jumlahData = count($data);

  if ($jumlahData < $k || $k <= 0) {
    return null;
  }


  /*
     * Centroid awal menggunakan beberapa data
     * yang tersebar dari dataset.
     */

  $centroids = [];

  for ($i = 0; $i < $k; $i++) {

    $index = (int) floor(
      ($i * ($jumlahData - 1)) / ($k - 1)
    );

    $centroids[] = [
      (float) $data[$index]['per_normalisasi'],
      (float) $data[$index]['pbv_normalisasi']
    ];
  }


  $clusters = array_fill(0, $jumlahData, 0);


  for ($iteration = 0; $iteration < $maxIteration; $iteration++) {

    $perubahan = false;


    /*
         * Assignment
         */

    for ($i = 0; $i < $jumlahData; $i++) {

      $point = [
        (float) $data[$i]['per_normalisasi'],
        (float) $data[$i]['pbv_normalisasi']
      ];

      $jarakTerdekat = PHP_FLOAT_MAX;
      $clusterTerdekat = 0;


      for ($j = 0; $j < $k; $j++) {

        $jarak = euclideanDistance(
          $point,
          $centroids[$j]
        );

        if ($jarak < $jarakTerdekat) {

          $jarakTerdekat = $jarak;
          $clusterTerdekat = $j;
        }
      }


      if ($clusters[$i] !== $clusterTerdekat) {

        $clusters[$i] = $clusterTerdekat;
        $perubahan = true;
      }
    }


    /*
         * Update centroid
         */

    $jumlahAnggota = array_fill(0, $k, 0);

    $totalPer = array_fill(0, $k, 0);
    $totalPBV = array_fill(0, $k, 0);


    for ($i = 0; $i < $jumlahData; $i++) {

      $cluster = $clusters[$i];

      $totalPer[$cluster] +=
        (float) $data[$i]['per_normalisasi'];

      $totalPBV[$cluster] +=
        (float) $data[$i]['pbv_normalisasi'];

      $jumlahAnggota[$cluster]++;
    }


    for ($j = 0; $j < $k; $j++) {

      if ($jumlahAnggota[$j] > 0) {

        $centroids[$j] = [

          $totalPer[$j] /
            $jumlahAnggota[$j],

          $totalPBV[$j] /
            $jumlahAnggota[$j]

        ];
      }
    }


    if (!$perubahan) {
      break;
    }
  }


  /*
     * Hitung SSE
     */

  $sse = 0;

  for ($i = 0; $i < $jumlahData; $i++) {

    $cluster = $clusters[$i];

    $point = [
      (float) $data[$i]['per_normalisasi'],
      (float) $data[$i]['pbv_normalisasi']
    ];

    $jarak = euclideanDistance(
      $point,
      $centroids[$cluster]
    );

    $sse += ($jarak * $jarak);
  }


  return $sse;
}


/*
|--------------------------------------------------------------------------
| Hitung nilai Elbow
|--------------------------------------------------------------------------
*/

$hasilElbow = [];

if (count($data) >= 2) {

  $maksimalK = min(6, count($data));

  for ($k = 2; $k <= $maksimalK; $k++) {

    $sse = calculateSSE($data, $k);

    $hasilElbow[] = [
      'k' => $k,
      'sse' => $sse
    ];
  }
}


/*
|--------------------------------------------------------------------------
| Data grafik
|--------------------------------------------------------------------------
*/

$labelGrafik = [];
$dataGrafik = [];

foreach ($hasilElbow as $hasil) {

  $labelGrafik[] = 'K = ' . $hasil['k'];
  $dataGrafik[] = round($hasil['sse'], 6);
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
          Metode Elbow
        </h1>

        <p class="text-gray-500 mt-2">
          Menentukan jumlah cluster yang sesuai sebelum proses K-Means.
        </p>

      </div>


      <!-- Informasi -->

      <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

        <h2 class="text-lg font-semibold text-gray-900">
          Metode Elbow
        </h2>

        <p class="text-sm text-gray-500 mt-2 leading-6">

          Metode Elbow digunakan untuk membantu menentukan jumlah
          cluster yang optimal. Perhitungan dilakukan menggunakan
          nilai SSE (Sum of Squared Errors) pada beberapa jumlah
          cluster. Jumlah cluster dapat dipilih berdasarkan titik
          ketika penurunan SSE mulai melandai.

        </p>

      </div>


      <?php if (count($data) < 2): ?>

        <!-- Belum ada data -->

        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">

          <h2 class="text-lg font-semibold text-gray-900">
            Data belum mencukupi
          </h2>

          <p class="text-sm text-gray-500 mt-2">
            Minimal diperlukan 2 data saham yang sudah dinormalisasi.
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


        <!-- Grafik -->

        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

          <div class="mb-5">

            <h2 class="text-lg font-semibold text-gray-900">
              Grafik Elbow
            </h2>

            <p class="text-sm text-gray-500 mt-1">
              Hubungan jumlah cluster dengan nilai SSE.
            </p>

          </div>


          <div class="relative h-80">

            <canvas id="elbowChart"></canvas>

          </div>

        </div>


        <!-- Tabel SSE -->

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

          <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
              Hasil Perhitungan Elbow
            </h2>

          </div>


          <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

              <thead class="bg-gray-50 border-b border-gray-200">

                <tr>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    No
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700">
                    Jumlah Cluster (K)
                  </th>

                  <th class="px-6 py-4 font-semibold text-gray-700 text-right">
                    SSE
                  </th>

                </tr>

              </thead>


              <tbody class="divide-y divide-gray-200">

                <?php foreach ($hasilElbow as $index => $hasil): ?>

                  <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 text-gray-600">
                      <?= $index + 1; ?>
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                      K = <?= $hasil['k']; ?>
                    </td>

                    <td class="px-6 py-4 text-right text-gray-700">
                      <?= formatNumber($hasil['sse'], 6); ?>
                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>

        </div>


        <!-- Penjelasan -->

        <div class="bg-white border border-gray-200 rounded-xl p-6 mt-6">

          <h2 class="text-lg font-semibold text-gray-900">
            Interpretasi
          </h2>

          <p class="text-sm text-gray-500 mt-2 leading-6">

            Nilai SSE akan semakin kecil ketika jumlah cluster
            bertambah. Jumlah cluster yang digunakan pada tahap
            K-Means dapat ditentukan dengan memperhatikan titik
            perubahan penurunan SSE yang mulai melandai pada
            grafik Elbow.

          </p>

          <p class="text-sm text-gray-500 mt-3 leading-6">

            Hasil metode Elbow digunakan sebagai pertimbangan
            dalam menentukan nilai K pada proses K-Means
            Clustering.

          </p>

        </div>


        <!-- Tombol -->

        <div class="flex justify-end mt-6">

          <a
            href="../clustering/index.php"
            class="inline-flex items-center rounded-lg
                               bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Lanjut ke K-Means →
          </a>

        </div>

      <?php endif; ?>

    </div>

  </main>

</div>


<!-- Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const elbowLabels = <?= json_encode($labelGrafik); ?>;

  const elbowData = <?= json_encode($dataGrafik); ?>;

  const canvas = document.getElementById('elbowChart');

  if (canvas) {

    new Chart(canvas, {

      type: 'line',

      data: {

        labels: elbowLabels,

        datasets: [

          {

            label: 'SSE',

            data: elbowData,

            borderWidth: 2,

            tension: 0.2,

            pointRadius: 5

          }

        ]

      },

      options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

          y: {

            beginAtZero: true,

            title: {

              display: true,

              text: 'SSE'

            }

          },

          x: {

            title: {

              display: true,

              text: 'Jumlah Cluster (K)'

            }

          }

        },

        plugins: {

          legend: {

            display: true

          }

        }

      }

    });

  }
</script>


<?php require_once '../../includes/footer.php'; ?>