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
$id_ciselna_rada = "";
if (isset($data["id_ciselna_rada"])) {
    if ($data["id_ciselna_rada"] != "") {
        $id_ciselna_rada = intval($data["id_ciselna_rada"]);
        if ($id_ciselna_rada < 0) {
            $id_ciselna_rada = 0;
        }
    }
}
$id_stav_zakazka = "";
if (isset($data["id_stav_zakazka"])) {
    if ($data["id_stav_zakazka"] != "") {
        $id_stav_zakazka = intval($data["id_stav_zakazka"]);
        if ($id_stav_zakazka < 0) {
            $id_stav_zakazka = 0;
        }
    }
}
$id_uzivatelRequest = "NULL";
if (isset($data["id_uzivatel"])) {
    if ($data["id_uzivatel"] != "") {
        $id_uzivatelRequest = intval($data["id_uzivatel"]);
        if ($id_uzivatelRequest < 0) {
            $id_uzivatelRequest = 'NULL';
        }
    }
}
$id_klient = "";
if (isset($data["id_klient"])) {
    if ($data["id_klient"] != "") {
        $id_klient = intval($data["id_klient"]);
        if ($id_klient < 0) {
            $id_klient = 0;
        }
    }
}
$id_klient_kontaktni_osoba = "NULL";
if (isset($data["id_klient_kontaktni_osoba"])) {
    if ($data["id_klient_kontaktni_osoba"] != "") {
        $id_klient_kontaktni_osoba = intval($data["id_klient_kontaktni_osoba"]);
        if ($id_klient_kontaktni_osoba < 1) {
            $id_klient_kontaktni_osoba = "NULL";
        }
    }
}
$id_katastralni_uzemi_zakazka = "";
if (isset($data["id_katastralni_uzemi_zakazka"])) {
    if ($data["id_katastralni_uzemi_zakazka"] != "") {
        $id_katastralni_uzemi_zakazka = intval($data["id_katastralni_uzemi_zakazka"]);
        if ($id_katastralni_uzemi_zakazka < 0) {
            $id_katastralni_uzemi_zakazka = 0;
        }
    }
}

$datum_prijeti_zakazka = "";
if (isset($data["datum_prijeti_zakazka"])) {
    if ($data["datum_prijeti_zakazka"] != "") {
        $datum_prijeti_zakazka = ($data["datum_prijeti_zakazka"]);
    }
}

$pozadovany_termin_zakazka = "";
if (isset($data["pozadovany_termin_zakazka"])) {
    if ($data["pozadovany_termin_zakazka"] != "") {
        $pozadovany_termin_zakazka = ($data["pozadovany_termin_zakazka"]);
        if ($pozadovany_termin_zakazka != '') {
            $insertSql = ",pozadovany_termin_zakazka";
            $insertSqlData = ",'" . $pozadovany_termin_zakazka . "'";
            $updateSqlData = ",pozadovany_termin_zakazka='" . $pozadovany_termin_zakazka . "'";
        }
    }
}
/*
$zpmz_zakazka = "";
if (isset($data["zpmz_zakazka"])) {
    if ($data["zpmz_zakazka"] != "") {
        $zpmz_zakazka = ($data["zpmz_zakazka"]);
        if ($pozadovany_termin_zakazka != '') {
            $insertSql .= ",zpmz_zakazka";
            $insertSqlData .= ",'" . $zpmz_zakazka . "'";
            $updateSqlData .= ",zpmz_zakazka='" . $zpmz_zakazka . "'";
        }
    }
}*/
$evidencni_cislo_katastr_zakazka = "";
if (isset($data["evidencni_cislo_katastr_zakazka"])) {
    if ($data["evidencni_cislo_katastr_zakazka"] != "") {
        $evidencni_cislo_katastr_zakazka = ($data["evidencni_cislo_katastr_zakazka"]);
        if ($evidencni_cislo_katastr_zakazka != '') {
            $insertSql .= ",evidencni_cislo_katastr_zakazka";
            $insertSqlData .= ",'" . $evidencni_cislo_katastr_zakazka . "'";
            $updateSqlData .= ",evidencni_cislo_katastr_zakazka = '" . $evidencni_cislo_katastr_zakazka . "'";
        }
    }
}

$cena_bez_dph_zakazka = "";
if (isset($data["cena_bez_dph_zakazka"])) {
    if ($data["cena_bez_dph_zakazka"] != "") {
        $cena_bez_dph_zakazka = ($data["cena_bez_dph_zakazka"]);
        if ($cena_bez_dph_zakazka != '') {
            $insertSql .= ",cena_bez_dph_zakazka";
            $insertSqlData .= ",'" . $cena_bez_dph_zakazka . "'";
            $updateSqlData .= ",cena_bez_dph_zakazka='" . $cena_bez_dph_zakazka . "'";
        }
    }
}
$popis_zakazka = "";
if (isset($data["popis_zakazka"])) {
    if ($data["popis_zakazka"] != "") {
        $popis_zakazka = ($data["popis_zakazka"]);
        if ($popis_zakazka != '') {
            $insertSql .= ",popis_zakazka";
            $insertSqlData .= ",'" . $popis_zakazka . "'";
            $updateSqlData .= ",popis_zakazka='" . $popis_zakazka . "'";
        }
    }
}
$interni_poznamka_zakazka = "";
if (isset($data["interni_poznamka_zakazka"])) {
    if ($data["interni_poznamka_zakazka"] != "") {
        $interni_poznamka_zakazka = ($data["interni_poznamka_zakazka"]);
        if ($interni_poznamka_zakazka != '') {
            $insertSql .= ",interni_poznamka_zakazka";
            $insertSqlData .= ",'" . $interni_poznamka_zakazka . "'";
            $updateSqlData .= ",interni_poznamka_zakazka='" . $interni_poznamka_zakazka . "'";
        }
    }
}
$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "TZ";
$zdrojova_entita = "tab__zakazka";
$zdrojova_entita_id = "id_zakazka";

$id_uzivatel = $Auth->idUzivatel;

if ($Auth->idUzivatel > 0) {
    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        switch ($oper) {
            case "del":
                $q = "UPDATE " . $zdrojova_entita . " SET je_aktivni=0 WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " LIMIT 1";
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "add":
                //generate cislo zakazky
                $q = "SELECT posledni_pouzite_cislo_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $nove_cislo = intval(Sql::get()->hodnota($q));
                //Func::Log("posledni cislo:" . $nove_cislo);
                $q = "SELECT rok_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $rok = intval(Sql::get()->hodnota($q));
                //Func::Log("rok:" . $rok);
                $nove_cislo++;
                //Func::Log("posledni cislo:" . $nove_cislo);
                $q = "UPDATE tab__ciselna_rada SET posledni_pouzite_cislo_ciselna_rada = '" . $nove_cislo . "' WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $hodnota = Sql::get()->update($q);

                if ($id_klient_kontaktni_osoba == "NULL") {
                    //check count KO pro TKL
                    $q = "SELECT count(*)FROM tab__klient_kontaktni_osoba WHERE id_klient = " . $id_klient . " AND je_aktivni=1 AND je_systemovy=0";
                    $countKO = intval(Sql::get()->hodnota($q));
                    if ($countKO == 1) {
                        $q = "SELECT id_klient_kontaktni_osoba FROM tab__klient_kontaktni_osoba WHERE id_klient = " . $id_klient . " AND je_aktivni=1 AND je_systemovy=0";
                        $id_klient_kontaktni_osoba = "'" . Sql::get()->hodnota($q) . "'";
                    }
                }

                $q = "INSERT INTO
                         " . $zdrojova_entita . " (id_stav_zakazka,id_uzivatel,id_klient,id_klient_kontaktni_osoba,id_katastralni_uzemi_zakazka,cislo_zakazka,rok_zakazka,datum_prijeti_zakazka" . $insertSql . ",je_aktivni,je_systemovy)
                    VALUES ('" . $id_stav_zakazka . "',".$id_uzivatelRequest.",'" . $id_klient . "'," . $id_klient_kontaktni_osoba . ",'" . $id_katastralni_uzemi_zakazka . "','" . $nove_cislo . "','" . $rok . "','" . $datum_prijeti_zakazka . "'" . $insertSqlData . ",1,0)";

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
                            id_stav_zakazka = '" . $id_stav_zakazka . "',
                            id_uzivatel = '" . $id_uzivatelRequest . "',
                            id_klient='" . $id_klient . "',
                            id_klient_kontaktni_osoba=" . $id_klient_kontaktni_osoba . ",
                            id_katastralni_uzemi_zakazka='" . $id_katastralni_uzemi_zakazka . "',
                            datum_prijeti_zakazka='" . $datum_prijeti_zakazka . "'
                             " . $updateSqlData . "
                            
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
