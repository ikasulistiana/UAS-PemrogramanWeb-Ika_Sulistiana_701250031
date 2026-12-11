# Perpustakaan Kampus dengan Level Anggota dan Denda Otomatis

Aplikasi web sederhana untuk mengelola peminjaman buku di perpustakaan kampus. Dibuat dengan **PHP OOP** sebagai tugas Ujian Akhir Semester mata kuliah **Pemrograman Web 2**.

## Identitas

| | |
|---|---|
| Nama | Ika Sulistiana |
| NIM | 701250031 |
| Mata Kuliah | Pemrograman Web 2 (S1SIF2021 - SIF63004) |
| Kampus | UIN Sulthan Thaha Saifuddin Jambi |
| Tema | Sistem Manajemen Perpustakaan |

## Deskripsi

Aplikasi ini mencatat peminjaman dan pengembalian buku. Ada tiga jenis anggota (Mahasiswa, Dosen, Umum) dengan aturan pinjam berbeda. Setiap anggota juga punya **level** (Bronze, Silver, Gold) yang naik otomatis kalau rajin mengembalikan buku tepat waktu. Denda keterlambatan dihitung otomatis dan bisa berkurang sesuai level.

## Fitur

- Daftar buku yang dikelompokkan berdasarkan kategori (Matematika, Novel, Pemrograman).
- Form peminjaman buku.
- Form pengembalian buku.
- Perhitungan keterlambatan dan denda otomatis.
- Sistem poin dan level anggota.
- Riwayat peminjaman lengkap.
- Validasi input dan pesan peringatan.
- Tombol reset untuk mengembalikan data awal.

## Aturan Anggota

| Status | Maks. buku | Lama pinjam | Denda per hari |
|---|---|---|---|
| Mahasiswa | 3 | 7 hari | Rp1.000 |
| Dosen | 5 | 14 hari | Rp500 |
| Umum | 2 | 5 hari | Rp2.000 |

## Level Anggota

| Level | Syarat poin | Keuntungan |
|---|---|---|
| Bronze | 0 - 9 | Tidak ada |
| Silver | 10 - 24 | Diskon denda 25% |
| Gold | 25 ke atas | Diskon denda 50% dan tambah 1 jatah pinjam |

Poin bertambah **2** setiap kali buku dikembalikan tepat waktu.

## Penerapan Konsep

**OOP**
- **Class:** `Buku`, `Anggota`, `Mahasiswa`, `Dosen`, `Umum`, `Peminjaman`
- **Object:** dibuat saat data diproses, misalnya `new Mahasiswa("Ika")`
- **Property dan Encapsulation:** property dibuat `private` atau `protected` dan dibaca lewat getter
- **Method:** `hitungDenda()`, `hitungKeterlambatan()`, `prosesKembali()`, `getLevel()`, `kurangiStok()`, dan lainnya
- **Inheritance:** `Mahasiswa`, `Dosen`, dan `Umum` mewarisi class `Anggota`

**Logika**
- `if / elseif / else` untuk validasi dan pengambilan keputusan
- `switch-case` untuk menentukan jenis anggota dan diskon level
- Empat validasi: input kosong, stok habis, batas pinjam, dan tanggal kembali tidak valid

**Perulangan**
- `foreach` untuk menampilkan daftar buku, pilihan buku, dan riwayat peminjaman
- `foreach` bersarang untuk mengelompokkan buku per kategori

## Struktur Folder

```
UAS-PemrogramanWeb-Ika_Sulistiana_701250031/
├── classes/
│   ├── Anggota.php
│   ├── Buku.php
│   ├── Dosen.php
│   ├── Mahasiswa.php
│   ├── Peminjaman.php
│   └── Umum.php
├── index.php
└── README.md
```

## Cara Menjalankan

1. Pasang **XAMPP** dan jalankan **Apache**.
2. Salin atau clone repository ini ke folder `C:\xampp\htdocs\`:
   ```
   git clone https://github.com/ikasulistiana/UAS-PemrogramanWeb-Ika_Sulistiana_701250031.git
   ```
3. Buka browser, lalu akses:
   ```
   http://localhost/UAS-PemrogramanWeb-Ika_Sulistiana_701250031/
   ```

Data disimpan sementara di `$_SESSION`, jadi tidak membutuhkan database.

## Teknologi

- PHP (OOP)
- Bootstrap 5
- Git dan GitHub
