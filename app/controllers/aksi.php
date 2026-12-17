<?php
use Kost\{User, DB, Data, Owner};
// Hanya aksi terdaftar yang dapat memilih controller.
function prosesAksi(User $u): void
{
    DB::transaction(function () use ($u) {
        DB::run("SELECT id_owner FROM owner WHERE id_owner=? FOR UPDATE", [$u->owner]);
        cek(User::find($u->id));
        $d = Data::load($u);
        $action = input("action");
        $id = (int) input("id", false);
        $get = function ($t) use ($d, $id) {
            cek(isset($d[$t][$id]));
            return $d[$t][$id];
        };

        $admin = $u instanceof Owner;
        $izin = $admin
            ? [
                "kost" => "hunian",
                "kamar" => "hunian",
                "penghuni" => "hunian",
                "nonaktif" => "hunian",
                "tagihan" => "pembayaran",
                "verifikasi" => "pembayaran",
                "pengumuman" => "layanan",
                "tanggapi" => "layanan",
                "konfirmasi" => "layanan",
                "hapus" => "hapus",
            ]
            : [
                "profil" => "hunian",
                "bayar" => "pembayaran",
                "lapor" => "layanan",
                "ajukan" => "layanan",
            ];
        cek(isset($izin[$action]));
        if ($id && in_array($action, ["kost", "kamar", "penghuni", "pengumuman"], true)) {
            $get($action);
        }
        require __DIR__ . "/" . $izin[$action] . ".php";
    });
}
