<?php

// Mulai session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Cek status login user
function isLoggedIn()
{
  return isset($_SESSION['user_id']);
}

// Arahkan ke halaman login jika belum terautentikasi
function requireLogin()
{
  if (!isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
  }
}

// Arahkan ke dashboard jika user sudah login
function redirectIfLoggedIn()
{
  if (isLoggedIn()) {
    header('Location: modules/dashboard/index.php');
    exit;
  }
}
