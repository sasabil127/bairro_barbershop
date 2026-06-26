<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<nav class="navbar">

<div class="logo">

    <img src="barbershop.png" class="logo-img" alt="Logo Bairro">

    <span>BAIRRO CUTPOINT</span>

</div>

<div class="menu">

<?php if(isset($_SESSION['login'])){ ?>

    <a href="admin.php">Dashboard</a>
    <a href="booking.php">Booking</a>
    <a href="pembayaran.php">Pembayaran</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="logout.php">Logout</a>

<?php } else { ?>

    <a href="home.php">Home</a>
    <a href="booking.php">Booking</a>
    <a href="pembayaran.php">Pembayaran</a>
    <a href="riwayat.php">Riwayat</a>

<?php } ?>

</div>

</nav>