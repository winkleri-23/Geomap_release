<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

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
/* foreach ($data as $k => $v)
  Func::Log($k.">".$v);
 */

$insertSql = "";
$insertSqlData = "";
$updateSqlData = "";


$id_zaznam = 0;
if (isset($data["id"])) {
    if ($data["id"] != "") {
        $id_zaznam = intval($data["id"]);
        if ($id_zaznam < 0) {
            $id_zaznam = 0;
        }
    }
}

$datum_vzkaznik_od = "";
if (isset($data["datum_vzkaznik_od"])) {
    if ($data["datum_vzkaznik_od"] != "") {
        $datum_vzkaznik_od = ($data["datum_vzkaznik_od"]);
    }
}
$datum_vzkaznik_do = "";
if (isset($data["datum_vzkaznik_do"])) {
    if ($data["datum_vzkaznik_do"] != "") {
        $datum_vzkaznik_do = ($data["datum_vzkaznik_do"]);
    }
}


$popis_vzkaznik = "";
if (isset($data["popis_vzkaznik"])) {
    if ($data["popis_vzkaznik"] != "") {
        $popis_vzkaznik = ($data["popis_vzkaznik"]);
    }
}

$je_dovolena = 0;
if (isset($data["je_dovolena"])) {
    if ($data["je_dovolena"] != "") {
        $je_dovolena = intval($data["je_dovolena"]);
        if ($je_dovolena < 0) {
            $je_dovolena = 0;
        }
    }
}

$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "TVZ";
$zdrojova_entita = "tab__vzkaznik";
$zdrojova_entita_id = "id_vzkaznik";

$id_uzivatel = $Auth->idUzivatel;

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        switch ($oper) {
            case "del":
                $q = "UPDATE " . $zdrojova_entita . " SET je_aktivni=0 WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " LIMIT 1";
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "add":

                $q = "INSERT INTO
                         " . $zdrojova_entita . " (je_dovolena,datum_vzkaznik_od, datum_vzkaznik_do,popis_vzkaznik, id_autor_vzkaznik,je_aktivni,je_systemovy)
                    VALUES (".$je_dovolena.",'" . $datum_vzkaznik_od . "','" . $datum_vzkaznik_do . "','" . $popis_vzkaznik . "',$Auth->idUzivatel,1,0)";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                //Func::Log("add:" . $q . "|hodnota:" . $hodnota . "|inserted id:" . $hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET 
                            datum_vzkaznik_od='" . $datum_vzkaznik_od . "',
                            datum_vzkaznik_do='" . $datum_vzkaznik_do . "',
                            popis_vzkaznik='" . $popis_vzkaznik . "',
                            je_dovolena='" . $je_dovolena . "'
                             
                        WHERE " . $zdrojova_entita_id . "=" . $id_zaznam . " AND je_aktivni=1 AND je_systemovy=0";

                //Func::Log("edit:" . $q);
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;
                break;
        }
        echo json_encode($json_result);
    } else {
        $json_result['result'] = "-1";
        echo json_encode($json_result);
    }
} else {
    $json_result['result'] = "-1";
    echo json_encode($json_result);
}
