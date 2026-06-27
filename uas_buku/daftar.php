<?php
include 'config/koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>

<head>
<title>Daftar Buku</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container-table">

<h2>Data Buku</h2>

<table>

<tr>
<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

while($row=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['penulis']; ?></td>

<td><?= $row['penerbit']; ?></td>

<td><?= $row['tahun']; ?></td>

<td>

<a class="edit-btn"
href="edit.php?id=<?= $row['id']; ?>">
Edit
</a>

<a class="hapus-btn"
href="hapus.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a class="kembali-btn"
href="index.php">
← Kembali
</a>

<a class="tambah-btn"
href="tambah.php">
+ Tambah Buku
</a>

</div>

</body>
</html>