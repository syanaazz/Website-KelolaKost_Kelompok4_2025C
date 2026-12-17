<section class="panel">
<form class="tools"><input type="hidden" name="p" value="laporan">
<select name="lokasi" aria-label="Kost"><option value="0">Semua kost</option><?php foreach (
    $kost
    as $id => $s
) {
    echo '<option value="' .
        $id .
        '" ' .
        ($id === $lokasi ? "selected" : "") .
        ">" .
        h($s["nama_kost"]) .
        "</option>";
} ?></select>
<input aria-label="Tahun atau bulan" name="periode" value="<?= h(
    $periode,
) ?>" placeholder="2026 atau 2026-09" pattern="[0-9]{4}(-(0[1-9]|1[0-2]))?">
<button class="primary">Terapkan</button><button class="light" name="csv" value="1">Unduh CSV</button><button type="button" class="light" id="print">Cetak</button></form>
<p>Pembayaran diterima · <?= h($kost[$lokasi]["nama_kost"] ?? "Semua kost") ?> · <?= h(
     $periode ?: "Semua periode",
 ) ?></p>
<h1><?= rupiah(Kost\Pembayaran::total($income)) ?></h1>
<?php foreach ($summary as $m => $v): ?><div class="line"><b><?= tgl(
    $m . "-01",
    "M Y",
) ?></b><meter value="<?= $v ?>" max="<?= max(1, max($summary)) ?>"></meter><?= rupiah(
    $v,
) ?></div><?php endforeach; ?>
<?php foreach ([$annual, $byKost] as $group) {
    foreach ($group as $key => $sum) {
        echo '<div class="line"><b>' . h($key) . "</b>" . rupiah($sum) . "</div>";
    }
} ?>
</section><section class="panel"><h2>Rincian pemasukan</h2>
<?php
if (!$income) {
    echo "<p>Belum ada pembayaran diterima.</p>";
}
foreach ($income as $b): ?><div class="line"><div><?= h($b["nama_penghuni"]) ?><small><?= h(
    $b["nama_kost"],
) ?> · <?= tgl($b["tanggal_pembayaran"]) ?></small></div><?= rupiah(
    $b["jumlah_bayar"],
) ?></div><?php endforeach;
?></section>
