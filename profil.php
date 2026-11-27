<?php

    session_start();

    require_once "./classes/Automobil.php";


    if (!isset($_SESSION["korisnik_id"])) {
        header("Location: login.php");
        exit();
    }

    $automobil = new Automobil();
    $korisnikId = $_SESSION["korisnik_id"];

    $oglasi = $automobil->nadjiPoKorisniku($korisnikId);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profil korisnika</title>
    <link rel="stylesheet" type="text/css" href="./css/profile.css">
</head>
<body>
    <header>
    <div class="logo">
        <a href="index.php">PRODAJA AUTOMOBILA</a>
    </div>

    <div class="navigacija">

        <a href="profil.php" class="profil">MOJ PROFIL</a>
        <a href="postaviOglas.php" class="postavi">POSTAVI OGLAS</a>
        <a href="odjava.php" class="odjava">ODJAVA</a>

    </div>
</header>

<div class="profil-container">

    <div class="dobrodosao">
        Dobrodošao/la <?php echo htmlspecialchars($_SESSION["ime"]); ?>!
    </div>

    <h1>Aktivni oglasi</h1>

    <div class="oglasi-grid">

        <?php

            if ($oglasi) {

                foreach($oglasi as $a) {
                    $automobil->ispisi_auto_profil($a);
                }
            }
            else {
                echo "Trenutno nemate aktivnih oglasa.";
            }
        ?>
    </div>

</div>

</body>
</html>