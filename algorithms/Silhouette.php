<?php

/**
 * Menghitung Euclidean Distance
 */
function euclideanDistanceSilhouette($point1, $point2)
{
  $selisihPER =
    $point1[0] - $point2[0];

  $selisihPBV =
    $point1[1] - $point2[1];

  return sqrt(
    ($selisihPER * $selisihPER) +
      ($selisihPBV * $selisihPBV)
  );
}


/**
 * Menghitung Silhouette Coefficient
 */
function calculateSilhouette($clusters)
{
  $hasilSilhouette = [];


  /*
    |--------------------------------------------------------------------------
    | Hitung Silhouette setiap data
    |--------------------------------------------------------------------------
    */

  foreach ($clusters as $idCluster => $anggotaCluster) {

    foreach ($anggotaCluster as $index => $data) {

      $point = $data['point'];


      /*
            |--------------------------------------------------------------------------
            | a(i)
            |--------------------------------------------------------------------------
            |
            | Rata-rata jarak data terhadap data lain
            | dalam cluster yang sama.
            |
            */

      $jarakDalamCluster = [];

      foreach ($anggotaCluster as $indexLain => $dataLain) {

        if ($index === $indexLain) {
          continue;
        }

        $jarakDalamCluster[] =
          euclideanDistanceSilhouette(
            $point,
            $dataLain['point']
          );
      }


      if (count($jarakDalamCluster) > 0) {

        $a =
          array_sum($jarakDalamCluster)
          /
          count($jarakDalamCluster);
      } else {

        /*
                | Jika cluster hanya memiliki satu data,
                | maka a(i) = 0.
                */

        $a = 0;
      }


      /*
            |--------------------------------------------------------------------------
            | b(i)
            |--------------------------------------------------------------------------
            |
            | Jarak rata-rata minimum terhadap cluster lain.
            |
            */

      $rataRataClusterLain = [];


      foreach ($clusters as $idClusterLain => $clusterLain) {

        if ($idClusterLain == $idCluster) {
          continue;
        }


        if (count($clusterLain) === 0) {
          continue;
        }


        $jarakKeClusterLain = [];


        foreach ($clusterLain as $dataLain) {

          $jarakKeClusterLain[] =
            euclideanDistanceSilhouette(
              $point,
              $dataLain['point']
            );
        }


        $rataRataClusterLain[] =
          array_sum($jarakKeClusterLain)
          /
          count($jarakKeClusterLain);
      }


      if (count($rataRataClusterLain) > 0) {

        $b =
          min($rataRataClusterLain);
      } else {

        $b = 0;
      }


      /*
            |--------------------------------------------------------------------------
            | Silhouette
            |--------------------------------------------------------------------------
            |
            | s(i) = (b(i) - a(i)) / max(a(i), b(i))
            |
            */

      $maksimum =
        max($a, $b);


      if ($maksimum == 0) {

        $silhouette = 0;
      } else {

        $silhouette =
          ($b - $a)
          /
          $maksimum;
      }


      $hasilSilhouette[] = [

        'kode_saham' =>
        $data['kode_saham'],

        'nama_perusahaan' =>
        $data['nama_perusahaan'],

        'cluster' =>
        $idCluster,

        'a' =>
        $a,

        'b' =>
        $b,

        'silhouette' =>
        $silhouette

      ];
    }
  }


  /*
    |--------------------------------------------------------------------------
    | Hitung rata-rata Silhouette
    |--------------------------------------------------------------------------
    */

  if (count($hasilSilhouette) > 0) {

    $totalSilhouette =
      array_sum(
        array_column(
          $hasilSilhouette,
          'silhouette'
        )
      );

    $nilaiSilhouette =
      $totalSilhouette
      /
      count($hasilSilhouette);
  } else {

    $nilaiSilhouette = null;
  }


  /*
    |--------------------------------------------------------------------------
    | Tentukan interpretasi
    |--------------------------------------------------------------------------
    */

  $interpretasi = '';

  if ($nilaiSilhouette !== null) {

    if ($nilaiSilhouette >= 0.70) {

      $interpretasi =
        'Struktur clustering sangat baik.';
    } elseif ($nilaiSilhouette >= 0.50) {

      $interpretasi =
        'Struktur clustering cukup baik.';
    } elseif ($nilaiSilhouette >= 0.25) {

      $interpretasi =
        'Struktur clustering masih perlu diperhatikan.';
    } else {

      $interpretasi =
        'Struktur clustering kurang baik.';
    }
  }


  /*
    |--------------------------------------------------------------------------
    | Return hasil
    |--------------------------------------------------------------------------
    */

  return [

    'hasilSilhouette' =>
    $hasilSilhouette,

    'nilaiSilhouette' =>
    $nilaiSilhouette,

    'interpretasi' =>
    $interpretasi

  ];
}
