<?php
use Kost\{DB, User, Owner, Data, PengajuanBerhenti};
date_default_timezone_set("Asia/Jakarta");
ini_set("display_errors", "0");
session_name("KELOLAKOSTV2");
session_start(["cookie_httponly" => true, "cookie_samesite" => "Lax", "use_strict_mode" => true]);
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Cache-Control: no-store");
require dirname(__DIR__) . "/vendor/autoload.php";
define("APP", dirname(__DIR__) . "/app");
$token = $_SESSION["csrf"] ??= bin2hex(random_bytes(24));
$page = is_string($_GET["p"] ?? null) ? $_GET["p"] : "dashboard";
$post = $_SERVER["REQUEST_METHOD"] === "POST";
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
try {
    DB::connect();
    PengajuanBerhenti::proses();
    $user = User::find((int) ($_SESSION["uid"] ?? 0));
    if ($post) {
        require APP . "/controllers/auth.php";
        require APP . "/controllers/aksi.php";
        prosesAksi($user);
        $_SESSION["flash"] = ["success", "Perubahan berhasil disimpan."];
        go($page === "tagihan" && $user instanceof Kost\Penghuni ? "pembayaran" : $page);
    }
    if ($user) {
        $admin = $user instanceof Owner;
        $data = Data::load($user);
        extract($data);
        if (isset($_GET["media"])) {
            $key = (int) ($_GET["id"] ?? 0);
            $name =
                $_GET["media"] === "foto"
                    ? $kost[$key]["foto_kost"] ?? ""
                    : $pembayaran[$key]["bukti_pembayaran"] ?? "";
            $path = dirname(__DIR__) . "/uploads/" . basename($name);
            if (!is_file($path)) {
                http_response_code(404);
                exit("Berkas tidak tersedia.");
            }
            header("Content-Type: " . mime_content_type($path));
            readfile($path);
            exit();
        }
        $menus = [
            "dashboard" => ["Ringkasan", "grid"],
            "kamar" => [$admin ? "Kamar" : "Kamar saya", "door-open"],
            "tagihan" => ["Tagihan", "receipt"],
            "pembayaran" => ["Pembayaran", "wallet2"],
            "pengumuman" => ["Pengumuman", "megaphone"],
            "keluhan" => ["Keluhan", "chat-left-text"],
            "keluar" => ["Pengajuan keluar", "box-arrow-right"],
        ];
        if ($admin) {
            $menus = array_replace(
                array_fill_keys(
                    [
                        "dashboard",
                        "kost",
                        "kamar",
                        "penghuni",
                        "tagihan",
                        "pembayaran",
                        "laporan",
                        "pengumuman",
                        "keluhan",
                        "keluar",
                    ],
                    null,
                ),
                $menus,
                [
                    "kost" => ["Data kost", "buildings"],
                    "penghuni" => ["Penghuni", "people"],
                    "laporan" => ["Laporan", "bar-chart"],
                ],
            );
        } else {
            $menus["profil"] = ["Profil saya", "person"];
        }
        if (!isset($menus[$page])) {
            http_response_code(403);
            exit("Akses ditolak.");
        }
        if ($page === "laporan") {
            require APP . "/controllers/laporan.php";
        }
    }
    require APP . "/views/layout.php";
} catch (Throwable $e) {
    if (isset($baru) && is_file($baru)) {
        unlink($baru);
    }
    if (!($e instanceof DomainException)) {
        error_log(get_class($e) . " " . $e->getCode() . " " . $e->getFile() . " " . $e->getLine());
    }
    if ($post) {
        $_SESSION["flash"] = [
            "danger",
            $e instanceof DomainException
                ? $e->getMessage()
                : ($e->getCode() === "23000"
                    ? "Data duplikat atau masih terhubung dengan data lain."
                    : "Gagal menyimpan. Periksa isian dan panjang teks."),
        ];
        go($page);
    }
    http_response_code(500);
    echo "Tidak dapat memuat aplikasi. Periksa config/config.php, impor SQL, dan log PHP.";
}
