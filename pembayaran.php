<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="card">

        <h2>Payment</h2>

        <p>
            <b>Nama :</b>
            <?= $_SESSION['nama'] ?? 'Belum ada booking'; ?>
        </p>

        <p>
            <b>Layanan :</b>
            <?= $_SESSION['layanan'] ?? '-'; ?>
        </p>

        <p>
            <b>Total Pembayaran :</b>
            Rp <?= number_format($_SESSION['harga'] ?? 0,0,',','.'); ?>
        </p>

        <hr>

        <form action="struk.php" method="POST">

            <h3>Metode Pembayaran</h3>

            <div class="layanan-item">
                <input
                type="radio"
                name="metode"
                value="Cash"
                required>

                <span>Cash</span>
            </div>

            <div class="layanan-item">
                <input
                type="radio"
                name="metode"
                value="QRIS">

                <span>QRIS</span>
            </div>

            <br>

            <label>Nominal Pembayaran</label>

            <input
            type="number"
            name="bayar"
            placeholder="Contoh: 100000"
            required>

            <br><br>

            <button
            type="submit"
            class="btn">
                Konfirmasi Pembayaran
            </button>

        </form>

    </div>

</body>
</html>