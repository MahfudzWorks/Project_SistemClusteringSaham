<?php

// Normalisasi Min-Max untuk PER dan PBV; jika min == max hasilnya 0
function normalizeMinMax($dataSaham)
{
  if (count($dataSaham) === 0) {
    return [
      'data' => [],
      'minPER' => null,
      'maxPER' => null,
      'minPBV' => null,
      'maxPBV' => null,
    ];
  }

  // Ambil nilai mentah PER dan PBV
  $nilaiPER = array_column($dataSaham, 'per');
  $nilaiPBV = array_column($dataSaham, 'pbv');

  // Cari batas bawah dan atas tiap metrik
  $minPER = min($nilaiPER);
  $maxPER = max($nilaiPER);
  $minPBV = min($nilaiPBV);
  $maxPBV = max($nilaiPBV);

  $dataNormalisasi = [];

  foreach ($dataSaham as $saham) {
    // Normalisasi PER
    $perNormalisasi = ($maxPER == $minPER)
      ? 0
      : ($saham['per'] - $minPER) / ($maxPER - $minPER);

    // Normalisasi PBV
    $pbvNormalisasi = ($maxPBV == $minPBV)
      ? 0
      : ($saham['pbv'] - $minPBV) / ($maxPBV - $minPBV);

    $dataNormalisasi[] = [
      'id_saham' => $saham['id_saham'],
      'kode_saham' => $saham['kode_saham'],
      'nama_perusahaan' => $saham['nama_perusahaan'],
      'per' => $saham['per'],
      'pbv' => $saham['pbv'],
      'per_normalisasi' => $perNormalisasi,
      'pbv_normalisasi' => $pbvNormalisasi,
    ];
  }

  return [
    'data' => $dataNormalisasi,
    'minPER' => $minPER,
    'maxPER' => $maxPER,
    'minPBV' => $minPBV,
    'maxPBV' => $maxPBV,
  ];
}
