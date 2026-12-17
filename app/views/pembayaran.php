<?php
// Kolom daftar dan formulir untuk fitur pembayaran.
$fields = [
    "nama_penghuni" => "Penghuni",
    "nama_kost" => "Kost",
    "periode_bulan" => "Periode",
    "tanggal_pembayaran" => "Tanggal",
    "jumlah_bayar" => "Nominal",
    "status_verifikasi" => "Verifikasi",
];
function aksiDetail($btn, $id, $r)
{
    if (
        is_file(
            dirname(__DIR__, 2) .
                "/uploads/" .
                basename($r["bukti_pembayaran"]),
        )
    ) {
        echo '<a target="_blank" href="?media=bukti&id=' .
            $id .
            '"><img class="proof" alt="Bukti pembayaran" src="?media=bukti&id=' .
            $id .
            '"></a>';
    } else {
        echo "<p>Berkas bukti tidak tersedia di penyimpanan lokal.</p>";
    }
    if ($btn === "Verifikasi") {
        beginForm("verifikasi", $id, "Simpan keputusan untuk pembayaran ini?");
        field("status", "Keputusan", "", [
            "diterima" => "Terima",
            "ditolak" => "Tolak",
        ]);
        field("keterangan", "Catatan (wajib jika ditolak)", "", "area", false);
        finish("Simpan keputusan");
    }
}
