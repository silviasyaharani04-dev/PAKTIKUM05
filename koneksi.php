<?php
$koneksi = new mysqli("localhost", "root", "", "bikepath_pr4");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>