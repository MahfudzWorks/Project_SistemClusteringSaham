<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Dashboard';
$basePath = '../../';


// ==========================================
// Statistik Data
// ==========================================

// Total data saham
$stmt = $conn->query("
    SELECT COUNT(*) AS total
    FROM saham
");

$dataSaham = $stmt->fetch();


// Total cluster
$stmt = $conn->query("
    SELECT COUNT(*) AS total
    FROM cluster
");

$dataCluster = $stmt->fetch();


// Total hasil clustering
$stmt = $conn->query("
    SELECT COUNT(*) AS total
    FROM hasil_cluster
");

$hasilCluster = $stmt->fetch();


// ==========================================
// Header
// ==========================================

require_once '../../includes/header.php';


// ==========================================
// Navbar
// ==========================================

require_once '../../includes/navbar.php';

?>

<div class="flex">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>


  <!-- Main Content -->
  <main class="flex-1 min-w-0">

    <div class="max-w-7xl mx-auto px-6 py-8">


      <!-- Page Header -->
      <div class="mb-8">

        <h1 class="text-3xl font-bold text-gray-900">
          Dashboard
        </h1>

        <p class="text-gray-500 mt-2">
          Sistem pengelompokan saham menggunakan metode K-Means Clustering.
        </p>

      </div>


      <!-- Statistics -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">


        <!-- Data Saham -->
        <a
          href="../saham/index.php"
          class="bg-white border border-gray-200 rounded-xl p-6
                           hover:border-black transition">

          <p class="text-sm text-gray-500">
            Data Saham
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= e($dataSaham['total']); ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Data saham tersedia
          </p>

        </a>


        <!-- Cluster -->
        <a
          href="../clustering/index.php"
          class="bg-white border border-gray-200 rounded-xl p-6
                           hover:border-black transition">

          <p class="text-sm text-gray-500">
            Cluster
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= e($dataCluster['total']); ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Cluster tersedia
          </p>

        </a>


        <!-- Hasil Clustering -->
        <a
          href="../hasil/index.php"
          class="bg-white border border-gray-200 rounded-xl p-6
                           hover:border-black transition">

          <p class="text-sm text-gray-500">
            Hasil Clustering
          </p>

          <p class="text-3xl font-bold text-gray-900 mt-2">
            <?= e($hasilCluster['total']); ?>
          </p>

          <p class="text-xs text-gray-400 mt-2">
            Data hasil clustering
          </p>

        </a>

      </div>


      <!-- Menu Sistem -->
      <div class="bg-white border border-gray-200 rounded-xl p-6">

        <div class="mb-6">

          <h2 class="text-lg font-semibold text-gray-900">
            Menu Sistem
          </h2>

          <p class="text-sm text-gray-500 mt-1">
            Pilih menu untuk melakukan proses pengolahan data saham.
          </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">


          <!-- Data Saham -->
          <a
            href="../saham/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Data Saham
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Kelola data saham berupa kode saham,
              nama perusahaan, PER, dan PBV.
            </p>

          </a>


          <!-- Preprocessing -->
          <a
            href="../preprocessing/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Preprocessing
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Melakukan pemeriksaan dan persiapan
              data sebelum proses normalisasi.
            </p>

          </a>


          <!-- Normalisasi -->
          <a
            href="../normalisasi/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Normalisasi
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Melakukan normalisasi nilai PER dan PBV
              menggunakan metode Min-Max.
            </p>

          </a>


          <!-- Elbow -->
          <a
            href="../elbow/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Metode Elbow
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Membantu menentukan jumlah cluster
              yang sesuai untuk proses K-Means.
            </p>

          </a>


          <!-- Clustering -->
          <a
            href="../clustering/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              K-Means Clustering
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Melakukan proses pengelompokan saham
              berdasarkan nilai PER dan PBV.
            </p>

          </a>


          <!-- Evaluasi -->
          <a
            href="../evaluasi/dbi.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Evaluasi Clustering
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Mengukur kualitas hasil clustering
              menggunakan DBI dan Silhouette.
            </p>

          </a>


          <!-- Hasil -->
          <a
            href="../hasil/index.php"
            class="group border border-gray-200 rounded-lg p-5
                               hover:border-black transition">

            <h3 class="font-semibold text-gray-900 group-hover:underline">
              Hasil Clustering
            </h3>

            <p class="text-sm text-gray-500 mt-2">
              Melihat hasil akhir pengelompokan
              saham berdasarkan cluster.
            </p>

          </a>

        </div>

      </div>


    </div>

  </main>

</div>


<?php

require_once '../../includes/footer.php';

?>