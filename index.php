<?php
require_once 'classes/Buku.php';
require_once 'classes/Mahasiswa.php';
require_once 'classes/Dosen.php';
require_once 'classes/Umum.php';
require_once 'classes/Peminjaman.php';

session_start();

// Reset semua data
if (isset($_GET['reset'])) {
    unset($_SESSION['data']);
    header("Location: index.php");
    exit;
}

// Data awal (disimpan di session, satu kunci supaya relasi objek tetap terjaga)
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [
        'buku' => [
            new Buku("M001", "Kalkulus Dasar", "Purcell", 3, "Matematika"),
            new Buku("M002", "Aljabar Linear", "Anton", 2, "Matematika"),
            new Buku("M003", "Statistika Dasar", "Walpole", 4, "Matematika"),
            new Buku("N001", "Laskar Pelangi", "Andrea Hirata", 3, "Novel"),
            new Buku("N002", "Bumi", "Tere Liye", 2, "Novel"),
            new Buku("N003", "Negeri 5 Menara", "Ahmad Fuadi", 2, "Novel"),
            new Buku("P001", "Pemrograman PHP", "Andi", 3, "Pemrograman"),
            new Buku("P002", "Dasar JavaScript", "Budi", 2, "Pemrograman"),
            new Buku("P003", "Basis Data MySQL", "Siti", 3, "Pemrograman"),
        ],
        'anggota' => [],
        'riwayat' => [],
    ];
}
$data = &$_SESSION['data'];

$pesan = "";
$tipe = "info";

// Fungsi: hitung buku yang sedang dipinjam anggota
function hitungAktif($riwayat, $anggota) {
    $jumlah = 0;
    foreach ($riwayat as $p) {
        if ($p->getAnggota() === $anggota && $p->getTanggalKembali() === null) {
            $jumlah++;
        }
    }
    return $jumlah;
}

// Fungsi: format rupiah
function rupiah($angka) {
    return "Rp" . number_format($angka, 0, ',', '.');
}

// Fungsi: kelompokkan buku berdasarkan kategori
function kelompokkanBuku($daftarBuku) {
    $kelompok = [];
    foreach ($daftarBuku as $b) {
        $kelompok[$b->getKategori()][] = $b;
    }
    return $kelompok;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    // ===== PROSES PINJAM =====
    if ($aksi === 'pinjam') {
        $nama = trim($_POST['nama'] ?? '');
        $status = $_POST['status'] ?? '';
        $kode = $_POST['kode_buku'] ?? '';
        $tglPinjam = $_POST['tanggal_pinjam'] ?? '';

        // Cari anggota lama, atau buat baru sesuai status (switch-case)
        $key = strtolower($nama);
        $anggota = $data['anggota'][$key] ?? null;
        if ($anggota === null && $nama !== '') {
            switch ($status) {
                case "Mahasiswa":
                    $anggota = new Mahasiswa($nama);
                    break;
                case "Dosen":
                    $anggota = new Dosen($nama);
                    break;
                default:
                    $anggota = new Umum($nama);
                    break;
            }
        }

        // Cari buku yang dipilih (foreach)
        $bukuDipilih = null;
        foreach ($data['buku'] as $b) {
            if ($b->getKode() === $kode) {
                $bukuDipilih = $b;
                break;
            }
        }

        // Validasi 1: input tidak boleh kosong
        if ($nama === '' || $status === '' || $kode === '' || $tglPinjam === '') {
            $pesan = "Semua kolom wajib diisi.";
            $tipe = "danger";
        }
        // Validasi 2: stok buku harus ada
        elseif ($bukuDipilih === null || $bukuDipilih->getStok() <= 0) {
            $pesan = "Stok buku habis.";
            $tipe = "danger";
        }
        // Validasi 3: kuota pinjam anggota
        elseif (hitungAktif($data['riwayat'], $anggota) >=
                $anggota->getMaxPinjam() + ($anggota->getLevel() === "Gold" ? 1 : 0)) {
            $pesan = $anggota->getNama() . " sudah mencapai batas pinjam.";
            $tipe = "warning";
        }
        else {
            $data['anggota'][$key] = $anggota;
            $bukuDipilih->kurangiStok();
            $data['riwayat'][] = new Peminjaman($anggota, $bukuDipilih, $tglPinjam);
            $pesan = "Peminjaman berhasil dicatat.";
            $tipe = "success";
        }
    }

    // ===== PROSES KEMBALI =====
    if ($aksi === 'kembali') {
        $id = $_POST['id'] ?? '';
        $tglKembali = $_POST['tanggal_kembali'] ?? '';

        if ($id === '' || $tglKembali === '' || !isset($data['riwayat'][$id])) {
            $pesan = "Pilih transaksi dan isi tanggal kembali.";
            $tipe = "danger";
        } else {
            $p = $data['riwayat'][$id];
            // Validasi 4: tanggal kembali tidak boleh sebelum tanggal pinjam
            if (!$p->prosesKembali($tglKembali)) {
                $pesan = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";
                $tipe = "danger";
            } else {
                $pesan = "Buku dikembalikan. Terlambat " . $p->hitungKeterlambatan()
                       . " hari, denda " . rupiah($p->getDenda()) . ".";
                $tipe = "success";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Perpustakaan Kampus</h3>
        <a href="?reset=1" class="btn btn-outline-danger btn-sm">Reset Data</a>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert alert-<?= $tipe ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <!-- Daftar buku -->
    <div class="card mb-4">
        <div class="card-header">Daftar Buku</div>
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Stok</th></tr></thead>
            <tbody>
            <?php foreach (kelompokkanBuku($data['buku']) as $kategori => $daftar): ?>
                <tr class="table-secondary">
                    <td colspan="4"><strong><?= $kategori ?></strong></td>
                </tr>
                <?php foreach ($daftar as $b): ?>
                    <tr>
                        <td><?= $b->getKode() ?></td>
                        <td><?= $b->getJudul() ?></td>
                        <td><?= $b->getPenulis() ?></td>
                        <td><?= $b->getStok() ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row">
        <!-- Form pinjam -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">Form Peminjaman</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="pinjam">
                        <div class="mb-2">
                            <label class="form-label">Nama Anggota</label>
                            <input type="text" name="nama" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option>Mahasiswa</option>
                                <option>Dosen</option>
                                <option>Umum</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Buku</label>
                            <select name="kode_buku" class="form-select">
                                <option value="">-- Pilih --</option>
                                <?php foreach (kelompokkanBuku($data['buku']) as $kategori => $daftar): ?>
                                    <optgroup label="<?= $kategori ?>">
                                        <?php foreach ($daftar as $b): ?>
                                            <option value="<?= $b->getKode() ?>"><?= $b->getJudul() ?> (stok <?= $b->getStok() ?>)</option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control">
                        </div>
                        <button class="btn btn-primary">Pinjam</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Form kembali -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">Form Pengembalian</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="kembali">
                        <div class="mb-2">
                            <label class="form-label">Transaksi</label>
                            <select name="id" class="form-select">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($data['riwayat'] as $i => $p): ?>
                                    <?php if ($p->getTanggalKembali() === null): ?>
                                        <option value="<?= $i ?>">
                                            <?= $p->getAnggota()->getNama() ?> - <?= $p->getBuku()->getJudul() ?>
                                            (tempo <?= $p->getJatuhTempo()->format('d-m-Y') ?>)
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control">
                        </div>
                        <button class="btn btn-success">Kembalikan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat -->
    <div class="card">
        <div class="card-header">Riwayat Peminjaman</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th><th>Anggota</th><th>Status</th><th>Level</th><th>Poin</th>
                        <th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th>
                        <th>Terlambat</th><th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($data['riwayat'] as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $p->getAnggota()->getNama() ?></td>
                        <td><?= $p->getAnggota()->getStatus() ?></td>
                        <td><?= $p->getAnggota()->getLevel() ?></td>
                        <td><?= $p->getAnggota()->getPoin() ?></td>
                        <td><?= $p->getBuku()->getJudul() ?></td>
                        <td><?= $p->getTanggalPinjam() ?></td>
                        <td><?= $p->getJatuhTempo()->format('Y-m-d') ?></td>
                        <td><?= $p->getTanggalKembali() ?? '<span class="badge bg-warning text-dark">Dipinjam</span>' ?></td>
                        <td><?= $p->hitungKeterlambatan() ?> hari</td>
                        <td><?= rupiah($p->getDenda()) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($data['riwayat']) === 0): ?>
                    <tr><td colspan="11" class="text-center text-muted">Belum ada peminjaman.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>