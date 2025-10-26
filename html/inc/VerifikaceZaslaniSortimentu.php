<?php

class VerifikaceZaslaniSortimentu {

    public $kod;
    public $email;
    public $id_objednavka;
    private $zprava;
    private $jeKod = false;

    public function __construct() {
        
    }

    public function odesli($email, $id) {
        if (Nastaveni::DEBUG) {
            Func::Log("VerifikaceZaslaniSortimentu.php odesli() email:" . $email . ", id:" . $id);
        }
        $this->email = $email;
        $this->id_objednavka = $id;

        if ($this->vloz()) {
            return $this->kod;
        } else {
            return '';
        }
    }

    private function vloz() {

        $this->kod();

        $q = "
        INSERT INTO tab__verifikace_zaslani_sortimentu (
            id_objednavka,
            kod_verifikace_zaslani_sortimentu,
            datum_platnosti_verifikace_zaslani_sortimentu,
            id_uzivatel_vlozeno,
            datum_vlozeno
        )
        VALUES (
            '" . $this->id_objednavka . "',
            '" . $this->kod . "',
            DATE_ADD(NOW(),INTERVAL 60 DAY),
            1,
            NOW()
        )";

        if (!Sql::get()->query($q)) {
            return false;
        } else if (intval(Sql::get()->insert_id) == 0) {
            return false;
        } else {
            return true;
        }
    }

    public function potvrdit() {
        $zprava = '';
        if ($this->over()) {
            $q = "
                UPDATE tab__verifikace_zaslani_sortimentu SET
                    je_overeno_verifikace_zaslani_sortimentu = 1,
                    datum_overeni_verifikace_zaslani_sortimentu = NOW()
                WHERE
                    je_aktivni = 1
                    AND kod_verifikace_zaslani_sortimentu = '" . $this->kod . "'
                    AND id_objednavka = '" . $this->id_objednavka . "'
                ";

            if (Sql::get()->update($q) > 0) {
                $zmena = 5;
                try {
                    $q = "UPDATE tab__objednavka SET id_stav_objednavka=" . $zmena . " WHERE id_objednavka=" . $this->id_objednavka . " AND je_aktivni=1 AND id_stav_objednavka=4";

                    if (Sql::get()->update($q)) {
                        $zprava = 'Skvěle, vše v pořádku. Stav objednávky je zaktualizovaný.';
                    } else {
                        $zprava = 'Bohužel se nepodařilo změnit stav objednávky, je možné, že již byl změněn ručně nebo byla objednávka stornována či smazána. Žádné změny ve stavu objednávky nebyly provedeny.';
                    }
                } catch (Exception $e) {
                    $zprava = 'Bohužel se nepodařilo změnit stav objednávky, došlo k systémové chybě. Žádné změny ve stavu objednávky nebyly provedeny.';
                }
            } else {
                $zprava = 'Bohužel se nepodařilo zneplatit tento bezpečnostní kód, je možné, že je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny.';
            }
        } else {
            $zprava = 'Bohužel se nepodařilo ověřit tento bezpečnostní kód, je možné, že je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny.';
        }
        return $zprava;
    }

    public function over() {
        $q = "
        SELECT
            count(*)
            
        FROM
            tab__verifikace_zaslani_sortimentu TVEZMHE
            
        WHERE
            TVEZMHE.je_aktivni = 1
            AND TVEZMHE.je_overeno_verifikace_zaslani_sortimentu = 0
            AND TVEZMHE.datum_platnosti_verifikace_zaslani_sortimentu > NOW()
            AND TVEZMHE.kod_verifikace_zaslani_sortimentu='" . $this->kod . "'
            AND TVEZMHE.id_objednavka='" . $this->id_objednavka . "'
        ";

        $arr = Sql::get()->hodnota($q);
        if (intval($arr) == 0) {
            return false;
        } else {
            return true;
        }
    }

    private function kod() {
        $this->kod = Func::vygenerujKod();
        $this->jeKod = true;
        return $this;
    }

}
