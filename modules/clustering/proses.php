```php
<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/KMeans.php';

requireLogin();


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
| Ambil nilai K
|--------------------------------------------------------------------------
*/

$k = isset($_POST['k'])
  ? (int) $_POST['k']
  : 3;

if ($k < 2) {
  $k = 2;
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

$data = $stmt->fetchAll();

$jumlahData = count($data);


/*
|--------------------------------------------------------------------------
| Validasi jumlah data
|--------------------------------------------------------------------------
*/

if ($jumlahData < $k) {

  die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>Data tidak mencukupi</h2>
            <p>Jumlah data saham harus lebih banyak atau sama dengan nilai K.</p>
            <a href='index.php'>Kembali</a>
        </div>
    ");
}

/*
|--------------------------------------------------------------------------
| Proses K-Means
|--------------------------------------------------------------------------
*/

$hasilKMeans = kMeansClustering(
  $data,
  $k,
  100
);

$centroids = $hasilKMeans['centroids'];

$clusterAnggota = $hasilKMeans['clusterAnggota'];

$iteration = $hasilKMeans['iteration'];

$conn->beginTransaction();

try {

  /*
    |--------------------------------------------------------------------------
    | Hapus hasil lama
    |--------------------------------------------------------------------------
    */

  $conn->exec("
        DELETE FROM hasil_cluster
    ");


  /*
    |--------------------------------------------------------------------------
    | Hapus cluster lama
    |--------------------------------------------------------------------------
    */

  $conn->exec("
        DELETE FROM cluster
    ");


  /*
    |--------------------------------------------------------------------------
    | Simpan cluster baru
    |--------------------------------------------------------------------------
    */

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

    $namaCluster =
      'Cluster ' . $j;

    $keterangan =
      'Hasil pengelompokan K-Means';


    $stmtCluster->execute([

      $namaCluster,

      $keterangan

    ]);


    $idCluster[$j] =
      $conn->lastInsertId();
  }


  /*
    |--------------------------------------------------------------------------
    | Simpan hasil setiap saham
    |--------------------------------------------------------------------------
    */

  $stmtHasil = $conn->prepare("
        INSERT INTO hasil_cluster
        (
            id_saham,
            id_cluster
        )
        VALUES (?, ?)
    ");


  for ($i = 0; $i < $jumlahData; $i++) {

    $cluster =
      $clusterAnggota[$i];


    $stmtHasil->execute([

      $data[$i]['id_saham'],

      $idCluster[$cluster]

    ]);
  }


  $conn->commit();
} catch (PDOException $e) {

  $conn->rollBack();

  die("
        <div style='font-family: Arial; padding: 40px;'>

            <h2>Proses K-Means gagal</h2>

            <p>" . e($e->getMessage()) . "</p>

            <a href='index.php'>
                Kembali
            </a>

        </div>
    ");
}


/*
|--------------------------------------------------------------------------
| Simpan hasil sementara ke session
|--------------------------------------------------------------------------
*/

$_SESSION['kmeans'] = [

  'k' => $k,

  'iteration' => $iteration,

  'centroids' => $centroids,

  'cluster_anggota' => $clusterAnggota

];


/*
|--------------------------------------------------------------------------
| Redirect ke detail
|--------------------------------------------------------------------------
*/

redirect('detail.php');
