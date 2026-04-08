<?php
include 'koneksi.php';

$koneksi->query("DELETE FROM mahasiswa WHERE id=$_GET[id]");

header("Location: tampil.php");
?>