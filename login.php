<?php
session_start();
include "koneksi.php";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,"SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($cek)>0)
    {
        $_SESSION['login']=true;
        header("Location: admin.php");
        exit;
    }
    else
    {
        $pesan="Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card" style="max-width:400px;margin:auto;">

<div class="login-header">
    <img src="bairro.png" class="login-logo" alt="Logo Bairro">
</div>

<h2 align="center">LOGIN ADMIN</h2>

<?php
if(isset($pesan))
{
    echo "<p style='color:red;'>$pesan</p>";
}
?>

<form method="POST">

<label>Username</label>

<input type="text" name="username" required>

<label>Password</label>

<input type="password" name="password" required>

<button class="btn" name="login">
Login
</button>

</form>

</div>

</div>

</body>
</html>