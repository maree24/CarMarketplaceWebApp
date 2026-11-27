<?php

    require_once "Baza.php";

    class Automobil {

        private $conn;

        public function __construct() {
            $baza = new Baza();
            $this->conn = $baza->getConnection();
        }

        public function dodajAutomobil($naziv, $marka, $gorivo, $boja, $godiste, $kilometraza, $linkSlike, $snaga, $korisnik_id, $cena) {

            $sql = "INSERT INTO automobili 
            (naziv, marka, gorivo, boja, godiste, kilometraza, linkSlike, snaga, korisnik_id, cena)
            VALUES (:naziv, :marka, :gorivo, :boja, :godiste, :kilometraza, :linkSlike, :snaga, :korisnik_id, :cena)";

            try {

                $st = $this->conn->prepare($sql);
                $st -> bindValue(":naziv", $naziv, PDO::PARAM_STR);
                $st -> bindValue(":marka", $marka, PDO::PARAM_STR);
                $st -> bindValue(":gorivo", $gorivo, PDO::PARAM_STR);
                $st -> bindValue(":boja", $boja, PDO::PARAM_STR);
                $st -> bindValue(":godiste", $godiste, PDO::PARAM_INT);
                $st -> bindValue(":kilometraza", $kilometraza, PDO::PARAM_INT);
                $st -> bindValue(":linkSlike", $linkSlike, PDO::PARAM_STR);
                $st -> bindValue(":snaga", $snaga, PDO::PARAM_INT);
                $st -> bindValue(":korisnik_id", $korisnik_id, PDO::PARAM_INT);
                $st -> bindValue(":cena", $cena, PDO::PARAM_INT);

                return $st -> execute();
            }
            catch (PDOException $e) {
                return false;
            }
        }
        
        public function obrisiAutomobil($auto) {

            $sql = "DELETE FROM automobili WHERE id= :id";

            try {

                $st = $this->conn->prepare($sql);
                $st -> bindValue(":id", $auto["id"], PDO::PARAM_INT);

                return $st -> execute();
            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function sviAutomobili() {
            
            $sql = "SELECT * FROM automobili";
            
            try {
                $st = $this->conn->prepare($sql);
                $st -> execute();

                return $st -> fetchAll();
            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function filterAutomobila($marka, $gorivo, $godisteOd, $godisteDo) {

            if (empty($marka) && empty($gorivo) && empty($godisteOd) && empty($godisteDo)) {
                return $this->sviAutomobili();
            }

            $sql = "SELECT * FROM automobili WHERE 1=1";
            $params = [];

            if (!empty($marka)) {
                $sql .= " AND marka = :marka";
                $params[":marka"] = $marka;
            }

            if (!empty($gorivo)) {
                $sql .= " AND gorivo = :gorivo";
                $params[":gorivo"] = $gorivo;
            }

            if (!empty($godisteOd)) {
                $sql .= " AND godiste >= :godisteOd";
                $params[":godisteOd"] = $godisteOd;
            }

            if (!empty($godisteDo)) {
                $sql .= " AND godiste <= :godisteDo";
                $params[":godisteDo"] = $godisteDo;
            }

            try {
                $st = $this->conn->prepare($sql);

                foreach ($params as $k => $v) {
                    $st->bindValue($k, $v);
                }

                $st->execute();
                return $st->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e) {
                $e -> getMessage();
            }
        }

        public function izmeniAutomobil($id, $naziv, $marka, $gorivo, $boja, $godiste, $kilometraza, $linkSlike, $snaga, $korisnik_id, $cena) {

            $sql = "UPDATE automobili SET
                naziv = :naziv,
                marka = :marka,
                gorivo = :gorivo,
                boja = :boja,
                godiste = :godiste,
                kilometraza = :kilometraza,
                linkSlike = :linkSlike,
                snaga = :snaga,
                cena = :cena
            WHERE id = :id";

            try {

                $st = $this->conn->prepare($sql);

                $st->bindValue(":naziv", $naziv, PDO::PARAM_STR);
                $st->bindValue(":marka", $marka, PDO::PARAM_STR);
                $st->bindValue(":gorivo", $gorivo, PDO::PARAM_STR);
                $st->bindValue(":boja", $boja, PDO::PARAM_STR);
                $st->bindValue(":godiste", $godiste, PDO::PARAM_INT);
                $st->bindValue(":kilometraza", $kilometraza, PDO::PARAM_INT);
                $st->bindValue(":linkSlike", $linkSlike, PDO::PARAM_STR);
                $st->bindValue(":snaga", $snaga, PDO::PARAM_INT);
                $st->bindValue(":cena", $cena, PDO::PARAM_INT);
                $st->bindValue(":id", $id, PDO::PARAM_INT);

                return $st->execute();

            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function ispisi_auto($auto) {
            $slika = htmlspecialchars($auto['linkSlike'] ?? 'default-car.jpg');
            $naziv = htmlspecialchars($auto['naziv']);
            $cena = number_format($auto['cena'],0,',','.') . ' EUR';

            $id = (int) $auto["id"];

            echo "<a href='oglas.php?oglasId=" . $id ."' target='_blank'><div class='auto'>
                    <img src='{$slika}' alt='slika automobila'>
                    <div class='opis'>$naziv</div>
                    <div class='opis'><b>$cena</b></div>
                </div></a>";
        }

        public function ispisi_auto_profil($auto) {

            $slika = htmlspecialchars($auto['linkSlike'] ?? 'default-car.jpg');
            $naziv = htmlspecialchars($auto['naziv']);
            $cena = number_format($auto['cena'],0,',','.') . ' EUR';
            $id = (int) $auto["id"];

            echo "
            <div class='auto'>
                <a href='oglas.php?oglasId=$id' target='_blank'>
                    <img src='{$slika}' alt='slika automobila'>
                    <div class='opis'>$naziv</div>
                    <div class='opis'><b>$cena</b></div>
                </a>

                <div class='dugmad'>
                    <a href='izmeniOglas.php?id=$id' class='izmeni'>Izmeni</a>
                    <a href='obrisiOglas.php?id=$id' class='obrisi'>Obriši</a>
                </div>
            </div>
            ";
        }
        
        public function nadjiPoId($id) {

            $sql = "SELECT * FROM automobili WHERE id= :id";

            try {
                $st = $this->conn->prepare($sql);
                $st -> bindvalue(":id", $id, PDO::PARAM_INT);

                $st -> execute();

                return $st -> fetch();
            }
            catch(PDOException $e) {
                return false;
            }
        }

        public function nadjiPoKorisniku($korisnik_id) {

            $sql = "SELECT * FROM automobili WHERE korisnik_id = :korisnik_id";

            try {

                $st = $this->conn->prepare($sql);
                $st -> bindValue(":korisnik_id", $korisnik_id, PDO::PARAM_INT);

                $st -> execute();

                return $st -> fetchAll();
            }
            catch (PDOException $e) {
                return false;
            }
        }
    }
?>