<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireLogin();

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Dashboard - StockCluster</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-black text-white">

    <div class="max-w-7xl mx-auto px-6">

      <div class="h-16 flex items-center justify-between">

        <!-- Brand -->
        <a
          href="index.php"
          class="text-lg font-semibold">
          StockCluster
        </a>


        <!-- User -->
        <div class="flex items-center gap-5">

          <span class="text-sm text-gray-300">
            Halo,
            <span class="text-white font-medium">
              <?= htmlspecialchars($_SESSION['username']); ?>
            </span>
          </span>

          <a
            href="../../logout.php"
            class="text-sm text-gray-300 hover:text-white">
            Logout
          </a>

        </div>

      </div>

    </div>

  </nav>


  <!-- Main -->
  <main class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header -->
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
      <div class="bg-white border border-gray-200 rounded-xl p-6">

        <p class="text-sm text-gray-500">
          Data Saham
        </p>

        <p class="text-3xl font-bold text-gray-900 mt-2">
          <?php

          $stmt = $conn->query("SELECT COUNT(*) AS total FROM saham");

          $dataSaham = $stmt->fetch();

          echo $dataSaham['total'];

          ?>
        </p>

      </div>


      <!-- Cluster -->
      <div class="bg-white border border-gray-200 rounded-xl p-6">

        <p class="text-sm text-gray-500">
          Cluster
        </p>

        <p class="text-3xl font-bold text-gray-900 mt-2">

          <?php

          $stmt = $conn->query("SELECT COUNT(*) AS total FROM cluster");

          $dataCluster = $stmt->fetch();

          echo $dataCluster['total'];

          ?>

        </p>

      </div>


      <!-- Hasil -->
      <div class="bg-white border border-gray-200 rounded-xl p-6">

        <p class="text-sm text-gray-500">
          Hasil Clustering
        </p>

        <p class="text-3xl font-bold text-gray-900 mt-2">

          <?php

          $stmt = $conn->query("SELECT COUNT(*) AS total FROM hasil_cluster");

          $hasilCluster = $stmt->fetch();

          echo $hasilCluster['total'];

          ?>

        </p>

      </div>

    </div>


    <!-- Menu -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">

      <h2 class="text-lg font-semibold text-gray-900 mb-5">
        Menu Sistem
      </h2>


      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">


        <!-- Data Saham -->
        <a
          href="../saham/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            Data Saham
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Kelola data saham yang akan digunakan dalam proses clustering.
          </p>

        </a>


        <!-- Preprocessing -->
        <a
          href="../preprocessing/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            Preprocessing
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Melakukan pemeriksaan dan pembersihan data.
          </p>

        </a>


        <!-- Normalisasi -->
        <a
          href="../normalisasi/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            Normalisasi
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Normalisasi nilai PER dan PBV menggunakan Min-Max.
          </p>

        </a>


        <!-- Elbow -->
        <a
          href="../elbow/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            Metode Elbow
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Menentukan jumlah cluster yang sesuai.
          </p>

        </a>


        <!-- Clustering -->
        <a
          href="../clustering/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            K-Means Clustering
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Melakukan proses pengelompokan saham.
          </p>

        </a>


        <!-- Hasil -->
        <a
          href="../hasil/index.php"
          class="border border-gray-200 rounded-lg p-5 hover:border-black transition">

          <h3 class="font-semibold text-gray-900">
            Hasil Clustering
          </h3>

          <p class="text-sm text-gray-500 mt-1">
            Melihat hasil pengelompokan saham.
          </p>

        </a>

      </div>

    </div>

  </main>

</body>

</html>