<?php
include 'config/koneksi.php';

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];

    mysqli_query($koneksi,
    "INSERT INTO buku VALUES(
    '',
    '$judul',
    '$penulis',
    '$penerbit',
    '$tahun'
    )");

    header("Location: daftar.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Tambah Buku</h2>

<form method="POST">

<label>Judul</label>
<input type="text" name="judul">

<label>Penulis</label>
<input type="text" name="penulis">

<label>Penerbit</label>
<input type="text" name="penerbit">

<label>Tahun</label>
<input type="number" name="tahun">

<button type="submit" name="simpan">
Simpan
</button>

<br><br>

<center>
<a href="daftar.php">Kembali</a>
</center>

</form>

</div>

</body>
</html>