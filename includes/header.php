<?php

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$basePath = $basePath ?? '../../';
$pageTitle = $pageTitle ?? 'StockCluster';
$currentUri = $_SERVER['REQUEST_URI'] ?? '';

// Cek kecocokan URL untuk status menu aktif
function isNavActive(string $needle, string $uri): bool
{
  return strpos($uri, $needle) !== false;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> - StockCluster</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Konfigurasi palet warna utama Tailwind
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              600: '#4f46e5',
              700: '#4338ca',
              900: '#1e1b4b',
            }
          }
        }
      }
    }
  </script>
</head>

<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">

  <!-- Navbar atas -->
  <header class="sticky top-0 z-30 h-16 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

      <!-- Brand dan navigasi utama -->
      <div class="flex items-center gap-6">
        <button
          type="button"
          id="mobileSidebarBtn"
          aria-label="Buka menu navigasi"
          class="lg:hidden inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <a href="<?= $basePath; ?>modules/dashboard/index.php" class="inline-flex items-center gap-2.5 group">
          <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-sm shadow-brand-600/25 transition group-hover:bg-brand-700">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 7h4v4" />
            </svg>
          </div>
          <div class="leading-tight">
            <span class="block text-base font-bold tracking-tight text-slate-900">StockCluster</span>
            <span class="hidden sm:block text-[11px] text-slate-500">K-Means Equity</span>
          </div>
        </a>

        <nav class="hidden xl:flex items-center gap-1 text-sm">
          <?php
          // Daftar menu cepat di header
          $quickNav = [
            ['label' => 'Dashboard', 'path' => 'modules/dashboard/index.php', 'match' => '/modules/dashboard/'],
            ['label' => 'Data Saham', 'path' => 'modules/saham/index.php', 'match' => '/modules/saham/'],
            ['label' => 'Preprocessing', 'path' => 'modules/preprocessing/index.php', 'match' => '/modules/preprocessing/'],
            ['label' => 'Normalisasi', 'path' => 'modules/normalisasi/index.php', 'match' => '/modules/normalisasi/'],
            ['label' => 'Clustering', 'path' => 'modules/clustering/index.php', 'match' => '/modules/clustering/'],
            ['label' => 'Hasil', 'path' => 'modules/hasil/index.php', 'match' => '/modules/hasil/'],
          ];
          foreach ($quickNav as $item):
            $active = isNavActive($item['match'], $currentUri);
          ?>
            <a
              href="<?= $basePath . $item['path']; ?>"
              class="rounded-lg px-3 py-1.5 font-medium transition <?= $active
                                                                      ? 'bg-brand-50 text-brand-700'
                                                                      : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'; ?>">
              <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <!-- Info user dan logout -->
      <div class="flex items-center gap-3 sm:gap-4">
        <div class="hidden sm:flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50 px-3 py-1.5">
          <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
            <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)); ?>
          </span>
          <span class="text-xs sm:text-sm text-slate-600">
            Halo, <strong class="font-semibold text-slate-900"><?= htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?></strong>
          </span>
        </div>

        <a
          href="<?= $basePath; ?>logout.php"
          class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
          </svg>
          <span>Logout</span>
        </a>
      </div>

    </div>
  </header>