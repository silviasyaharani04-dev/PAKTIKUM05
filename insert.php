<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$lokasi = $_POST['lokasi'];
$jalur  = $_POST['jalur'];

// upload file
$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$foto);

// simpan ke database
$koneksi->query("INSERT INTO mahasiswa VALUES (NULL,'$nama','$lokasi','$jalur','$foto')");

header("Location: tampil.php");
?>