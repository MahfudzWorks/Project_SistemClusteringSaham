<?php

// Escape output agar aman dari XSS
function e($value)
{
  return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Format angka desimal (misal: 18.520000 menjadi 18.52)
function formatNumber($number, $decimal = 2)
{
  return number_format((float) $number, $decimal, '.', ',');
}

// Redirect ke URL tujuan lalu hentikan eksekusi
function redirect($url)
{
  header("Location: $url");
  exit;
}

// Simpan flash message ke session untuk ditampilkan sekali
function setFlash($type, $message)
{
  $_SESSION['flash'] = [
    'type' => $type,
    'message' => $message,
  ];
}

// Ambil dan hapus flash message dari session
function getFlash()
{
  if (!isset($_SESSION['flash'])) {
    return null;
  }

  $flash = $_SESSION['flash'];
  unset($_SESSION['flash']);

  return $flash;
}
