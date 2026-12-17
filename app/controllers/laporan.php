<?php
// Laporan menggunakan tanggal pembayaran, bukan bulan tagihan.
$periode = (string) ($_GET["periode"] ?? "");
if (!preg_match('/^\d{4}(-(0[1-9]|1[0-2]))?$/D', $periode)) {
    $periode = "";
}
$lokasi = (int) ($_GET["lokasi"] ?? 0);
$income = array_filter(
    $pembayaran,
    fn($b) => $b["status_verifikasi"] === "diterima" &&
        str_starts_with($b["tanggal_pembayaran"], $periode) &&
        (!$lokasi || $b["id_kost_asal"] == $lokasi),
);
$summary = [];
$annual = [];
$byKost = [];
foreach ($income as $b) {
    $mo = substr($b["tanggal_pembayaran"], 0, 7);
    $yr = substr($mo, 0, 4);
    $loc = $b["nama_kost"] ?? "Tanpa kost";
    $summary[$mo] = ($summary[$mo] ?? 0) + $b["jumlah_bayar"];
    $annual[$yr] = ($annual[$yr] ?? 0) + $b["jumlah_bayar"];
    $byKost[$loc] = ($byKost[$loc] ?? 0) + $b["jumlah_bayar"];
}
krsort($summary);
if (isset($_GET["csv"])) {
    header("Content-Type: text/csv; charset=utf-8");
    header('Content-Disposition: attachment; filename="pemasukan.csv"');
    $out = fopen("php://output", "w");
    fputcsv($out, ["Tanggal", "Kost", "Penghuni", "Periode", "Diterima"], ";", '"', "");
    $safe = fn($s) => preg_match("/^\s*[=+@-]/", $s ?? "") ? "'" . $s : $s;
    foreach ($income as $b) {
        fputcsv(
            $out,
            [
                $b["tanggal_pembayaran"],
                $safe($b["nama_kost"]),
                $safe($b["nama_penghuni"]),
                $b["periode_bulan"],
                $b["jumlah_bayar"],
            ],
            ";",
            '"',
            "",
        );
    }
    exit();
}
