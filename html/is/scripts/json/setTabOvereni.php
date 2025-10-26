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
$id_typ_overeni = "";
if (isset($data["id_typ_overeni"])) {
    if ($data["id_typ_overeni"] != "") {
        $id_typ_overeni = intval($data["id_typ_overeni"]);
        if ($id_typ_overeni < 1) {
            $id_typ_overeni = 1;
        }
    }
}
$id_katastralni_uzemi_overeni = "";
if (isset($data["id_katastralni_uzemi_overeni"])) {
    if ($data["id_katastralni_uzemi_overeni"] != "") {
        $id_katastralni_uzemi_overeni = intval($data["id_katastralni_uzemi_overeni"]);
        if ($id_katastralni_uzemi_overeni < 0) {
            $id_katastralni_uzemi_overeni = 0;
        }
    }
}
$id_klient = "NULL";
if (isset($data["id_klient"])) {
    if ($data["id_klient"] != "") {
        $id_klient = intval($data["id_klient"]);
        if ($id_klient < 1) {
            $id_klient = "NULL";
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
$id_uzivatel_zpracovatel = "";
if (isset($data["id_uzivatel_zpracovatel"])) {
    if ($data["id_uzivatel_zpracovatel"] != "") {
        $id_uzivatel_zpracovatel = intval($data["id_uzivatel_zpracovatel"]);
        if ($id_uzivatel_zpracovatel < 0) {
            $id_uzivatel_zpracovatel = 0;
        }
    }
}
$pocet_vytisku = 0;
if (isset($data["pocet_vytisku"])) {
    if ($data["pocet_vytisku"] != "") {
        $pocet_vytisku = intval($data["pocet_vytisku"]);
        if ($pocet_vytisku < 0) {
            $pocet_vytisku = 0;
        }
    }
}
$datum_overeni = "";
if (isset($data["datum_overeni"])) {
    if ($data["datum_overeni"] != "") {
        $datum_overeni = ($data["datum_overeni"]);
    }
}
$interni_poznamka_overeni = "";
if (isset($data["interni_poznamka_overeni"])) {
    if ($data["interni_poznamka_overeni"] != "") {
        $interni_poznamka_overeni = ($data["interni_poznamka_overeni"]);
    }
}
$popis_overeni = "";
if (isset($data["popis_overeni"])) {
    if ($data["popis_overeni"] != "") {
        $popis_overeni = ($data["popis_overeni"]);
    }
}
$id_zakazka = "NULL";
if (isset($data["id_zakazka"])) {
    if ($data["id_zakazka"] != "") {
        $id_zakazka = intval($data["id_zakazka"]);
        if ($id_zakazka < 1) {
            $id_zakazka = "NULL";
        }
    }
}
$id_overeni_zdroj = "NULL";
if (isset($data["id_overeni_zdroj"])) {
    if ($data["id_overeni_zdroj"] != "") {
        $id_overeni_zdroj = intval($data["id_overeni_zdroj"]);
        if ($id_overeni_zdroj < 1) {
            $id_overeni_zdroj = "NULL";
        }
    }
}
$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "TOV";
$zdrojova_entita = "tab__overeni";
$zdrojova_entita_id = "id_overeni";

$id_uzivatel = $Auth->idUzivatel;

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        switch ($oper) {
            case "verify":
                //pridel cislo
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

                $q = "SELECT popis_zakazka,id_katastralni_uzemi_zakazka,id_klient,id_klient_kontaktni_osoba FROM tab__zakazka WHERE id_zakazka=" . $id_zakazka . " AND je_aktivni=1 AND je_systemovy=0";
                $pole = Sql::get()->pole($q, true);
                if (strlen($pole["id_klient_kontaktni_osoba"]) < 1) {
                    $ko = "NULL";
                } else {
                    $ko = $pole["id_klient_kontaktni_osoba"];
                }
                if (strlen($pole["id_klient"]) < 1) {
                    $kl = "NULL";
                } else {
                    $kl = $pole["id_klient"];
                }

                $q = "INSERT INTO tab__overeni (id_ciselna_rada,cislo_overeni,rok_overeni,datum_overeni,popis_overeni,id_uzivatel_zpracovatel,id_katastralni_uzemi_overeni,id_klient,id_klient_kontaktni_osoba,pocet_vytisku,id_typ_overeni,id_zakazka_zdroj,je_aktivni,je_systemovy) "
                        . "VALUES (" . $id_ciselna_rada . "," . $nove_cislo . "," . $rok . ",NOW(),'" . $pole["popis_zakazka"] . "'," . $Auth->idUzivatel . "," . $pole["id_katastralni_uzemi_zakazka"] . "," . $kl . "," . $ko . ",0,1," . $id_zakazka . ",1,0)";
                //Func::Log("verify:" . $q);
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "verify_copy":
                //pridel cislo
                //generate cislo zakazky
                //Func::Log("verify copy");
                $q = "SELECT posledni_pouzite_cislo_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $nove_cislo = intval(Sql::get()->hodnota($q));
                //Func::Log("posledni cislo:" . $nove_cislo);
                $q = "SELECT rok_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $rok = intval(Sql::get()->hodnota($q));
                //Func::Log("rok:" . $rok);
                $nove_cislo++;
                //Func::Log("nove cislo:" . $nove_cislo);
                $q = "UPDATE tab__ciselna_rada SET posledni_pouzite_cislo_ciselna_rada = '" . $nove_cislo . "' WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
                $hodnota = Sql::get()->update($q);

                $q = "SELECT popis_overeni,id_katastralni_uzemi_overeni,id_klient,id_klient_kontaktni_osoba FROM tab__overeni WHERE id_overeni=" . $id_zaznam . " AND je_aktivni=1 AND je_systemovy=0";
                $pole = Sql::get()->pole($q, true);
                if (intval($pole["id_klient_kontaktni_osoba"]) > 0) {
                    $q = "INSERT INTO tab__overeni (id_ciselna_rada,cislo_overeni,rok_overeni,datum_overeni,popis_overeni,id_uzivatel_zpracovatel,id_katastralni_uzemi_overeni,id_klient,id_klient_kontaktni_osoba,pocet_vytisku,id_typ_overeni,id_overeni_zdroj,je_aktivni,je_systemovy) "
                            . "VALUES (" . $id_ciselna_rada . "," . $nove_cislo . "," . $rok . ",NOW(),'" . $pole["popis_overeni"] . "'," . $Auth->idUzivatel . "," . $pole["id_katastralni_uzemi_overeni"] . "," . $pole["id_klient"] . "," . $pole["id_klient_kontaktni_osoba"] . ", " . $pocet_vytisku . ", 2, " . $id_zaznam . ", 1, 0)";
                } else {
                    if (intval($pole["id_klient"]) > 0) {
                        $q = "INSERT INTO tab__overeni (id_ciselna_rada,cislo_overeni,rok_overeni,datum_overeni,popis_overeni,id_uzivatel_zpracovatel,id_katastralni_uzemi_overeni,pocet_vytisku,id_typ_overeni,id_overeni_zdroj,je_aktivni,je_systemovy) "
                                . "VALUES (" . $id_ciselna_rada . "," . $nove_cislo . "," . $rok . ",NOW(),'" . $pole["popis_overeni"] . "'," . $Auth->idUzivatel . "," . $pole["id_katastralni_uzemi_overeni"] . "," . $pocet_vytisku . ", 2, " . $id_zaznam . ", 1, 0)";
                    } else {
                        $q = "INSERT INTO tab__overeni (id_ciselna_rada,cislo_overeni,rok_overeni,datum_overeni,popis_overeni,id_uzivatel_zpracovatel,id_katastralni_uzemi_overeni,id_klient,pocet_vytisku,id_typ_overeni,id_overeni_zdroj,je_aktivni,je_systemovy) "
                                . "VALUES (" . $id_ciselna_rada . "," . $nove_cislo . "," . $rok . ",NOW(),'" . $pole["popis_overeni"] . "'," . $Auth->idUzivatel . "," . $pole["id_katastralni_uzemi_overeni"] . "," . $pole["id_klient"] . "," . $pocet_vytisku . ", 2, " . $id_zaznam . ", 1, 0)";
                    }
                }
                //Func::Log("verify:" . $q);
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "del":
                //check jestli to neni posledni pouzite cislo z ciselne rady
                $q = "SELECT posledni_pouzite_cislo_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada IN (SELECT id_ciselna_rada FROM tab__overeni WHERE id_overeni = " . $id_zaznam . " AND je_aktivni = 1 AND je_systemovy = 0) AND je_aktivni = 1 AND je_systemovy = 0 LIMIT 1";
                $posledni_cislo = intval(Sql::get()->hodnota($q));
                $q = "SELECT cislo_overeni FROM tab__overeni WHERE id_overeni = " . $id_zaznam . " AND je_aktivni = 1 AND je_systemovy = 0";
                $aktualni_cislo = intval(Sql::get()->hodnota($q));
                //Func::Log("posledni_cislo:" . $posledni_cislo);
                //Func::Log("aktualni_cislo:" . $aktualni_cislo);
                if ($posledni_cislo == $aktualni_cislo) {
                    $q = "UPDATE tab__ciselna_rada SET posledni_pouzite_cislo_ciselna_rada = '" . ($posledni_cislo - 1) . "' WHERE id_ciselna_rada IN (SELECT id_ciselna_rada FROM tab__overeni WHERE id_overeni = " . $id_zaznam . " AND je_aktivni = 1 AND je_systemovy = 0) AND je_aktivni = 1 AND je_systemovy = 0 LIMIT 1";
                    //Func::Log("update q" . $q);
                    $hodnota = Sql::get()->update($q);
                } else {
                    
                }
                $q = "UPDATE " . $zdrojova_entita . " SET je_aktivni = 0 WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " LIMIT 1";
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "add":
                //generate cislo zakazky
                $q = "SELECT posledni_pouzite_cislo_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni = 1 AND je_systemovy = 0 LIMIT 1";
                $nove_cislo = intval(Sql::get()->hodnota($q));
                //Func::Log("posledni cislo:" . $nove_cislo);
                $q = "SELECT rok_ciselna_rada FROM tab__ciselna_rada WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni = 1 AND je_systemovy = 0 LIMIT 1";
                $rok = intval(Sql::get()->hodnota($q));
                //Func::Log("rok:" . $rok);
                $nove_cislo++;
                //Func::Log("posledni cislo:" . $nove_cislo);
                $q = "UPDATE tab__ciselna_rada SET posledni_pouzite_cislo_ciselna_rada = '" . $nove_cislo . "' WHERE id_ciselna_rada = " . $id_ciselna_rada . " AND je_aktivni = 1 AND je_systemovy = 0 LIMIT 1";
                $hodnota = Sql::get()->update($q);


                $q = "INSERT INTO " . $zdrojova_entita . " (id_ciselna_rada, cislo_overeni, rok_overeni, datum_overeni, popis_overeni, id_uzivatel_zpracovatel, id_katastralni_uzemi_overeni, interni_poznamka_overeni, id_klient,id_klient_kontaktni_osoba, id_typ_overeni, pocet_vytisku, id_zakazka_zdroj,id_overeni_zdroj, je_aktivni, je_systemovy) VALUES" .
                        " ('" . $id_ciselna_rada . "', '" . $nove_cislo . "', '" . $rok . "', '" . $datum_overeni . "', '" . $popis_overeni . "', " . $Auth->idUzivatel . ", '" . $id_katastralni_uzemi_overeni . "', '" . $interni_poznamka_overeni . "', " . $id_klient . "," . $id_klient_kontaktni_osoba . ", " . $id_typ_overeni . ", " . $pocet_vytisku . "," . $id_zakazka . "," . $id_overeni_zdroj . ", 1, 0)";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                //Func::Log("add:" . $q . "|hodnota:" . $hodnota . "|inserted id:" . $hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                if ($id_uzivatel_zpracovatel > 0 && Security::checkSecurityByAdminId($Auth->idUzivatel)) {
                    $q = "UPDATE
                            " . $zdrojova_entita . "
                            SET
                            datum_overeni = '" . $datum_overeni . "',
                             popis_overeni = '" . $popis_overeni . "',
                             id_katastralni_uzemi_overeni = '" . $id_katastralni_uzemi_overeni . "',
                             interni_poznamka_overeni = '" . $interni_poznamka_overeni . "',
                             id_klient = '" . $id_klient . "',
                             pocet_vytisku = '" . $pocet_vytisku . "',
                             id_uzivatel_zpracovatel = " . $id_uzivatel_zpracovatel . "


                            WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " AND je_aktivni = 1 AND je_systemovy = 0";
                } else {
                    $q = "UPDATE
                            " . $zdrojova_entita . "
                            SET
                            datum_overeni = '" . $datum_overeni . "',
                             popis_overeni = '" . $popis_overeni . "',
                             id_katastralni_uzemi_overeni = '" . $id_katastralni_uzemi_overeni . "',
                             interni_poznamka_overeni = '" . $interni_poznamka_overeni . "',
                             id_klient = '" . $id_klient . "',
                             pocet_vytisku = '" . $pocet_vytisku . "'


                            WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " AND je_aktivni = 1 AND je_systemovy = 0";
                }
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
