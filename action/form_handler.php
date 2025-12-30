<?php
// Ambil dan validasi data dari form

// Validasi method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Ambil data dari form
$namapembeli = isset($_POST['namapembeli']) ? trim($_POST['namapembeli']) : '';
$menu_ids = isset($_POST['menu']) ? $_POST['menu'] : array();
$jumlah = isset($_POST['jumlah']) ? $_POST['jumlah'] : array();
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';
$nomor_meja = isset($_POST['nomor_meja']) ? (int)$_POST['nomor_meja'] : 0;

// Validasi input
if (empty($namapembeli)) {
    die('Nama pembeli harus diisi!');
}

if (empty($menu_ids)) {
    die('Pilih minimal 1 menu!');
}

if (strlen($namapembeli) < 2){
    die('Nama pembeli minimal 2 karakter!');
}