<?php
namespace Kost;
/** Pengumuman berlaku untuk semua kost milik owner. */
final class Pengumuman
{
    public static function simpan(int $id, int $o): void
    {
        $dt = input("tanggal_publish");
        cek(date("Y-m-d\TH:i", strtotime($dt) ?: 0) === $dt);
        save("pengumuman", "id_pengumuman", $id, [
            "id_owner" => $o,
            "judul" => input("judul"),
            "isi_pengumuman" => input("isi_pengumuman"),
            "tanggal_publish" => str_replace("T", " ", $dt),
        ]);
    }
}
