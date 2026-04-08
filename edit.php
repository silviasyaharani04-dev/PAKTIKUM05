<?php
include 'koneksi.php';
$data = $koneksi->query("SELECT * FROM mahasiswa WHERE id=$_GET[id]")->fetch_assoc();
?>

<form method="POST" action="update.php">
<input type="hidden" name="id" value="<?= $data['id'] ?>">
Nama: <input type="text" name="nama" value="<?= $data['nama'] ?>"><br>
Lokasi: <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>"><br>
Jalur: <input type="text" name="jalur" value="<?= $data['jalur'] ?>"><br>
<button type="submit">Update</button>
</form>