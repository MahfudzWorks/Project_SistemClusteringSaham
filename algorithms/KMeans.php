<?php

// Hitung jarak Euclidean antara titik [PER, PBV] dan centroid
function hitungJarakKMeans($point, $centroid)
{
  $selisihPER = $point[0] - $centroid[0];
  $selisihPBV = $point[1] - $centroid[1];

  return sqrt(($selisihPER * $selisihPER) + ($selisihPBV * $selisihPBV));
}

// Jalankan K-Means clustering untuk data saham ternormalisasi
function kMeansClustering($data, $k, $maxIteration = 100)
{
  $jumlahData = count($data);

  // Validasi kosong atau jumlah cluster tidak memenuhi syarat
  if ($jumlahData === 0 || $k < 2 || $jumlahData < $k) {
    return [
      'centroids' => [],
      'clusterAnggota' => [],
      'iteration' => 0,
    ];
  }

  // Ambil centroid awal yang tersebar pada dataset
  $centroids = [];
  for ($i = 0; $i < $k; $i++) {
    $index = (int) floor(($i * ($jumlahData - 1)) / ($k - 1));

    $centroids[$i] = [
      (float) $data[$index]['per_normalisasi'],
      (float) $data[$index]['pbv_normalisasi'],
    ];
  }

  $clusterAnggota = array_fill(0, $jumlahData, 0);
  $iteration = 0;

  while ($iteration < $maxIteration) {
    $iteration++;
    $centroidsLama = $centroids;

    // Assign tiap data ke centroid terdekat
    for ($i = 0; $i < $jumlahData; $i++) {
      $point = [
        (float) $data[$i]['per_normalisasi'],
        (float) $data[$i]['pbv_normalisasi'],
      ];

      $jarakTerdekat = PHP_FLOAT_MAX;
      $clusterTerdekat = 0;

      for ($j = 0; $j < $k; $j++) {
        $jarak = hitungJarakKMeans($point, $centroids[$j]);

        if ($jarak < $jarakTerdekat) {
          $jarakTerdekat = $jarak;
          $clusterTerdekat = $j;
        }
      }

      $clusterAnggota[$i] = $clusterTerdekat;
    }

    // Hitung jumlah anggota per cluster
    $jumlahAnggota = array_fill(0, $k, 0);
    for ($i = 0; $i < $jumlahData; $i++) {
      $jumlahAnggota[$clusterAnggota[$i]]++;
    }

    // Pindahkan centroid cluster kosong ke data yang paling jauh dari centroid terdekatnya
    for ($j = 0; $j < $k; $j++) {
      if ($jumlahAnggota[$j] > 0) {
        continue;
      }

      $jarakTerjauh = -1;
      $indexDataTerjauh = 0;

      for ($i = 0; $i < $jumlahData; $i++) {
        $point = [
          (float) $data[$i]['per_normalisasi'],
          (float) $data[$i]['pbv_normalisasi'],
        ];

        $jarakTerdekatPoint = PHP_FLOAT_MAX;
        for ($c = 0; $c < $k; $c++) {
          if ($c == $j) {
            continue;
          }

          $jarak = hitungJarakKMeans($point, $centroids[$c]);
          if ($jarak < $jarakTerdekatPoint) {
            $jarakTerdekatPoint = $jarak;
          }
        }

        if ($jarakTerdekatPoint > $jarakTerjauh) {
          $jarakTerjauh = $jarakTerdekatPoint;
          $indexDataTerjauh = $i;
        }
      }

      $centroids[$j] = [
        (float) $data[$indexDataTerjauh]['per_normalisasi'],
        (float) $data[$indexDataTerjauh]['pbv_normalisasi'],
      ];
    }

    // Hitung ulang centroid dari rata-rata anggota cluster
    $totalPER = array_fill(0, $k, 0);
    $totalPBV = array_fill(0, $k, 0);
    $jumlahAnggota = array_fill(0, $k, 0);

    for ($i = 0; $i < $jumlahData; $i++) {
      $cluster = $clusterAnggota[$i];
      $totalPER[$cluster] += (float) $data[$i]['per_normalisasi'];
      $totalPBV[$cluster] += (float) $data[$i]['pbv_normalisasi'];
      $jumlahAnggota[$cluster]++;
    }

    for ($j = 0; $j < $k; $j++) {
      if ($jumlahAnggota[$j] > 0) {
        $centroids[$j] = [
          $totalPER[$j] / $jumlahAnggota[$j],
          $totalPBV[$j] / $jumlahAnggota[$j],
        ];
      }
    }

    // Cek konvergensi berdasarkan pergeseran centroid
    $berubah = false;
    for ($j = 0; $j < $k; $j++) {
      if (hitungJarakKMeans($centroidsLama[$j], $centroids[$j]) > 0.000001) {
        $berubah = true;
        break;
      }
    }

    if (!$berubah) {
      break;
    }
  }

  // Assignment akhir agar label cluster sinkron dengan centroid terakhir
  for ($i = 0; $i < $jumlahData; $i++) {
    $point = [
      (float) $data[$i]['per_normalisasi'],
      (float) $data[$i]['pbv_normalisasi'],
    ];

    $jarakTerdekat = PHP_FLOAT_MAX;
    $clusterTerdekat = 0;

    for ($j = 0; $j < $k; $j++) {
      $jarak = hitungJarakKMeans($point, $centroids[$j]);

      if ($jarak < $jarakTerdekat) {
        $jarakTerdekat = $jarak;
        $clusterTerdekat = $j;
      }
    }

    $clusterAnggota[$i] = $clusterTerdekat;
  }

  return [
    'centroids' => $centroids,
    'clusterAnggota' => $clusterAnggota,
    'iteration' => $iteration,
  ];
}
