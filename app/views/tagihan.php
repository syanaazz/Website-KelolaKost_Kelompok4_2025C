<?php
// Kolom daftar dan formulir untuk fitur tagihan.
$fields = [
    "nama_penghuni" => "Penghuni",
    "nama_kost" => "Kost",
    "periode_bulan" => "Periode",
    "jumlah_tagihan" => "Tagihan",
    "tanggal_jatuh_tempo" => "Jatuh tempo",
    "status_tagihan" => "Status",
];
function kolomForm($field, $r, $id)
{
    global $kost, $kamar, $penghuni;

    $opts = [];
    $prices = [];
    foreach ($penghuni as $i => $p) {
        if ($p["status_penghuni"] === "aktif") {
            $opts[$i] = $p["nama_penghuni"] . " · " . $p["nama_kost"] . " " . $p["nomor_kamar"];
            $prices[$i] = $kamar[$p["id_kamar"]]["harga_kost"];
        }
    }
    field("id_penghuni", "Penghuni", "", $opts, true, 'data-prices="' . h(json_encode($prices)) . '"');
    field("periode", "Periode", date("Y-m"), "month");
    field(
        "jumlah_tagihan",
        "Nominal (Rp)",
        "",
        "number",
        false,
        'min="1" step="0.01" placeholder="Otomatis dari harga kamar"',
    );
    field("tanggal_jatuh_tempo", "Jatuh tempo", date("Y-m-10"), "date");
}
function aksiDetail($btn, $id, $r)
{
    if ($btn === "Bayar") {
        echo "<p>Transfer sesuai nominal ke rekening yang diberikan pemilik kost. Unggah bukti setelah transfer.</p>";
        beginForm("bayar", $id);
        field(
            "bukti",
            "Bukti transfer · maksimal 2 MB",
            "",
            "file",
            true,
            'accept="image/jpeg,image/png,image/webp"',
        );
        finish("Kirim bukti");
    }
}
