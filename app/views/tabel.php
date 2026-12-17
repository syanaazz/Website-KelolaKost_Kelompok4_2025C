<?php
if (!$admin) {
    unset($fields["nama_penghuni"], $fields["nomor_kamar"]);
}
$rows = $data[$page];
function cell($key, $v)
{
    if ($v === null || $v === "") {
        return "—";
    }
    if (str_starts_with($key, "status_")) {
        return badge($v);
    }
    if (str_starts_with($key, "tanggal_")) {
        return tgl($v, $key === "tanggal_publish" ? "d M Y H:i" : "d M Y");
    }
    if ($key === "periode_bulan") {
        return tgl($v, "M Y");
    }
    if (in_array($key, ["harga_kost", "jumlah_tagihan", "jumlah_bayar"])) {
        return rupiah($v);
    }
    return nl2br(h($v));
}
?>
<section class="panel listing <?= $page === "kamar" ? "rooms gridmode" : "" ?>"><div class="tools">
<input type="search" placeholder="Cari di daftar ini…" aria-label="Cari">
<?php
foreach (array_keys($fields) as $k) {
    if (str_starts_with($k, "status_") || in_array($k, ["nama_kost", "periode_bulan"])) {
        $values = array_unique(array_filter(array_column($rows, $k)));
        echo '<select aria-label="' .
            $fields[$k] .
            '" data-filter="' .
            $k .
            '"><option value="">Semua ' .
            strtolower($fields[$k]) .
            "</option>";
        foreach ($values as $v) {
            echo '<option value="' . h($v) . '">' . cellText($k, $v) . "</option>";
        }
        echo "</select>";
    }
}
function cellText($k, $v)
{
    return $k === "periode_bulan" ? tgl($v, "M Y") : h(str_starts_with($k, "status_") ? label($v) : $v);
}
?>
<?php if (
    $page === "kamar"
): ?><div class="modes"><button type="button" aria-pressed="true" aria-label="Kartu" id="grid"><?= icon(
    "grid",
) ?> Kartu</button><button type="button" aria-pressed="false" aria-label="Tabel" id="list"><?= icon(
     "list-ul",
 ) ?> Tabel</button></div><?php endif; ?>
</div><div class="table-responsive"><table><thead><tr><?php foreach ($fields as $title) {
    echo "<th>" . $title . "</th>";
} ?><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $id => $r): ?>
<tr>
<?php
if ($page === "kamar"):

    $foto = $kost[$r["id_kost"]]["foto_kost"] ?? "";
    $real = is_file(dirname(__DIR__, 2) . "/uploads/" . basename($foto));
    $cover = $real ? "?media=foto&id=" . $r["id_kost"] : "assets/kamar" . ((($id - 1) % 3) + 1) . ".jpg";
    ?>
<td class="cover"><img src="<?= h($cover) ?>" alt=""><?= badge($r["status_kamar"]) ?><small><?= $real
    ? "Foto kost"
    : "Ilustrasi" ?></small></td>
<?php
endif;
foreach ($fields as $k => $title): ?>
<td data-key="<?= $k ?>" data-value="<?= h($r[$k]) ?>"><?= cell($k, $r[$k]) ?>
<?php if ($k === "tanggal_jatuh_tempo" && $r[$k] < date("Y-m-d") && $r["status_tagihan"] !== "lunas") {
    echo "<br>" . badge("terlambat");
} ?></td>
<?php endforeach;
?>
<?php if ($page === "kamar"): ?><td class="facilities"><?= icon("stars") ?> <?= h(
     $r["fasilitas_kamar"] ?: "Fasilitas belum diisi",
 ) ?></td><?php endif; ?>
<td class="actions">
<?php
$btn = match (true) {
    !$admin && $page === "tagihan" && $r["status_tagihan"] === "belum_bayar" => "Bayar",
    $admin && $page === "pembayaran" && $r["status_verifikasi"] === "menunggu" => "Verifikasi",
    $admin && $page === "keluhan" => "Tanggapi",
    $admin && $page === "keluar" && $r["status_pengajuan"] === "menunggu" => "Tinjau",
    default => "Detail",
};
openBox("row" . $id, $menus[$page][0], $btn, $btn === "Detail" ? "light" : "primary");
if ($page === "kost") {
    photo($r);
}
foreach ($r as $key => $v) {
    if (
        str_starts_with($key, "id_") ||
        in_array($key, ["created_at", "updated_at", "foto_kost", "bukti_pembayaran"])
    ) {
        continue;
    }
    echo '<div class="line"><b>' . label($key) . "</b><div>" . cell($key, $v) . "</div></div>";
}
if (function_exists("aksiDetail")) {
    aksiDetail($btn, $id, $r);
}
$editable = $admin && in_array($page, ["kost", "kamar", "penghuni", "pengumuman"]);
if ($editable) {
    if ($page === "penghuni" && $r["status_penghuni"] === "aktif") {
        beginForm("nonaktif", $id, "Nonaktifkan akun dan kosongkan kamar sekarang?");
        finish("Nonaktifkan sekarang", "light");
    }
    beginForm("hapus", $id, "Hapus data ini secara permanen?");
    echo '<input type="hidden" name="tabel" value="' . $page . '">';
    finish("Hapus data", "danger");
}
closeBox();
if ($editable && ($r["status_penghuni"] ?? "aktif") === "aktif") {
    editor($page, $id, $r);
}
?></td></tr>
<?php endforeach; ?></tbody></table></div>
<p id="empty" hidden>Belum ada data yang sesuai.</p>
<header class="pager"><span></span><div><button id="prev" aria-label="Sebelumnya"><?= icon(
    "chevron-left",
) ?></button><button id="next" aria-label="Selanjutnya"><?= icon(
    "chevron-right",
) ?></button></div></header>
</section>
