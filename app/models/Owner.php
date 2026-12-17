<?php
namespace Kost;
/** Ringkasan operasional semua properti milik owner. */
final class Owner extends User
{
    public function getDashboard(array $data): array
    {
        extract($data);
        $count = fn($a, $key, $v) => count(array_filter($a, fn($r) => $r[$key] === $v));
        return [
            ["Kost", count($kost), "buildings", "kost"],
            ["Kamar kosong", $count($kamar, "status_kamar", "kosong"), "door-open", "kamar"],
            ["Penghuni aktif", $count($penghuni, "status_penghuni", "aktif"), "people", "penghuni"],
            ["Belum dibayar", $count($tagihan, "status_tagihan", "belum_bayar"), "receipt", "tagihan"],
            [
                "Perlu verifikasi",
                $count($pembayaran, "status_verifikasi", "menunggu"),
                "wallet2",
                "pembayaran",
            ],
            [
                "Keluhan terbuka",
                count($keluhan) - $count($keluhan, "status_keluhan", "selesai"),
                "chat-left-text",
                "keluhan",
            ],
            [
                "Pengajuan baru",
                $count($keluar, "status_pengajuan", "menunggu"),
                "box-arrow-right",
                "keluar",
            ],
            [
                "Masuk bulan ini",
                rupiah(Pembayaran::total($pembayaran, date("Y-m"))),
                "graph-up",
                "laporan",
            ],
        ];
    }
}
