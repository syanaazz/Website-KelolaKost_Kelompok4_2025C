<?php
use Kost\DB;
use Kost\PengajuanBerhenti;

$t = input("tabel");
cek(in_array($t, ["kost", "kamar", "penghuni", "pengumuman"], true));
$r = $get($t);
if ($t === "kost") {
    cek(
        !DB::run("SELECT 1 FROM kamar WHERE id_kost=?", [$id]) &&
            !DB::run("SELECT 1 FROM tagihan WHERE id_kost_asal=?", [$id]),
        "Kost masih memiliki kamar atau riwayat tagihan.",
    );
}
if ($t === "kamar") {
    cek(
        $r["status_kamar"] === "kosong" && !DB::run("SELECT 1 FROM penghuni WHERE id_kamar=?", [$id]),
        "Kamar masih digunakan.",
    );
}
if ($t === "penghuni") {
    foreach (["tagihan", "keluhan", "pengajuan_keluar"] as $table) {
        cek(
            !DB::run("SELECT 1 FROM $table WHERE id_penghuni=?", [$id]),
            "Riwayat harus disimpan. Gunakan Nonaktifkan.",
        );
    }
    PengajuanBerhenti::nonaktif($r);
    DB::run("DELETE FROM users WHERE id_user=?", [$r["id_user"]]);
} else {
    DB::run("DELETE FROM $t WHERE id_$t=?", [$id]);
}
