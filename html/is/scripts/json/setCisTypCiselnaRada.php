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



$id_zaznam = 0;
if (isset($data["id"])) {
    if ($data["id"] != "") {
        $id_zaznam = intval($data["id"]);
        if ($id_zaznam < 0) {
            $id_zaznam = 0;
        }
    }
}
$hodnota_zaznam = "";
if (isset($data["value"])) {
    if ($data["value"] != "") {
        $hodnota_zaznam = ($data["value"]);
    }
}

$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}
/*
  Func::Log("oper:" . $oper);
  Func::Log("id_adresar:" . $id_mesto);
  Func::Log("nazev_adresar:" . $nazev_adresar);
  Func::Log("ulice_adresar:" . $ulice_adresar);
  Func::Log("mesto_adresar:" . $mesto_adresar);
  Func::Log("psc_adresar:" . $psc_adresar);
  Func::Log("ic_datum_narozeni:" . $ic_datum_narozeni);
 */
/*
  Func::Log("page:".$page);
  Func::Log("total_pages:".$total_pages);

  Func::Log("sidx:".$sidx);
  Func::Log("sord:".$sord);
  Func::Log("start:".$start);
  Func::Log("limit:".$limit); */

$zdrojova_entita_prefix = "CTCR";
$zdrojova_entita = "cis__typ_ciselna_rada";
$zdrojova_entita_id = "id_typ_ciselna_rada";
$zdrojova_entita_nazev = "nazev_typ_ciselna_rada";
$id_uzivatel = $Auth->idUzivatel;

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $je_admin = Security::checkSecurityByAdminId($Auth->idUzivatel);
    if ($je_admin == '1') {
        switch ($oper) {
            case "del":
                $q = "UPDATE " . $zdrojova_entita . " SET je_aktivni=0 WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " LIMIT 1";
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "add":
                $q = "INSERT INTO
                         " . $zdrojova_entita . " (" . $zdrojova_entita_nazev . ",je_aktivni,je_systemovy)
                    VALUES ('" . $hodnota_zaznam . "',1,0)";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                //Func::Log("add:" . $q."|hodnota:".$hodnota."|inserted id:".$hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET " . $zdrojova_entita_nazev . "='" . $hodnota_zaznam . "'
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
