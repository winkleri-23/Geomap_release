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

$typ = "";
if (isset($data["typ"])) {
    if ($data["typ"] != "") {
        $typ = intval($data["typ"]);
        if ($typ < 0) {
            $typ = 0;
        }
    }
}
$rok = "";
if (isset($data["rok"])) {
    if ($data["rok"] != "") {
        $rok = intval($data["rok"]);
        if ($rok < 0) {
            $rok = 0;
        }
    }
}
$uzivatel = "";
if (isset($data["uzivatel"])) {
    if ($data["uzivatel"] != "") {
        $uzivatel = intval($data["uzivatel"]);
        if ($uzivatel < 0) {
            $uzivatel = 0;
        }
    }
}
$posledni_cislo = "";
if (isset($data["posledni_cislo"])) {
    if ($data["posledni_cislo"] != "") {
        $posledni_cislo = intval($data["posledni_cislo"]);
        if ($posledni_cislo < 0) {
            $posledni_cislo = 0;
        }
    }
}
$uzavrena_rada = "";
if (isset($data["uzavrena_rada"])) {
    if ($data["uzavrena_rada"] != "") {
        $uzavrena_rada = intval($data["uzavrena_rada"]);
        if ($uzavrena_rada < 0) {
            $uzavrena_rada = 0;
        }
    }
}

$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "TCR";
$zdrojova_entita = "tab__ciselna_rada";
$zdrojova_entita_id = "id_ciselna_rada";
$zdrojova_entita_nazev = "id_typ_ciselna_rada";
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
                         " . $zdrojova_entita . " (id_typ_ciselna_rada,rok_ciselna_rada,id_uzivatel_systemu,posledni_pouzite_cislo_ciselna_rada,je_uzavrena_ciselna_rada,je_aktivni,je_systemovy)
                    VALUES ('" . $typ . "','" . $rok . "','" . $uzivatel . "','" . $posledni_cislo . "','" . $uzavrena_rada . "',1,0)";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                //Func::Log("add:" . $q."|hodnota:".$hodnota."|inserted id:".$hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET 
                            id_typ_ciselna_rada='" . $typ . "',
                            rok_ciselna_rada='" . $rok . "',
                            id_uzivatel_systemu='" . $uzivatel . "',
                            posledni_pouzite_cislo_ciselna_rada='" . $posledni_cislo . "',
                            je_uzavrena_ciselna_rada='" . $uzavrena_rada . "'
                            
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
