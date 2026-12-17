<?php
namespace Kost;
/** Foto lama dipertahankan jika formulir tidak menyertakan pengganti. */
final class Kost
{
    public static function simpan(int $id, int $owner): void
    {
        $r = [
            "id_owner" => $owner,
            "nama_kost" => input("nama_kost"),
            "alamat" => input("alamat"),
            "kontak" => input("kontak"),
            "fasilitas" => input("fasilitas", false),
        ];
        if (($_FILES["foto"]["error"] ?? 4) !== 4) {
            $r["foto_kost"] = uploadFile("foto");
        }
        save("kost", "id_kost", $id, $r);
    }
}
