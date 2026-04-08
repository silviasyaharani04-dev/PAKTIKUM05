<?php
include 'koneksi.php';

$koneksi->query("UPDATE mahasiswa SET 
nama='$_POST[nama]',
lokasi='$_POST[lokasi]',
jalur='$_POST[jalur]'
WHERE id=$_POST[id]");

header("Location: tampil.php");
?>