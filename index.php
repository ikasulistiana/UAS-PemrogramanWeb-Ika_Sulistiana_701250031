<?php
require_once 'classes/Buku.php';
require_once 'classes/Mahasiswa.php';
require_once 'classes/Dosen.php';
require_once 'classes/Umum.php';

$daftarAnggota = [
    new Mahasiswa("Ika"),
    new Dosen("Pak Budi"),
    new Umum("Siti"),
];

foreach ($daftarAnggota as $a) {
    echo $a->getNama() . " | " . $a->getStatus()
       . " | Maks: " . $a->getMaxPinjam() . " buku"
       . " | Lama: " . $a->getLamaPinjam() . " hari"
       . " | Denda: Rp" . $a->getTarifDenda()
       . " | Level: " . $a->getLevel() . "<br>";
}

require_once 'classes/Peminjaman.php';

$ika = $daftarAnggota[0];
$buku = new Buku("B001", "Pemrograman PHP", "Andi", 5);
$pinjam = new Peminjaman($ika, $buku, "2026-12-01");
$pinjam->prosesKembali("2026-12-12");

echo "<br>Terlambat: " . $pinjam->hitungKeterlambatan() . " hari<br>";
echo "Denda: Rp" . $pinjam->getDenda() . "<br>";
echo "Poin Ika: " . $ika->getPoin();