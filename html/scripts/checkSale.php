<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();


$data = array();
foreach ($_POST as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);
foreach ($_GET as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);

$oznaceni_sortiment_slevovy_kod = Func::zpracujParametr($data, 's', '', 'string_single');

if ($oznaceni_sortiment_slevovy_kod != '') {
    $je_platny_kod = Sql::get()->hodnota("SELECT count(*) FROM tab__sortiment_slevovy_kod TSSK WHERE (TSSK.oznaceni_sortiment_slevovy_kod='" . $oznaceni_sortiment_slevovy_kod . "') AND (IFNULL(TSSK.skutecny_pocet_pouziti_sortiment_slevovy_kod,0)<IFNULL(TSSK.max_pocet_pouziti_sortiment_slevovy_kod,9999999)) AND (TSSK.je_aktivni = 1) AND (TSSK.je_publikovano_sortiment_slevovy_kod = 1) AND (NOW() BETWEEN IFNULL(TSSK.datum_zahajeni_platnosti_sortiment_slevovy_kod, NOW()) AND IFNULL(TSSK.datum_ukonceni_platnosti_sortiment_slevovy_kod,NOW()))");
    if ($je_platny_kod == 1) {
        $json_result['result'] = 1;
        $json_result['data'] = Sql::get()->poleFull("SELECT vyse_slevy_absolutni_kc_sortiment_slevovy_kod as a,vyse_slevy_relativni_kc_sortiment_slevovy_kod as r FROM tab__sortiment_slevovy_kod TSSK WHERE (TSSK.oznaceni_sortiment_slevovy_kod='" . $oznaceni_sortiment_slevovy_kod . "') AND (TSSK.je_aktivni = 1) AND (TSSK.je_publikovano_sortiment_slevovy_kod = 1) AND (NOW() BETWEEN IFNULL(TSSK.datum_zahajeni_platnosti_sortiment_slevovy_kod, NOW()) AND IFNULL(TSSK.datum_ukonceni_platnosti_sortiment_slevovy_kod,NOW()))");
        $json_result['limit'] = Sql::get()->poleFullAll("SELECT TSO.id_sortiment as i,TSO.cena_kc_s_dph_sortiment as c,TSP.nazev_sortiment_preklad as n, CONCAT(TST.cesta_stranka,CONCAT(TSO.nazev_pro_uri_sortiment,'/')) as cs FROM tab__sortiment_slevovy_kod TSSK LEFT JOIN vaz__sortiment_slevovy_kod__sortiment VSSK ON VSSK.id_sortiment_slevovy_kod = TSSK.id_sortiment_slevovy_kod LEFT JOIN tab__sortiment TSO ON TSO.id_sortiment = VSSK.id_sortiment LEFT JOIN tab__sortiment_preklad TSP ON TSP.id_sortiment = TSO.id_sortiment AND TSP.id_jazyk=1 LEFT JOIN tab__stranka TST ON TST.id_stranka = TSP.id_stranka WHERE (TSSK.oznaceni_sortiment_slevovy_kod='" . $oznaceni_sortiment_slevovy_kod . "') AND (TSSK.je_aktivni = 1) AND (TSSK.je_publikovano_sortiment_slevovy_kod = 1) AND (NOW() BETWEEN IFNULL(TSSK.datum_zahajeni_platnosti_sortiment_slevovy_kod, NOW()) AND IFNULL(TSSK.datum_ukonceni_platnosti_sortiment_slevovy_kod,NOW()))");
    } else {
        $json_result['result'] = 2;
    }
} else {
    $json_result['result'] = 0;
}
/*
 * result 0 = no code
 * result 1 = valid code
 * result 2 = invalid code
 * 
 */
echo json_encode($json_result);
?>