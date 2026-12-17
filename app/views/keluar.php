<?php
// Kolom daftar dan formulir untuk fitur keluar.
$fields = [
    "nama_penghuni" => "Penghuni",
    "tanggal_pengajuan" => "Diajukan",
    "tanggal_keluar" => "Keluar",
    "status_pengajuan" => "Status",
];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    field("tanggal_pengajuan", "Tanggal pengajuan", date("Y-m-d"), "date", true, "readonly");
    field("tanggal_keluar", "Tanggal keluar", "", "date", true, 'min="' . date("Y-m-d") . '"');
    $field("alasan_keluar", "Alasan keluar", "area");
}
function aksiDetail($btn, $id, $r)
{
    if ($btn === "Tinjau") {
        beginForm(
            "konfirmasi",
            $id,
            "Konfirmasi keputusan? Akun akan nonaktif pada tanggal keluar jika disetujui.",
        );
        field("status", "Keputusan", "", ["dikonfirmasi" => "Setujui", "ditolak" => "Tolak"]);
        field("konfirmasi_owner", "Catatan (wajib jika ditolak)", "", "area", false);
        finish();
    }
}
