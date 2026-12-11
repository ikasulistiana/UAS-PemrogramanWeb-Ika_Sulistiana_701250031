<?php
require_once __DIR__ . '/Anggota.php';
require_once __DIR__ . '/Buku.php';

class Peminjaman {
    private $anggota;
    private $buku;
    private $tanggalPinjam;
    private $tanggalKembali = null;
    private $denda = 0;

    public function __construct($anggota, $buku, $tanggalPinjam) {
        $this->anggota = $anggota;
        $this->buku = $buku;
        $this->tanggalPinjam = $tanggalPinjam;
    }

    public function getAnggota() { return $this->anggota; }
    public function getBuku() { return $this->buku; }
    public function getTanggalPinjam() { return $this->tanggalPinjam; }
    public function getTanggalKembali() { return $this->tanggalKembali; }
    public function getDenda() { return $this->denda; }

    public function getJatuhTempo() {
        $tempo = new DateTime($this->tanggalPinjam);
        $tempo->modify('+' . $this->anggota->getLamaPinjam() . ' days');
        return $tempo;
    }

    public function hitungKeterlambatan() {
        if ($this->tanggalKembali === null) {
            return 0;
        }
        $tempo = $this->getJatuhTempo();
        $kembali = new DateTime($this->tanggalKembali);
        if ($kembali > $tempo) {
            return $tempo->diff($kembali)->days;
        }
        return 0;
    }

    public function hitungDenda() {
        $denda = $this->hitungKeterlambatan() * $this->anggota->getTarifDenda();

        switch ($this->anggota->getLevel()) {
            case "Gold":
                $denda = $denda * 0.5;
                break;
            case "Silver":
                $denda = $denda * 0.75;
                break;
        }
        return $denda;
    }

    public function prosesKembali($tanggalKembali) {
        if (strtotime($tanggalKembali) < strtotime($this->tanggalPinjam)) {
            return false;
        }

        $this->tanggalKembali = $tanggalKembali;
        $this->denda = $this->hitungDenda();
        $this->buku->tambahStok();

        if ($this->hitungKeterlambatan() == 0) {
            $this->anggota->tambahPoin(2);
        }
        return true;
    }
}