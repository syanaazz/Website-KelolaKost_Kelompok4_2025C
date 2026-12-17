<?php
// Kolom daftar dan formulir untuk fitur penghuni.
$fields = [
    "nama_penghuni" => "Nama",
    "nama_kost" => "Kost",
    "nomor_kamar" => "Kamar",
    "nomor_hp" => "No. HP",
    "status_penghuni" => "Status",
];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    if (!$id) {
        field("username", "Username");
        field("password", "Password awal", "", "password", true, 'minlength="8"');
    }
    profilFields($r);
    $rooms = [];
    foreach ($kamar as $k => $v) {
        if ($v["status_kamar"] === "kosong" || $k == ($r["id_kamar"] ?? 0)) {
            $rooms[$k] = $v["nama_kost"] . " · " . $v["nomor_kamar"];
        }
    }
    if (!$rooms) {
        echo "<p>Tambahkan kamar kosong terlebih dahulu.</p>";
    }
    $field("id_kamar", "Kamar", $rooms);
    field("tanggal_masuk", "Tanggal masuk", $r["tanggal_masuk"] ?? date("Y-m-d"), "date");
}
