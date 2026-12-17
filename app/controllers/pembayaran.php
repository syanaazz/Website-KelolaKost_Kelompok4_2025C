<?php
use Kost\Tagihan;
use Kost\Pembayaran;
if ($action === "bayar") {
    Pembayaran::unggah($get("tagihan"));
} elseif ($action === "tagihan") {
    Tagihan::buat($d);
} else {
    $b = $get("pembayaran");
    Pembayaran::verifikasi($b, $d["tagihan"][$b["id_tagihan"]]);
}
