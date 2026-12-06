<?php

$basePath = $basePath ?? '../../';

?>

<nav class="bg-black text-white">

  <div class="max-w-7xl mx-auto px-6">

    <div class="h-16 flex items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center gap-8">

        <a
          href="<?= $basePath; ?>modules/dashboard/index.php"
          class="text-lg font-semibold">
          StockCluster
        </a>

        <div class="hidden md:flex items-center gap-5 text-sm">

          <a
            href="<?= $basePath; ?>modules/dashboard/index.php"
            class="text-gray-300 hover:text-white transition">
            Dashboard
          </a>

          <a
            href="<?= $basePath; ?>modules/saham/index.php"
            class="text-gray-300 hover:text-white transition">
            Data Saham
          </a>

          <a
            href="<?= $basePath; ?>modules/preprocessing/index.php"
            class="text-gray-300 hover:text-white transition">
            Preprocessing
          </a>

          <a
            href="<?= $basePath; ?>modules/normalisasi/index.php"
            class="text-gray-300 hover:text-white transition">
            Normalisasi
          </a>

          <a
            href="<?= $basePath; ?>modules/clustering/index.php"
            class="text-gray-300 hover:text-white transition">
            Clustering
          </a>

        </div>

      </div>


      <!-- User -->
      <div class="flex items-center gap-5">

        <span class="hidden sm:block text-sm text-gray-300">

          Halo,

          <span class="text-white font-medium">
            <?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
          </span>

        </span>

        <a
          href="<?= $basePath; ?>logout.php"
          class="text-sm text-gray-300 hover:text-white transition">
          Logout
        </a>

      </div>

    </div>

  </div>

</nav>