<?php
// Kolom daftar dan formulir untuk fitur kamar.
$fields = [
    "nomor_kamar" => "Kamar",
    "nama_kost" => "Kost",
    "harga_kost" => "Harga / bulan",
    "status_kamar" => "Status",
];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    $field("id_kost", "Kost", array_column($kost, "nama_kost", "id_kost"));
    $field("nomor_kamar", "Nomor kamar", "text", true, 'maxlength="10"');
    $field("harga_kost", "Harga bulanan (Rp)", "number", true, 'min="1" step="0.01"');
    $field("fasilitas_kamar", "Fasilitas kamar", "area", false);
}
