<?php

    require_once "Baza.php";

    class Korisnik {

        private $conn;

        public function __construct() {

            $baza = new Baza();
            $this->conn = $baza->getConnection();
        }

        public function registracija($ime, $prezime, $email, $pass, $brTelefona) {

            $provera = "SELECT * FROM korisnici WHERE email = :email";

            try {
                $st = $this->conn->prepare($provera);

                $st -> bindvalue(":email", $email);
                $st -> execute();

                $rez = $st -> fetch();

                if ($rez) {
                    return false;
                }
            }
            catch (PDOException $e) {
                return false;
            }

            $sql = "INSERT INTO korisnici (ime, prezime, lozinka, email, brTelefona)
            VALUES (:ime, :prezime, :lozinka, :email, :brTelefona)";

            try {

                $st = $this->conn->prepare($sql);

                $hashPass = password_hash($pass, PASSWORD_DEFAULT);

                $st -> bindValue(":ime", $ime, PDO::PARAM_STR);
                $st -> bindValue(":prezime", $prezime, PDO::PARAM_STR);
                $st -> bindValue(":lozinka", $hashPass, PDO::PARAM_STR);
                $st -> bindValue(":email", $email, PDO::PARAM_STR);
                $st -> bindValue(":brTelefona", $brTelefona, PDO::PARAM_STR);

                return $st -> execute();
            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function login($email, $pass) {

            $sql = "SELECT * FROM korisnici WHERE email = :email";

            try {

                $st = $this->conn->prepare($sql);
                $st -> bindValue(":email", $email, PDO::PARAM_STR);

                $st -> execute();

                $korisnik = $st -> fetch();

                if ($korisnik && password_verify($pass, $korisnik["lozinka"])) {
                    return $korisnik;
                }
                else {
                    return false;
                }
            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function nadjiPoId($id) {

            $sql = "SELECT * FROM korisnici WHERE id = :id";

            try {
                $st = $this->conn->prepare($sql);
                $st -> bindValue(":id", $id, PDO::PARAM_INT);

                $st -> execute();

                return $st -> fetch();
            }
            catch (PDOException $e) {
                return false;
            }
        }

        public function sviKorisnici() {

            $sql = "SELECT * FROM korisnici ORDER BY id ASC";

            try {
                $st = $this->conn->prepare($sql);
                $st -> execute();

                return $st -> fetchAll();
            }
            catch (PDOException $e) {
                return false;
            }
        }
    }
?>