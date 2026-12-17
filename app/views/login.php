<main class="login">
<section class="interior"><div><?php brand(); ?></div><div><small>SURABAYA &nbsp; • &nbsp; JAWA TIMUR</small><h1>Ruang nyaman,<br>urusan lebih ringan.</h1></div></section>
<section class="signin"><div><?php brand(); ?><h1>Selamat datang</h1><p>Gunakan akun pemilik atau penghuni untuk masuk.</p>
<?php
notice($flash);
beginForm("login");
field(
    "username",
    "Username",
    "",
    "text",
    true,
    'autocomplete="username" placeholder="Masukkan username"',
);
field(
    "password",
    "Password",
    "",
    "password",
    true,
    'autocomplete="current-password" placeholder="Masukkan password"',
);
?>
<button type="button" id="show" aria-label="Tampilkan password"><?= icon("eye") ?></button>
<?php finish("Masuk &nbsp; " . icon("arrow-right")); ?>
<footer>Belum punya akun? Hubungi pemilik kost.</footer></div></section></main>
