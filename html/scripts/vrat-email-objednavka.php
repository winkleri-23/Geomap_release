<?php

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');

if (isset($_GET['id'])) {
    $Auth = new Auth;

    if ($Auth->idUzivatel > 0) {
        $idObjednavka = intval($_GET['id']);
        $q = "  SELECT
                    TOB.id_objednavka,
                    TOB.vs_objednavka,
                    CONCAT(TOB.jmeno_objednavka, ' ', TOB.prijmeni_objednavka) as cele_jmeno_objednavka,
                    TOB.e_mail_objednavka,
                    IFNULL(TOB.telefon_objednavka,'') as telefon_objednavka,
                    TOB.id_sortiment_platba_dodavka,
                    TSPD.popis_uhrazeno_sortiment_platba_dodavka,
                    TOB.datum_vlozeno as datum_objednavka,
                    CSTOB.nazev_stav_objednavka,
                    CJA.id_jazyk,
                    CJA.kod_jazyk,
                    TOB.jmeno_objednavka,
                    TOB.prijmeni_objednavka,
                    TOB.ulice_adresa_objednavka,
                    TOB.cislo_adresa_objednavka,
                    TOB.obec_adresa_objednavka,
                    TOB.cast_obce_adresa_objednavka,
                    TOB.psc_adresa_objednavka,
                    TOB.ulice_dodaci_adresa_objednavka,
                    TOB.cislo_dodaci_adresa_objednavka,
                    TOB.obec_dodaci_adresa_objednavka,
                    TOB.cast_obce_dodaci_adresa_objednavka,
                    TOB.psc_dodaci_adresa_objednavka,
                    TOB.uzivatelska_poznamka_objednavka
                FROM
                    tab__objednavka TOB
                LEFT OUTER JOIN cis__stav_objednavka CSTOB ON CSTOB.id_stav_objednavka = TOB.id_stav_objednavka
                LEFT OUTER JOIN cis__jazyk CJA ON CJA.id_jazyk = TOB.id_jazyk
                LEFT JOIN tab__sortiment_platba_dodavka TSPD ON TSPD.id_sortiment_platba_dodavka=TOB.id_sortiment_platba_dodavka
                WHERE
                    TOB.id_objednavka = $idObjednavka
        ";
        $arrObjednavka = Sql::get()->pole($q, true);
        if (count($arrObjednavka) > 0) {
            $jazykRozhrani = Func::prectiCookie("LANG");
            //Preklad::SetLang($arrObjednavka["kod_jazyk"]);
            if ($_GET['co'] == '1') {
                $predmet = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_potvrzeni_predmet'");
                $predmet = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $predmet);

                $potvrzeni_objednavky_paticka_mailu = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'potvrzeni_objednavky_paticka_mailu'");

                $telo = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_potvrzeni_telo'");
                $telo = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $telo);

                $email_vyskladneni = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_potvrzeni_pro_vyskladneni_email'");

                $predmet_vyskladneni = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_potvrzeni_pro_vyskladneni_predmet'");
                $predmet_vyskladneni = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $predmet_vyskladneni);

                $telo_vyskladneni = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_potvrzeni_pro_vyskladneni_telo'");
                $telo_vyskladneni = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $telo_vyskladneni);
            } else if ($_GET['co'] == '2') {
                $predmet = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_storno_predmet'");
                $predmet = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $predmet);

                $telo = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_storno_telo'");
                $telo = preg_replace("/%cislo%/", $arrObjednavka['vs_objednavka'], $telo);
            }
            //$telo = preg_replace("/%stav%/", Preklad::GET($arrObjednavka['nazev_stav_objednavka']), $telo);
            //Preklad::SetLang($jazykRozhrani);

            $jsonArray = array(
                'id_objednavka' => $arrObjednavka['id_objednavka'],
                'cele_jmeno_objednavka' => $arrObjednavka['cele_jmeno_objednavka'],
                'e_mail_objednavka' => $arrObjednavka['e_mail_objednavka'],
                'telefon_objednavka' => $arrObjednavka['telefon_objednavka'],
                'datum_objednavka' => $arrObjednavka['datum_objednavka'],
                'id_sortiment_platba_dodavka' => $arrObjednavka['id_sortiment_platba_dodavka'],
                'popis_uhrazeno_sortiment_platba_dodavka' => (strip_tags(preg_replace("/(\<br[ ]?\/\>|\<\/p\>)/", "\n", $arrObjednavka['popis_uhrazeno_sortiment_platba_dodavka']))),
                'potvrzeni_objednavky_paticka_mailu' => $potvrzeni_objednavky_paticka_mailu,
                'telo' => $telo,
                'predmet' => $predmet,
                'telo_vyskladneni' => $telo_vyskladneni,
                'predmet_vyskladneni' => $predmet_vyskladneni,
                'email_vyskladneni' => $email_vyskladneni,
                'od' => Nastaveni::GET("EmailObjednavky"),
                'vysledek' => 'OK',
                'jmeno_objednavka' => $arrObjednavka['jmeno_objednavka'],
                'prijmeni_objednavka' => $arrObjednavka['prijmeni_objednavka'],
                'ulice_adresa_objednavka' => $arrObjednavka['ulice_adresa_objednavka'],
                'cislo_adresa_objednavka' => $arrObjednavka['cislo_adresa_objednavka'],
                'obec_adresa_objednavka' => $arrObjednavka['obec_adresa_objednavka'],
                'cast_obce_adresa_objednavka' => ($arrObjednavka['cast_obce_adresa_objednavka'] != '' ? $arrObjednavka['cast_obce_adresa_objednavka'] : ''),
                'psc_adresa_objednavka' => ($arrObjednavka['psc_adresa_objednavka'] != '' ? $arrObjednavka['psc_adresa_objednavka'] : ''),
                'ulice_dodaci_adresa_objednavka' => ($arrObjednavka['ulice_dodaci_adresa_objednavka'] != '' ? $arrObjednavka['ulice_dodaci_adresa_objednavka'] : ''),
                'cislo_dodaci_adresa_objednavka' => ($arrObjednavka['cislo_dodaci_adresa_objednavka'] != '' ? $arrObjednavka['cislo_dodaci_adresa_objednavka'] : ''),
                'obec_dodaci_adresa_objednavka' => ($arrObjednavka['obec_dodaci_adresa_objednavka'] != '' ? $arrObjednavka['obec_dodaci_adresa_objednavka'] : ''),
                'cast_obce_dodaci_adresa_objednavka' => ($arrObjednavka['cast_obce_dodaci_adresa_objednavka'] != '' ? $arrObjednavka['cast_obce_dodaci_adresa_objednavka'] : ''),
                'psc_dodaci_adresa_objednavka' => ($arrObjednavka['psc_dodaci_adresa_objednavka'] != '' ? $arrObjednavka['psc_dodaci_adresa_objednavka'] : ''),
                'uzivatelska_poznamka_objednavka' => ($arrObjednavka['uzivatelska_poznamka_objednavka'] != '' ? $arrObjednavka['uzivatelska_poznamka_objednavka'] : '')
            );
            $polozky = "SELECT 
                                        TBO.id_objednavka,
                                        TBOP.id_objednavka_polozka,
                                        TBOP.pocet_kusu_objednavka_polozka,
                                        TSP.nazev_sortiment_preklad,
                                        TBOP.cena_s_dph_objednavka_polozka,
                                        TBOP.cena_celkem_s_dph_objednavka_polozka,
                                        TBOP.sleva_s_dph_objednavka_polozka
                                    FROM tab__objednavka TBO
                                        INNER JOIN tab__objednavka_polozka TBOP ON TBOP.id_objednavka = " . $idObjednavka . " AND TBOP.je_aktivni=1
                                        LEFT JOIN tab__sortiment TSO ON TSO.id_sortiment = TBOP.id_sortiment AND TSO.je_aktivni=1
                                        LEFT JOIN tab__sortiment_preklad TSP ON TSP.id_sortiment = TSO.id_sortiment AND TSP.je_aktivni=1 AND TSP.id_jazyk = 1
                                    WHERE
                                        TBO.id_objednavka = " . $idObjednavka . "
                                        AND TBO.je_aktivni=1
        
        ";
            $jsonArray['polozky'] = Sql::get()->poleFullAll($polozky);
            echo json_encode($jsonArray);
        } else {
            echo json_encode(array('vysledek' => 'CHYBA_OBJEDNAVKY'));
        }
    } else {
        echo json_encode(array('vysledek' => 'CHYBA_UZIVATELE'));
    }
} else {
    echo json_encode(array('vysledek' => 'CHYBA_PARAMETRU'));
}
