<?php
// Kolom daftar dan formulir untuk fitur pengumuman.
$fields = ["judul" => "Judul", "tanggal_publish" => "Publikasi"];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    $field("judul", "Judul");
    $field("isi_pengumuman", "Isi pengumuman", "area");
    field(
        "tanggal_publish",
        "Waktu publikasi (WIB)",
        date("Y-m-d\TH:i", strtotime($r["tanggal_publish"] ?? "now")),
        "datetime-local",
    );
}
