<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}

$data = $koneksi->query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data</title>
<link rel="stylesheet" href="style.css?v=1">
</head>
<body>

<div class="container">
<h2>Data Bikepath</h2>

<a href="tambah.php">+ Tambah Data</a> |
<a href="logout.php">Logout</a>

<table>
<tr>
<th>Nama</th>
<th>Lokasi</th>
<th>Jalur</th>
<th>Foto</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>
<tr>
<td><?= $row['nama'] ?></td>
<td><?= $row['lokasi'] ?></td>
<td><?= $row['jalur'] ?></td>
<td><img src="uploads/<?= $row['foto'] ?>" width="80"></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>