<?php
use Kost\{Kost, Kamar, Penghuni, PengajuanBerhenti};

// Semua data yang dirujuk dengan ID sudah disaring berdasarkan pengguna.
match ($action) {
    "kost" => Kost::simpan($id, $u->owner),
    "kamar" => Kamar::simpan($id, $d),
    "penghuni", "profil" => Penghuni::simpan($u, $id, $d),
    "nonaktif" => PengajuanBerhenti::nonaktif($get("penghuni")),
};
