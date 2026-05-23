<?php
require 'functions.php';

if (isset($_POST['signup'])) {
    
    if(signup($_POST) > 0 ){
        echo "<script>
    alert ('user baru berhasil ditambahkan!);
    </script>";
    } else {
        echo mysqli_error($conn);
    }
        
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
    <link rel="stylesheet" href="css/index.css">


</head>
<body>

<h1>Registrasi</h1>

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
        <li>
            <label for="password2">konfirmasi password :</label>
            <input type="password" name="password2" id="password2">
        </li>
        <li>
            <button type="submit" name="signup">sign up</button>
        </li>
        <li style="margin-top:10px;">
            <p><a href="login.php">Kembali</a></p>
        </li>
    </ul>


</form>



</body>
</html>