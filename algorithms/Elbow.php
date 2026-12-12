<?php

/*
|--------------------------------------------------------------------------
| Fungsi Euclidean Distance untuk Elbow
|--------------------------------------------------------------------------
*/

function euclideanDistanceElbow($data1, $data2)
{
  $per = $data1[0] - $data2[0];

  $pbv = $data1[1] - $data2[1];

  return sqrt(
    ($per * $per) +
      ($pbv * $pbv)
  );
}


/*
|--------------------------------------------------------------------------
| K-Means sederhana untuk menghitung SSE
|--------------------------------------------------------------------------
*/

function calculateSSE($data, $k, $maxIteration = 100)
{
  $jumlahData = count($data);


  /*
    |--------------------------------------------------------------------------
    | Validasi jumlah data
    |--------------------------------------------------------------------------
    */

  if ($jumlahData < $k || $k <= 0) {

    return null;
  }


  /*
    |--------------------------------------------------------------------------
    | Inisialisasi centroid awal
    |--------------------------------------------------------------------------
    |
    | Centroid awal menggunakan beberapa data
    | yang tersebar dari dataset.
    |
    */

  $centroids = [];

  for ($i = 0; $i < $k; $i++) {

    $index = (int) floor(
      ($i * ($jumlahData - 1)) / ($k - 1)
    );

    $centroids[] = [

      (float) $data[$index]['per_normalisasi'],

      (float) $data[$index]['pbv_normalisasi']

    ];
  }


  /*
    |--------------------------------------------------------------------------
    | Variabel cluster
    |--------------------------------------------------------------------------
    */

  $clusters = array_fill(
    0,
    $jumlahData,
    0
  );


  /*
    |--------------------------------------------------------------------------
    | Proses K-Means sederhana
    |--------------------------------------------------------------------------
    */

  for (
    $iteration = 0;
    $iteration < $maxIteration;
    $iteration++
  ) {

    $perubahan = false;


    /*
        |--------------------------------------------------------------------------
        | Assignment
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

        $jarak = euclideanDistanceElbow(
          $point,
          $centroids[$j]
        );


        if ($jarak < $jarakTerdekat) {

          $jarakTerdekat = $jarak;

          $clusterTerdekat = $j;
        }
      }


      if ($clusters[$i] !== $clusterTerdekat) {

        $clusters[$i] = $clusterTerdekat;

        $perubahan = true;
      }
    }


    /*
        |--------------------------------------------------------------------------
        | Update centroid
        |--------------------------------------------------------------------------
        */

    $jumlahAnggota = array_fill(
      0,
      $k,
      0
    );

    $totalPer = array_fill(
      0,
      $k,
      0
    );

    $totalPBV = array_fill(
      0,
      $k,
      0
    );


    for ($i = 0; $i < $jumlahData; $i++) {

      $cluster =
        $clusters[$i];


      $totalPer[$cluster] +=
        (float) $data[$i]['per_normalisasi'];


      $totalPBV[$cluster] +=
        (float) $data[$i]['pbv_normalisasi'];


      $jumlahAnggota[$cluster]++;
    }


    for ($j = 0; $j < $k; $j++) {

      if ($jumlahAnggota[$j] > 0) {

        $centroids[$j] = [

          $totalPer[$j] /
            $jumlahAnggota[$j],

          $totalPBV[$j] /
            $jumlahAnggota[$j]

        ];
      }
    }


    /*
        |--------------------------------------------------------------------------
        | Cek konvergensi
        |--------------------------------------------------------------------------
        */

    if (!$perubahan) {

      break;
    }
  }


  /*
    |--------------------------------------------------------------------------
    | Hitung SSE
    |--------------------------------------------------------------------------
    */

  $sse = 0;


  for ($i = 0; $i < $jumlahData; $i++) {

    $cluster =
      $clusters[$i];


    $point = [

      (float) $data[$i]['per_normalisasi'],

      (float) $data[$i]['pbv_normalisasi']

    ];


    $jarak = euclideanDistanceElbow(
      $point,
      $centroids[$cluster]
    );


    $sse += ($jarak * $jarak);
  }


  return $sse;
}
