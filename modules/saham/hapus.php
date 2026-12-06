<?php

require_once '../../config/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

requireLogin();


// ==========================================
// Pastikan Request POST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('index.php');
}


// ==========================================
// Ambil ID
// ==========================================

$id_saham = $_POST['id_saham'] ?? '';

if (!is_numeric($id_saham)) {
  redirect('index.php');
}

$id_saham = (int) $id_saham;


// ==========================================
// Hapus Data
// ==========================================

$stmt = $conn->prepare("
    DELETE FROM saham
    WHERE id_saham = ?
");

$stmt->execute([$id_saham]);


// ==========================================
// Kembali ke Data Saham
// ==========================================

redirect('index.php');
