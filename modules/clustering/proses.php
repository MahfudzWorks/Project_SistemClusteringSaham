```php
<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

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
| Fungsi menghitung Euclidean Distance
|--------------------------------------------------------------------------
*/

function hitungJarak($point, $centroid)
{
  $selisihPER =
    $point[0] - $centroid[0];

  $selisihPBV =
    $point[1] - $centroid[1];

  return sqrt(
    ($selisihPER * $selisihPER) +
      ($selisihPBV * $selisihPBV)
  );
}


/*
|--------------------------------------------------------------------------
| Inisialisasi centroid awal
|--------------------------------------------------------------------------
|
| Centroid awal diambil dari beberapa data yang posisinya
| tersebar pada dataset.
|
*/

$centroids = [];

for ($i = 0; $i < $k; $i++) {

  $index = (int) floor(
    ($i * ($jumlahData - 1)) / ($k - 1)
  );

  $centroids[$i] = [

    (float) $data[$index]['per_normalisasi'],

    (float) $data[$index]['pbv_normalisasi']

  ];
}


/*
|--------------------------------------------------------------------------
| Variabel proses
|--------------------------------------------------------------------------
*/

$clusterAnggota = array_fill(
  0,
  $jumlahData,
  0
);

$maxIteration = 100;

$iteration = 0;

$centroidsLama = [];


/*
|--------------------------------------------------------------------------
| Proses K-Means
|--------------------------------------------------------------------------
*/

while ($iteration < $maxIteration) {

  $iteration++;


  /*
    |--------------------------------------------------------------------------
    | Simpan centroid sebelumnya
    |--------------------------------------------------------------------------
    */

  $centroidsLama = $centroids;


  /*
    |--------------------------------------------------------------------------
    | STEP 1
    | Menentukan cluster setiap data
    |--------------------------------------------------------------------------
    */

  for ($i = 0; $i < $jumlahData; $i++) {

    $point = [

      (float) $data[$i]['per_normalisasi'],

      (float) $data[$i]['pbv_normalisasi']

    ];


    $jarakTerdekat = PHP_FLOAT_MAX;

    $clusterTerdekat = 0;


    for ($j = 0; $j < $k; $j++) {

      $jarak = hitungJarak(
        $point,
        $centroids[$j]
      );


      if ($jarak < $jarakTerdekat) {

        $jarakTerdekat = $jarak;

        $clusterTerdekat = $j;
      }
    }


    $clusterAnggota[$i] = $clusterTerdekat;
  }


  /*
    |--------------------------------------------------------------------------
    | Hitung jumlah anggota setiap cluster
    |--------------------------------------------------------------------------
    */

  $jumlahAnggota = array_fill(
    0,
    $k,
    0
  );


  for ($i = 0; $i < $jumlahData; $i++) {

    $cluster =
      $clusterAnggota[$i];

    $jumlahAnggota[$cluster]++;
  }


  /*
    |--------------------------------------------------------------------------
    | STEP 2
    | Tangani cluster yang kosong
    |--------------------------------------------------------------------------
    |
    | Jika ada cluster tanpa anggota, centroid cluster tersebut
    | akan dipindahkan ke data yang paling jauh dari centroid
    | terdekatnya.
    |
    */

  for ($j = 0; $j < $k; $j++) {

    if ($jumlahAnggota[$j] > 0) {
      continue;
    }


    $jarakTerjauh = -1;

    $indexDataTerjauh = 0;


    for ($i = 0; $i < $jumlahData; $i++) {

      $point = [

        (float) $data[$i]['per_normalisasi'],

        (float) $data[$i]['pbv_normalisasi']

      ];


      $jarakTerdekatPoint = PHP_FLOAT_MAX;


      for ($c = 0; $c < $k; $c++) {

        if ($c == $j) {
          continue;
        }


        $jarak = hitungJarak(
          $point,
          $centroids[$c]
        );


        if ($jarak < $jarakTerdekatPoint) {

          $jarakTerdekatPoint = $jarak;
        }
      }


      if ($jarakTerdekatPoint > $jarakTerjauh) {

        $jarakTerjauh =
          $jarakTerdekatPoint;

        $indexDataTerjauh =
          $i;
      }
    }


    /*
        |--------------------------------------------------------------------------
        | Gunakan data terjauh sebagai centroid baru
        |--------------------------------------------------------------------------
        */

    $centroids[$j] = [

      (float) $data[$indexDataTerjauh]['per_normalisasi'],

      (float) $data[$indexDataTerjauh]['pbv_normalisasi']

    ];
  }


  /*
    |--------------------------------------------------------------------------
    | STEP 3
    | Hitung centroid baru berdasarkan anggota cluster
    |--------------------------------------------------------------------------
    */

  $totalPER = array_fill(
    0,
    $k,
    0
  );

  $totalPBV = array_fill(
    0,
    $k,
    0
  );

  $jumlahAnggota = array_fill(
    0,
    $k,
    0
  );


  for ($i = 0; $i < $jumlahData; $i++) {

    $cluster =
      $clusterAnggota[$i];


    $totalPER[$cluster] +=
      (float) $data[$i]['per_normalisasi'];


    $totalPBV[$cluster] +=
      (float) $data[$i]['pbv_normalisasi'];


    $jumlahAnggota[$cluster]++;
  }


  for ($j = 0; $j < $k; $j++) {

    if ($jumlahAnggota[$j] > 0) {

      $centroids[$j] = [

        $totalPER[$j] /
          $jumlahAnggota[$j],

        $totalPBV[$j] /
          $jumlahAnggota[$j]

      ];
    }
  }


  /*
    |--------------------------------------------------------------------------
    | STEP 4
    | Cek perubahan centroid
    |--------------------------------------------------------------------------
    */

  $berubah = false;


  for ($j = 0; $j < $k; $j++) {

    $jarakCentroid = hitungJarak(
      $centroidsLama[$j],
      $centroids[$j]
    );


    if ($jarakCentroid > 0.000001) {

      $berubah = true;

      break;
    }
  }


  /*
    |--------------------------------------------------------------------------
    | Jika centroid tidak berubah,
    | proses K-Means selesai.
    |--------------------------------------------------------------------------
    */

  if (!$berubah) {

    break;
  }
}


/*
|--------------------------------------------------------------------------
| Pastikan assignment terakhir sesuai centroid akhir
|--------------------------------------------------------------------------
|
| Setelah centroid stabil, lakukan satu kali assignment ulang
| agar hasil cluster benar-benar sesuai centroid terakhir.
|
*/

for ($i = 0; $i < $jumlahData; $i++) {

  $point = [

    (float) $data[$i]['per_normalisasi'],

    (float) $data[$i]['pbv_normalisasi']

  ];


  $jarakTerdekat = PHP_FLOAT_MAX;

  $clusterTerdekat = 0;


  for ($j = 0; $j < $k; $j++) {

    $jarak = hitungJarak(
      $point,
      $centroids[$j]
    );


    if ($jarak < $jarakTerdekat) {

      $jarakTerdekat = $jarak;

      $clusterTerdekat = $j;
    }
  }


  $clusterAnggota[$i] =
    $clusterTerdekat;
}


/*
|--------------------------------------------------------------------------
| Hapus hasil clustering sebelumnya
|--------------------------------------------------------------------------
*/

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
