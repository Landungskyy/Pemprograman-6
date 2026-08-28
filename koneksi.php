<?php

$koneksi = mysqli_connect("localhost", "root", "", "andreas_landung_w");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>