<?php
require_once __DIR__ . '/Anggota.php';

class Umum extends Anggota {
    public function getStatus() { return "Umum"; }
    public function getMaxPinjam() { return 2; }
    public function getLamaPinjam() { return 5; }
    public function getTarifDenda() { return 2000; }
}