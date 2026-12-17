<?php
// Kolom daftar dan formulir untuk fitur keluhan.
$fields = [
    "judul_keluhan" => "Keluhan",
    "nama_penghuni" => "Penghuni",
    "nomor_kamar" => "Kamar",
    "tanggal_keluhan" => "Dilaporkan",
    "status_keluhan" => "Status",
];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    $field("judul_keluhan", "Judul");
    $field("isi_keluhan", "Ceritakan kendala yang kamu alami", "area");
}
function aksiDetail($btn, $id, $r)
{
    if ($btn === "Tanggapi") {
        beginForm("tanggapi", $id);
        field("status", "Perbarui status", $r["status_keluhan"], [
            "menunggu" => "Menunggu",
            "diproses" => "Diproses",
            "selesai" => "Selesai",
        ]);
        field("tanggapan_owner", "Tanggapan", $r["tanggapan_owner"], "area");
        finish();
    }
}
