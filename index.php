<?php
    session_start();

    require_once "./classes/Automobil.php";

    $automobil = new Automobil();

?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Polovni Automobili</title>
    <link rel="stylesheet" href="./css/index.css">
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

<div class="filteri">
    <form method="GET" action="">
        Marka:
        <input type="text" name="marka">

        <select name="gorivo">
            <option value="">Gorivo</option>
            <option value="Benzin">Benzin</option>
            <option value="Dizel">Dizel</option>
            <option value="Hibrid">Hibrid</option>
        </select>

        Godiste:
        Od
        <input type="number" name="godisteOd">
        Do 
        <input type="number" name="godisteDo">

        <button type="submit">Filtriraj</button>
    </form>
    </div>

    <?php

        $marka = $_GET['marka'] ?? "";
        $gorivo = $_GET['gorivo'] ?? "";
        $godisteOd = $_GET['godisteOd'] ?? "";
        $godisteDo = $_GET['godisteDo'] ?? "";

        $automobili = $automobil->filterAutomobila($marka, $gorivo, $godisteOd, $godisteDo);

        echo "<div class='container'>";

        foreach ($automobili as $auto) {
            $automobil->ispisi_auto($auto);
        }

        echo "</div>"
?>

</body>
</html>