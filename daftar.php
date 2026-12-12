
<?php
session_start();

$transaksi = $_SESSION['transaksi'] ?? [];

$totalBelanja = 0;
$totalDiskon = 0;
$totalPembayaran = 0;

foreach ($transaksi as $item) {
    $totalBelanja += $item['subtotal'];
    $totalDiskon += $item['diskon'];
    $totalPembayaran += $item['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Belanja Minimarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container daftar-container">

    <div class="judul-daftar">
        <span class="label-kecil">MINIMARKET POS</span>
        <h1>DAFTAR BELANJA</h1>
        <p>Ringkasan seluruh transaksi penjualan barang</p>
    </div>

    <?php if (empty($transaksi)): ?>

        <div class="kosong">
            <h3>Belum Ada Transaksi</h3>
            <p>Silakan tambahkan barang terlebih dahulu.</p>
        </div>

    <?php else: ?>

        <div class="table-wrapper">
            <table class="tabel-kasir">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Diskon</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($transaksi as $index => $item): ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td class="nama-barang">
                            <?= htmlspecialchars($item['nama']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['kategori']) ?>
                        </td>

                        <td>
                            Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?>
                        </td>

                        <td><?= (int)$item['jumlah'] ?></td>

                        <td>
                            Rp <?= number_format((float)$item['subtotal'], 0, ',', '.') ?>
                        </td>

                        <td>
                            Rp <?= number_format((float)$item['diskon'], 0, ',', '.') ?>
                        </td>

                        <td class="kolom-total">
                            Rp <?= number_format((float)$item['total'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <a class="hapus"
                               href="hapus.php?id=<?= $index ?>"
                               onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="ringkasan">
            <div class="ringkasan-baris">
                <span>Total Belanja</span>
                <strong>Rp <?= number_format($totalBelanja, 0, ',', '.') ?></strong>
            </div>

            <div class="ringkasan-baris">
                <span>Total Diskon</span>
                <strong>Rp <?= number_format($totalDiskon, 0, ',', '.') ?></strong>
            </div>

            <div class="garis"></div>

            <div class="ringkasan-baris pembayaran">
                <span>TOTAL PEMBAYARAN</span>
                <strong>Rp <?= number_format($totalPembayaran, 0, ',', '.') ?></strong>
            </div>
        </div>

    <?php endif; ?>

    <div class="aksi-daftar">
        <a href="index.php" class="tombol">+ Tambah Barang</a>

        <?php if (!empty($transaksi)): ?>
            <a href="reset.php" class="tombol-reset"
               onclick="return confirm('Yakin ingin mengosongkan semua transaksi?')">
                Kosongkan Transaksi
            </a>
        <?php endif; ?>
    </div>

    <div class="footer-kasir">
        Sistem Kasir Minimarket | Pemrograman Web 2
    </div>

</div>

</body>
</html>
