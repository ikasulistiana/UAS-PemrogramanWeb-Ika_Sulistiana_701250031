<?php
class Buku {
    private $kode;
    private $judul;
    private $penulis;
    private $stok;
    private $kategori;

    public function __construct($kode, $judul, $penulis, $stok, $kategori = "Umum") {
        $this->kode = $kode;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->stok = $stok;
        $this->kategori = $kategori;
    }

    public function getKode() { return $this->kode; }
    public function getJudul() { return $this->judul; }
    public function getPenulis() { return $this->penulis; }
    public function getStok() { return $this->stok; }
    public function getKategori() { return $this->kategori; }

    public function kurangiStok() {
        if ($this->stok > 0) {
            $this->stok--;
            return true;
        }
        return false;
    }

    public function tambahStok() {
        $this->stok++;
    }
}