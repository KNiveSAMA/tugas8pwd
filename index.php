<?php
require_once "db.php";
require_once "Barang.php";

$db = new Database();
$conn = $db->connect();

$barang = new Barang($conn);
$barangList = $barang->getAll();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Agasa Lab - Daftar Penemuan</title>
</head>
<body>

<h1 class="judul">Daftar Penemuan Profesor Agasa</h1>

<div>
    <table style="border-collapse: collapse; width: 60%;margin: 20px auto;font-family: Arial, sans-serif;">
            <tr>
                <th>Nama Penemuan</th>
               <th>Kategori</th>
                <th>Tahun</th>
            </tr>
            <?php foreach ($barangList as $b): ?>
            <tr class="item-row">
                <td><?= $b["nama"] ?></td>
                <td><?= $b["kategori"] ?></td>
                <td><?= $b["tahun"] ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
</div>

</body>
</html>
