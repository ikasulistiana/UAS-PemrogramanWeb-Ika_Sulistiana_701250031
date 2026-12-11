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
