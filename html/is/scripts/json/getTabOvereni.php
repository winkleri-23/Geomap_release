<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();
$filters = "";

$data = array();
foreach ($_POST as $k => $v) {
    //Func::Log($k . ">>>" . $v);
    if ($k == "filters") {
        $filters = $v;
    } else {
        $data[$k] = Sql::get()->escape_string($v);
    }
}
foreach ($_GET as $k => $v) {
    //Func::Log($k . ">>>" . $v);
    if ($k == "filters") {
        $filters = $v;
    } else {
        $data[$k] = Sql::get()->escape_string($v);
    }
}


$zdrojova_entita_prefix = "TOV";
$zdrojova_entita = "tab__overeni";
$zdrojova_entita_id = "id_overeni";
$zdrojova_entita_nazev = "cislo_overeni";

$sidx = $zdrojova_entita_prefix . "." . $zdrojova_entita_id;
if (isset($data["sidx"])) {

    if ($data["sidx"] != "") {
        $sidx = ($data["sidx"]);
    }
}

$intId = 0;
if (isset($data["id"])) {

    if ($data["id"] != "") {
        $intId = intval($data["id"]);
        if ($intId < 0) {
            $intId = 0;
        }
    }
}
$typ = 1;
if (isset($data["typ"])) {

    if ($data["typ"] != "") {
        $intId = intval($data["typ"]);
        if ($intId < 1) {
            $intId = 1;
        }
    }
}


$page = 1;
if (isset($data["page"])) {

    if ($data["page"] != "") {
        $page = intval($data["page"]);
        if ($page < 0) {
            $page = 1;
        }
    }
}

$limit = 10;
if (isset($data["rows"])) {

    if ($data["rows"] != "") {
        $limit = intval($data["rows"]);
        if ($limit < 10) {
            $limit = 10;
        }
    }
}


$sord = "ASC";
if (isset($data["sord"])) {
    if ($data["sord"] != "") {
        $sord = ($data["sord"]);
    }
}

if (!$sidx) {
    $sidx = 1;
}

$searchField = "";
if (isset($data["searchField"])) {
    if ($data["searchField"] != "") {
        $searchField = ($data["searchField"]);
    }
}

$searchString = "";
if (isset($data["searchString"])) {
    if ($data["searchString"] != "") {
        $searchString = ($data["searchString"]);
    }
}

$searchOper = "";
if (isset($data["searchOper"])) {
    if ($data["searchOper"] != "") {
        $searchOper = ($data["searchOper"]);
    }
}
$suggest = "";
if (isset($data["suggest"])) {
    if ($data["suggest"] != "") {
        $suggest = ($data["suggest"]);
    }
}
//Func::Log("value:" . $value);

/*
  Func::Log("page:".$page);
  Func::Log("total_pages:".$total_pages);

  Func::Log("sidx:".$sidx);
  Func::Log("sord:".$sord);
  Func::Log("start:".$start);
  Func::Log("limit:".$limit);
 */
$filter = "";
switch ($searchField) {
    case "":
        $filter = "";
        break;
    default:
        $filter = " AND (";
        switch ($searchOper) {
            case "eq":
                $filter.=$searchField . "='" . $searchString . "')";
                break;
            case "ne":
                $filter.=$searchField . "!='" . $searchString . "')";
                break;
            case "lt":
                $filter.=$searchField . "<'" . $searchString . "')";
                break;
            case "gt":
                $filter.=$searchField . ">'" . $searchString . "')";
                break;
            case "cn":
                $filter.=$searchField . " LIKE '%" . $searchString . "%')";
                break;
        }
        break;
}
$groupOp = "";
if ($filters != "") {
    $filter.=" AND (";
    $filters_result = json_decode($filters, true);

    $groupOp = $filters_result["groupOp"];
    //Func::Log("filters groupOp:" . $groupOp);


    $b = true;
    foreach ($filters_result["rules"] as &$rule) {
        $field = "";
        $op = "";
        $data = "";

        $field = $rule['field'];
        $op = $rule['op'];
        $data = $rule['data'];
        //Func::Log("rule, field:" . $field . ", op:" . $op . ", data:" . $data);
        if ($b) {
            $b = false;

            switch ($op) {
                case "eq":
                    $filter.="(" . $field . "='" . $data . "')";
                    break;
                case "ne":
                    $filter.="(" . $field . "!='" . $data . "')";
                    break;
                case "lt":
                    $filter.="(" . $field . "<'" . $data . "')";
                    break;
                case "gt":
                    $filter.="(" . $field . ">'" . $data . "')";
                    break;
                case "cn":
                    $filter.="(" . $field . " LIKE '%" . $data . "%')";
                    break;
            }
        } else {
            switch ($op) {
                case "eq":
                    $filter.=" " . $groupOp . " (" . $field . "='" . $data . "')";
                    break;
                case "ne":
                    $filter.=" " . $groupOp . " (" . $field . "!='" . $data . "')";
                    break;
                case "lt":
                    $filter.=" " . $groupOp . " (" . $field . "<'" . $data . "')";
                    break;
                case "gt":
                    $filter.=" " . $groupOp . " (" . $field . ">'" . $data . "')";
                    break;
                case "cn":
                    $filter.=" " . $groupOp . " (" . $field . " LIKE '%" . $data . "%')";
                    break;
            }
        }
    }
    $filter.=")";
}
if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {

    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        if ($suggest == 'true') {
            if (strpos($searchString, '/') > 0) {
                $c = substr($searchString, 0, strpos($searchString, '/'));
                $r = substr($searchString, strpos($searchString, '/') + 1, 1000);
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . ".id_overeni as id,
                        CONCAT(" . $zdrojova_entita_prefix . ".cislo_overeni,'/'," . $zdrojova_entita_prefix . ".rok_overeni,' ',DATE_FORMAT(" . $zdrojova_entita_prefix . ".datum_overeni,'%d.%m.%Y'),' (',STU.nazev_uzivatel,')') as value
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__ciselna_rada TCR ON TCR.id_ciselna_rada = TOV.id_ciselna_rada AND TCR.je_aktivni=1 AND TCR.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TCR.id_uzivatel_systemu AND STU.je_aktivni=1 AND STU.je_systemovy=0 
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND (" . $zdrojova_entita_prefix . ".cislo_overeni LIKE '%" . $c . "%' AND " . $zdrojova_entita_prefix . ".rok_overeni LIKE '%" . $r . "%')";
            } else {
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . ".id_overeni as id,
                        CONCAT(" . $zdrojova_entita_prefix . ".cislo_overeni,'/'," . $zdrojova_entita_prefix . ".rok_overeni,' ',DATE_FORMAT(" . $zdrojova_entita_prefix . ".datum_overeni,'%d.%m.%Y'),' (',STU.nazev_uzivatel,')') as value
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__ciselna_rada TCR ON TCR.id_ciselna_rada = TOV.id_ciselna_rada AND TCR.je_aktivni=1 AND TCR.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TCR.id_uzivatel_systemu AND STU.je_aktivni=1 AND STU.je_systemovy=0 
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND (" . $zdrojova_entita_prefix . ".cislo_overeni LIKE '%" . $searchString . "%' OR " . $zdrojova_entita_prefix . ".rok_overeni LIKE '%" . $searchString . "%')";
            }
            //Func::Log($q);
            echo json_encode(Sql::get()->poleFullAllNoCounter($q));
        } else {
            if ($intId > 0) {
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " AS id,
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",
                        " . $zdrojova_entita_prefix . ".rok_overeni,
                        " . $zdrojova_entita_prefix . ".datum_overeni,
                        " . $zdrojova_entita_prefix . ".popis_overeni,
                        " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_overeni,
                        TKU.KU_NAZEV,
                        " . $zdrojova_entita_prefix . ".interni_poznamka_overeni,
                        " . $zdrojova_entita_prefix . ".id_klient,
                        TKL.nazev_klient,
                        " . $zdrojova_entita_prefix . ".pocet_vytisku,
                        " . $zdrojova_entita_prefix . ".id_typ_overeni,
                        CTO.nazev_typ_overeni,
                        " . $zdrojova_entita_prefix . ".id_zakazka_zdroj,
                        TZ.cislo_zakazka,
                        TZ.rok_zakazka,
                        " . $zdrojova_entita_prefix . ".id_overeni_zdroj,
                        " . $zdrojova_entita_prefix . ".id_uzivatel_zpracovatel,
                        STU1.nazev_uzivatel as nazev_uzivatel_zpracovatel,
                        STU.nazev_uzivatel,
                        CONCAT(TKL.nazev_klient,IFNULL(CONCAT(' / ',IFNULL(TKLKO.jmeno_klient_kontaktni_osoba,''),' ',IFNULL(TKLKO.prijmeni_klient_kontaktni_osoba,'')),''),IFNULL(CONCAT(' (',TKLKO.telefon_klient_kontaktni_osoba,')'),'')) as klient_ko,
                        TO1.cislo_overeni AS cislo_overeni_zdroj,
                        TO1.rok_overeni AS rok_overeni_zdroj,
                        DATE_FORMAT(TO1.datum_overeni,'%d.%m.%Y') AS datum_overeni_zdroj
                        
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_overeni AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                  LEFT JOIN tab__klient TKL ON TKL.id_klient = TOV.id_klient AND TKL.je_aktivni=1 AND TKL.je_systemovy=0 
                  LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0                  
                  LEFT JOIN cis__typ_overeni CTO ON CTO.id_typ_overeni = TOV.id_typ_overeni AND CTO.je_aktivni=1 AND CTO.je_systemovy=0 
                  LEFT JOIN tab__zakazka TZ ON TZ.id_zakazka = TOV.id_zakazka_zdroj AND TZ.je_aktivni=1 AND TZ.je_systemovy=0 
                  LEFT JOIN tab__overeni TO1 ON TO1.id_overeni = TOV.id_overeni_zdroj AND TO1.je_aktivni=1 AND TO1.je_systemovy=0 
                  LEFT JOIN tab__ciselna_rada TCR ON TCR.id_ciselna_rada = TOV.id_ciselna_rada AND TCR.je_aktivni=1 AND TCR.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TCR.id_uzivatel_systemu AND STU.je_aktivni=1 AND STU.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU1 ON STU1.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel_zpracovatel AND STU1.je_aktivni=1 AND STU1.je_systemovy=0
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . "=" . $intId;
                //Func::Log($q);
                echo json_encode(Sql::get()->poleFull($q));
            } else {
                $q = "SELECT 
                            COUNT(*) AS count 

                          FROM 
                             " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                          LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_overeni AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                        LEFT JOIN tab__klient TK ON TK.id_klient = TOV.id_klient AND TK.je_aktivni=1 AND TK.je_systemovy=0 
                        LEFT JOIN cis__typ_overeni CTO ON CTO.id_typ_overeni = TOV.id_typ_overeni AND CTO.je_aktivni=1 AND CTO.je_systemovy=0 
                        LEFT JOIN tab__zakazka TZ ON TZ.id_zakazka = TOV.id_zakazka_zdroj AND TZ.je_aktivni=1 AND TZ.je_systemovy=0 
                        LEFT JOIN tab__overeni TO1 ON TO1.id_overeni = TOV.id_overeni_zdroj AND TO1.je_aktivni=1 AND TO1.je_systemovy=0 
                        LEFT JOIN tab__ciselna_rada TCR ON TCR.id_ciselna_rada = TOV.id_ciselna_rada AND TCR.je_aktivni=1 AND TCR.je_systemovy=0 
                        LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TCR.id_uzivatel_systemu AND STU.je_aktivni=1 AND STU.je_systemovy=0 
                        LEFT JOIN sys_tab__uzivatel STU1 ON STU1.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel_zpracovatel AND STU1.je_aktivni=1 AND STU1.je_systemovy=0
                              WHERE 
                            " . $zdrojova_entita_prefix . ".je_aktivni=1 AND 
                            " . $zdrojova_entita_prefix . ".je_systemovy=0  " . $filter;
                //Func::Log($q);
                $count = Sql::get()->hodnota($q);

                if ($count > 0) {
                    $total_pages = ceil($count / $limit);
                } else {
                    $total_pages = 0;
                }
                if ($page > $total_pages) {
                    $page = $total_pages;
                }
                $start = $limit * $page - $limit;
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " AS id,
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",
                        " . $zdrojova_entita_prefix . ".rok_overeni,
                        DATE_FORMAT(" . $zdrojova_entita_prefix . ".datum_overeni,'%d.%m.%Y'),
                        " . $zdrojova_entita_prefix . ".popis_overeni,
                        " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_overeni,
                        TKU.KU_NAZEV,
                        " . $zdrojova_entita_prefix . ".interni_poznamka_overeni,
                        " . $zdrojova_entita_prefix . ".id_klient,
                        TK.nazev_klient,
                        " . $zdrojova_entita_prefix . ".pocet_vytisku,
                        " . $zdrojova_entita_prefix . ".id_typ_overeni,
                        CTO.nazev_typ_overeni,
                        " . $zdrojova_entita_prefix . ".id_zakazka_zdroj,
                        TZ.cislo_zakazka,
                        TZ.rok_zakazka,
                        " . $zdrojova_entita_prefix . ".id_overeni_zdroj,
                        TO1.cislo_overeni AS cislo_overeni_zdroj,
                        TO1.rok_overeni AS rok_overeni_zdroj,
                        DATE_FORMAT(TO1.datum_overeni,'%d.%m.%Y') AS datum_overeni_zdroj,
                        " . $zdrojova_entita_prefix . ".id_ciselna_rada,
                        STU.nazev_uzivatel,
                        " . $zdrojova_entita_prefix . ".id_uzivatel_zpracovatel,
                        STU1.nazev_uzivatel as nazev_uzivatel_zpracovatel
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_overeni AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                  LEFT JOIN tab__klient TK ON TK.id_klient = TOV.id_klient AND TK.je_aktivni=1 AND TK.je_systemovy=0 
                  LEFT JOIN cis__typ_overeni CTO ON CTO.id_typ_overeni = TOV.id_typ_overeni AND CTO.je_aktivni=1 AND CTO.je_systemovy=0 
                  LEFT JOIN tab__zakazka TZ ON TZ.id_zakazka = TOV.id_zakazka_zdroj AND TZ.je_aktivni=1 AND TZ.je_systemovy=0 
                  LEFT JOIN tab__overeni TO1 ON TO1.id_overeni = TOV.id_overeni_zdroj AND TO1.je_aktivni=1 AND TO1.je_systemovy=0 
                  LEFT JOIN tab__ciselna_rada TCR ON TCR.id_ciselna_rada = TOV.id_ciselna_rada AND TCR.je_aktivni=1 AND TCR.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TCR.id_uzivatel_systemu AND STU.je_aktivni=1 AND STU.je_systemovy=0 
                  LEFT JOIN sys_tab__uzivatel STU1 ON STU1.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel_zpracovatel AND STU1.je_aktivni=1 AND STU1.je_systemovy=0
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 " . $filter . "
                  
                  ORDER BY " . $sidx . " " . $sord . "
                  
                  LIMIT " . $start . "," . $limit;

                //Func::Log($q);
                echo json_encode(Sql::get()->poleFullAllRows($q, $page, $total_pages, $count));
            }
        }
    }
} else {
    $json_result['result'] = "-1";
    echo json_encode($json_result);
}