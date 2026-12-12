<?php

/**
 * Normalisasi Min-Max
 *
 * Rumus:
 * X' = (X - Xmin) / (Xmax - Xmin)
 *
 * Jika nilai minimum dan maksimum sama,
 * maka hasil normalisasi dibuat 0.
 */

function normalizeMinMax($dataSaham)
{
  if (count($dataSaham) === 0) {
    return [
      'data' => [],
      'minPER' => null,
      'maxPER' => null,
      'minPBV' => null,
      'maxPBV' => null
    ];
  }

  /*
     * Ambil nilai PER dan PBV
     */
  $nilaiPER = array_column($dataSaham, 'per');
  $nilaiPBV = array_column($dataSaham, 'pbv');

  /*
     * Cari nilai minimum dan maksimum
     */
  $minPER = min($nilaiPER);
  $maxPER = max($nilaiPER);

  $minPBV = min($nilaiPBV);
  $maxPBV = max($nilaiPBV);

  /*
     * Proses normalisasi
     */
  $dataNormalisasi = [];

  foreach ($dataSaham as $saham) {

    /*
         * Normalisasi PER
         */
    if ($maxPER == $minPER) {

      $perNormalisasi = 0;
    } else {

      $perNormalisasi =
        ($saham['per'] - $minPER)
        / ($maxPER - $minPER);
    }

    /*
         * Normalisasi PBV
         */
    if ($maxPBV == $minPBV) {

      $pbvNormalisasi = 0;
    } else {

      $pbvNormalisasi =
        ($saham['pbv'] - $minPBV)
        / ($maxPBV - $minPBV);
    }

    /*
         * Simpan hasil
         */
    $dataNormalisasi[] = [

      'id_saham' => $saham['id_saham'],

      'kode_saham' => $saham['kode_saham'],

      'nama_perusahaan' => $saham['nama_perusahaan'],

      'per' => $saham['per'],

      'pbv' => $saham['pbv'],

      'per_normalisasi' => $perNormalisasi,

      'pbv_normalisasi' => $pbvNormalisasi
    ];
  }

  return [
    'data' => $dataNormalisasi,

    'minPER' => $minPER,
    'maxPER' => $maxPER,

    'minPBV' => $minPBV,
    'maxPBV' => $maxPBV
  ];
}
