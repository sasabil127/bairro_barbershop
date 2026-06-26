<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "bairro_barbershop"
);

if(!$conn){
    die("Koneksi gagal");
}

echo "Koneksi berhasil";

?>