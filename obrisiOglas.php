<?php
    session_start();

    require_once "./classes/Automobil.php";
    
    $greska = "";
    $uspesno = "";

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

        if (isset($_POST["izbrisi_dugme"])) {

            $obrisan = $automobil->obrisiAutomobil($auto);

            if ($obrisan) {
                $uspesno = "Uspešno ste obrisali oglas.";
            }
            else {
                $greska = "Došlo je do greške";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Obriši Oglas</title>
    <link rel="stylesheet" type="text/css" href="./css/obrisiOglas.css">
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

<div class="forma-containter">

    <h1>Obriši Oglas</h1>

    <?php
        if(!empty($greska)) {
            echo "<p style='color:red;'>$greska</p>";
        }
        if(!empty($uspesno)) {
            echo "<p style='color:green;'>$uspesno</p>";
        }

        echo $automobil->ispisi_auto($auto);
    ?>

    <form method="POST">
        <button><a href="profil.php">Odustani</button>
        <button type="submit" name="izbrisi_dugme">Obriši oglas</button>
    </form>
</div>
    
</body>
</html>