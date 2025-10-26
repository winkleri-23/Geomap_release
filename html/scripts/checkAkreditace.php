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

$id_sortiment = Func::zpracujParametr($data, 'i', '', 'int_single');

if ($id_sortiment != '') {
    $je_platny_kod = Sql::get()->hodnota("SELECT count(*) FROM tab__sortiment TSO WHERE (TSO.id_sortiment=" . $id_sortiment . ") AND (TSO.je_aktivni = 1) AND (TSO.je_mozna_akreditace = 1) AND (TSO.je_publikovano_sortiment = 1) AND (TSO.datum_udalosti > NOW()) AND (TSO.id_sortiment IN (SELECT id_sortiment FROM tab__sortiment_preklad WHERE id_stranka=20))");
    if ($je_platny_kod == 1) {
        $json_result['result'] = 1;
        $json_result['data'] = Sql::get()->poleFullAll("SELECT id_typ_media as id,nazev_typ_media as nazev FROM cis__typ_media WHERE je_aktivni=1 ORDER BY id_typ_media");
    } else {
        $json_result['result'] = 0;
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