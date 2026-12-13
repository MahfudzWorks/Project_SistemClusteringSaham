<?php

require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username              = trim($_POST['username'] ?? '');
  $email                 = trim($_POST['email'] ?? '');
  $password              = $_POST['password'] ?? '';
  $password_confirmation = $_POST['password_confirmation'] ?? '';

  if ($username === '' || $email === '' || $password === '') {
    $error = 'Semua field wajib diisi.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Format email tidak valid.';
  } elseif (strlen($password) < 6) {
    $error = 'Password minimal 6 karakter.';
  } elseif ($password !== $password_confirmation) {
    $error = 'Konfirmasi password tidak sesuai.';
  } else {
    $stmt = $conn->prepare("
        SELECT id_user
        FROM users
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
      $error = 'Email sudah terdaftar.';
    } else {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("
          INSERT INTO users
          (username, email, password)
          VALUES (?, ?, ?)
      ");
      $stmt->execute([
        $username,
        $email,
        $hashedPassword
      ]);

      $success = 'Registrasi berhasil. Silakan masuk menggunakan akun Anda.';
      $_POST   = [];
    }
  }
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - StockCluster</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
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

<body class="min-h-screen bg-slate-950 text-slate-900 antialiased">

  <div class="min-h-screen grid lg:grid-cols-2">

    <!-- Kolom Kiri: Form Register -->
    <div class="flex flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:px-16">

      <!-- Header Brand -->
      <div class="flex items-center justify-between">
        <a href="index.php" class="inline-flex items-center gap-3 group">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white shadow-sm shadow-brand-600/30 transition group-hover:bg-brand-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 7h4v4" />
            </svg>
          </div>
          <div>
            <span class="block text-base font-bold tracking-tight text-slate-900">StockCluster</span>
            <span class="block text-xs text-slate-500">K-Means Equity Analytics</span>
          </div>
        </a>
      </div>

      <!-- Form Container -->
      <div class="mx-auto w-full max-w-md my-8">

        <div class="mb-7">
          <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-700 ring-1 ring-inset ring-brand-600/20">
            Registrasi Akun Baru
          </span>
          <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
            Buat akun StockCluster
          </h1>
          <p class="mt-2 text-sm text-slate-500">
            Daftarkan akun untuk mulai mengelola data emiten, menjalankan K-Means clustering, dan mengevaluasi hasil cluster.
          </p>
        </div>

        <?php if ($error): ?>
          <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/90 p-4 text-sm text-red-700">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
            </svg>
            <span><?= htmlspecialchars($error); ?></span>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div role="status" class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/90 p-4 text-sm text-emerald-800">
            <span><?= htmlspecialchars($success); ?></span>
            <a href="login.php" class="shrink-0 font-semibold text-emerald-900 underline hover:text-emerald-700">
              Masuk
            </a>
          </div>
        <?php endif; ?>

        <form method="POST" id="registerForm" class="space-y-4">

          <!-- Username -->
          <div>
            <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
              Username
            </label>
            <input
              type="text"
              name="username"
              id="username"
              autocomplete="username"
              value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
              placeholder="Nama pengguna"
              required
              class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-600/10">
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
              Alamat Email
            </label>
            <input
              type="email"
              name="email"
              id="email"
              autocomplete="email"
              value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>"
              placeholder="analis@stockcluster.id"
              required
              class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-600/10">
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
              Password
            </label>
            <div class="relative">
              <input
                type="password"
                name="password"
                id="password"
                autocomplete="new-password"
                placeholder="Minimal 6 karakter"
                minlength="6"
                required
                class="w-full rounded-xl border border-slate-300 bg-slate-50/50 py-2.5 pl-4 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-600/10">
              <button
                type="button"
                id="togglePassword"
                aria-label="Tampilkan atau sembunyikan password"
                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Konfirmasi Password -->
          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
              Konfirmasi Password
            </label>
            <input
              type="password"
              name="password_confirmation"
              id="password_confirmation"
              autocomplete="new-password"
              placeholder="Ulangi password"
              minlength="6"
              required
              class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-600/10">
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            id="submitBtn"
            class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-brand-600/25 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/20 active:scale-[0.99]">
            <span id="btnText">Daftar Akun</span>
            <svg id="btnSpinner" class="hidden h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
          </button>

        </form>

        <div class="mt-7 border-t border-slate-200/80 pt-6 text-center">
          <p class="text-sm text-slate-500">
            Sudah memiliki akun?
            <a href="login.php" class="font-semibold text-brand-600 hover:text-brand-700 hover:underline">
              Masuk sekarang
            </a>
          </p>
        </div>

      </div>

      <!-- Footer -->
      <div class="text-center text-xs text-slate-400">
        &copy; <?= date('Y'); ?> StockCluster. Seluruh hak cipta dilindungi.
      </div>

    </div>

    <!-- Kolom Kanan: Preview Alur & Metrik Sistem (Desktop) -->
    <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-900 via-brand-900 to-slate-950 p-12 xl:p-16 text-white">

      <!-- Dekorasi Grid Halus -->
      <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(#ffffff18_1px,transparent_1px)] [background-size:20px_20px]"></div>

      <div class="relative z-10">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-xs font-medium text-indigo-200 backdrop-blur-sm">
          <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
          Pipeline Siap Digunakan
        </span>
      </div>

      <div class="relative z-10 my-auto space-y-6 max-w-lg">
        <h2 class="text-3xl xl:text-4xl font-bold leading-tight tracking-tight">
          Kelompokkan saham berdasarkan valuasi &amp; sektor secara terukur.
        </h2>
        <p class="text-sm xl:text-base leading-relaxed text-slate-300">
          Mulai dari pembersihan data (PER, PBV, sektor), normalisasi Min-Max, penentuan jumlah cluster optimal dengan metode Elbow, hingga validasi kualitas cluster.
        </p>

        <!-- Mini Preview Cards -->
        <div class="grid grid-cols-3 gap-3 pt-2">
          <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
            <p class="text-xs text-slate-400">Tahap 1–3</p>
            <p class="mt-1 text-sm font-semibold text-white">Clean &amp; Min-Max</p>
            <p class="mt-1 text-[11px] text-emerald-300">Validasi data siap</p>
          </div>
          <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
            <p class="text-xs text-slate-400">Tahap 4–5</p>
            <p class="mt-1 text-sm font-semibold text-white">Elbow &amp; K-Means</p>
            <p class="mt-1 text-[11px] text-indigo-300">Centroid &amp; iterasi</p>
          </div>
          <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
            <p class="text-xs text-slate-400">Evaluasi</p>
            <p class="mt-1 text-sm font-semibold text-white">DBI &amp; Silhouette</p>
            <p class="mt-1 text-[11px] text-amber-300">Skor kualitas cluster</p>
          </div>
        </div>
      </div>

      <div class="relative z-10 flex items-center justify-between border-t border-white/10 pt-6 text-xs text-slate-400">
        <span>Data Fundamental: Kode, Nama, PER, PBV, Sektor</span>
        <span>PHP &amp; Tailwind CSS</span>
      </div>

    </div>

  </div>

  <script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');

    toggleBtn?.addEventListener('click', () => {
      const nextType = passwordInput.type === 'password' ? 'text' : 'password';
      passwordInput.type = nextType;
      if (confirmInput) {
        confirmInput.type = nextType;
      }
    });

    registerForm?.addEventListener('submit', () => {
      if (registerForm.checkValidity()) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
        btnText.textContent = 'Mendaftarkan...';
        btnSpinner.classList.remove('hidden');
      }
    });
  </script>

</body>

</html>