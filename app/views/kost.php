<?php
// Kolom daftar dan formulir untuk fitur kost.
$fields = ["nama_kost" => "Nama kost", "alamat" => "Alamat", "kontak" => "Kontak"];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    $field("nama_kost", "Nama kost");
    $field("alamat", "Alamat", "area");
    $field("kontak", "Kontak", "tel");
    $field("fasilitas", "Fasilitas", "area", false);
    field(
        "foto",
        "Foto kost · maksimal 2 MB",
        "",
        "file",
        false,
        'accept="image/jpeg,image/png,image/webp"',
    );
}
