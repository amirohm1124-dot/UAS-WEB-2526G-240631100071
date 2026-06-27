<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM buku WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];

    mysqli_query($koneksi,
    "UPDATE buku SET
    judul='$judul',
    penulis='$penulis',
    penerbit='$penerbit',
    tahun='$tahun'
    WHERE id='$id'");

    header("Location: daftar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Edit Buku</h2>

<form method="POST">

Judul:
<br>
<input type="text"
name="judul"
value="<?php echo $d['judul']; ?>">
<br><br>

Penulis:
<br>
<input type="text"
name="penulis"
value="<?php echo $d['penulis']; ?>">
<br><br>

Penerbit:
<br>
<input type="text"
name="penerbit"
value="<?php echo $d['penerbit']; ?>">
<br><br>

Tahun:
<br>
<input type="number"
name="tahun"
value="<?php echo $d['tahun']; ?>">
<br><br>

<button type="submit" name="update">
Update
</button>

</form>

</body>
</html>