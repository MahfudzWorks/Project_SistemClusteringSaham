<?php

require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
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

    // Cek email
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

      // Hash password
      $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
      );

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

      $success = 'Registrasi berhasil. Silakan login.';

      // Kosongkan form
      $_POST = [];
    }
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Register - StockCluster</title>

  <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-md">

    <!-- Brand -->
    <div class="text-center mb-8">

      <h1 class="text-3xl font-bold text-black">
        StockCluster
      </h1>

      <p class="text-gray-500 mt-2">
        Sistem Clustering Saham
      </p>

    </div>


    <!-- Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">

      <div class="mb-6">

        <h2 class="text-2xl font-semibold text-gray-900">
          Registrasi
        </h2>

        <p class="text-sm text-gray-500 mt-1">
          Buat akun untuk menggunakan sistem.
        </p>

      </div>


      <!-- Error -->
      <?php if ($error): ?>

        <div class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">

          <?= htmlspecialchars($error); ?>

        </div>

      <?php endif; ?>


      <!-- Success -->
      <?php if ($success): ?>

        <div class="mb-5 rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-700">

          <?= htmlspecialchars($success); ?>

          <a
            href="login.php"
            class="font-medium text-black hover:underline ml-1">
            Login
          </a>

        </div>

      <?php endif; ?>


      <form method="POST" class="space-y-5">

        <!-- Username -->
        <div>

          <label
            for="username"
            class="block text-sm font-medium text-gray-700 mb-2">
            Username
          </label>

          <input
            type="text"
            name="username"
            id="username"
            value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
            placeholder="Nama pengguna"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                               outline-none focus:border-black focus:ring-1 focus:ring-black">

        </div>


        <!-- Email -->
        <div>

          <label
            for="email"
            class="block text-sm font-medium text-gray-700 mb-2">
            Email
          </label>

          <input
            type="email"
            name="email"
            id="email"
            value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>"
            placeholder="nama@email.com"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                               outline-none focus:border-black focus:ring-1 focus:ring-black">

        </div>


        <!-- Password -->
        <div>

          <label
            for="password"
            class="block text-sm font-medium text-gray-700 mb-2">
            Password
          </label>

          <input
            type="password"
            name="password"
            id="password"
            placeholder="Minimal 6 karakter"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                               outline-none focus:border-black focus:ring-1 focus:ring-black">

        </div>


        <!-- Confirmation -->
        <div>

          <label
            for="password_confirmation"
            class="block text-sm font-medium text-gray-700 mb-2">
            Konfirmasi Password
          </label>

          <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            placeholder="Ulangi password"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                               outline-none focus:border-black focus:ring-1 focus:ring-black">

        </div>


        <!-- Button -->
        <button
          type="submit"
          class="w-full rounded-lg bg-black px-4 py-3 text-sm
                           font-medium text-white transition hover:bg-gray-800">
          Daftar
        </button>

      </form>


      <!-- Login -->
      <div class="text-center mt-6 pt-6 border-t border-gray-200">

        <p class="text-sm text-gray-500">

          Sudah memiliki akun?

          <a
            href="login.php"
            class="font-medium text-black hover:underline">
            Login
          </a>

        </p>

      </div>

    </div>


    <p class="text-center text-xs text-gray-400 mt-6">

      &copy; <?= date('Y'); ?> StockCluster

    </p>

  </div>

</body>

</html>