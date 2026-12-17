<?php
function editor($page, $id = 0, $r = [])
{
    global $kost, $kamar, $penghuni;
    $name = [
        "kost" => "kost",
        "kamar" => "kamar",
        "penghuni" => "penghuni",
        "tagihan" => "tagihan",
        "pengumuman" => "pengumuman",
        "keluhan" => "keluhan",
        "keluar" => "pengajuan",
    ][$page];
    $button = $id ? "Ubah" : icon("plus-lg") . " Tambah " . $name;
    openBox("edit" . $id, ($id ? "Ubah " : "Tambah ") . $name, $button, $id ? "light" : "primary");
    beginForm(["keluhan" => "lapor", "keluar" => "ajukan"][$page] ?? $page, $id);
    $field = fn($k, $title, $type = "text", $req = true, $extra = "") => field(
        $k,
        $title,
        $r[$k] ?? "",
        $type,
        $req,
        $extra,
    );
    kolomForm($field, $r, $id);
    finish();
    closeBox();
}
function profilFields($r)
{
    field("nama_penghuni", "Nama lengkap", $r["nama_penghuni"] ?? "");
    field("asal_kota", "Asal kota", $r["asal_kota"] ?? "", "text", false);
    field("nomor_hp", "Nomor HP", $r["nomor_hp"] ?? "", "tel", false);
}
