<?php


/**
 * Membersihkan output HTML
 */
function e($value)
{
  return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


/**
 * Format angka
 *
 * Contoh:
 * 18.520000 → 18.52
 */
function formatNumber($number, $decimal = 2)
{
  return number_format(
    (float) $number,
    $decimal,
    '.',
    ','
  );
}


/**
 * Redirect ke halaman tertentu
 */
function redirect($url)
{
  header("Location: $url");
  exit;
}


/**
 * Membuat flash message
 */
function setFlash($type, $message)
{
  $_SESSION['flash'] = [
    'type' => $type,
    'message' => $message
  ];
}


/**
 * Mengambil flash message
 */
function getFlash()
{
  if (!isset($_SESSION['flash'])) {
    return null;
  }

  $flash = $_SESSION['flash'];

  unset($_SESSION['flash']);

  return $flash;
}
