<?php
require_once 'classes/Buku.php';

$buku = new Buku("B001", "Pemrograman PHP", "Andi", 5);

echo "Kode: " . $buku->getKode() . "<br>";
echo "Judul: " . $buku->getJudul() . "<br>";
echo "Penulis: " . $buku->getPenulis() . "<br>";
echo "Stok: " . $buku->getStok();
