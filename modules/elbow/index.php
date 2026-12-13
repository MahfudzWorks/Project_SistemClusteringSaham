<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../algorithms/Elbow.php';

requireLogin();

$pageTitle = 'Metode Elbow';
$basePath  = '../../';

/*
|--------------------------------------------------------------------------
| Ambil data hasil normalisasi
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

/*
|--------------------------------------------------------------------------
| Hitung nilai Elbow
|--------------------------------------------------------------------------
*/
$hasilElbow = [];

if (count($data) >= 2) {
  $maksimalK = min(6, count($data));

  for ($k = 2; $k <= $maksimalK; $k++) {
    $sse = calculateSSE($data, $k);

    $hasilElbow[] = [
      'k'   => $k,
      'sse' => $sse
    ];
  }
}

/*
|--------------------------------------------------------------------------
| Data grafik
|--------------------------------------------------------------------------
*/
$labelGrafik = [];
$dataGrafik  = [];

foreach ($hasilElbow as $hasil) {
  $labelGrafik[] = 'K = ' . $hasil['k'];
  $dataGrafik[]  = round((float) $hasil['sse'], 6);
}

require_once '../../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50 text-slate-800">

  <?php require_once '../../includes/sidebar.php'; ?>

  <main class="flex-1 min-w-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

      <!-- Top Header -->
      <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
          <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200/70 mb-3">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
              Step 04 · Elbow Method
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
              Metode Elbow
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
              Evaluasi nilai <span class="font-medium text-slate-700">SSE (Sum of Squared Errors)</span> untuk membantu menentukan jumlah cluster optimal sebelum K-Means.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
              href="../normalisasi/index.php"
              class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 transition">
              ← Normalisasi
            </a>
            <?php if (count($data) >= 2): ?>
              <a
                href="../clustering/index.php"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 shadow-xs transition">
                Lanjut ke K-Means →
              </a>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!-- Informasi Metode Elbow -->
      <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">
          Tentang Metode Elbow
        </h2>
        <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
          Metode Elbow digunakan untuk membantu menentukan jumlah cluster yang optimal. Perhitungan dilakukan menggunakan nilai SSE (Sum of Squared Errors) pada beberapa kandidat jumlah cluster (K). Titik siku dipilih saat laju penurunan SSE mulai melandai.
        </p>
      </section>

      <?php if (count($data) < 2): ?>

        <!-- Data Belum Mencukupi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
          <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 text-lg font-bold">
            ∅
          </div>
          <h2 class="text-lg font-bold text-slate-900">
            Data belum mencukupi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5">
            Minimal diperlukan 2 data saham yang sudah dinormalisasi untuk menghitung nilai Elbow.
          </p>
          <div class="mt-5">
            <a
              href="../normalisasi/index.php"
              class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 transition">
              Kembali ke Normalisasi
            </a>
          </div>
        </section>

      <?php else: ?>

        <!-- Grafik Elbow -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <div>
              <h2 class="text-lg font-bold text-slate-900">
                Grafik Elbow
              </h2>
              <p class="text-sm text-slate-500 mt-0.5">
                Hubungan jumlah cluster (K) terhadap nilai SSE pada data ternormalisasi.
              </p>
            </div>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 self-start sm:self-auto tabular-nums">
              <?= e((string) count($data)); ?> Data Ternormalisasi
            </span>
          </div>

          <div class="relative h-80 rounded-xl border border-slate-200/70 bg-slate-50/40 p-3">
            <canvas id="elbowChart"></canvas>
          </div>
        </section>

        <!-- Tabel SSE -->
        <section class="sc-table-panel bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-200/80">
            <h2 class="text-lg font-bold text-slate-900">
              Hasil Perhitungan Elbow
            </h2>
            <p class="text-sm text-slate-500 mt-0.5">
              Rincian nilai SSE untuk tiap kandidat jumlah cluster.
            </p>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-slate-50/80 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                  <th class="px-6 py-3.5 font-semibold w-16">No</th>
                  <th class="px-6 py-3.5 font-semibold">Jumlah Cluster (K)</th>
                  <th class="px-6 py-3.5 font-semibold text-right">SSE</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-200/70">
                <?php foreach ($hasilElbow as $index => $hasil): ?>
                  <tr class="hover:bg-slate-50/90 transition-colors">
                    <td class="px-6 py-4 text-slate-500 tabular-nums">
                      <?= e((string) ($index + 1)); ?>
                    </td>

                    <td class="px-6 py-4">
                      <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-900 tabular-nums">
                        K = <?= e((string) $hasil['k']); ?>
                      </span>
                    </td>

                    <td class="px-6 py-4 text-right font-semibold text-indigo-700 tabular-nums">
                      <?= e(formatNumber($hasil['sse'], 6)); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Interpretasi -->
        <section class="sc-card bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
          <h2 class="text-lg font-bold text-slate-900">
            Interpretasi
          </h2>
          <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
            Nilai SSE cenderung menurun seiring bertambahnya jumlah cluster. Nilai K yang dipilih sebagai acuan K-Means biasanya berada pada titik ketika penurunan SSE mulai melandai secara signifikan dibanding kenaikan K sebelumnya.
          </p>
          <p class="text-sm text-slate-500 mt-3 leading-relaxed">
            Gunakan hasil perhitungan ini sebagai pertimbangan awal sebelum menjalankan proses pada modul K-Means Clustering.
          </p>
        </section>

        <!-- Navigasi Bawah -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
          <a
            href="../normalisasi/index.php"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900 transition">
            <span>←</span>
            <span>Kembali ke Normalisasi</span>
          </a>

          <a
            href="../clustering/index.php"
            class="inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-3 shadow-xs transition">
            Lanjut ke K-Means →
          </a>
        </div>

      <?php endif; ?>

    </div>
  </main>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const elbowLabels = <?= json_encode($labelGrafik); ?>;
  const elbowData = <?= json_encode($dataGrafik); ?>;
  const canvas = document.getElementById('elbowChart');

  if (canvas) {
    new Chart(canvas, {
      type: 'line',
      data: {
        labels: elbowLabels,
        datasets: [{
          label: 'SSE',
          data: elbowData,
          borderColor: '#4f46e5',
          backgroundColor: 'rgba(79, 70, 229, 0.12)',
          pointBackgroundColor: '#4f46e5',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          borderWidth: 2.5,
          tension: 0.25,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: 'rgba(148, 163, 184, 0.2)'
            },
            title: {
              display: true,
              text: 'SSE',
              color: '#334155',
              font: {
                weight: '600'
              }
            }
          },
          x: {
            grid: {
              display: false
            },
            title: {
              display: true,
              text: 'Jumlah Cluster (K)',
              color: '#334155',
              font: {
                weight: '600'
              }
            }
          }
        },
        plugins: {
          legend: {
            display: true
          }
        }
      }
    });
  }
</script>

<?php require_once '../../includes/footer.php'; ?>