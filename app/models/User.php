<?php
namespace Kost;
/** Identitas terautentikasi. Status dicek lagi setiap permintaan. */
abstract class User
{
    protected function __construct(
        public readonly int $id,
        public readonly int $owner,
        public readonly string $nama,
        public readonly int $profil,
    ) {}
    abstract public function getDashboard(array $data): array;
    public static function login(string $username, string $password): int
    {
        $u =
            DB::run("SELECT * FROM users WHERE username=? AND status_akun='aktif'", [$username])[0] ??
            null;
        if (!$u || !password_verify($password, $u["password"])) {
            throw new \DomainException("Username atau password salah, atau akun tidak aktif.");
        }
        return $u["id_user"];
    }
    public static function find(int $id): ?self
    {
        $u = DB::run("SELECT * FROM users WHERE id_user=? AND status_akun='aktif'", [$id])[0] ?? null;
        if (!$u) {
            return null;
        }
        if ($u["role"] === "owner") {
            $o = DB::run("SELECT * FROM owner WHERE id_user=?", [$id])[0] ?? null;
            return $o ? new Owner($id, $o["id_owner"], $o["nama_owner"], $o["id_owner"]) : null;
        }
        $p =
            DB::run(
                "SELECT * FROM penghuni WHERE id_user=? AND status_penghuni='aktif' AND id_kamar IS NOT NULL",
                [$id],
            )[0] ?? null;
        return $p
            ? new Penghuni($id, $p["id_owner_arsip"], $p["nama_penghuni"], $p["id_penghuni"])
            : null;
    }
}
