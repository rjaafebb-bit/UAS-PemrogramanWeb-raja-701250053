
<?php
session_start();
require_once 'Kasir.php';

// Pastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Mengambil data dari form
$nama = trim($_POST['nama_barang'] ?? '');
$kategori = $_POST['kategori'] ?? '';
$hargaInput = $_POST['harga'] ?? '';
$jumlahInput = $_POST['jumlah'] ?? '';

// VALIDASI NAMA BARANG
if ($nama === '') {
    die("Nama barang wajib diisi!");
}

if (strlen($nama) > 100) {
    die("Nama barang maksimal 100 karakter!");
}

// VALIDASI HARGA
$harga = filter_var($hargaInput, FILTER_VALIDATE_INT);

if ($harga === false || $harga <= 0 || $harga > 100000000) {
    die("Harga harus berupa angka antara Rp1 sampai Rp100.000.000!");
}

// VALIDASI JUMLAH
$jumlah = filter_var($jumlahInput, FILTER_VALIDATE_INT);

if ($jumlah === false || $jumlah <= 0 || $jumlah > 10000) {
    die("Jumlah harus berupa bilangan bulat antara 1 sampai 10.000!");
}

// VALIDASI KATEGORI MENGGUNAKAN SWITCH
switch ($kategori) {
    case "Makanan":
        $jenis = "Makanan";
        break;

    case "Minuman":
        $jenis = "Minuman";
        break;

    case "Kebutuhan":
        $jenis = "Kebutuhan Rumah";
        break;

    default:
        die("Kategori barang tidak valid!");
}

// MEMBUAT OBJECT DARI CLASS KASIR
$barang = new Kasir($nama, $harga, $jumlah);

// MENGHITUNG TRANSAKSI
$subtotal = $barang->hitungSubtotal();
$diskon = $barang->hitungDiskon();
$total = $barang->hitungTotal();

// MENYIMPAN TRANSAKSI KE SESSION
$_SESSION['transaksi'][] = [
    'nama' => $barang->getNamaBarang(),
    'kategori' => $jenis,
    'harga' => $harga,
    'jumlah' => $jumlah,
    'subtotal' => $subtotal,
    'diskon' => $diskon,
    'total' => $total
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Berhasil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container hasil-container">

    <div class="judul-daftar">
        <span class="label-kecil">MINIMARKET POS</span>
        <h1>TRANSAKSI BERHASIL</h1>
        <p>Barang berhasil ditambahkan ke daftar belanja.</p>
    </div>

    <div class="detail-transaksi">

        <div class="detail-baris">
            <span>Nama Barang</span>
            <strong><?= htmlspecialchars($nama) ?></strong>
        </div>

        <div class="detail-baris">
            <span>Kategori</span>
            <strong><?= htmlspecialchars($jenis) ?></strong>
        </div>

        <div class="detail-baris">
            <span>Harga Barang</span>
            <strong>Rp <?= number_format($harga, 0, ',', '.') ?></strong>
        </div>

        <div class="detail-baris">
            <span>Jumlah</span>
            <strong><?= number_format($jumlah, 0, ',', '.') ?></strong>
        </div>

        <div class="garis"></div>

        <div class="detail-baris">
            <span>Subtotal</span>
            <strong>Rp <?= number_format($subtotal, 0, ',', '.') ?></strong>
        </div>

        <div class="detail-baris">
            <span>Diskon</span>
            <strong>Rp <?= number_format($diskon, 0, ',', '.') ?></strong>
        </div>

        <div class="total-transaksi">
            <span>TOTAL BAYAR</span>
            <h2>Rp <?= number_format($total, 0, ',', '.') ?></h2>
        </div>

    </div>

    <div class="aksi-daftar">
        <a href="index.php" class="tombol">+ Tambah Barang</a>
        <a href="daftar.php" class="tombol">Lihat Daftar Belanja</a>
    </div>

</div>

</body>
</html>
