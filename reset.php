
<?php
session_start();

unset($_SESSION['transaksi']);

header("Location: daftar.php");
exit;
?>
