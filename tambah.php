<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="style.css?v=1">
</head>
<body>

<div class="container">
<h2>Tambah Data</h2>

<form method="POST" action="insert.php" enctype="multipart/form-data">
<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="lokasi" placeholder="Lokasi" required>
<input type="text" name="jalur" placeholder="Jalur" required>

<input type="file" name="foto" required>

<button type="submit">Simpan</button>
</form>

</div>

</body>
</html>