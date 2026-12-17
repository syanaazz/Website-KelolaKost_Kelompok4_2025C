<?php
namespace Kost;
/** Kartu layanan satu penghuni, tanpa data penghuni lain. */
final class Penghuni extends User
{
    public function getDashboard(array $data): array
    {
        extract($data);
        $due = array_filter($tagihan, fn($t) => $t["status_tagihan"] !== "lunas");
        $first = end($due);
        return [
            ["Kamar saya", reset($kamar)["nomor_kamar"], "door-open", "kamar"],
            [
                "Sisa tagihan",
                rupiah(array_sum(array_column($due, "jumlah_tagihan"))),
                "receipt",
                "tagihan",
            ],
            [
                "Jatuh tempo terdekat",
                $first ? tgl($first["tanggal_jatuh_tempo"]) : "—",
                "calendar3",
                "tagihan",
            ],
            ["Status terbaru", label(reset($tagihan)["status_tagihan"] ?? "—"), "wallet2", "tagihan"],
            [
                "Keluhan terakhir",
                label(reset($keluhan)["status_keluhan"] ?? "—"),
                "chat-left-text",
                "keluhan",
            ],
            [
                "Pengajuan keluar",
                label(reset($keluar)["status_pengajuan"] ?? "—"),
                "box-arrow-right",
                "keluar",
            ],
        ];
    }

    // Akun dan profil disimpan bersama dengan penempatan kamar.
    public static function simpan(User $u, int $id, array $d): void
    {
        $admin = $u instanceof Owner;
        $r = [
            "nama_penghuni" => input("nama_penghuni"),
            "asal_kota" => input("asal_kota", false),
            "nomor_hp" => input("nomor_hp", false),
        ];
        $p = $d["penghuni"][$id] ?? null;
        if (!$admin) {
            cek($id === $u->profil);
            if (input("password", false) !== "") {
                User::login($p["username"], input("lama"));
                DB::run("UPDATE users SET password=? WHERE id_user=?", [self::hash(), $u->id]);
            }
        } else {
            if (!$p) {
                DB::run("INSERT INTO users(username,password,role) VALUES(?,?,'penghuni')", [
                    input("username"),
                    self::hash(),
                ]);
                $r["id_user"] = DB::$db->lastInsertId();
            } else {
                cek($p["status_penghuni"] === "aktif");
            }
            $k = (int) input("id_kamar");
            if ($k != ($p["id_kamar"] ?? null)) {
                Kamar::lock($k, $u->owner)->tempatkan(true);
                if ($p) {
                    Kamar::lock($p["id_kamar"], $u->owner)->tempatkan(false);
                }
            }
            $r += [
                "id_kamar" => $k,
                "tanggal_masuk" => validDate(input("tanggal_masuk")),
                "id_owner_arsip" => $u->owner,
            ];
        }
        save("penghuni", "id_penghuni", $id, $r);
    }
    private static function hash(): string
    {
        $pw = input("password");
        cek(strlen($pw) >= 8 && strlen($pw) <= 72, "Password harus 8–72 byte.");
        return password_hash($pw, PASSWORD_DEFAULT);
    }
}
