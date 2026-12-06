<?php

require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email === '' || $password === '') {
    $error = 'Email dan password wajib diisi.';
  } else {

    $stmt = $conn->prepare("
            SELECT id_user, username, email, password
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

      session_regenerate_id(true);

      $_SESSION['user_id'] = $user['id_user'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['email'] = $user['email'];

      header('Location: modules/dashboard/index.php');
      exit;
    } else {
      $error = 'Email atau password salah.';
    }
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login - StockCluster</title>

  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

  <div class="w-full max-w-md">

    <!-- Logo / Brand -->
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
          Login
        </h2>

        <p class="text-sm text-gray-500 mt-1">
          Silakan masuk untuk melanjutkan.
        </p>
      </div>

      <?php if ($error): ?>

        <div class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
          <?= htmlspecialchars($error); ?>
        </div>

      <?php endif; ?>

      <form method="POST" class="space-y-5">

        <!-- Email -->
        <div>
          <label for="email"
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
          <label for="password"
            class="block text-sm font-medium text-gray-700 mb-2">
            Password
          </label>

          <input
            type="password"
            name="password"
            id="password"
            placeholder="Masukkan password"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm
                               outline-none focus:border-black focus:ring-1 focus:ring-black">
        </div>

        <!-- Button -->
        <button
          type="submit"
          class="w-full rounded-lg bg-black px-4 py-3 text-sm
                           font-medium text-white transition hover:bg-gray-800">
          Login
        </button>

      </form>

      <!-- Register -->
      <div class="text-center mt-6 pt-6 border-t border-gray-200">

        <p class="text-sm text-gray-500">
          Belum memiliki akun?
          <a
            href="register.php"
            class="font-medium text-black hover:underline">
            Daftar sekarang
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