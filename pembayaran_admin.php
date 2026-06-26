<?php
session_start();

if(!isset($_SESSION['login']))
{
    header("Location: login.php");
    exit;
}

include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">

<div class="card">

<h2>Proses Pembayaran</h2>

<table>

<tr>
    <th>No Booking</th>
    <th>Nama</th>
    <th>Layanan</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php

$data = mysqli_query($conn,"
SELECT * FROM booking
WHERE status='Menunggu Pembayaran'
ORDER BY id DESC
");

while($d = mysqli_fetch_assoc($data))
{

    if($d['layanan']=="Potong Rambut Dewasa")
    {
        $total = 30000;
    }
    else
    {
        $total = 20000;
    }

?>

<tr>

<td><?= $d['no_booking']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['layanan']; ?></td>
<td><?= $d['tanggal']; ?></td>
<td><?= $d['jam']; ?></td>
<td>Rp <?= number_format($total,0,',','.'); ?></td>
<td><?= $d['status']; ?></td>

<td>

<a href="struk.php?id=<?= $d['id']; ?>" class="btn">
Bayar
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>