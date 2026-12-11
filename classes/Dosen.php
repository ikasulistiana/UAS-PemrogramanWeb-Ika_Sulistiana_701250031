<?php
require_once __DIR__ . '/Anggota.php';

class Dosen extends Anggota {
    public function getStatus() { return "Dosen"; }
    public function getMaxPinjam() { return 5; }
    public function getLamaPinjam() { return 14; }
    public function getTarifDenda() { return 500; }
}