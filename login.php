<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = MD5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($query) > 0){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    } else {
        echo "Login gagal";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{font-family:sans-serif;background:#0f172a;color:white;display:flex;justify-content:center;align-items:center;height:100vh}
form{background:#1e293b;padding:30px;border-radius:10px}
input,button{display:block;margin:10px 0;padding:10px;width:100%}
button{background:#38bdf8;border:none;color:white}
</style>
</head>
<body>
<form method="POST">
<h2>Login Admin</h2>
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
</body>
</html>