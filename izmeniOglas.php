<?php

    session_start();

    require_once "./classes/Automobil.php";
    

    if (!isset($_SESSION["korisnik_id"])) {
        header("Location: index.php");
        exit();
    }

    $automobil = new Automobil();
    $korisnikId = $_SESSION["korisnik_id"];

    if (isset($_GET["id"])) {

        $auto = $automobil->nadjiPoId($_GET["id"]);

        if ($korisnikId != $auto["korisnik_id"]) {
            header("Location: index.php");
            exit();
        }

        if (isset($_POST["izmeni_dugme"])) {

            $naziv = trim($_POST["naziv"]);
            $marka = trim($_POST["marka"]);
            $gorivo = trim($_POST["gorivo"]);
            $boja = trim($_POST["boja"]);
            $godiste = trim($_POST["godiste"]);
            $kilometraza = trim($_POST["kilometraza"]);
            $linkSlike = trim($_POST["linkSlike"]);
            $snaga = trim($_POST["snaga"]);
            $cena = trim($_POST["cena"]);

            if (empty($naziv) || empty($marka) || empty($gorivo) || empty($boja) || empty($godiste) ||
            empty($kilometraza) || empty($linkSlike) || empty($snaga) || empty($cena)) {

                $greska = "Sva polja su obavezna.";
            } else {

                $oglas = $automobil->izmeniAutomobil($auto["id"], $naziv, $marka, $gorivo, $boja, $godiste, $kilometraza, $linkSlike, $snaga, $korisnikId, $cena);

                if ($oglas) {
                    $uspesno = "Uspešno ste izmenili Oglas.";
                }
                else {
                    $greska = "Došlo je do greške";
                }
            }
        }
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Izmeni oglas</title>
    <link rel="stylesheet" type="text/css" href="./css/postaviOglas.css">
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

    <h1>Izmeni Olgas</h1>

    <?php
        if(!empty($greska)) {
            echo "<p style='color:red;'>$greska</p>";
        }
        if(!empty($uspesno)) {
            echo "<p style='color:green;'>$uspesno</p>";
        }
    ?>

    <form method="POST">

        <input type="text" name="naziv" placeholder="Naziv" value="<?php echo htmlspecialchars($auto["naziv"]); ?>">
        <input type="text" name="marka" placeholder="Marka" value="<?php echo htmlspecialchars($auto["marka"]); ?>">
        <input type="text" name="gorivo" placeholder="Gorivo" value="<?php echo htmlspecialchars($auto["gorivo"]); ?>">
        <input type="text" name="boja" placeholder="Boja" value="<?php echo htmlspecialchars($auto["boja"]); ?>">
        <input type="number" name="godiste" placeholder="Godište" value="<?php echo htmlspecialchars($auto["godiste"]); ?>">
        <input type="number" name="kilometraza" placeholder="Kilometraža" value="<?php echo htmlspecialchars($auto["kilometraza"]); ?>">
        <input type="text" name="linkSlike" placeholder="Link slike" value="<?php echo htmlspecialchars($auto["linkSlike"]); ?>">
        <input type="number" name="snaga" placeholder="Snaga (KS)" value="<?php echo htmlspecialchars($auto["snaga"]); ?>">
        <input type="number" name="cena" placeholder="Cena (EUR)" value="<?php echo htmlspecialchars($auto["cena"]); ?>">

        <button type="submit" name="izmeni_dugme">Izmeni oglas</button>

    </form>

</div>
    
</body>
</html>