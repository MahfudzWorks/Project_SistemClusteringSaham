<?php

/*
|--------------------------------------------------------------------------
| Fungsi menghitung Euclidean Distance
|--------------------------------------------------------------------------
*/

function hitungJarakKMeans($point, $centroid)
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
| Fungsi K-Means Clustering
|--------------------------------------------------------------------------
*/

function kMeansClustering($data, $k, $maxIteration = 100)
{
  $jumlahData = count($data);

  /*
    |--------------------------------------------------------------------------
    | Validasi data
    |--------------------------------------------------------------------------
    */

  if ($jumlahData === 0) {

    return [
      'centroids' => [],
      'clusterAnggota' => [],
      'iteration' => 0
    ];
  }


  if ($k < 2 || $jumlahData < $k) {

    return [
      'centroids' => [],
      'clusterAnggota' => [],
      'iteration' => 0
    ];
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

  $iteration = 0;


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

        $jarak = hitungJarakKMeans(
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


          $jarak = hitungJarakKMeans(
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

      $jarakCentroid = hitungJarakKMeans(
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
    | Final Assignment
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

      $jarak = hitungJarakKMeans(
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
    | Return hasil K-Means
    |--------------------------------------------------------------------------
    */

  return [

    'centroids' => $centroids,

    'clusterAnggota' => $clusterAnggota,

    'iteration' => $iteration

  ];
}
