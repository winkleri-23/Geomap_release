<?php

class VerifikaceAkreditace {

    public $kod;
    public $email;
    public $id_akreditace;
    private $zprava;
    private $jeKod = false;

    public function __construct() {
        
    }

    public function odesli($email, $id) {
        if (Nastaveni::DEBUG) {
            Func::Log("VerifikaceAkreditace.php odesli() email:" . $email . ", id:" . $id);
        }
        $this->email = $email;
        $this->id_akreditace = $id;

        if ($this->vloz()) {
            return $this->kod;
        } else {
            return '';
        }
    }

    private function vloz() {

        $this->kod();

        $q = "
        INSERT INTO tab__verifikace_akreditace (
            id_akreditace,
            kod_verifikace_akreditace,
            datum_platnosti_verifikace_akreditace,
            id_uzivatel_vlozeno,
            datum_vlozeno
        )
        VALUES (
            '" . $this->id_akreditace . "',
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
                UPDATE tab__verifikace_akreditace SET
                    je_overeno_verifikace_akreditace = 1,
                    datum_overeni_verifikace_akreditace = NOW()
                WHERE
                    je_aktivni = 1
                    AND kod_verifikace_akreditace = '" . $this->kod . "'
                    AND id_akreditace = '" . $this->id_akreditace . "'
                ";

            if (Sql::get()->update($q) > 0) {
                $zmena = 3;
                try {
                    $q = "UPDATE tab__akreditace SET id_stav_akreditace=" . $zmena . " WHERE id_akreditace=" . $this->id_akreditace . " AND je_aktivni=1 AND id_stav_akreditace=1";
                    //Func::Log($q);
                    if (Sql::get()->update($q)) {
                        $zprava = 'Skvěle, vše v pořádku. Stav akreditace je zaktualizovaný.';

                        $idJazyk = 1; //intval(Sql::get()->hodnota("SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'"));
                        $predmet = strip_tags(Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_potvrzeni__predmet'"));
                        $telo = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_potvrzeni__telo'");
                        $paticka = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_potvrzeni__paticka'");
                        $distribuce_dialogTelo = 'Dobrý den,<br/>v systému je evidována následující žádost o akreditaci: ';
                        $polozky = Sql::get()->pole("SELECT 
                                    TAK.jmeno_akreditace,
                                    TAK.prijmeni_akreditace,
                                    TAK.e_mail_akreditace,
                                    TAK.telefon_akreditace,
                                    TAK.pocet_osob_akreditace,
                                    TAK.nazev_medium_akreditace,
                                    TAK.typ_media_jine_akreditace,
                                    TAK.je_spoluprace_v_minulosti,
                                    TAK.je_dodani_clanku,
                                    TAK.datum_dodani_clanku,
                                    TAK.uzivatelska_poznamka_akreditace,
                                    TAK.id_sortiment_akreditace,
                                    TSP.nazev_sortiment_preklad,
                                    DATE_FORMAT(TSO.datum_udalosti, '%d.%m.%y %T') as datum,
                                    TSO.misto_konani,
                                    TSO.interpret_udalosti,
                                    group_CONCAT(CTM.nazev_typ_media) as typ_media
                                FROM
                                    tab__akreditace TAK
                                        LEFT JOIN
                                    tab__sortiment TSO ON TSO.id_sortiment = TAK.id_sortiment_akreditace
                                        AND TSO.je_aktivni = 1
                                        LEFT JOIN
                                    tab__sortiment_preklad TSP ON TSP.id_sortiment = TSO.id_sortiment
                                        AND TSP.id_jazyk = 1
                                        AND TSP.je_aktivni = 1
                                        LEFT JOIN 
                                    vaz__akreditace__typ_media VATM ON VATM.id_akreditace=TAK.id_akreditace
                                        LEFT JOIN 
                                    cis__typ_media CTM ON CTM.id_typ_media=VATM.id_typ_media AND CTM.je_aktivni=1
                                WHERE TAK.id_akreditace = " . $this->id_akreditace . " AND TAK.je_aktivni=1", true);

                        $telo .= "<h3>Akce: </h3>";
                        $telo .= "<p><strong>Název:</strong> " . $polozky['nazev_sortiment_preklad'] . "</p>";
                        $telo .= "<p><strong>Datum:</strong> " . $polozky['datum'] . "</p>";
                        $telo .= "<p><strong>Místo:</strong> " . $polozky['misto_konani'] . "</p>";
                        $telo .= "<p><strong>Interpret:</strong> " . $polozky['interpret_udalosti'] . "</p>";

                        $telo .= "<h3>Informace: </h3>";
                        $telo .= "<p><strong>Jméno a příjmení:</strong> " . $polozky['jmeno_akreditace'] . " " . $polozky['prijmeni_akreditace'] . "</p>";
                        $telo .= "<p><strong>E-mail:</strong> " . $polozky['e_mail_akreditace'] . "</p>";
                        $telo .= "<p><strong>Telefon:</strong> " . $polozky['telefon_akreditace'] . "</p>";
                        $telo .= "<p><strong>Počet osob k akreditaci:</strong> " . $polozky['pocet_osob_akreditace'] . "</p>";

                        $telo .= "<p><strong>Název média:</strong> " . $polozky['nazev_medium_akreditace'] . "</p>";
                        $telo .= "<p><strong>Typ média:</strong> " . $polozky['typ_media'] . "</p>";
                        if ($polozky['typ_media_jine_akreditace'] != '') {
                            $telo .= "<p><strong>typ jiné:</strong> " . $polozky['typ_media_jine_akreditace'] . "</p>";
                        }
                        $telo .= "<p><strong>Spolupráce v minulosti:</strong> " . ($polozky['je_spoluprace_v_minulosti'] == '1' ? "Ano" : "Ne") . "</p>";
                        $telo .= "<p><strong>Zaslání článku o akci:</strong> " . ($polozky['je_dodani_clanku'] == '1' ? "Ano" : "Ne") . "</p>";
                        if ($polozky['je_dodani_clanku'] == '1') {
                            $telo .= "<p><strong>Datum zaslání článku o akci:</strong> " . $polozky['datum_dodani_clanku'] . "</p>";
                        }

                        $telo .= "<p><strong>Poznámka:</strong> " . $polozky['uzivatelska_poznamka_akreditace'] . "</p>";
                        $telo .= $paticka;
                        //Func::Log($telo);
                        $html = $telo;
                        $text = preg_replace("/<br[ ]\/>/", "\n", $telo);
                        $text = preg_replace("/<\/p>/", "\n", $text);
                        $text = strip_tags($text);
                        try {
                            $mail = new Mail();
                            $result = $mail->setBodyText($text)
                                    ->setBodyHtml($html)
                                    ->setFrom(Nastaveni::GET("EmailObjednavky"),  Nastaveni::GET("EmailObjednavkyName"))
                                    ->setTo($polozky["e_mail_akreditace"])
                                    ->setSubject($predmet)
                                    ->send();
                            $zprava .= " Potvrzení akceptace bylo zasláno klientovi.";
                        } catch (Exception $e) {
                            $zprava .= "ALE bohužel se nepodařilo odeslat potvrzení akceptace klientovi :-(";
                        }
                    } else {
                        $zprava = 'Bohužel se nepodařilo změnit stav akreditace, je možné, že již byl změněn ručně nebo byla akreditace stornována či smazána. Žádné změny ve stavu akreditace nebyly provedeny.';
                    }
                } catch (Exception $e) {
                    $zprava = 'Bohužel se nepodařilo změnit stav akreditace, došlo k systémové chybě. Žádné změny ve stavu akreditace nebyly provedeny.';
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
            tab__verifikace_akreditace TVEZMHE
            
        WHERE
            TVEZMHE.je_aktivni = 1
            AND TVEZMHE.je_overeno_verifikace_akreditace = 0
            AND TVEZMHE.datum_platnosti_verifikace_akreditace > NOW()
            AND TVEZMHE.kod_verifikace_akreditace='" . $this->kod . "'
            AND TVEZMHE.id_akreditace='" . $this->id_akreditace . "'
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
