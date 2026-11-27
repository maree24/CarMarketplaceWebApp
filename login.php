<?php
    session_start();
    require_once "./classes/Korisnik.php";

    $greska = "";

    if (isset($_POST["login_dugme"])) {

        $email = trim($_POST["email"]);
        $pass = trim($_POST["lozinka"]);

        $korisnik = new Korisnik();
        $ulogovan = $korisnik->login($email, $pass);

        if ($ulogovan) {

            $_SESSION["korisnik_id"] = $ulogovan["id"];
            $_SESSION["ime"] = $ulogovan["ime"];

            setcookie("email", $email, time() + 3600);

            header("Location: index.php");
            exit();
        }
        else {
            $greska = "Pogresan email ili šifra";
        }
    }
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Login - Prodaja automobila</title>
    <link rel="stylesheet" type="text/css" href="./css/login.css";
</head>
<body>

    <h1><a href="index.php">Prodaja automobila</a></h1>

    <div class="login-container">
        
        <div class="logo"><img src="./images/car_logo.png" width="75" height="75"></div>

        <?php
            if(!empty($greska)) {
            echo "<p style='color:red;'>$greska</p>";
        }
        ?>

        <form method="POST" action="login.php">
            <input type="email" name="email" placeholder="Unesite email" value="<?php echo htmlspecialchars($_COOKIE["email"] ?? "");?>">
            <input type="password" name="lozinka" placeholder="Unesite šifru">

            <button type="submit" name="login_dugme">Prijavi se</button>
        </form>

        <br>
        <div class="register-text">
            Nemaš nalog? <a href="register.php">Registruj se</a>
        </div>
    </div>
</body>
</html>