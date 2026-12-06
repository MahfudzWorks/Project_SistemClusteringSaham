<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Mengecek apakah user sudah login
 */
function isLoggedIn()
{
  return isset($_SESSION['user_id']);
}

/**
 * Memaksa user untuk login
 */
function requireLogin()
{
  if (!isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
  }
}

/**
 * Jika sudah login, arahkan ke dashboard
 */
function redirectIfLoggedIn()
{
  if (isLoggedIn()) {
    header('Location: modules/dashboard/index.php');
    exit;
  }
}
