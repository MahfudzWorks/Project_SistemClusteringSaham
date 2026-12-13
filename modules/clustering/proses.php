<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/KMeans.php';

requireLogin();

$basePath = '../../';

/*
|--------------------------------------------------------------------------
| Helper tampilan pesan proses jika gagal/validasi tidak terpenuhi
|--------------------------------------------------------------------------
*/
function renderProcessError(string $title, string $message, string $backUrl = 'index.php'): void
{
  global $pageTitle, $basePath;
  $pageTitle = $title;

  require_once '../../includes/header.php';
?>
  <div class="flex min-h-screen bg-slate-50 text-slate-800">
    <?php require_once '../../includes/sidebar.php'; ?>

    <main class="flex-1 min-w-0">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs">
          <div class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200/70 mb-4">
            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
            K-Means Process Notice
          </div>

          <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            <?= e($title); ?>
          </h1>

          <p class="text-sm sm:text-base text-slate-500 mt-2 leading-relaxed">
            <?= e($message); ?>
          </p>

          <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-3">
            <a
              href="<?= e($backUrl); ?>"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
              ← Kembali ke K-Means
            </a>
          </div>
        </section>
      </div>
    </main>
  </div>
<?php
  require_once '../../includes/footer.php';
  exit;
}

/*
|--------------------------------------------------------------------------
| Pastikan request menggunakan POST
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('index.php');
}

/*
|--------------------------------------------------------------------------
| Ambil & validasi nilai K
|--------------------------------------------------------------------------
*/
$k = isset($_POST['k']) ? (int) $_POST['k'] : 3;

if ($k < 2) {
  $k = 2;
}

if ($k > 10) {
  $k = 10;
}

/*
|--------------------------------------------------------------------------
| Ambil data normalisasi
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

$data       = $stmt->fetchAll();
$jumlahData = count($data);

/*
|--------------------------------------------------------------------------
| Validasi jumlah data terhadap K
|--------------------------------------------------------------------------
*/
if ($jumlahData < 2) {
  renderProcessError(
    'Data belum mencukupi',
    'Minimal diperlukan 2 data saham yang telah dinormalisasi sebelum menjalankan K-Means Clustering.',
    '../normalisasi/index.php'
  );
}

if ($jumlahData < $k) {
  renderProcessError(
    'Jumlah data kurang dari nilai K',
    'Jumlah data saham ternormalisasi (' . $jumlahData . ') harus lebih banyak atau sama dengan nilai K (' . $k . ').',
    'index.php'
  );
}

/*
|--------------------------------------------------------------------------
| Proses K-Means
|--------------------------------------------------------------------------
*/
$hasilKMeans    = kMeansClustering($data, $k, 100);
$centroids      = $hasilKMeans['centroids'];
$clusterAnggota = $hasilKMeans['clusterAnggota'];
$iteration      = $hasilKMeans['iteration'];

/*
|--------------------------------------------------------------------------
| Simpan hasil ke database
|--------------------------------------------------------------------------
*/
$conn->beginTransaction();

try {
  $conn->exec("DELETE FROM hasil_cluster");
  $conn->exec("DELETE FROM cluster");

  $stmtCluster = $conn->prepare("
      INSERT INTO cluster
      (
          nama_cluster,
          keterangan
      )
      VALUES (?, ?)
  ");

  $idCluster = [];

  for ($j = 0; $j < $k; $j++) {
    $namaCluster = 'Cluster ' . $j;
    $keterangan  = 'Hasil pengelompokan K-Means';

    $stmtCluster->execute([
      $namaCluster,
      $keterangan
    ]);

    $idCluster[$j] = $conn->lastInsertId();
  }

  $stmtHasil = $conn->prepare("
      INSERT INTO hasil_cluster
      (
          id_saham,
          id_cluster
      )
      VALUES (?, ?)
  ");

  for ($i = 0; $i < $jumlahData; $i++) {
    $cluster = $clusterAnggota[$i];

    $stmtHasil->execute([
      $data[$i]['id_saham'],
      $idCluster[$cluster]
    ]);
  }

  $conn->commit();
} catch (PDOException $e) {
  if ($conn->inTransaction()) {
    $conn->rollBack();
  }

  renderProcessError(
    'Proses K-Means gagal',
    $e->getMessage(),
    'index.php'
  );
}

/*
|--------------------------------------------------------------------------
| Simpan hasil sementara ke session & redirect ke detail
|--------------------------------------------------------------------------
*/
$_SESSION['kmeans'] = [
  'k'               => $k,
  'iteration'       => $iteration,
  'centroids'       => $centroids,
  'cluster_anggota' => $clusterAnggota
];

redirect('detail.php');
