
<?php

session_start();

// Mengambil ID barang dari URL
$index = $_GET['id'] ?? '';

// Memeriksa apakah ID valid
if (
    $index !== '' &&
    filter_var($index, FILTER_VALIDATE_INT) !== false &&
    isset($_SESSION['transaksi'][$index])
) {

    // Menghapus barang berdasarkan ID
    unset($_SESSION['transaksi'][$index]);

    // Merapikan kembali nomor index array
    $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);

    // Kembali ke halaman daftar belanja
    header("Location: daftar.php");
    exit;

} else {

    // Jika barang tidak ditemukan
    header("Location: daftar.php");
    exit;
}

?>
