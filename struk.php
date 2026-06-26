<?php
session_start();

date_default_timezone_set("Asia/Jakarta");

include "koneksi.php";

/* ===============================
   CEK APAKAH DARI ADMIN ATAU USER
   =============================== */

if(isset($_GET['id']))
{
    // ADMIN
    $id = $_GET['id'];

    $data = mysqli_query($conn,"SELECT * FROM booking WHERE id='$id'");
    $d = mysqli_fetch_assoc($data);

    mysqli_query($conn,"UPDATE booking SET status='LUNAS' WHERE id='$id'");

    $cash = 0;
}
else
{
    // PELANGGAN
    $data = mysqli_query($conn,"
    SELECT * FROM booking
    ORDER BY id DESC
    LIMIT 1
    ");

    $d = mysqli_fetch_assoc($data);

    mysqli_query($conn,"
    UPDATE booking
    SET status='LUNAS'
    WHERE id='".$d['id']."'
    ");

    $cash = $_POST['bayar'] ?? 0;
}

/* ===============================
   HITUNG TOTAL
   =============================== */

if($d['layanan']=="Potong Rambut Dewasa")
{
    $total = 30000;
}
else
{
    $total = 20000;
}

if($cash==0)
{
    $cash=$total;
}

$change=$cash-$total;
?>

<!DOCTYPE html>

<html>
<head>
    <title>Struk Pembayaran</title>
    <link rel="stylesheet" href="style.css">
    <style>

.container{
    width:320px !important;
    margin:20px auto !important;
}

.struk{
    width:300px !important;
    margin:auto;
    padding:15px !important;
    border:1px solid #ddd;
    border-radius:8px;
    box-shadow:none;
}

.struk img{
    width:170px;
    height:auto;
}

.struk p{
    font-size:14px;
    line-height:22px;
    margin:8px 0;
}

hr{
    border:0;
    border-top:1px dashed #999;
    margin:12px 0;
}

@media print{

    body{
        background:white;
        margin:0;
        padding:0;
    }

    .container{
        width:300px !important;
        margin:auto !important;
    }

    .struk{
        border:none;
        box-shadow:none;
        width:300px !important;
    }

    .btn{
        display:none;
    }

}

</style>
</head>

<body>

<div class="container">

```
<div class="card struk">

    <div style="text-align:center;">

        <img src="bairro.png" width="80">

        <br><br>

        <div style="font-size:18px;">
            BAIRRO CUTPOINT
        </div>

        <div>
            Kramatwatu, Serang
        </div>

    </div>

    <hr>

    <p><?= date("d-m-Y H:i"); ?></p>

    <p>No Booking : <?= sprintf("%03d",$d['id']); ?></p>

    <p>Nama : <?= $d['nama']; ?></p>

    <p><?= $d['layanan']; ?></p>

    <hr>

    <p>
        Total :
        Rp <?= number_format($total,0,',','.'); ?>
    </p>

    <p>
        Paid :
        Rp <?= number_format($cash,0,',','.'); ?>
    </p>

    <p>
        Change :
        Rp <?= number_format($change,0,',','.'); ?>
    </p>

    <p>
        Status : LUNAS
    </p>

    <hr>

    <p style="text-align:center;">
        Thank You
        <br><br>
        Follow us
        <br>
        @bairro_cutpoint
    </p>

    <button onclick="window.print()" class="btn">
        Cetak Struk
    </button>

</div>
```

</div>

</body>
</html>

