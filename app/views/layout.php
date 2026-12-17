<?php
function icon($i)
{
    return '<i class="bi bi-' . $i . '" aria-hidden="true"></i>';
}
function brand()
{
    echo '<div class="brand">' . icon("house-door-fill") . " Kelola<span>Kost</span></div>";
}
function notice($f)
{
    if ($f) {
        echo '<div role="alert" class="alert alert-' . $f[0] . '">' . h($f[1]) . "</div>";
    }
}
function beginForm($action, $id = 0, $confirm = "")
{
    echo '<form method="post" enctype="multipart/form-data" data-confirm="' .
        h($confirm) .
        '"><input type="hidden" name="csrf" value="' .
        $GLOBALS["token"] .
        '"><input type="hidden" name="action" value="' .
        $action .
        '"><input type="hidden" name="id" value="' .
        $id .
        '">';
}
function finish($text = "Simpan", $class = "primary")
{
    echo '<button class="' . $class . '">' . $text . "</button></form>";
}
function field($key, $title, $value = "", $type = "text", $required = true, $extra = "")
{
    echo "<label>" . h($title);
    $attr = ' name="' . $key . '" ' . ($required ? "required " : "") . $extra;
    if (is_array($type)) {
        echo "<select" . $attr . '><option value="">Pilih…</option>';
        foreach ($type as $k => $v) {
            echo '<option value="' .
                h($k) .
                '" ' .
                ((string) $value === (string) $k ? "selected" : "") .
                ">" .
                h($v) .
                "</option>";
        }
        echo "</select>";
    } elseif ($type === "area") {
        echo '<textarea rows="3"' . $attr . ">" . h($value) . "</textarea>";
    } else {
        echo '<input type="' . $type . '" value="' . h($value) . '"' . $attr . ">";
    }
    echo "</label>";
}
function badge($v)
{
    $color = match ($v) {
        "lunas", "selesai", "aktif", "diterima", "dikonfirmasi", "terisi" => "green",
        "ditolak", "terlambat" => "red",
        "nonaktif", "kosong" => "grey",
        default => "gold",
    };
    return '<span class="pill ' . $color . '">' . h(label($v)) . "</span>";
}
function openBox($name, $title, $button = "Detail", $class = "light")
{
    echo '<button type="button" class="' .
        $class .
        '" data-open="' .
        $name .
        '">' .
        $button .
        '</button><dialog id="' .
        $name .
        '"><header><h2>' .
        h($title) .
        '</h2><button type="button" aria-label="Tutup" data-close>×</button></header>';
}
function closeBox()
{
    echo "</dialog>";
}
function photo($s)
{
    $exists = is_file(dirname(__DIR__, 2) . "/uploads/" . basename($s["foto_kost"] ?? ""));
    echo $exists
        ? '<img class="photo" alt="Foto kost" src="?media=foto&id=' . $s["id_kost"] . '">'
        : '<div class="emptyphoto">' . icon("buildings") . " Foto belum tersedia</div>";
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $user ? $menus[$page][0] : "Masuk" ?> · Kelola Kost</title>
<link rel="stylesheet" href="assets/bootstrap.min.css"><link rel="stylesheet" href="assets/icons.css"><link rel="stylesheet" href="assets/style.css">
<script defer src="assets/script.js"></script></head>
<body>
<?php if (!$user): ?>
<?php require __DIR__ . "/login.php"; ?>
<?php else: ?>
<aside><?php brand(); ?><nav>
<?php foreach ($menus as $k => [$title, $ico]): ?>
<?php if (in_array($k, ["dashboard", "tagihan", "pengumuman"])): ?><small><?= [
    "dashboard" => "Utama",
    "tagihan" => "Keuangan",
    "pengumuman" => "Layanan",
][$k] ?></small><?php endif; ?>
<a class="<?= $page === $k ? "selected" : "" ?>" href="?p=<?= $k ?>"><?= icon($ico) . $title ?></a>
<?php endforeach; ?></nav>
<?php
beginForm("logout", 0, "Keluar dari akun ini?");
finish(icon("box-arrow-left") . " Keluar akun", "out");
?>
</aside><div id="shade"></div>
<main class="workspace"><header class="top"><button id="menu" aria-label="Menu"><?= icon(
    "list",
) ?></button>
<div class="crumb"><button id="fold" aria-label="Ringkas menu"><?= icon(
    "layout-sidebar",
) ?></button><?= h($menus[$page][0]) ?></div><div class="date"><?= icon("calendar3") ?> &nbsp; <?= tgl(
     date("Y-m-d"),
 ) ?></div>
<div class="account"><div class="avatar"><?= h(strtoupper(substr($user->nama, 0, 1))) ?></div><div><?= h(
    $user->nama,
) ?><small><?= $admin ? "Pemilik kost" : "Penghuni" ?></small></div></div></header>
<div class="content"><?php notice($flash); ?>
<?php if ($page === "dashboard"):
    require __DIR__ . "/dashboard.php";
else:
     ?>
<div class="heading"><div><small><?= $admin
    ? "PENGELOLAAN KOST"
    : "LAYANAN PENGHUNI" ?></small><h1><?= $menus[$page][0] ?></h1></div>
<?php
require __DIR__ . "/form.php";
if (isset($data[$page]) && ($admin || $page !== "kamar")) {
    require __DIR__ . "/" . $page . ".php";
    if (
        in_array(
            $page,
            $admin ? ["kost", "kamar", "penghuni", "tagihan", "pengumuman"] : ["keluhan", "keluar"],
        )
    ) {
        editor($page);
    }
}
?></div>
<?php if ($page === "laporan") {
    require __DIR__ . "/laporan.php";
} elseif ($page === "profil" || (!$admin && $page === "kamar")) {
    require __DIR__ . "/profil.php";
} else {
    require __DIR__ . "/tabel.php";
}
endif; ?>
</div></main>
<?php endif; ?><dialog id="confirmBox"><h2>Konfirmasi</h2><p></p><div><button class="light" id="cancel">Batal</button><button class="primary" id="agree">Lanjutkan</button></div></dialog></body></html>
