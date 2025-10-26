<?php
include '../autoload.php';
Func::zapisParametr('rezim','prezentace');

if(isset($_GET['id']))
{
    $Auth = new Auth;

    if($Auth->idUzivatel > 0)
    {
        $idObjednavka = intval($_GET['id']);
        $q = "  SELECT
                    TOB.id_objednavka,
                    CONCAT(TOB.jmeno_objednavka, ' ', TOB.prijmeni_objednavka) as cele_jmeno_objednavka,
                    TOB.e_mail_objednavka,
                    TOB.datum_vlozeno as datum_objednavka,
                    CSTOB.nazev_stav_objednavka,
                    CJA.id_jazyk,
                    CJA.kod_jazyk
                FROM
                    tab__objednavka TOB
                LEFT OUTER JOIN cis__stav_objednavka CSTOB ON
                    CSTOB.id_stav_objednavka = TOB.id_stav_objednavka
                LEFT OUTER JOIN cis__jazyk CJA ON
                    CJA.id_jazyk = TOB.id_jazyk
                WHERE
                    TOB.id_objednavka = $idObjednavka
        ";
        $arrObjednavka = Sql::get()->pole($q, true);
        if(count($arrObjednavka) > 0)
        {
            $jazykRozhrani = Func::prectiCookie("LANG");
            Preklad::SetLang($arrObjednavka["kod_jazyk"]);
            $predmet = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_predmet'");
            $telo = Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE nazev_konstanta = 'informace_o_objednavce_telo'");
            $telo = preg_replace("/%cislo%/", $arrObjednavka['id_objednavka'], $telo);
            $telo = preg_replace("/%stav%/", Preklad::GET($arrObjednavka['nazev_stav_objednavka']), $telo);
            Preklad::SetLang($jazykRozhrani);

            $jsonArray = array(
                'id_objednavka' => $arrObjednavka['id_objednavka'],
                'cele_jmeno_objednavka' => $arrObjednavka['cele_jmeno_objednavka'],
                'e_mail_objednavka' => $arrObjednavka['e_mail_objednavka'],
                'datum_objednavka' => $arrObjednavka['datum_objednavka'],
                'telo' => $telo,
                'predmet' => $predmet,
                'od' => Nastaveni::GET("EmailObjednavky"),
                'vysledek' => 'OK'
            );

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
