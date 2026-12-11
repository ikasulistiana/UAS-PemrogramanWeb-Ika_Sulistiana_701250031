<?php
require_once __DIR__ . '/Anggota.php';

class Mahasiswa extends Anggota {
    public function getStatus() { return "Mahasiswa"; }
    public function getMaxPinjam() { return 3; }
    public function getLamaPinjam() { return 7; }
    public function getTarifDenda() { return 1000; }
}