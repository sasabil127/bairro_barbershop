<?php

session_start();
include 'koneksi.php';

if(isset($_POST['booking']))
{
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    $result = mysqli_query($conn, "SELECT MAX(id) as id_terbesar FROM booking");
    $data = mysqli_fetch_assoc($result);

    $kode = str_pad($data['id_terbesar'] + 1, 3, "0", STR_PAD_LEFT);

    if($layanan=="Potong Rambut Dewasa")
    {
        $harga = 30000;
    }
    else
    {
        $harga = 20000;
    }

    mysqli_query($conn,"
    INSERT INTO booking
    (no_booking,nama,layanan,tanggal,jam,status)
    VALUES
    ('$kode','$nama','$layanan','$tanggal','$jam','Menunggu Pembayaran')
    ");

    $_SESSION['kode'] = $kode;
    $_SESSION['nama'] = $nama;
    $_SESSION['layanan'] = $layanan;
    $_SESSION['harga'] = $harga;

    header("Location:pembayaran.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<div class="card">

<h2>Booking Jadwal</h2>

<form method="POST">

<label>Nama Pelanggan</label>

<input
type="text"
name="nama"
required>

<br><br>

<label>Layanan</label>

<div class="layanan-item">
    <input
    type="radio"
    name="layanan"
    value="Potong Rambut Dewasa"
    required>

    <span>Potong Rambut Dewasa - Rp30.000</span>
</div>

<div class="layanan-item">
    <input
    type="radio"
    name="layanan"
    value="Potong Rambut Anak-anak">

    <span>Potong Rambut Anak-anak - Rp20.000</span>
</div>

<br>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
required>

<br><br>

<label>Jam</label>

<input
type="time"
name="jam"
required>

<br><br>

<button
type="submit"
name="booking"
class="btn">

BOOKING SEKARANG

</button>

</form>

</div>

</div>

</body>
</html>