<?php

/**
 * Menghitung Euclidean Distance
 */
function euclideanDistanceDBI($point1, $point2)
{
  $selisihPER = $point1[0] - $point2[0];
  $selisihPBV = $point1[1] - $point2[1];

  return sqrt(
    ($selisihPER * $selisihPER) +
      ($selisihPBV * $selisihPBV)
  );
}


/**
 * Menghitung Davies-Bouldin Index
 *
 * $clusters:
 * [
 *     id_cluster => [
 *         [
 *             'kode_saham' => ...,
 *             'nama_perusahaan' => ...,
 *             'point' => [PER, PBV]
 *         ],
 *         ...
 *     ]
 * ]
 */
function calculateDaviesBouldin($clusters)
{
  /*
    |--------------------------------------------------------------------------
    | Hitung centroid setiap cluster
    |--------------------------------------------------------------------------
    */

  $centroids = [];

  foreach ($clusters as $idCluster => $anggota) {

    $totalPER = 0;
    $totalPBV = 0;

    $jumlahAnggota = count($anggota);

    foreach ($anggota as $data) {

      $totalPER += $data['point'][0];
      $totalPBV += $data['point'][1];
    }

    if ($jumlahAnggota > 0) {

      $centroids[$idCluster] = [
        $totalPER / $jumlahAnggota,
        $totalPBV / $jumlahAnggota
      ];
    }
  }


  /*
    |--------------------------------------------------------------------------
    | Hitung Scatter / S(i)
    |--------------------------------------------------------------------------
    |
    | S(i) = rata-rata jarak data terhadap centroid cluster
    |
    */

  $scatter = [];

  foreach ($clusters as $idCluster => $anggota) {

    $jumlahAnggota = count($anggota);

    if ($jumlahAnggota === 0) {
      continue;
    }

    $totalJarak = 0;

    foreach ($anggota as $data) {

      $totalJarak += euclideanDistanceDBI(
        $data['point'],
        $centroids[$idCluster]
      );
    }

    $scatter[$idCluster] =
      $totalJarak / $jumlahAnggota;
  }


  /*
    |--------------------------------------------------------------------------
    | Hitung Davies-Bouldin Index
    |--------------------------------------------------------------------------
    */

  $dbiPerCluster = [];

  $totalDBI = 0;

  $jumlahClusterValid = count($centroids);


  if ($jumlahClusterValid >= 2) {

    foreach ($centroids as $clusterA => $centroidA) {

      $nilaiTerbesar = 0;


      foreach ($centroids as $clusterB => $centroidB) {

        /*
                | Cluster yang sama tidak dibandingkan
                */
        if ($clusterA == $clusterB) {
          continue;
        }


        /*
                | Jarak antar centroid
                */
        $jarakCentroid = euclideanDistanceDBI(
          $centroidA,
          $centroidB
        );


        /*
                | Hindari pembagian dengan nol
                */
        if ($jarakCentroid == 0) {
          continue;
        }


        /*
                | R(i,j)
                |
                | R(i,j) =
                | (S(i) + S(j)) / M(i,j)
                */
        $nilaiRasio =
          (
            $scatter[$clusterA]
            +
            $scatter[$clusterB]
          )
          /
          $jarakCentroid;


        /*
                | Ambil nilai R terbesar
                */
        if ($nilaiRasio > $nilaiTerbesar) {

          $nilaiTerbesar = $nilaiRasio;
        }
      }


      /*
            | R(i) = nilai maksimum R(i,j)
            */
      $dbiPerCluster[$clusterA] =
        $nilaiTerbesar;


      $totalDBI += $nilaiTerbesar;
    }


    /*
        | DBI = rata-rata R(i)
        */
    $nilaiDBI =
      $totalDBI / $jumlahClusterValid;
  } else {

    $nilaiDBI = null;
  }


  /*
    |--------------------------------------------------------------------------
    | Return hasil
    |--------------------------------------------------------------------------
    */

  return [
    'centroids' => $centroids,
    'scatter' => $scatter,
    'dbiPerCluster' => $dbiPerCluster,
    'nilaiDBI' => $nilaiDBI
  ];
}
