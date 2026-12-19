<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('index.php');
}

// Tolak ID non-numerik atau nol/negatif
$rawId = $_POST['id_saham'] ?? '';

if (!is_numeric($rawId)) {
  redirect('index.php');
}

$id_saham = (int) $rawId;

if ($id_saham <= 0) {
  redirect('index.php');
}

// Hapus relasi dulu biar aman kalau FK belum pakai cascade
try {
  $conn->beginTransaction();

  $stmtHasil = $conn->prepare("DELETE FROM hasil_cluster WHERE id_saham = ?");
  $stmtHasil->execute([$id_saham]);

  $stmtNorm = $conn->prepare("DELETE FROM normalisasi WHERE id_saham = ?");
  $stmtNorm->execute([$id_saham]);

  $stmtSaham = $conn->prepare("DELETE FROM saham WHERE id_saham = ?");
  $stmtSaham->execute([$id_saham]);

  $conn->commit();
} catch (PDOException $e) {
  if ($conn->inTransaction()) {
    $conn->rollBack();
  }
}

redirect('index.php');
