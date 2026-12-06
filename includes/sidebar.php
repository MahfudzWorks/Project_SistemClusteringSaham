<?php

$basePath = $basePath ?? '../../';

?>

<aside class="w-64 bg-white border-r border-gray-200 min-h-[calc(100vh-64px)] hidden lg:block">

  <div class="p-5">

    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">
      Menu Utama
    </p>


    <nav class="space-y-1">

      <!-- Dashboard -->
      <a
        href="<?= $basePath; ?>modules/dashboard/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Dashboard
      </a>


      <!-- Data Saham -->
      <a
        href="<?= $basePath; ?>modules/saham/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Data Saham
      </a>


      <!-- Preprocessing -->
      <a
        href="<?= $basePath; ?>modules/preprocessing/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Preprocessing
      </a>


      <!-- Normalisasi -->
      <a
        href="<?= $basePath; ?>modules/normalisasi/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Normalisasi
      </a>


      <!-- Elbow -->
      <a
        href="<?= $basePath; ?>modules/elbow/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Metode Elbow
      </a>


      <!-- Clustering -->
      <a
        href="<?= $basePath; ?>modules/clustering/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        K-Means Clustering
      </a>

    </nav>


    <div class="border-t border-gray-200 my-6"></div>


    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">
      Evaluasi
    </p>


    <nav class="space-y-1">

      <!-- DBI -->
      <a
        href="<?= $basePath; ?>modules/evaluasi/dbi.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Davies-Bouldin Index
      </a>


      <!-- Silhouette -->
      <a
        href="<?= $basePath; ?>modules/evaluasi/silhouette.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Silhouette Coefficient
      </a>


      <!-- Hasil -->
      <a
        href="<?= $basePath; ?>modules/hasil/index.php"
        class="flex items-center px-4 py-3 rounded-lg text-sm
                       text-gray-700 hover:bg-gray-100 hover:text-black transition">
        Hasil Clustering
      </a>

    </nav>

  </div>

</aside>