<?php

class VerifikaceZmenyHesla {

    public $kod;
    private $email;
    public $idUzivatel;
    private $zprava;
    private $jeKod = false;
    private $jeOdeslano = false;

    public function __construct() {
        if (Nastaveni::DEBUG) {
            Func::Log("construct VerifikaceZmenyHesla");
        }
    }

    public function zmenHeslo($login, $kod, $heslo1, $heslo2) {
        $this->login = $login;
        $this->kod = $kod;
        if ($this->vrat()->idUzivatel > 0) {
            $q = "
            UPDATE tab__verifikace_zmeny_hesla SET
                je_overeno_verifikace_zmeny_hesla = 1,
                datum_overeni_verifikace_zmeny_hesla = NOW()
            WHERE
                je_aktivni = 1
                AND kod_verifikace_zmeny_hesla = '" . Sql::get()->escape_string($kod) . "'
                AND id_uzivatel = '" . $this->idUzivatel . "'
            ";
            if (Nastaveni::DEBUG) {
                Func::Log("update verifikace: " . $q);
            }
            Sql::get()->query($q);

            $q = "
            UPDATE sys_tab__uzivatel SET
                heslo_uzivatel = '" . ($heslo1) . "'
            WHERE
                je_aktivni = 1
                AND id_uzivatel = '" . $this->idUzivatel . "'
            ";
            if (Nastaveni::DEBUG) {
                Func::Log("update uzivatele: " . $q);
            }
            Sql::get()->query($q);
            return true;
        } else {
            throw new Exception("Byl předán chybný verifikační kód. Heslo nelze změnit.");
        }
        return false;
    }

    public function odesli($email) {
        $this->login = $email;
        $this->email = $email;
        $this->vloz();

        $mail = new Mail;
        $mail->setSubject("Změna hesla na serveru " . $_SERVER["SERVER_NAME"])
                ->setFrom(Nastaveni::GET("MailFrom"))
                ->setTo($this->email)
                ->setBodyText($this->zprava());
        //->send();
        if (Nastaveni::DEBUG) {
            Func::Log("zprava:" . $this->zprava() . ", na adresu:" . $this->email);
        }
        return true;
    }

    private function vloz() {

        $this->kod();

        $q = "
        INSERT INTO tab__verifikace_zmeny_hesla (
            id_uzivatel,
            kod_verifikace_zmeny_hesla,
            datum_platnosti_verifikace_zmeny_hesla,
            id_uzivatel_vlozeno,
            datum_vlozeno
        )
        SELECT
            SUZ.id_uzivatel,
            '" . $this->kod . "',
            DATE_ADD(NOW(),INTERVAL 7 DAY),
            1,
            NOW()
        FROM
            sys_tab__uzivatel SUZ
        WHERE
            SUZ.je_aktivni = 1
            AND NULLIF(SUZ.login_uzivatel,'') IS NOT NULL
            AND NULLIF(SUZ.e_mail_uzivatel,'') IS NOT NULL
            AND (
                SUZ.login_uzivatel = '" . Sql::get()->escape_string($this->login) . "'
                OR SUZ.e_mail_uzivatel = '" . Sql::get()->escape_string($this->email) . "'
            )
        LIMIT 1
        ";

        if (!Sql::get()->query($q)) {
            throw new Exception("Verifikace e-mailu nebyla vložena.");
        }

        if (intval(Sql::get()->insert_id) == 0) {
            throw new Exception("Chybný login nebo e-mail.");
        }

        $q = "
        SELECT
            SUZ.id_uzivatel,
            SUZ.e_mail_uzivatel,
            SUZ.login_uzivatel
        FROM
            sys_tab__uzivatel SUZ
        WHERE
            SUZ.je_aktivni = 1
            AND NULLIF(SUZ.login_uzivatel,'') IS NOT NULL
            AND NULLIF(SUZ.e_mail_uzivatel,'') IS NOT NULL
            AND (
                SUZ.login_uzivatel = '" . Sql::get()->escape_string($this->login) . "'
                OR SUZ.e_mail_uzivatel = '" . Sql::get()->escape_string($this->email) . "'
            )
        LIMIT 1
        ";
        $arr = Sql::get()->pole($q, true);
        $this->email = $arr["e_mail_uzivatel"];
        $this->login = $arr["login_uzivatel"];
        $this->idUzivatel = $arr["id_uzivatel"];

        return true;
    }

    public function vrat() {
        $q = "
        SELECT
            TVEZMHE.kod_verifikace_zmeny_hesla,
            TVEZMHE.id_uzivatel,
            SUZ.login_uzivatel
        FROM
            tab__verifikace_zmeny_hesla TVEZMHE
            INNER JOIN sys_tab__uzivatel SUZ ON SUZ.id_uzivatel = TVEZMHE.id_uzivatel
        WHERE
            TVEZMHE.je_aktivni = 1
            AND TVEZMHE.je_overeno_verifikace_zmeny_hesla = 0
            AND TVEZMHE.datum_platnosti_verifikace_zmeny_hesla > NOW()
            AND SUZ.login_uzivatel = '" . Sql::get()->escape_string($this->login) . "'
            AND TVEZMHE.kod_verifikace_zmeny_hesla='" . $this->kod . "'
        ";

        $arr = Sql::get()->pole($q, true);
        if (!is_array($arr)) {
            throw new Exception("Nebylo možno ověřit verifikaci");
        }

        if (strlen($arr["kod_verifikace_zmeny_hesla"]) > 0) {
            if (Nastaveni::DEBUG) {
                Func::Log("verifikace OK");
            }
            //$this->kod = $arr["kod_verifikace_zmeny_hesla"];
            //$this->login = $arr["id_uzivatel"];
            $this->idUzivatel = intval($arr["id_uzivatel"]);
        }
        return $this;
    }

    private function zprava() {
        $zprava = array();
        $zprava[] = "Dobrý den,";
        $zprava[] = "";
        $zprava[] = "na serveru " . $_SERVER["SERVER_NAME"] . " byl vložen požadavek na změnu hesla.";
        $zprava[] = "V případě, kdy jste tento požadavek nevznesl(a), můžete tuto zprávu ignorovat.";
        $zprava[] = "Pokud chcete skutečně heslo změnit, přejděte prosím na následující adresu";
        $zprava[] = "";
        $zprava[] = "http://" . $_SERVER["SERVER_NAME"] . "/scripts/zmena-hesla.php?kod=" . $this->kod . "&email=" . $this->login;
        $zprava[] = "";
        $zprava[] = "Děkujeme,";
        $zprava[] = "Váš tým serveru " . $_SERVER["SERVER_NAME"];
        return implode("\n", $zprava);
    }

    private function kod() {
        $this->kod = Func::vygenerujKod();
        $this->jeKod = true;
        return $this;
    }

}
