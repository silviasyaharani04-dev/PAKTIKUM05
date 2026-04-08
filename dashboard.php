<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Bikepath</title>
<link rel="stylesheet" href="style.css">
<style>
body{ display:flex; justify-content:center; align-items:center; min-height:100vh; flex-direction:column;
background: linear-gradient(135deg, #71b7e6, #9b59b6);}
.welcome{color:#fff;font-size:28px;margin-bottom:30px;text-align:center;}
.logout-btn{padding:12px 25px;border:none;border-radius:8px;background:#9b59b6;color:#fff;text-decoration:none;font-size:16px;}
.logout-btn:hover{background:#6a1b9a;}
<br><br>
<a href="tampil.php" class="logout-btn">Kelola Data Bikepath</a>
</style>
</head>
<body>
<div class="welcome">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> di Bikepath!</div>
<a href="logout.php" class="logout-btn">Logout</a>
</body>
</html>