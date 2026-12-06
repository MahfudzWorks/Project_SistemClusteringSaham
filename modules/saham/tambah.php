<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireLogin();

$error = '';

$kode_saham = '';
$nama_perusahaan = '';
$per = '';
$pbv = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $kode_saham = strtoupper(trim($_POST['kode_saham'] ?? ''));
  $nama_perusahaan = trim($_POST['nama_perusahaan'] ?? '');
  $per = trim($_POST['per'] ?? '');
  $pbv = trim($_POST['pbv'] ?? '');


  // Validasi
  if (
    $kode_saham === '' ||
    $nama_perusahaan === '' ||
    $per === '' ||
    $pbv === ''
  ) {

    $error = 'Semua field wajib diisi.';
  } elseif (!is_numeric($per) || !is_numeric($pbv)) {

    $error = 'Nilai PER dan PBV harus berupa angka.';
  } else {

    // Cek kode saham
    $stmt = $conn->prepare("
            SELECT id_saham
            FROM saham
            WHERE kode_saham = ?
            LIMIT 1
        ");

    $stmt->execute([$kode_saham]);

    if ($stmt->fetch()) {

      $error = 'Kode saham tersebut sudah terdaftar.';
    } else {

      // Simpan data
      $stmt = $conn->prepare("
                INSERT INTO saham
                (
                    kode_saham,
                    nama_perusahaan,
                    per,
                    pbv
                )
                VALUES (?, ?, ?, ?)
            ");

      $stmt->execute([
        $kode_saham,
        $nama_perusahaan,
        $per,
        $pbv
      ]);


      // Kembali ke halaman data saham
      header('Location: index.php');
      exit;
    }
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Tambah Data Saham - StockCluster</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 min-h-screen">


  <!-- Navbar -->
  <nav class="bg-black text-white">

    <div class="max-w-7xl mx-auto px-6">

      <div class="h-16 flex items-center justify-between">

        <a
          href="../dashboard/index.php"
          class="text-lg font-semibold">
          StockCluster
        </a>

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
  <main class="max-w-3xl mx-auto px-6 py-8">


    <!-- Header -->
    <div class="mb-8">

      <h1 class="text-3xl font-bold text-gray-900">
        Tambah Data Saham
      </h1>

      <p class="text-gray-500 mt-2">
        Masukkan data saham yang akan digunakan dalam sistem clustering.
      </p>

    </div>


    <!-- Form Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">


      <?php if ($error): ?>

        <div class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3">

          <p class="text-sm text-red-700">
            <?= htmlspecialchars($error); ?>
          </p>

        </div>

      <?php endif; ?>


      <form method="POST" class="space-y-6">


        <!-- Kode Saham -->
        <div>

          <label
            for="kode_saham"
            class="block text-sm font-medium text-gray-700 mb-2">
            Kode Saham
          </label>

          <input
            type="text"
            name="kode_saham"
            id="kode_saham"
            value="<?= htmlspecialchars($kode_saham); ?>"
            placeholder="Contoh: BBCA"
            maxlength="10"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm uppercase outline-none
                               focus:border-black focus:ring-1 focus:ring-black">

          <p class="text-xs text-gray-400 mt-2">
            Masukkan kode saham sesuai kode yang digunakan di BEI.
          </p>

        </div>


        <!-- Nama Perusahaan -->
        <div>

          <label
            for="nama_perusahaan"
            class="block text-sm font-medium text-gray-700 mb-2">
            Nama Perusahaan
          </label>

          <input
            type="text"
            name="nama_perusahaan"
            id="nama_perusahaan"
            value="<?= htmlspecialchars($nama_perusahaan); ?>"
            placeholder="Contoh: Bank Central Asia Tbk"
            maxlength="255"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm outline-none
                               focus:border-black focus:ring-1 focus:ring-black">

        </div>


        <!-- PER -->
        <div>

          <label
            for="per"
            class="block text-sm font-medium text-gray-700 mb-2">
            Price Earning Ratio (PER)
          </label>

          <input
            type="number"
            name="per"
            id="per"
            value="<?= htmlspecialchars($per); ?>"
            placeholder="Contoh: 18.52"
            step="0.000001"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm outline-none
                               focus:border-black focus:ring-1 focus:ring-black">

          <p class="text-xs text-gray-400 mt-2">
            Masukkan nilai PER berdasarkan data penelitian.
          </p>

        </div>


        <!-- PBV -->
        <div>

          <label
            for="pbv"
            class="block text-sm font-medium text-gray-700 mb-2">
            Price to Book Value (PBV)
          </label>

          <input
            type="number"
            name="pbv"
            id="pbv"
            value="<?= htmlspecialchars($pbv); ?>"
            placeholder="Contoh: 3.21"
            step="0.000001"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm outline-none
                               focus:border-black focus:ring-1 focus:ring-black">

          <p class="text-xs text-gray-400 mt-2">
            Masukkan nilai PBV berdasarkan data penelitian.
          </p>

        </div>


        <!-- Buttons -->
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4">

          <a
            href="index.php"
            class="inline-flex items-center justify-center rounded-lg
                               border border-gray-300 px-5 py-3
                               text-sm font-medium text-gray-700
                               hover:bg-gray-100 transition">
            Batal
          </a>

          <button
            type="submit"
            class="inline-flex items-center justify-center rounded-lg
                               bg-black px-5 py-3
                               text-sm font-medium text-white
                               hover:bg-gray-800 transition">
            Simpan Data
          </button>

        </div>


      </form>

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