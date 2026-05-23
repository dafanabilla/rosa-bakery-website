<?php
session_start();
require 'functions.php';

//cek cookie
if( isset($_COOKIE['id']) && isset($_COOKIE['key'])){
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    // ambil username berdasarkan id
    $result = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // cek cookie dan username
    if( $key === hash('sha256', $row['username'])){
        $_SESSION['login']=true;
        $_SESSION['username'] = $row['username'];
    }

}

// Jika sudah login, redirect langsung ke halaman sesuai role
if (isset($_SESSION["login"])) {
    if ($_SESSION['username'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}


    if( isset($_POST["login"])) {

        $username = $_POST["username"];
        $password = $_POST["password"];

        $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        
        // cek username
        if( mysqli_num_rows($result) === 1){

         // cek password
         $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
            // set session
            $_SESSION["login"] = true;
             $_SESSION["username"] = $row["username"]; // <-- Ini penting

            // cek remember me
            if( isset($_POST['remember'])){
                // buat cookie
                setcookie('id', $row['id'], time()+60);
                setcookie('key', hash('sha256', $row['username']), time()+60);
            }

            // Redirect berdasarkan role
            if ($row['username'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }

        }

        $error = true;
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman registrasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
        <title>halaman login</title>
    </head>

    <body>

    <h1>Login</h1>

    <?php if(isset($error)) : ?>

        <p style ="color: red; font-style:italic;">username / password salah</p>
        
    <?php endif; ?>

    <form action="" method="post">

    <ul>
        <li>
            <label for="username">username :</label>
            <input type="text" name="username" id="username">
        </li>

        <li>
            <label for="password">password :</label>
            <input type="password" name="password" id="password">
        </li>
    
        <li class="remember-me">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">remember me</label>
        </li>

        <li>
            <button type="submit" name="login">login</button>
        </li>
        <li style="margin-top:10px;">
        <p>Belum punya akun? <a href="registrasi.php">Daftar di sini</a></p>
    </li>
    </ul>


    </form>





    </body>
</html>