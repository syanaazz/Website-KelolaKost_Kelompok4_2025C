<?php
use Kost\{Pengumuman, Keluhan, PengajuanBerhenti};

// Penghuni mengajukan laporan dan owner menanggapinya.
switch ($action) {
    case "pengumuman":
        Pengumuman::simpan($id, $u->owner);
        break;
    case "lapor":
        Keluhan::buat($u->profil);
        break;
    case "tanggapi":
        $get("keluhan");
        Keluhan::tanggapi($id);
        break;
    case "ajukan":
        PengajuanBerhenti::ajukan($u->profil, $d["keluar"]);
        break;
    case "konfirmasi":
        PengajuanBerhenti::konfirmasi($get("keluar"));
        break;
}
