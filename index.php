
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Minimarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>SISTEM KASIR MINIMARKET</h1>
    <p class="deskripsi">Aplikasi sederhana untuk mengelola transaksi penjualan barang.</p>

    <form action="proses.php" method="POST">

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>

        <label>Kategori Barang</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Makanan">Makanan</option>
            <option value="Minuman">Minuman</option>
            <option value="Kebutuhan">Kebutuhan Rumah</option>
        </select>

        <label>Harga Barang (Rp)</label>
        <input type="number" name="harga" min="1" placeholder="Masukkan harga" required>

        <label>Jumlah Barang</label>
        <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah" required>

        <button type="submit">Proses Transaksi</button>
    </form>

    <a href="daftar.php" class="tombol">Lihat Daftar Belanja</a>
</div>

</body>
</html>
