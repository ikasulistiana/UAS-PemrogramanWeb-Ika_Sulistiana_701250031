<?php
class Anggota {
    protected $nama;
    private $poin = 0;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function getNama() { return $this->nama; }
    public function getPoin() { return $this->poin; }

    public function tambahPoin($jumlah) {
        $this->poin += $jumlah;
    }

    public function getLevel() {
        if ($this->poin >= 25) {
            return "Gold";
        } elseif ($this->poin >= 10) {
            return "Silver";
        }
        return "Bronze";
    }

    public function getStatus() { return "Anggota"; }
    public function getMaxPinjam() { return 1; }
    public function getLamaPinjam() { return 3; }
    public function getTarifDenda() { return 1000; }
}