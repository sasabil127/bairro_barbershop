<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<h2>Riwayat Booking</h2>

<table border="1">

<tr>
    <th>No Booking</th>
    <th>Nama</th>
    <th>Layanan</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php

$data = mysqli_query($conn,"
SELECT * FROM booking
WHERE status='Lunas'
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data))
{
?>

<tr>
    <td><?php echo str_pad($d['id'], 3, "0", STR_PAD_LEFT); ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['layanan']; ?></td>
    <td><?php echo $d['tanggal']; ?></td>
    <td><?php echo $d['status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>