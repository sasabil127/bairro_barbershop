<?php
session_start();

if(!isset($_SESSION['login']))
{
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM booking"));
$lunas = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM booking WHERE status='Lunas'"));
$belum = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM booking WHERE status!='Lunas'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">

    <div class="card">

<h2>Dashboard Admin</h2>

<div class="dashboard-menu">

    <a href="data_booking.php" class="menu-card">
        <div class="icon">📅</div>
        <h3>Data Booking</h3>
        <p>Kelola seluruh data booking pelanggan.</p>
    </a>

    <a href="pembayaran_admin.php" class="menu-card">
        <div class="icon">💳</div>
        <h3>Proses Pembayaran</h3>
        <p>Melakukan pembayaran dan cetak struk.</p>
    </a>

    <a href="riwayat.php" class="menu-card">
        <div class="icon">📋</div>
        <h3>Riwayat Booking</h3>
        <p>Melihat riwayat booking dan status pembayaran.</p>
    </a>

</div>