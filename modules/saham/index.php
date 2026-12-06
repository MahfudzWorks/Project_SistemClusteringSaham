<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireLogin();

$stmt = $conn->query("
    SELECT 
        id_saham,
        kode_saham,
        nama_perusahaan,
        per,
        pbv
    FROM saham
    ORDER BY kode_saham ASC
");

$dataSaham = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Data Saham - StockCluster</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-black text-white">

    <div class="max-w-7xl mx-auto px-6">

      <div class="h-16 flex items-center justify-between">

        <div class="flex items-center gap-6">

          <a
            href="../dashboard/index.php"
            class="text-lg font-semibold">
            StockCluster
          </a>

          <span class="text-sm text-gray-400">
            Data Saham
          </span>

        </div>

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
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

      <div>

        <h1 class="text-3xl font-bold text-gray-900">
          Data Saham
        </h1>

        <p class="text-gray-500 mt-2">
          Kelola data saham yang akan digunakan dalam proses clustering.
        </p>

      </div>

      <a
        href="tambah.php"
        class="inline-flex items-center justify-center rounded-lg bg-black px-5 py-3
                       text-sm font-medium text-white hover:bg-gray-800 transition">
        + Tambah Data
      </a>

    </div>


    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

      <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-lg font-semibold text-gray-900">
          Daftar Saham
        </h2>

        <p class="text-sm text-gray-500 mt-1">
          Total data:
          <?= count($dataSaham); ?> saham
        </p>

      </div>


      <?php if (count($dataSaham) > 0): ?>

        <div class="overflow-x-auto">

          <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 border-b border-gray-200">

              <tr>

                <th class="px-6 py-4 font-semibold text-gray-700">
                  No
                </th>

                <th class="px-6 py-4 font-semibold text-gray-700">
                  Kode Saham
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

                <th class="px-6 py-4 font-semibold text-gray-700 text-center">
                  Aksi
                </th>

              </tr>

            </thead>


            <tbody class="divide-y divide-gray-200">

              <?php foreach ($dataSaham as $index => $saham): ?>

                <tr class="hover:bg-gray-50">

                  <td class="px-6 py-4 text-gray-600">
                    <?= $index + 1; ?>
                  </td>

                  <td class="px-6 py-4">

                    <span class="font-semibold text-gray-900">
                      <?= htmlspecialchars($saham['kode_saham']); ?>
                    </span>

                  </td>

                  <td class="px-6 py-4 text-gray-700">
                    <?= htmlspecialchars($saham['nama_perusahaan']); ?>
                  </td>

                  <td class="px-6 py-4 text-gray-700 text-right">
                    <?= number_format((float) $saham['per'], 2, '.', ','); ?>
                  </td>

                  <td class="px-6 py-4 text-gray-700 text-right">
                    <?= number_format((float) $saham['pbv'], 2, '.', ','); ?>
                  </td>

                  <td class="px-6 py-4">

                    <div class="flex items-center justify-center gap-2">

                      <a
                        href="edit.php?id=<?= $saham['id_saham']; ?>"
                        class="rounded-lg border border-gray-300 px-3 py-2
                                                       text-xs font-medium text-gray-700
                                                       hover:bg-gray-100 transition">
                        Edit
                      </a>

                      <a
                        href="hapus.php?id=<?= $saham['id_saham']; ?>"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data saham ini?');"
                        class="rounded-lg border border-red-300 px-3 py-2
                                                       text-xs font-medium text-red-600
                                                       hover:bg-red-50 transition">
                        Hapus
                      </a>

                    </div>

                  </td>

                </tr>

              <?php endforeach; ?>

            </tbody>

          </table>

        </div>

      <?php else: ?>

        <div class="px-6 py-16 text-center">

          <p class="text-gray-500">
            Belum ada data saham.
          </p>

          <a
            href="tambah.php"
            class="inline-block mt-4 text-sm font-medium text-black hover:underline">
            Tambahkan data saham
          </a>

        </div>

      <?php endif; ?>

    </div>


    <!-- Back -->
    <div class="mt-6">

      <a
        href="../dashboard/index.php"
        class="text-sm text-gray-500 hover:text-black">
        ← Kembali ke Dashboard
      </a>

    </div>

  </main>

</body>

</html>