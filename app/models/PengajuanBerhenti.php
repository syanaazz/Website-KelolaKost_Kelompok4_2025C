<?php
namespace Kost;
/** Konfirmasi hari ini dapat berlaku pada tanggal keluar di masa depan. */
final class PengajuanBerhenti
{
    public static function ajukan(int $p, array $riwayat): void
    {
        foreach ($riwayat as $a) {
            cek($a["status_pengajuan"] === "ditolak", "Masih ada pengajuan berjalan.");
        }
        $start = validDate(input("tanggal_pengajuan"));
        $end = validDate(input("tanggal_keluar"));
        cek(
            $start <= date("Y-m-d") && $end >= date("Y-m-d"),
            "Tanggal pengajuan atau keluar tidak valid.",
        );
        save("pengajuan_keluar", "id_pengajuan", 0, [
            "id_penghuni" => $p,
            "tanggal_pengajuan" => $start,
            "tanggal_keluar" => $end,
            "alasan_keluar" => input("alasan_keluar"),
        ]);
    }
    public static function konfirmasi(array $a): void
    {
        $s = input("status");
        cek($a["status_pengajuan"] === "menunggu" && in_array($s, ["dikonfirmasi", "ditolak"], true));
        DB::run(
            "UPDATE pengajuan_keluar SET status_pengajuan=?,konfirmasi_owner=? WHERE id_pengajuan=?",
            [$s, input("konfirmasi_owner", $s === "ditolak"), $a["id_pengajuan"]],
        );
    }
    public static function nonaktif(array $p): void
    {
        if ($p["id_kamar"]) {
            Kamar::lock($p["id_kamar"], $p["id_owner_arsip"])->tempatkan(false);
        }
        DB::run("UPDATE users SET status_akun='nonaktif' WHERE id_user=?", [$p["id_user"]]);
        DB::run("UPDATE penghuni SET id_kamar=NULL,status_penghuni='nonaktif' WHERE id_penghuni=?", [
            $p["id_penghuni"],
        ]);
        DB::run(
            "UPDATE pengajuan_keluar SET status_pengajuan='dikonfirmasi',konfirmasi_owner='Keluar diproses oleh owner' WHERE id_penghuni=? AND status_pengajuan='menunggu'",
            [$p["id_penghuni"]],
        );
    }
    public static function proses(): void
    {
        foreach (
            DB::run(
                "SELECT p.id_owner_arsip o FROM penghuni p JOIN pengajuan_keluar a USING(id_penghuni) WHERE a.status_pengajuan='dikonfirmasi' AND a.tanggal_keluar<=CURDATE() AND p.status_penghuni='aktif' GROUP BY p.id_owner_arsip",
            )
            as $r
        ) {
            DB::transaction(function () use ($r) {
                DB::run("SELECT id_owner FROM owner WHERE id_owner=? FOR UPDATE", [$r["o"]]);
                foreach (
                    DB::run(
                        "SELECT p.* FROM penghuni p JOIN pengajuan_keluar a USING(id_penghuni) WHERE a.status_pengajuan='dikonfirmasi' AND a.tanggal_keluar<=CURDATE() AND p.status_penghuni='aktif' AND p.id_owner_arsip=? FOR UPDATE",
                        [$r["o"]],
                    )
                    as $p
                ) {
                    self::nonaktif($p);
                }
            });
        }
    }
}
