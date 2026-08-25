<?php

$koneksi = mysqli_connect("localhost", "root", "", "portfolio_landung");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>