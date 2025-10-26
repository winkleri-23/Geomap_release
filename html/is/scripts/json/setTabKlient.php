<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();

function startsWith($haystack, $needle) {
    $length = strlen($needle);
    return (substr($haystack, 0, $length) === $needle);
}

$data = array();
foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
/* foreach ($data as $k => $v) {
  Func::Log($k . ">" . $v);
  } */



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

$nazev_klient = "";
if (isset($data["nazev"])) {
    if ($data["nazev"] != "") {
        $nazev_klient = ($data["nazev"]);
    }
}
$ic_klient = "";
if (isset($data["ic"])) {
    if ($data["ic"] != "") {
        $ic_klient = intval($data["ic"]);
        if ($ic_klient < 0) {
            $ic_klient = 0;
        }
    }
}
$dic_klient = "";
if (isset($data["dic"])) {
    if ($data["dic"] != "") {
        $dic_klient = ($data["dic"]);
    }
}
$ulice = "";
if (isset($data["ulice"])) {
    if ($data["ulice"] != "") {
        $ulice = ($data["ulice"]);
    }
}
$mesto = "";
if (isset($data["mesto"])) {
    if ($data["mesto"] != "") {
        $mesto = ($data["mesto"]);
    }
}
$psc = "";
if (isset($data["psc"])) {
    if ($data["psc"] != "") {
        $psc = ($data["psc"]);
    }
}
$jmeno_klient_kontaktni_osoba = "NULL";
if (isset($data["jmeno_klient_kontaktni_osoba"])) {
    if ($data["jmeno_klient_kontaktni_osoba"] != "") {
        $jmeno_klient_kontaktni_osoba = "'" . ($data["jmeno_klient_kontaktni_osoba"]) . "'";
    }
}
$prijmeni_klient_kontaktni_osoba = "NULL";
if (isset($data["prijmeni_klient_kontaktni_osoba"])) {
    if ($data["prijmeni_klient_kontaktni_osoba"] != "") {
        $prijmeni_klient_kontaktni_osoba = "'" . ($data["prijmeni_klient_kontaktni_osoba"]) . "'";
    }
}
$telefon_klient_kontaktni_osoba = "NULL";
if (isset($data["telefon_klient_kontaktni_osoba"])) {
    if ($data["telefon_klient_kontaktni_osoba"] != "") {
        $telefon_klient_kontaktni_osoba = "'" . ($data["telefon_klient_kontaktni_osoba"]) . "'";
    }
}
$email_klient_kontaktni_osoba = "NULL";
if (isset($data["email_klient_kontaktni_osoba"])) {
    if ($data["email_klient_kontaktni_osoba"] != "") {
        $email_klient_kontaktni_osoba = "'" . ($data["email_klient_kontaktni_osoba"]) . "'";
    }
}
$idKO = array();
$sqlKO = array();
$sqlDelKO = "";

foreach ($data as $k => $v) {
    //Func::Log($k . ">" . $v);
    if (startsWith($k, 'jmeno_klient_kontaktni_osoba_')) {
        $id_ko = substr($k, strlen('jmeno_klient_kontaktni_osoba_'));
        //Func::Log("idKO:" + $id_ko);
        @$s = $sqlKO[$id_ko];
        if ($v != '') {
            $s.=",jmeno_klient_kontaktni_osoba='" . $v . "'";
        } else {
            $s.=",jmeno_klient_kontaktni_osoba=NULL";
        }
        $sqlKO[$id_ko] = $s;
    } else if (startsWith($k, 'prijmeni_klient_kontaktni_osoba_')) {
        $id_ko = substr($k, strlen('prijmeni_klient_kontaktni_osoba_'));
        //Func::Log("idKO:" + $id_ko);
        @$s = $sqlKO[$id_ko];
        if ($v != '') {
            $s.=",prijmeni_klient_kontaktni_osoba='" . $v . "'";
        } else {
            $s.=",prijmeni_klient_kontaktni_osoba=NULL";
        }
        $sqlKO[$id_ko] = $s;
    } else if (startsWith($k, 'telefon_klient_kontaktni_osoba_')) {
        $id_ko = substr($k, strlen('telefon_klient_kontaktni_osoba_'));
        //Func::Log("idKO:" + $id_ko);
        @$s = $sqlKO[$id_ko];
        if ($v != '') {
            $s.=",telefon_klient_kontaktni_osoba='" . $v . "'";
        } else {
            $s.=",telefon_klient_kontaktni_osoba=NULL";
        }
        $sqlKO[$id_ko] = $s;
    } else if (startsWith($k, 'email_klient_kontaktni_osoba_')) {
        $id_ko = substr($k, strlen('email_klient_kontaktni_osoba_'));
        //Func::Log("idKO:" + $id_ko);
        @$s = $sqlKO[$id_ko];
        if ($v != '') {
            $s.=",email_klient_kontaktni_osoba='" . $v . "'";
        } else {
            $s.=",email_klient_kontaktni_osoba=NULL";
        }
        $sqlKO[$id_ko] = $s;
    } else if (startsWith($k, 'smazat_kontaktni_osoba_')) {
        $id_ko = substr($k, strlen('smazat_kontaktni_osoba_'));
        $sqlDelKO.="," . $id_ko;
    }
}
$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "TKL";
$zdrojova_entita = "tab__klient";
$zdrojova_entita_sub = "tab__klient_kontaktni_osoba";
$zdrojova_entita_id = "id_klient";
$zdrojova_entita_nazev = "nazev_klient";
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
                         " . $zdrojova_entita . " (" . $zdrojova_entita_nazev . ",ic_klient,dic_klient,ulice_cislo_klient,mesto_klient,psc_klient,je_aktivni,je_systemovy)
                    VALUES ('" . $nazev_klient . "','" . $ic_klient . "','" . $dic_klient . "','" . $ulice . "','" . $mesto . "','" . $psc . "',1,0)";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                if ($jmeno_klient_kontaktni_osoba != '' || $prijmeni_klient_kontaktni_osoba != '' || $telefon_klient_kontaktni_osoba != '' || $email_klient_kontaktni_osoba != '') {
                    $q = "INSERT INTO
                         " . $zdrojova_entita_sub . " (jmeno_klient_kontaktni_osoba,prijmeni_klient_kontaktni_osoba,telefon_klient_kontaktni_osoba,email_klient_kontaktni_osoba,id_klient,je_aktivni,je_systemovy)
                    VALUES (" . $jmeno_klient_kontaktni_osoba . "," . $prijmeni_klient_kontaktni_osoba . "," . $telefon_klient_kontaktni_osoba . "," . $email_klient_kontaktni_osoba . "," . $hodnota_id . ",1,0)";

                    $hodnota_sub = Sql::get()->update($q);
                    //Func::Log("add sub:" . $q . "|hodnota:" . $hodnota_sub);
                }
                //Func::Log("add:" . $q."|hodnota:".$hodnota."|inserted id:".$hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET 
                            " . $zdrojova_entita_nazev . "='" . $nazev_klient . "',
                            ic_klient='" . $ic_klient . "',
                            dic_klient='" . $dic_klient . "',
                            ulice_cislo_klient='" . $ulice . "',
                            mesto_klient='" . $mesto . "',
                            psc_klient='" . $psc . "'
                            
                        WHERE " . $zdrojova_entita_id . "=" . $id_zaznam . " AND je_aktivni=1 AND je_systemovy=0";
                //Func::Log("edit:" . $q);
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;

                if ($jmeno_klient_kontaktni_osoba != "NULL" || $prijmeni_klient_kontaktni_osoba != "NULL" || $telefon_klient_kontaktni_osoba != "NULL" || $email_klient_kontaktni_osoba != "NULL") {
                    $q = "INSERT INTO
                         " . $zdrojova_entita_sub . " (jmeno_klient_kontaktni_osoba,prijmeni_klient_kontaktni_osoba,telefon_klient_kontaktni_osoba,email_klient_kontaktni_osoba,id_klient,je_aktivni,je_systemovy)
                    VALUES (" . $jmeno_klient_kontaktni_osoba . "," . $prijmeni_klient_kontaktni_osoba . "," . $telefon_klient_kontaktni_osoba . "," . $email_klient_kontaktni_osoba . "," . $id_zaznam . ",1,0)";

                    $hodnota_sub = Sql::get()->update($q);
                    //Func::Log("add sub:" . $q . "|hodnota:" . $hodnota_sub);
                }
                if ($sqlDelKO != '') {
                    $sqlDelKO = substr($sqlDelKO, 1);
                    $q = "UPDATE " . $zdrojova_entita_sub . " SET je_aktivni=0 WHERE id_klient_kontaktni_osoba IN (" . $sqlDelKO . ")  AND je_aktivni=1 AND je_systemovy=0";
                    $hodnota_sub = Sql::get()->update($q);
                }
                foreach ($sqlKO as $key => $value) {
                    //Func::Log("key:" . $key . ", value:" . $value);
                    $value = substr($value, 1);
                    $q = "UPDATE " . $zdrojova_entita_sub . " SET " . $value . " WHERE id_klient_kontaktni_osoba=" . $key . "  AND je_aktivni=1 AND je_systemovy=0";
                    //Func::Log("update sql:" . $q);
                    $hodnota_sub = Sql::get()->update($q);
                    //Func::Log("result update:" . $hodnota_sub);
                }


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
