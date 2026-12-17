<?php
namespace Kost;
/** Simpan kost asal agar pindah kamar tidak memindahkan pemasukan lama. */
final class Tagihan
{
    public static function buat(array $data): void
    {
        $p = $data["penghuni"][input("id_penghuni")] ?? null;
        cek($p && $p["status_penghuni"] === "aktif");
        $periode = validDate(input("periode") . "-01");
        $due = validDate(input("tanggal_jatuh_tempo"));
        cek($due >= $periode, "Jatuh tempo sebelum periode.");
        $k = Kamar::lock($p["id_kamar"], $p["id_owner_arsip"]);
        $nominal = input("jumlah_tagihan", false) === "" ? $k->harga() : uang("jumlah_tagihan");
        save("tagihan", "id_tagihan", 0, [
            "id_penghuni" => $p["id_penghuni"],
            "id_kost_asal" => $p["id_kost"],
            "periode_bulan" => $periode,
            "tanggal_jatuh_tempo" => $due,
            "jumlah_tagihan" => $nominal,
        ]);
    }
}
