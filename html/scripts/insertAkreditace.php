<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();


$data = array();
foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}

$jmeno_akreditace = Func::zpracujParametr($data, 'jmeno_akreditace', '', 'string_single');
$prijmeni_akreditace = Func::zpracujParametr($data, 'prijmeni_akreditace', '', 'string_single');
$e_mail_akreditace = Func::zpracujParametr($data, 'e_mail_akreditace', '', 'string_single');
$telefon_akreditace = Func::zpracujParametr($data, 'telefon_akreditace', '', 'string_single');
$pocet_osob_akreditace = Func::zpracujParametr($data, 'pocet_osob_akreditace', '', 'int_single');
$id_sortiment_akreditace = Func::zpracujParametr($data, 'id', '', 'int_single');
$nazev_medium_akreditace = Func::zpracujParametr($data, 'nazev_medium_akreditace', '', 'string_single');
$je_spoluprace_v_minulosti = Func::zpracujParametr($data, 'je_spoluprace_v_minulosti', '', 'int_single');
$je_dodani_clanku = Func::zpracujParametr($data, 'je_dodani_clanku', '', 'int_single');
$datum_dodani_clanku = Func::zpracujParametr($data, 'datum_dodani_clanku', '', 'string_single');
$uzivatelska_poznamka_akreditace = Func::zpracujParametr($data, 'uzivatelska_poznamka_akreditace', '', 'string_single');
$typ_media_jine_akreditace = Func::zpracujParametr($data, 'typ_media_jine_akreditace', '', 'string_single');
$ids_typ_media = Func::zpracujParametr($data, 'ids_typ_media', '', 'string_single');
$datum = date("Y-m-d H:i:s");
if (($jmeno_akreditace != '') && ($prijmeni_akreditace != '') && ($e_mail_akreditace != '') && ($telefon_akreditace != '') && ($pocet_osob_akreditace != '') && ($nazev_medium_akreditace != '')) {
    $q = "INSERT INTO tab__akreditace (nazev_akreditace,id_stav_akreditace,id_sortiment_akreditace,jmeno_akreditace,prijmeni_akreditace,e_mail_akreditace,telefon_akreditace,pocet_osob_akreditace,nazev_medium_akreditace,je_spoluprace_v_minulosti,je_dodani_clanku,datum_dodani_clanku,uzivatelska_poznamka_akreditace,typ_media_jine_akreditace,datum_vlozeno)" .
            "VALUES ('" . $datum . " - " . $prijmeni_akreditace . ", " . $jmeno_akreditace . " (" . $nazev_medium_akreditace . ")',1,'" . $id_sortiment_akreditace . "','" . $jmeno_akreditace . "','" . $prijmeni_akreditace . "','" . $e_mail_akreditace . "','" . $telefon_akreditace . "','" . $pocet_osob_akreditace . "','" . $nazev_medium_akreditace . "','" . $je_spoluprace_v_minulosti . "','" . $je_dodani_clanku . "','" . $datum_dodani_clanku . "','" . $uzivatelska_poznamka_akreditace . "','" . $typ_media_jine_akreditace . "',NOW())";
    //Func::Log("insertAkreditace() insert query:" . $q);
    Sql::get()->query($q);
    $id_akreditace = intval(Sql::get()->insert_id);
    if ($id_akreditace > 0) {
        $q = "INSERT INTO vaz__akreditace__typ_media (id_akreditace,id_typ_media) " .
                "SELECT '" . $id_akreditace . "', id_typ_media " .
                "FROM cis__typ_media WHERE id_typ_media IN (" . $ids_typ_media . ")";
        //Func::Log("vazba akreditace typy:" . $q);
        Sql::get()->update($q);
    }

    //mailing
    $idJazyk = 1; //intval(Sql::get()->hodnota("SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'"));
    $predmet = strip_tags(Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_vlozeni__predmet'"));
    $telo = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_vlozeni__telo'");
    $paticka = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'informace_akreditace_vlozeni__paticka'");
    $distribuce_dialogTelo = '';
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
                                WHERE TAK.id_akreditace = " . $id_akreditace . " AND TAK.je_aktivni=1", true);

    $distribuce_dialogTelo .= "<h3>Akce: </h3>";
    $distribuce_dialogTelo .= "<p><strong>Název:</strong> " . $polozky['nazev_sortiment_preklad'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Datum:</strong> " . $polozky['datum'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Místo:</strong> " . $polozky['misto_konani'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Interpret:</strong> " . $polozky['interpret_udalosti'] . "</p>";

    $distribuce_dialogTelo .= "<h3>Informace: </h3>";
    $distribuce_dialogTelo .= "<p><strong>Jméno a příjmení:</strong> " . $polozky['jmeno_akreditace'] . " " . $polozky['prijmeni_akreditace'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>E-mail:</strong> " . $polozky['e_mail_akreditace'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Telefon:</strong> " . $polozky['telefon_akreditace'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Počet osob k akreditaci:</strong> " . $polozky['pocet_osob_akreditace'] . "</p>";

    $distribuce_dialogTelo .= "<p><strong>Název média:</strong> " . $polozky['nazev_medium_akreditace'] . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Typ média:</strong> " . $polozky['typ_media'] . "</p>";
    if ($polozky['typ_media_jine_akreditace'] != '') {
        $distribuce_dialogTelo .= "<p><strong>typ jiné:</strong> " . $polozky['typ_media_jine_akreditace'] . "</p>";
    }
    $distribuce_dialogTelo .= "<p><strong>Spolupráce v minulosti:</strong> " . ($polozky['je_spoluprace_v_minulosti'] == '1' ? "Ano" : "Ne") . "</p>";
    $distribuce_dialogTelo .= "<p><strong>Zaslání článku o akci:</strong> " . ($polozky['je_dodani_clanku'] == '1' ? "Ano" : "Ne") . "</p>";
    if ($polozky['je_dodani_clanku'] == '1') {
        $distribuce_dialogTelo .= "<p><strong>Datum zaslání článku o akci:</strong> " . $polozky['datum_dodani_clanku'] . "</p>";
    }

    $distribuce_dialogTelo .= "<p><strong>Poznámka:</strong> " . $polozky['uzivatelska_poznamka_akreditace'] . "</p>";
    $telo .= $distribuce_dialogTelo;
    $distribuce_dialogTelo = 'Dobrý den,<br/>v systému je evidována následující žádost o akreditaci: ' . $distribuce_dialogTelo;
    $telo .= $paticka;
    $distribuce_dialogTelo .= "Pro potvrzení akreditace klikněte na odkaz: %link%";
    $html = $telo;
    $text = preg_replace("/<br[ ]\/>/", "\n", $telo);
    $text = preg_replace("/<\/p>/", "\n", $text);
    $text = strip_tags($text);
    //return $html;
    //Func::Log("html:" . $html);

    $verifikace = new VerifikaceAkreditace();
    $distribuce_dialogKomu = "info@okolotrebone.cz";
    $distribuce_dialogPredmet = "Žádost o akreditaci na " . $polozky['nazev_sortiment_preklad'] . " ke schválení: " . $polozky['nazev_medium_akreditace'] . " (" . $polozky['jmeno_akreditace'] . " " . $polozky['prijmeni_akreditace'] . ")";

    $kod = $verifikace->odesli($distribuce_dialogKomu, $id_akreditace);
    $link = '<a href="http://' . $_SERVER["SERVER_NAME"] . '/scripts/potvrdit-akreditace.php?kod=' . $kod . '&id=' . $id_akreditace . '">http://' . $_SERVER["SERVER_NAME"] . '/scripts/potvrdit-akreditace.php?kod=' . $kod . '&id=' . $id_akreditace . '</a>';

    if ($kod != '') {
        $distribuce_dialogTelo = preg_replace("/%link%/", $link, $distribuce_dialogTelo);
    } else {
        $result.= "Bohužel nastal problém při generování odkazu pro ověření zaslání:-( ";
    }
    //Func::Log("distribuce_dialogTelo:" . $distribuce_dialogTelo);
    try {
        $mail = new Mail;
        $mail->setFrom(Nastaveni::GET("EmailObjednavky"),  Nastaveni::GET("EmailObjednavkyName"))
                ->setTo($distribuce_dialogKomu)
                ->setSubject($distribuce_dialogPredmet)
                ->setBodyHtml('<p>' . $distribuce_dialogTelo . '</p>')
                ->send();
        //$result.='Zasláno bez problémů distribuci na adresu: ' . $distribuce_dialogKomu . ' ';
    } catch (Exception $e) {
        //$result.='Problém při zasílání distribuci na adresu: ' . $distribuce_dialogKomu . ', chyba:' . $e->getMessage() . ' ';
    }

    try {
        $mail = new Mail();
        $result = $mail->setBodyText($text)
                ->setBodyHtml($html)
                ->setFrom(Nastaveni::GET("EmailObjednavky"),  Nastaveni::GET("EmailObjednavkyName"))
                ->setTo($polozky["e_mail_akreditace"])
                ->setSubject($predmet)
                ->send();
        echo 1;
    } catch (Exception $e) {
        Sql::get()->update("UPDATE tab__akreditace SET poznamka_akreditace='Pozor, nepodařilo se odeslat potvrzující email o přijetí akreditace. Error:" . $e->getMessage() . "' WHERE id_akreditace=" . $id_akreditace . " LIMIT 1");
        echo 2;
    }
} else {
    echo 0;
}

//Func::Log($data['jmeno_akreditace:'.$jmeno_akreditace]);
