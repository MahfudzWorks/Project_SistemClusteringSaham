<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

$pageTitle = 'Data Saham';
$basePath = '../../';


// ==========================================
// Ambil Data Saham
// ==========================================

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


// ==========================================
// Header & Navbar
// ==========================================

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

?>


<!-- Layout dengan Sidebar -->
<div class="flex">

  <!-- Sidebar -->
  <?php require_once '../../includes/sidebar.php'; ?>


  <!-- Main Content -->
  <main class="flex-1 min-w-0">

    <div class="max-w-7xl mx-auto px-6 py-8">


      <!-- Header Halaman -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

          <h1 class="text-3xl font-bold text-gray-900">
            Data Saham
          </h1>

          <p class="text-gray-500 mt-2">
            Kelola data saham yang akan digunakan dalam proses clustering.
          </p>

        </div>


        <!-- Tombol -->
        <div class="flex flex-col sm:flex-row gap-3">

          <a
            href="import.php"
            class="inline-flex items-center justify-center rounded-lg
                               border border-gray-300 bg-white px-5 py-3
                               text-sm font-medium text-gray-700
                               hover:bg-gray-100 transition">
            Import CSV
          </a>

          <a
            href="tambah.php"
            class="inline-flex items-center justify-center rounded-lg
                               bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            + Tambah Data
          </a>

        </div>

      </div>


      <!-- Tabel Data -->
      <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">


        <!-- Table Header -->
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


          <!-- Table -->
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


                    <!-- No -->
                    <td class="px-6 py-4 text-gray-600">
                      <?= $index + 1; ?>
                    </td>


                    <!-- Kode Saham -->
                    <td class="px-6 py-4">

                      <span class="font-semibold text-gray-900">
                        <?= e($saham['kode_saham']); ?>
                      </span>

                    </td>


                    <!-- Nama Perusahaan -->
                    <td class="px-6 py-4 text-gray-700">
                      <?= e($saham['nama_perusahaan']); ?>
                    </td>


                    <!-- PER -->
                    <td class="px-6 py-4 text-gray-700 text-right">
                      <?= formatNumber($saham['per'], 2); ?>
                    </td>


                    <!-- PBV -->
                    <td class="px-6 py-4 text-gray-700 text-right">
                      <?= formatNumber($saham['pbv'], 2); ?>
                    </td>


                    <!-- Aksi -->
                    <td class="px-6 py-4">

                      <div class="flex items-center justify-center gap-2">


                        <!-- Edit -->
                        <a
                          href="edit.php?id=<?= e($saham['id_saham']); ?>"
                          class="rounded-lg border border-gray-300 px-3 py-2
                                                           text-xs font-medium text-gray-700
                                                           hover:bg-gray-100 transition">
                          Edit
                        </a>


                        <!-- Hapus -->
                        <form
                          action="hapus.php"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data saham ini?');">

                          <input
                            type="hidden"
                            name="id_saham"
                            value="<?= e($saham['id_saham']); ?>">

                          <button
                            type="submit"
                            class="rounded-lg border border-red-300 px-3 py-2
                                                               text-xs font-medium text-red-600
                                                               hover:bg-red-50 transition">
                            Hapus
                          </button>

                        </form>


                      </div>

                    </td>

                  </tr>

                <?php endforeach; ?>

              </tbody>

            </table>

          </div>


        <?php else: ?>


          <!-- Jika Belum Ada Data -->
          <div class="px-6 py-16 text-center">

            <p class="text-gray-500">
              Belum ada data saham.
            </p>

            <a
              href="tambah.php"
              class="inline-block mt-4 text-sm font-medium
                                   text-black hover:underline">
              Tambahkan data saham
            </a>

          </div>


        <?php endif; ?>


      </div>


      <!-- Kembali -->
      <div class="mt-6">

        <a
          href="../dashboard/index.php"
          class="text-sm text-gray-500 hover:text-black">
          ← Kembali ke Dashboard
        </a>

      </div>


    </div>

  </main>

</div>


<?php

// Footer
require_once '../../includes/footer.php';

?>