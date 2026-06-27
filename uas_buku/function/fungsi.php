<?php

function salam(){
    return "Selamat Datang di Sistem Data Buku";
}

function jumlahData($koneksi){

    $data = mysqli_query($koneksi,
    "SELECT * FROM buku");

    return mysqli_num_rows($data);
}

?>