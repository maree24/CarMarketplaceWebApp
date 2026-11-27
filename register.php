<?php
session_start();
require_once "classes/Korisnik.php";

$greska = "";
$uspesno = "";

if(isset($_POST["register_dugme"])) {

    $ime = trim($_POST["ime"]);
    $prezime = trim($_POST["prezime"]);
    $email = trim($_POST["email"]);
    $lozinka = trim($_POST["lozinka"]);
    $brTel = trim($_POST["brTel"]);

    if(empty($ime) || empty($prezime) || empty($email) || empty($lozinka)) {
        $greska = "Sva polja su obavezna.";
    } else {
        $korisnik = new Korisnik();

        $rezultat = $korisnik->registracija($ime, $prezime, $email, $lozinka, $brTel);

        if($rezultat) {
            $uspesno = "Uspešno ste se registrovali! <a href='login.php'>Prijavite se</a>";
        } else {
            $greska = "Korisnik sa ovim email-om već postoji.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Registracija - Prodaja automobila</title>
    <link rel="stylesheet" type="text/css" href="./css/login.css">
</head>
<body>

    <h1><a href="index.php">Prodaja automobila</a></h1>

    <div class="login-container">

        <div class="logo"><img src="./images/car_logo.png" width="75" height="75"></div>

        <?php
        if(!empty($greska)) {
            echo "<p style='color:red;'>$greska</p>";
        }
        if(!empty($uspesno)) {
            echo "<p style='color:green;'>$uspesno</p>";
        }
        ?>

        <form method="POST" action="register.php">
            <input type="text" name="ime" placeholder="Unesite ime">
            <input type="text" name="prezime" placeholder="Unesite prezime">
            <input type="email" name="email" placeholder="Unesite email">
            <input type="text" name="brTel" placeholder="Unesite broj telefona">
            <input type="password" name="lozinka" placeholder="Unesite šifru">

            <button type="submit" name="register_dugme">Registruj se</button>
        </form>

        <br>
        <div class="register-text">
            Već imate nalog? <a href="login.php">Prijavite se</a>
        </div>

    </div>
</body>
</html>