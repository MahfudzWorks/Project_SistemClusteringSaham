<?php

// Hitung jarak Euclidean antar dua titik [PER, PBV]
function euclideanDistanceDBI($point1, $point2)
{
  $selisihPER = $point1[0] - $point2[0];
  $selisihPBV = $point1[1] - $point2[1];

  return sqrt(($selisihPER * $selisihPER) + ($selisihPBV * $selisihPBV));
}

// Hitung Davies-Bouldin Index dari struktur $clusters[id_cluster][] = ['kode_saham', 'nama_perusahaan', 'point' => [PER, PBV]]
function calculateDaviesBouldin($clusters)
{
  // Hitung centroid tiap cluster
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
        $totalPBV / $jumlahAnggota,
      ];
    }
  }

  // Hitung scatter S(i): rata-rata jarak anggota ke centroid cluster-nya
  $scatter = [];

  foreach ($clusters as $idCluster => $anggota) {
    $jumlahAnggota = count($anggota);

    if ($jumlahAnggota === 0) {
      continue;
    }

    $totalJarak = 0;

    foreach ($anggota as $data) {
      $totalJarak += euclideanDistanceDBI($data['point'], $centroids[$idCluster]);
    }

    $scatter[$idCluster] = $totalJarak / $jumlahAnggota;
  }

  // Hitung rasio R(i,j) = (S(i) + S(j)) / M(i,j) dan ambil maksimumnya per cluster
  $dbiPerCluster = [];
  $totalDBI = 0;
  $jumlahClusterValid = count($centroids);

  if ($jumlahClusterValid >= 2) {
    foreach ($centroids as $clusterA => $centroidA) {
      $nilaiTerbesar = 0;

      foreach ($centroids as $clusterB => $centroidB) {
        // Lewati perbandingan dengan cluster yang sama
        if ($clusterA == $clusterB) {
          continue;
        }

        // Jarak antar centroid M(i,j)
        $jarakCentroid = euclideanDistanceDBI($centroidA, $centroidB);

        // Cegah pembagian dengan nol jika dua centroid berimpit
        if ($jarakCentroid == 0) {
          continue;
        }

        $nilaiRasio = ($scatter[$clusterA] + $scatter[$clusterB]) / $jarakCentroid;

        if ($nilaiRasio > $nilaiTerbesar) {
          $nilaiTerbesar = $nilaiRasio;
        }
      }

      $dbiPerCluster[$clusterA] = $nilaiTerbesar;
      $totalDBI += $nilaiTerbesar;
    }

    // Rata-rata R(i) sebagai nilai akhir DBI
    $nilaiDBI = $totalDBI / $jumlahClusterValid;
  } else {
    $nilaiDBI = null;
  }

  return [
    'centroids' => $centroids,
    'scatter' => $scatter,
    'dbiPerCluster' => $dbiPerCluster,
    'nilaiDBI' => $nilaiDBI,
  ];
}
