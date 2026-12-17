<section class="panel narrow">
<?php
$p = reset($penghuni);
if ($page === "profil"):

    beginForm("profil", $p["id_penghuni"]);
    profilFields($p);
    ?>
<hr><h2>Ganti password</h2><p>Kosongkan kedua kolom jika password tetap sama.</p>
<?php
field("lama", "Password lama", "", "password", false);
field("password", "Password baru", "", "password", false, 'minlength="8"');
finish("Simpan profil");

else:

    $k = reset($kamar);
    $s = reset($kost);
    photo($s);
    ?>
<h1><?= h($s["nama_kost"]) ?></h1><p><?= h($s["alamat"]) ?></p>
<?php foreach (
    [
        "Kontak" => $s["kontak"],
        "Fasilitas kost" => $s["fasilitas"],
        "Nomor kamar" => $k["nomor_kamar"],
        "Harga bulanan" => rupiah($k["harga_kost"]),
        "Fasilitas kamar" => $k["fasilitas_kamar"],
        "Status" => label($k["status_kamar"]),
        "Mulai menghuni" => tgl($p["tanggal_masuk"]),
    ]
    as $l => $v
) {
    echo '<div class="line"><b>' . $l . "</b>" . h($v) . "</div>";
}
endif;
?></section>
