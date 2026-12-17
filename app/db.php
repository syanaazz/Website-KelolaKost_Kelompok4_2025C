<?php
namespace Kost;
use PDO;
/** Semua parameter nilai dikirim terpisah dari perintah SQL. */
final class DB
{
    public static PDO $db;
    public static function connect(): void
    {
        $c = require dirname(__DIR__) . "/config/config.php";
        self::$db = new PDO(
            "mysql:host={$c["DB_HOST"]};port={$c["DB_PORT"]};dbname={$c["DB_NAME"]};charset=utf8mb4",
            $c["DB_USER"],
            $c["DB_PASS"],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
        self::$db->exec("SET time_zone='+07:00'");
    }
    public static function run(string $sql, array $args = []): array
    {
        $q = self::$db->prepare($sql);
        $q->execute($args);
        return $q->columnCount() ? $q->fetchAll() : [];
    }
    public static function transaction(callable $work): mixed
    {
        self::$db->beginTransaction();
        try {
            $result = $work();
            self::$db->commit();
            return $result;
        } catch (\Throwable $e) {
            self::$db->rollBack();
            throw $e;
        }
    }
}

/** Filter kepemilikan diterapkan sebelum baris dikirim ke controller. */
final class Data
{
    public static function load(User $u): array
    {
        $o = $u->owner;
        $admin = $u instanceof Owner;
        $scope = "p.id_owner_arsip=?" . ($admin ? "" : " AND p.id_penghuni=" . $u->profil);
        $rooms = $admin
            ? ""
            : " AND k.id_kamar=(SELECT id_kamar FROM penghuni WHERE id_penghuni=" . $u->profil . ")";
        $get = fn($sql, $key) => array_column(DB::run($sql, [$o]), null, $key);
        $kamar = $get(
            "SELECT k.*,s.nama_kost FROM kamar k JOIN kost s USING(id_kost) WHERE s.id_owner=? $rooms ORDER BY s.nama_kost,k.nomor_kamar",
            "id_kamar",
        );
        $kost = $get(
            "SELECT * FROM kost WHERE id_owner=?" .
                ($admin ? "" : " AND id_kost=" . (int) (reset($kamar)["id_kost"] ?? 0)),
            "id_kost",
        );
        $penghuni = $get(
            "SELECT p.*,u.username,k.nomor_kamar,k.id_kost,s.nama_kost FROM penghuni p JOIN users u USING(id_user) LEFT JOIN kamar k USING(id_kamar) LEFT JOIN kost s USING(id_kost) WHERE $scope ORDER BY p.id_penghuni DESC",
            "id_penghuni",
        );
        $tagihan = $get(
            "SELECT t.*,p.nama_penghuni,s.nama_kost FROM tagihan t JOIN penghuni p USING(id_penghuni) LEFT JOIN kost s ON s.id_kost=t.id_kost_asal WHERE $scope ORDER BY tanggal_jatuh_tempo DESC",
            "id_tagihan",
        );
        $pembayaran = $get(
            "SELECT b.*,p.nama_penghuni,t.periode_bulan,s.nama_kost,t.id_kost_asal FROM pembayaran b JOIN tagihan t USING(id_tagihan) JOIN penghuni p USING(id_penghuni) LEFT JOIN kost s ON s.id_kost=t.id_kost_asal WHERE $scope ORDER BY id_pembayaran DESC",
            "id_pembayaran",
        );
        $pengumuman = $get(
            "SELECT * FROM pengumuman WHERE id_owner=?" .
                ($admin ? "" : " AND tanggal_publish<=NOW()") .
                " ORDER BY tanggal_publish DESC",
            "id_pengumuman",
        );
        $keluhan = $get(
            "SELECT l.*,p.nama_penghuni,k.nomor_kamar,s.nama_kost FROM keluhan l JOIN penghuni p USING(id_penghuni) LEFT JOIN kamar k USING(id_kamar) LEFT JOIN kost s USING(id_kost) WHERE $scope ORDER BY id_keluhan DESC",
            "id_keluhan",
        );
        $keluar = $get(
            "SELECT a.*,p.nama_penghuni,p.status_penghuni FROM pengajuan_keluar a JOIN penghuni p USING(id_penghuni) WHERE $scope ORDER BY id_pengajuan DESC",
            "id_pengajuan",
        );
        return compact(
            "kost",
            "kamar",
            "penghuni",
            "tagihan",
            "pembayaran",
            "pengumuman",
            "keluhan",
            "keluar",
        );
    }
}
