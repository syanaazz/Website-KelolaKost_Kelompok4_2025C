<?php
use Kost\DB;
function cek(mixed $ok, string $pesan = "Data tidak valid atau akses ditolak."): void
{
    if (!$ok) {
        throw new DomainException($pesan);
    }
}
function input(string $k, bool $required = true): string
{
    $v = $_POST[$k] ?? "";
    cek(is_string($v));
    $v = trim($v);
    cek(!$required || $v !== "", "Lengkapi " . str_replace("_", " ", $k) . ".");
    return $v;
}
function validDate(string $v): string
{
    cek(
        preg_match('/^\d{4}-\d\d-\d\d$/D', $v) && date("Y-m-d", strtotime($v) ?: 0) === $v,
        "Tanggal tidak valid.",
    );
    return $v;
}
function uang(string $k): string
{
    $v = input($k);
    cek(preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $v) && $v > 0, "Nominal harus positif.");
    return $v;
}
// Nama tabel dan kolom diberikan oleh model, tidak berasal dari formulir.
function save(string $table, string $key, int $id, array $r): void
{
    $cols = array_keys($r);
    $params = array_values($r);
    if ($id) {
        $set = implode("=?,", $cols) . "=?";
        DB::run("UPDATE $table SET $set WHERE $key=?", [...$params, $id]);
    } else {
        $marks = implode(",", array_fill(0, count($r), "?"));
        DB::run("INSERT INTO $table (" . implode(",", $cols) . ") VALUES ($marks)", $params);
    }
}
function uploadFile(string $key): string
{
    $f = $_FILES[$key] ?? null;
    cek($f && $f["error"] === 0 && $f["size"] <= 2097152, "Pilih gambar maksimal 2 MB.");
    $path = $f["tmp_name"];
    $ext =
        ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"][
            mime_content_type($path)
        ] ?? null;
    cek($ext && @getimagesize($path), "Gunakan JPG, PNG atau WebP.");
    $name = bin2hex(random_bytes(16)) . "." . $ext;
    $dest = dirname(__DIR__) . "/uploads/" . $name;
    cek(move_uploaded_file($path, $dest), "Tidak bisa menyimpan gambar.");
    $GLOBALS["baru"] = $dest;
    return $name;
}
function h($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
function label($v): string
{
    return ucfirst(str_replace("_", " ", $v));
}
function rupiah($n): string
{
    return "Rp" . number_format($n, fmod((float) $n, 1) ? 2 : 0, ",", ".");
}
function tgl($date, $format = "d M Y"): string
{
    return strtr(date($format, strtotime($date)), [
        "May" => "Mei",
        "Aug" => "Agu",
        "Oct" => "Okt",
        "Dec" => "Des",
    ]);
}
function go($page = "dashboard"): never
{
    header("Location: ?p=" . urlencode($page), true, 303);
    exit();
}
