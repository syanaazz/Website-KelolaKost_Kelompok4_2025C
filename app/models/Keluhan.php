<?php
namespace Kost;
/** Penghuni membuka laporan, owner memperbarui tanggapan. */
final class Keluhan
{
    public static function buat(int $p): void
    {
        save("keluhan", "id_keluhan", 0, [
            "id_penghuni" => $p,
            "judul_keluhan" => input("judul_keluhan"),
            "isi_keluhan" => input("isi_keluhan"),
            "tanggal_keluhan" => date("Y-m-d"),
        ]);
    }
    public static function tanggapi(int $id): void
    {
        $s = input("status");
        cek(in_array($s, ["menunggu", "diproses", "selesai"], true));
        DB::run("UPDATE keluhan SET status_keluhan=?,tanggapan_owner=? WHERE id_keluhan=?", [
            $s,
            input("tanggapan_owner"),
            $id,
        ]);
    }
}
