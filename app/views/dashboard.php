<?php
function bars($rows)
{
    $values = [];
    for ($i = 5; $i >= 0; $i--) {
        $m = date("Y-m", strtotime("first day of -$i months"));
        $values[$m] = Kost\Pembayaran::total($rows, $m);
    }
    $max = max(1, max($values));
    echo '<div class="bars">';
    foreach ($values as $m => $amt) {
        echo '<div title="' .
            rupiah($amt) .
            '"><b>' .
            ($amt >= 1000000
                ? str_replace(".", ",", round($amt / 1000000, 2)) . " jt"
                : ($amt >= 1000
                    ? round($amt / 1000) . " rb"
                    : $amt)) .
            '</b><div style="height:' .
            (3 + (100 * $amt) / $max) .
            'px"></div>' .
            tgl($m . "-01", "M") .
            "</div>";
    }
    echo "</div>";
} ?>
<?php
if (!$admin) {
    $s = reset($kost);
    $k = reset($kamar);
}
$waiting = count(array_filter($pembayaran, fn($p) => $p["status_verifikasi"] === "menunggu"));
$tasks = count(array_filter($keluar, fn($r) => $r["status_pengajuan"] === "menunggu"));
?>
<div class="heading welcome">
<div><small><?= $admin ? "RINGKASAN PEMILIK" : "KAMAR " . h($k["nomor_kamar"]) ?></small>
<h1>Halo, <?= h(explode(" ", $user->nama)[0]) ?>!</h1>
<p><?php if ($admin):
    $waiting ?> pembayaran perlu diperiksa · <?= $tasks ?> pengajuan keluar baru
<?php
else:
    h($s["nama_kost"]) ?> · <?= rupiah($k["harga_kost"]) ?> / bulan<?php
endif; ?></p>
<a class="primary" href="?p=tagihan<?= $admin ? "&baru=1" : "" ?>"><?= icon(
    $admin ? "plus-lg" : "receipt",
) ?> <?= $admin ? "Buat tagihan" : "Lihat tagihan" ?></a></div>
</div>
<?php if (!$admin):
    $pending = array_filter($tagihan, fn($r) => $r["status_tagihan"] === "belum_bayar");
    if ($pending):
        $bill = end($pending); ?>
<a class="bill" href="?p=tagihan"><?= icon("clock") ?> <span>Tagihan <?= tgl(
     $bill["periode_bulan"],
     "M Y",
 ) ?> · <?= rupiah($bill["jumlah_tagihan"]) ?> · Jatuh tempo <?= tgl(
     $bill["tanggal_jatuh_tempo"],
 ) ?></span><?= icon("arrow-right") ?></a>
<?php
    endif;
endif; ?>
<div class="stats <?= $admin ? "" : "tenant" ?>"><?php foreach (
    $user->getDashboard($data)
    as [$name, $value, $ico, $link]
): ?>
<a href="?p=<?= $link ?>"><?= icon($ico) ?><span><?= $name ?><strong><?= h($value) ?></strong></span></a>
<?php endforeach; ?></div>
<?php if ($admin):

    $total = count($kamar);
    $used = count(array_filter($kamar, fn($r) => $r["status_kamar"] === "terisi"));
    $pct = round((100 * $used) / max(1, $total));
    ?>
<div class="pair"><section class="panel"><header><h2>Pemasukan</h2><a href="?p=laporan">Laporan <?= icon(
    "arrow-up-right",
) ?></a></header><p>6 bulan terakhir · pembayaran diterima</p><?php bars($pembayaran); ?></section>
<section class="panel"><h2>Hunian kamar</h2><p><?= $total ?> kamar di <?= count($kost) ?> kost</p>
<div class="ring" style="--pct:<?= $pct ?>%"><b><?= $pct ?>%</b></div>
<div class="legend"><span>Terisi <b><?= $used ?></b></span><span>Kosong <b><?= $total -
    $used ?></b></span></div></section></div>
<?php
endif; ?>
<div class="pair"><section class="panel"><header><h2>Pembayaran terbaru</h2><a href="?p=pembayaran">Lihat semua</a></header>
<?php
if (!$pembayaran) {
    echo "<p>Belum ada transaksi.</p>";
}
foreach (array_slice($pembayaran, 0, 4) as $b): ?>
<div class="line"><div><b><?= h(
    $admin ? $b["nama_penghuni"] : tgl($b["periode_bulan"], "M Y"),
) ?></b><small><?= tgl($b["tanggal_pembayaran"]) ?></small></div><b><?= rupiah(
    $b["jumlah_bayar"],
) ?></b><?= badge($b["status_verifikasi"]) ?></div>
<?php endforeach;
?></section>
<section class="panel"><header><h2>Pengumuman</h2><a href="?p=pengumuman"><?= icon(
    "arrow-up-right",
) ?></a></header>
<?php
if (!$pengumuman) {
    echo "<p>Belum ada pengumuman.</p>";
}
foreach (array_slice($pengumuman, 0, 3) as $a): ?>
<a class="line" href="?p=pengumuman"><div><?= h($a["judul"]) ?><small><?= tgl(
    $a["tanggal_publish"],
) ?></small></div><?= icon("chevron-right") ?></a>
<?php endforeach;
?></section></div>
