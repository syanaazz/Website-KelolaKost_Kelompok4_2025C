<?php
namespace Kost;
/** Satu bukti per percobaan. Bukti yang ditolak tidak ditimpa. */
final class Pembayaran
{
    public static function total(array $rows, string $periode = ""): float
    {
        return array_sum(
            array_column(
                array_filter(
                    $rows,
                    fn($b) => $b["status_verifikasi"] === "diterima" &&
                        str_starts_with($b["tanggal_pembayaran"], $periode),
                ),
                "jumlah_bayar",
            ),
        );
    }
    public static function unggah(array $t): void
    {
        cek($t["status_tagihan"] === "belum_bayar", "Tagihan sudah diproses.");
        save("pembayaran", "id_pembayaran", 0, [
            "id_tagihan" => $t["id_tagihan"],
            "tanggal_pembayaran" => date("Y-m-d"),
            "jumlah_bayar" => $t["jumlah_tagihan"],
            "bukti_pembayaran" => uploadFile("bukti"),
        ]);
        DB::run("UPDATE tagihan SET status_tagihan='menunggu_verifikasi' WHERE id_tagihan=?", [
            $t["id_tagihan"],
        ]);
    }
    public static function verifikasi(array $b, array $t): void
    {
        $s = input("status");
        cek(
            $b["status_verifikasi"] === "menunggu" &&
                $t["status_tagihan"] === "menunggu_verifikasi" &&
                in_array($s, ["diterima", "ditolak"], true),
        );
        $note = input("keterangan", $s === "ditolak");
        if ($s === "diterima") {
            cek(
                is_file(dirname(__DIR__, 2) . "/uploads/" . basename($b["bukti_pembayaran"])),
                "Bukti belum tersedia. Tolak dan minta penghuni mengunggah ulang.",
            );
        }
        DB::run("UPDATE pembayaran SET status_verifikasi=?,keterangan=? WHERE id_pembayaran=?", [
            $s,
            $note,
            $b["id_pembayaran"],
        ]);
        DB::run("UPDATE tagihan SET status_tagihan=? WHERE id_tagihan=?", [
            $s === "diterima" ? "lunas" : "belum_bayar",
            $t["id_tagihan"],
        ]);
    }
}
