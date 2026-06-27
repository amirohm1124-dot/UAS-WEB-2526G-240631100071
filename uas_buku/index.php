<?php
include 'config/koneksi.php';
include 'function/fungsi.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sistem Data Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h2>Sistem Data Buku</h2>

    <p style="text-align:center;">
        <?php echo salam(); ?>
    </p>

    <p style="text-align:center;">
        Jumlah Buku : 
        <b><?php echo jumlahData($koneksi); ?></b>
    </p>

    <br>

    <a href="daftar.php" class="menu-btn">
        📚 Daftar Buku
    </a>

    <br><br>

    <a href="tambah.php" class="menu-btn">
        ➕ Tambah Buku
    </a>

</div>

</body>
</html>