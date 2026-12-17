<?php
namespace Kost;
/** Status kamar hanya berubah melalui penempatan atau pelepasan penghuni. */
final class Kamar
{
    private function __construct(
        private int $id,
        private string $statusKamar,
        private string $hargaKamar,
    ) {}
    public static function lock(int $id, int $owner): self
    {
        $r =
            DB::run(
                "SELECT k.* FROM kamar k JOIN kost s USING(id_kost) WHERE k.id_kamar=? AND s.id_owner=? FOR UPDATE",
                [$id, $owner],
            )[0] ?? null;
        cek($r, "Kamar tidak ditemukan.");
        return new self($id, $r["status_kamar"], $r["harga_kost"]);
    }
    public function harga(): string
    {
        return $this->hargaKamar;
    }
    public function tempatkan(bool $isi): void
    {
        if ($isi) {
            cek($this->statusKamar === "kosong", "Kamar sudah terisi.");
        }
        $this->statusKamar = $isi ? "terisi" : "kosong";
        DB::run("UPDATE kamar SET status_kamar=? WHERE id_kamar=?", [$this->statusKamar, $this->id]);
    }
    public static function simpan(int $id, array $data): void
    {
        $s = (int) input("id_kost");
        cek(isset($data["kost"][$s]));
        if ($id) {
            cek($data["kamar"][$id]["id_kost"] == $s, "Kost asal kamar tidak boleh berubah.");
        }
        save("kamar", "id_kamar", $id, [
            "id_kost" => $s,
            "nomor_kamar" => input("nomor_kamar"),
            "harga_kost" => uang("harga_kost"),
            "fasilitas_kamar" => input("fasilitas_kamar", false),
        ]);
    }
}
