
# Sistem Kasir Minimarket

Project UAS Pemrograman Web.

## Deskripsi
Sistem Kasir Minimarket merupakan aplikasi berbasis PHP untuk mengelola transaksi penjualan barang.

## Fitur Aplikasi
- Input data barang.
- Menghitung subtotal belanja.
- Menghitung diskon otomatis 10%.
- Menghitung total pembayaran.
- Menampilkan daftar belanja.
- Menghapus transaksi.
- Validasi input barang.

## Teknologi
- PHP
- HTML
- CSS
- XAMPP

## Cara Menjalankan
1. Aktifkan Apache pada XAMPP.
2. Simpan folder proyek di htdocs.
3. Buka browser.
4. Akses http://localhost/kasir-minimarket/

## Struktur File
- index.php
- Kasir.php
- proses.php
- daftar.php
- hapus.php
- reset.php
- style.css
git add README.md
git commit -m "Add project documentation"
git push

## Konsep Object Oriented Programming (OOP)

Aplikasi ini menerapkan konsep OOP melalui class Kasir.

- Class: Kasir
- Object: $barang
- Property: namaBarang, harga, jumlah
- Method: hitungSubtotal(), hitungDiskon(), hitungTotal()
- Encapsulation: Menggunakan property private dan method getter.
## Logika Program

Aplikasi menggunakan beberapa struktur kontrol:

1. If-else untuk menentukan diskon 10% jika subtotal minimal Rp100.000.
2. Switch-case untuk menentukan kategori barang.
3. Foreach untuk menampilkan daftar transaksi dan menghitung total belanja.
4. Validasi input untuk memastikan nama, harga, jumlah, dan kategori barang benar.git add README.md
git commit -m "Document program logic and validation"
git push
## Aturan Perhitungan Transaksi

- Subtotal dihitung dari harga barang dikalikan jumlah barang.
- Jika subtotal mencapai Rp100.000 atau lebih, pelanggan mendapatkan diskon 10%.
- Jika subtotal kurang dari Rp100.000, tidak mendapatkan diskon.
- Total pembayaran dihitung dari subtotal dikurangi diskon.