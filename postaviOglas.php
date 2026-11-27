<?php
    session_start();

    require_once "./classes/Automobil.php";

    $greska = "";
    $uspesno = "";

    if (!isset($_SESSION["korisnik_id"])) {
        header("Location: login.php");
        exit();
    }

    if (isset($_POST["postavi_dugme"])) {

        $automobil = new Automobil();

        $naziv = trim($_POST["naziv"]);
        $marka = trim($_POST["marka"]);
        $gorivo = trim($_POST["gorivo"]);
        $boja = trim($_POST["boja"]);
        $godiste = trim($_POST["godiste"]);
        $kilometraza = trim($_POST["kilometraza"]);
        $linkSlike = trim($_POST["linkSlike"]);
        $snaga = trim($_POST["snaga"]);
        $cena = trim($_POST["cena"]);

        $kor_id = $_SESSION["korisnik_id"];

        if (empty($naziv) || empty($marka) || empty($gorivo) || empty($boja) || empty($godiste) ||
        empty($kilometraza) || empty($linkSlike) || empty($snaga) || empty($cena)) {

            $greska = "Sva polja su obavezna.";
        } else {

            $oglas = $automobil->dodajAutomobil($naziv, $marka, $gorivo, $boja, $godiste, $kilometraza, $linkSlike, $snaga, $kor_id, $cena);

            if ($oglas) {
                $uspesno = "Uspešno ste dodali oglas.";
            }
            else {
                $greska = "Došlo je do greške";
            }
        }

    }
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Postavi Oglas</title>
    <link rel="stylesheet" href="./css/postaviOglas.css">
</head>
<body>

<header>
    <div class="logo">
        <a href="index.php">PRODAJA AUTOMOBILA</a>
    </div>

    <div class="navigacija">

        <?php
            if (!isset($_SESSION["korisnik_id"])) {
                
                echo "<div class='auth'>";
                echo "<a href='login.php' class='login'>PRIJAVI SE</a>";
                echo "</div>";

                echo "<a href='register.php' class='register'>REGISTRUJ SE</a>";

            }
        
            if (isset($_SESSION["korisnik_id"])) {
               echo "<a href='profil.php' class='profil'>MOJ PROFIL</a>";
            }
        ?>

        <a href="postaviOglas.php" class="postavi">POSTAVI OGLAS</a>

        <?php
            if (isset($_SESSION["korisnik_id"])) {
                echo "<a href='odjava.php' class='odjava'>ODJAVA</a>";
            }
        ?>
    </div>
</header>

<div class="forma-container">

    <h1>Postavi Oglas</h1>

    <?php
        if(!empty($greska)) {
            echo "<p style='color:red;'>$greska</p>";
        }
        if(!empty($uspesno)) {
            echo "<p style='color:green;'>$uspesno</p>";
        }
    ?>

    <form method="POST" action="postaviOglas.php">

        <input type="text" name="naziv" placeholder="Naziv">
        <input type="text" name="marka" placeholder="Marka">
        <input type="text" name="gorivo" placeholder="Gorivo">
        <input type="text" name="boja" placeholder="Boja">
        <input type="number" name="godiste" placeholder="Godište">
        <input type="number" name="kilometraza" placeholder="Kilometraža">
        <input type="text" name="linkSlike" placeholder="Link slike">
        <input type="number" name="snaga" placeholder="Snaga (KS)">
        <input type="number" name="cena" placeholder="Cena (EUR)">

        <button type="submit" name="postavi_dugme">Postavi oglas</button>

    </form>

</div>

</body>
</html>