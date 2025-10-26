<?php
class VerifikaceEmailu {
    public $kod;

    private $email;
    private $idUzivatel;
    private $zprava;
    
    private $jeKod = false;
    private $jeOdeslano = false;

    public function __construct()
    {
    }

    public function verifikuj($idUzivatel, $email)
    {
        $this->email = $email;
        $this->idUzivatel = $idUzivatel;
        try {
            $this->vloz()->odesli();
            Func::zapisCookie("zprava","Registrace proběhla úspěšně. Zkontrolujte prosím svou e-mailovou schránku, kde naleznete verifikační e-mail. Bez této verifikace nebude přihlášení možné.");
        } catch(Exception $e) {
            Func::zapisCookie($e->getMessage());
            return false;
        }
        return true;
    }
    
    public function over($email, $kod)
    {
        $this->email = $email;
        if($this->vrat()->jeKod) {
            if($this->kod == $kod) {
                $q = "
                UPDATE tab__verifikace_e_mailu SET
                    je_overeno_verifikace_e_mailu = 1,
                    datum_overeni_verifikace_e_mailu = NOW()
                WHERE
                    je_aktivni = 1
                    AND kod_verifikace_e_mailu = '" . Sql::get()->escape_string($kod) . "'
                    AND e_mail_verifikace_e_mailu = '" . Sql::get()->escape_string($email) . "'
                ";
                Sql::get()->query($q);
                $q = "
                UPDATE sys_tab__uzivatel SET
                    je_overeno_e_mail_uzivatel = 1
                WHERE
                    je_aktivni = 1
                    AND id_uzivatel = '" . $this->idUzivatel . "'
                ";
                Sql::get()->query($q);
                return true;
            }
        }
        return false;
    }
    
    public function zaslatZnovu($email)
    {
        $this->email = $email;
        if($this->vrat()->jeKod) {
            $this->odesli();
            return true;
        } else {
            return false;
        }
    }
    
    private function odesli()
    {
        if($this->jeKod) {
            $mail = new Mail;
            $mail->setSubject("Ověření Vaší e-mailové adresy")
                 ->setFrom(Nastaveni::GET("MailFrom"))
                 ->setTo($this->email)
                 ->setBodyText($this->zprava()->zprava)
                 ->send();
            return true;
        }
        return false;
    }
    
    private function vloz()
    {

        if(!$this->vrat($email)->jeKod) {
            $this->kod();
            
            $q = "
            INSERT INTO tab__verifikace_e_mailu (
                id_uzivatel,
                kod_verifikace_e_mailu,
                e_mail_verifikace_e_mailu,
                datum_platnosti_verifikace_e_mailu,
                id_uzivatel_vlozeno,
                datum_vlozeno
            ) VALUES (
                '" . Sql::get()->escape_string($this->idUzivatel) . "',
                '" . Sql::get()->escape_string($this->kod) . "',
                '" . Sql::get()->escape_string($this->email) . "',
                DATE_ADD(NOW(),INTERVAL 7 DAY),
                '" . Sql::get()->escape_string($this->idUzivatel) . "',
                NOW()
            )
            ";
            
            if(!Sql::get()->query($q)) {
                throw new Exception("Verifikace e-mailu nebyla vložena.");
            }
        }

        return $this;
    }

    private function vrat()
    {
        $q = "
        SELECT
            kod_verifikace_e_mailu,
            id_uzivatel
        FROM
            tab__verifikace_e_mailu
        WHERE
            je_aktivni = 1
            AND je_overeno_verifikace_e_mailu = 0
            AND datum_platnosti_verifikace_e_mailu > NOW()
            AND e_mail_verifikace_e_mailu = '" . Sql::get()->escape_string($this->email) . "'
        ";
        
        $arr = Sql::get()->pole($q, true);
        if(!is_array($arr)) {
            throw new Exception("Nebylo možno ověřit verifikaci");
        }
        
        if(strlen($arr["kod_verifikace_e_mailu"]) > 0) {
            $this->kod = $arr["kod_verifikace_e_mailu"];
            $this->idUzivatel = $arr["id_uzivatel"];
            $this->jeKod = true;
        }
        return $this;
    }

    private function zprava()
    {
        $zprava = array();
        $zprava[] = "Dobrý den,";
        $zprava[] = "";
        $zprava[] = "děkujeme za registraci na serveru " . $_SERVER["SERVER_NAME"] . ".";
        $zprava[] = "Pro dokončení registrace prosím přejděte na následující adresu:";
        $zprava[] = "";
        $zprava[] = "http://" . $_SERVER["SERVER_NAME"] . "/scripts/verifikace-emailu.php?kod=" . $this->kod . "&email=" . $this->email;
        $zprava[] = "";
        $zprava[] = "Děkujeme,";
        $zprava[] = "Váš tým serveru " . $_SERVER["SERVER_NAME"];
        $this->zprava = implode("\n", $zprava);
        return $this;
    }
    
    private function kod()
    {
        $this->kod = Func::vygenerujKod();
        $this->jeKod = true;
        return $this;
    }
}
