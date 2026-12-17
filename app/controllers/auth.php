<?php
use Kost\User;
cek(hash_equals($token, input("csrf", false)), "Sesi kedaluwarsa. Coba kembali.");
if (input("action") === "logout") {
    $_SESSION = [];
    session_destroy();
    go();
}
if (!$user) {
    cek(input("action") === "login", "Silakan masuk kembali.");
    $uid = User::login(input("username"), input("password"));
    cek(User::find($uid), "Profil tidak tersedia.");
    session_regenerate_id(true);
    $_SESSION = ["uid" => $uid];
    go();
}
