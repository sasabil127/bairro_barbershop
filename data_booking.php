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
    <title>Data Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">

<div class="card">

<h2>Data Booking</h2>

<table>

<tr>
    <th>No Booking</th>
    <th>Nama</th>
    <th>Layanan</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
</tr>

<?php

$data = mysqli_query($conn,"
SELECT * FROM booking
WHERE status='menunggu pembayaran'
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data))
{
?>

<tr>

    <td><?php echo $d['no_booking']; ?></td>

    <td><?php echo $d['nama']; ?></td>

    <td><?php echo $d['layanan']; ?></td>

    <td><?php echo $d['tanggal']; ?></td>

    <td><?php echo $d['jam']; ?></td>

    <td>

        <?php
        if($d['status']=="Lunas")
        {
            echo "<span style='color:green;font-weight:bold;'>Lunas</span>";
        }
        else
        {
            echo "<span style='color:red;font-weight:bold;'>Menunggu Pembayaran</span>";
        }
        ?>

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