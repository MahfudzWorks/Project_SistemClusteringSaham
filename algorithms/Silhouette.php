<?php

// Hitung jarak Euclidean antar dua titik [PER, PBV] untuk Silhouette
function euclideanDistanceSilhouette($point1, $point2)
{
  $selisihPER = $point1[0] - $point2[0];
  $selisihPBV = $point1[1] - $point2[1];

  return sqrt(($selisihPER * $selisihPER) + ($selisihPBV * $selisihPBV));
}

// Hitung Silhouette Coefficient per data dan rata-rata keseluruhannya
function calculateSilhouette($clusters)
{
  $hasilSilhouette = [];

  foreach ($clusters as $idCluster => $anggotaCluster) {
    foreach ($anggotaCluster as $index => $data) {
      $point = $data['point'];

      // a(i): rata-rata jarak ke anggota lain dalam cluster yang sama
      $jarakDalamCluster = [];
      foreach ($anggotaCluster as $indexLain => $dataLain) {
        if ($index === $indexLain) {
          continue;
        }

        $jarakDalamCluster[] = euclideanDistanceSilhouette($point, $dataLain['point']);
      }

      // Cluster berisi 1 data diberi a(i) = 0
      $a = count($jarakDalamCluster) > 0
        ? array_sum($jarakDalamCluster) / count($jarakDalamCluster)
        : 0;

      // b(i): jarak rata-rata minimum ke cluster lain
      $rataRataClusterLain = [];
      foreach ($clusters as $idClusterLain => $clusterLain) {
        if ($idClusterLain == $idCluster || count($clusterLain) === 0) {
          continue;
        }

        $jarakKeClusterLain = [];
        foreach ($clusterLain as $dataLain) {
          $jarakKeClusterLain[] = euclideanDistanceSilhouette($point, $dataLain['point']);
        }

        $rataRataClusterLain[] = array_sum($jarakKeClusterLain) / count($jarakKeClusterLain);
      }

      $b = count($rataRataClusterLain) > 0
        ? min($rataRataClusterLain)
        : 0;

      // s(i) = (b(i) - a(i)) / max(a(i), b(i))
      $maksimum = max($a, $b);
      $silhouette = ($maksimum == 0) ? 0 : ($b - $a) / $maksimum;

      $hasilSilhouette[] = [
        'kode_saham' => $data['kode_saham'],
        'nama_perusahaan' => $data['nama_perusahaan'],
        'cluster' => $idCluster,
        'a' => $a,
        'b' => $b,
        'silhouette' => $silhouette,
      ];
    }
  }

  // Rata-rata skor Silhouette seluruh data
  if (count($hasilSilhouette) > 0) {
    $totalSilhouette = array_sum(array_column($hasilSilhouette, 'silhouette'));
    $nilaiSilhouette = $totalSilhouette / count($hasilSilhouette);
  } else {
    $nilaiSilhouette = null;
  }

  // Interpretasi kualitas cluster
  $interpretasi = '';
  if ($nilaiSilhouette !== null) {
    if ($nilaiSilhouette >= 0.70) {
      $interpretasi = 'Struktur clustering sangat baik.';
    } elseif ($nilaiSilhouette >= 0.50) {
      $interpretasi = 'Struktur clustering cukup baik.';
    } elseif ($nilaiSilhouette >= 0.25) {
      $interpretasi = 'Struktur clustering masih perlu diperhatikan.';
    } else {
      $interpretasi = 'Struktur clustering kurang baik.';
    }
  }

  return [
    'hasilSilhouette' => $hasilSilhouette,
    'nilaiSilhouette' => $nilaiSilhouette,
    'interpretasi' => $interpretasi,
  ];
}
