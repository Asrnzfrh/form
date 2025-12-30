<?php
// Functions untuk operasi kantin

function getMenuById($id) {
    global $menukantin;
    foreach ($menukantin as $menu) {
        if ($menu['id'] == $id) {
            return $menu;
        }
    }
    return null;
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
function hitungDiskon($harga, $persen) {
    return $harga - ($harga * $persen / 100);
}