<?php
    session_start();

    require_once "./classes/Korisnik.php";
    require_once "./classes/Automobil.php";

    if (!isset($_GET["oglasId"])) {
        header("Location: index.php");
        exit();
    }

    $automobil = new Automobil();
    $korisnik = new Korisnik();
    $id = $_GET["oglasId"];

    $a = $automobil->nadjiPoId($id);
    $k = $korisnik->nadjiPoId($a["korisnik_id"]);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($a["naziv"]);?></title>
    <link rel="stylesheet" type="text/css" href="./css/oglas.css">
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

        <a href="#" class="postavi">POSTAVI OGLAS</a>

        <?php
            if (isset($_SESSION["korisnik_id"])) {
                echo "<a href='odjava.php' class='odjava'>ODJAVA</a>";
            }
        ?>
    </div>
</header>

<div class="oglas-container">

    <div class="levo">

        <h1>
            <?php echo htmlspecialchars($a["naziv"]); ?>
        </h1>

        <img src="<?php echo htmlspecialchars($a["linkSlike"] ? $a["linkSlike"] : "default-car.jpg"); ?>" alt="Auto">

        <div class="info-auto">
            <p><strong>Godište:</strong> <?php echo htmlspecialchars($a["godiste"]); ?></p>
            <p><strong>Gorivo:</strong> <?php echo htmlspecialchars($a["gorivo"]); ?></p>
            <p><strong>Kilometraža:</strong> <?php echo htmlspecialchars($a["kilometraza"]); ?> km</p>
            <p><strong>Snaga:</strong> <?php echo htmlspecialchars($a["snaga"]); ?></p>
            <p><strong>Boja:</strong> <?php echo htmlspecialchars($a["boja"]); ?></p>
            <p><strong>Cena:</strong> <?php echo htmlspecialchars($a["cena"]); ?> €</p>
        </div>

    </div>

    <div class="desno">

        <h2>Podaci o prodavcu</h2>

        <div class="info-korisnik">
            <p><strong>Ime:</strong> <?php echo htmlspecialchars($k["ime"]); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($k["email"]); ?></p>
            <p><strong>Telefon:</strong> <?php echo htmlspecialchars($k["brTelefona"]); ?></p>
        </div>

    </div>

</div>

</body>
</html>