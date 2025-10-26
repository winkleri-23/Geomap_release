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


$zdrojova_entita_prefix = "TZ";
$zdrojova_entita = "tab__zakazka";
$zdrojova_entita_id = "id_zakazka";
$zdrojova_entita_nazev = "cislo_zakazka";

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

$klient_ko = "";
if (isset($data["klient_ko"])) {
    if ($data["klient_ko"] != "") {
        $klient_ko = ($data["klient_ko"]);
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
                $filter .= $searchField . "='" . $searchString . "')";
                break;
            case "ne":
                $filter .= $searchField . "!='" . $searchString . "')";
                break;
            case "lt":
                $filter .= $searchField . "<'" . $searchString . "')";
                break;
            case "gt":
                $filter .= $searchField . ">'" . $searchString . "')";
                break;
            case "cn":
                $filter .= $searchField . " LIKE '%" . $searchString . "%')";
                break;
        }
        break;
}
$groupOp = "";
if ($filters != "") {
    $filter .= " AND (";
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
        if ($field != "klient_ko") {
            if ($b) {
                $b = false;

                switch ($op) {
                    case "eq":
                        $filter .= "(" . $field . "='" . $data . "')";
                        break;
                    case "ne":
                        $filter .= "(" . $field . "!='" . $data . "')";
                        break;
                    case "lt":
                        $filter .= "(" . $field . "<'" . $data . "')";
                        break;
                    case "gt":
                        $filter .= "(" . $field . ">'" . $data . "')";
                        break;
                    case "cn":
                        $filter .= "(" . $field . " LIKE '%" . $data . "%')";
                        break;
                }
            } else {
                switch ($op) {
                    case "eq":
                        $filter .= " " . $groupOp . " (" . $field . "='" . $data . "')";
                        break;
                    case "ne":
                        $filter .= " " . $groupOp . " (" . $field . "!='" . $data . "')";
                        break;
                    case "lt":
                        $filter .= " " . $groupOp . " (" . $field . "<'" . $data . "')";
                        break;
                    case "gt":
                        $filter .= " " . $groupOp . " (" . $field . ">'" . $data . "')";
                        break;
                    case "cn":
                        $filter .= " " . $groupOp . " (" . $field . " LIKE '%" . $data . "%')";
                        break;
                }
            }
        } else {
            $filter .= " (TKL.nazev_klient LIKE '%" . $data . "%' OR TKLKO.prijmeni_klient_kontaktni_osoba LIKE '%" . $data . "%' OR TKLKO.jmeno_klient_kontaktni_osoba LIKE '%" . $data . "%' OR TKLKO.telefon_klient_kontaktni_osoba LIKE '%" . $data . "%')";
        }
    }
    $filter .= ")";
}
/*
  if ($klient_ko != '') {
  $filter.="AND (TKL.nazev_klient LIKE '%" . $klient_ko . "%' OR TKLKO.prijmeni_klient_kontaktni_osoba LIKE '%" . $klient_ko . "%' OR TKLKO.jmeno_klient_kontaktni_osoba LIKE '%" . $klient_ko . "%' OR TKLKO.telefon_klient_kontaktni_osoba LIKE '%" . $klient_ko . "%')";
  } */
if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        if ($suggest == 'true') {
            if (strpos($searchString, '/') > 0) {
                $c = substr($searchString, 0, strpos($searchString, '/'));
                $r = substr($searchString, strpos($searchString, '/') + 1, 1000);
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . ".id_zakazka as id,
                        CONCAT(" . $zdrojova_entita_prefix . ".cislo_zakazka,'/'," . $zdrojova_entita_prefix . ".rok_zakazka,' ',TKU.KU_NAZEV,' | ',TKL.nazev_klient,IFNULL(CONCAT(' / ',IFNULL(TKLKO.jmeno_klient_kontaktni_osoba,''),' ',IFNULL(TKLKO.prijmeni_klient_kontaktni_osoba,'')),''),IFNULL(CONCAT(' (',TKLKO.telefon_klient_kontaktni_osoba,')'),'')) as value
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_zakazka AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                  LEFT JOIN tab__klient TKL ON TKL.id_klient=" . $zdrojova_entita_prefix . ".id_klient AND " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0
                  LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND (" . $zdrojova_entita_prefix . ".cislo_zakazka LIKE '%" . $c . "%' AND " . $zdrojova_entita_prefix . ".rok_zakazka LIKE '%" . $r . "%')";
            } else {
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . ".id_zakazka as id,
                        CONCAT(" . $zdrojova_entita_prefix . ".cislo_zakazka,'/'," . $zdrojova_entita_prefix . ".rok_zakazka,' ',TKU.KU_NAZEV,' | ',TKL.nazev_klient,IFNULL(CONCAT(' / ',IFNULL(TKLKO.jmeno_klient_kontaktni_osoba,''),' ',IFNULL(TKLKO.prijmeni_klient_kontaktni_osoba,'')),''),IFNULL(CONCAT(' (',TKLKO.telefon_klient_kontaktni_osoba,')'),'')) as value
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_zakazka AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                  LEFT JOIN tab__klient TKL ON TKL.id_klient=" . $zdrojova_entita_prefix . ".id_klient AND " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0
                  LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND (" . $zdrojova_entita_prefix . ".cislo_zakazka LIKE '%" . $searchString . "%' OR " . $zdrojova_entita_prefix . ".rok_zakazka LIKE '%" . $searchString . "%')";
            }
            //Func::Log($q);
            echo json_encode(Sql::get()->poleFullAllNoCounter($q));
        } else {
            if ($intId > 0) {
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " AS id,
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",
                        " . $zdrojova_entita_prefix . ".rok_zakazka,
                        " . $zdrojova_entita_prefix . ".id_stav_zakazka,
                        " . $zdrojova_entita_prefix . ".id_klient,
                        " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba,
                        " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_zakazka,
                        
                        
                        " . $zdrojova_entita_prefix . ".datum_prijeti_zakazka,
                        " . $zdrojova_entita_prefix . ".pozadovany_termin_zakazka,
                        " . $zdrojova_entita_prefix . ".zpmz_zakazka,
                        " . $zdrojova_entita_prefix . ".evidencni_cislo_katastr_zakazka,
                        " . $zdrojova_entita_prefix . ".popis_zakazka,
                        " . $zdrojova_entita_prefix . ".interni_poznamka_zakazka,
                        " . $zdrojova_entita_prefix . ".cena_bez_dph_zakazka,
                        TKU.KU_NAZEV,
                        CONCAT(TKL.nazev_klient,IFNULL(CONCAT(' / ',IFNULL(TKLKO.jmeno_klient_kontaktni_osoba,''),' ',IFNULL(TKLKO.prijmeni_klient_kontaktni_osoba,'')),''),IFNULL(CONCAT(' (',TKLKO.telefon_klient_kontaktni_osoba,')'),'')) as klient_ko,
                        CSZ.nazev_stav_zakazka,
                        group_concat(CONCAT(TOV.cislo_overeni,'/',TOV.rok_overeni,' (',DATE_FORMAT(TOV.datum_overeni,'%d.%m.%Y'),')') separator '<br/> ') as overeni,
                        " . $zdrojova_entita_prefix . ".id_uzivatel,
                        IFNULL(STU.nazev_uzivatel,'') as uzivatel
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN cis__stav_zakazka CSZ ON CSZ.id_stav_zakazka = " . $zdrojova_entita_prefix . ".id_stav_zakazka
                  LEFT JOIN tab__overeni TOV ON TOV.id_zakazka_zdroj = TZ.id_zakazka AND TOV.je_aktivni=1 AND TOV.je_systemovy=0
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_zakazka AND TKU.je_aktivni=1 AND TKU.je_systemovy=0
                  LEFT JOIN tab__klient TKL ON TKL.id_klient=" . $zdrojova_entita_prefix . ".id_klient AND " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0
                  LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . "=" . $intId;
                //Func::Log($q);
                echo json_encode(Sql::get()->poleFull($q));
            } else {
                $q = "SELECT 
                            COUNT(*) AS count 

                          FROM 
                             " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                            LEFT JOIN cis__stav_zakazka CSZ ON CSZ.id_stav_zakazka = " . $zdrojova_entita_prefix . ".id_stav_zakazka
                            LEFT JOIN tab__klient TKL ON TKL.id_klient=" . $zdrojova_entita_prefix . ".id_klient AND TKL.je_aktivni=1 AND TKL.je_systemovy=0
                            LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0
                            LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = TZ.id_katastralni_uzemi_zakazka
                            -- LEFT JOIN tab__overeni TOV ON TOV.id_zakazka_zdroj = TZ.id_zakazka AND TOV.je_aktivni=1 AND TOV.je_systemovy=0
                            LEFT JOIN sys_tab__uzivatel STU on STU.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel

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
                        " . $zdrojova_entita_prefix . ".rok_zakazka,                        
                        " . $zdrojova_entita_prefix . ".id_stav_zakazka,
                        CSZ.nazev_stav_zakazka,
                        " . $zdrojova_entita_prefix . ".id_klient,
                        TKL.nazev_klient,
                        " . $zdrojova_entita_prefix . ".id_katastralni_uzemi_zakazka,
                        TKU.ku_nazev,
                        
                        DATE_FORMAT(" . $zdrojova_entita_prefix . ".datum_prijeti_zakazka,'%d.%m.%Y') as datum_prijeti_zakazka,
                        DATE_FORMAT(" . $zdrojova_entita_prefix . ".pozadovany_termin_zakazka,'%d.%m.%Y') as pozadovany_termin_zakazka,
                        " . $zdrojova_entita_prefix . ".zpmz_zakazka,
                        " . $zdrojova_entita_prefix . ".evidencni_cislo_katastr_zakazka,
                        " . $zdrojova_entita_prefix . ".popis_zakazka,
                        " . $zdrojova_entita_prefix . ".interni_poznamka_zakazka,
                        " . $zdrojova_entita_prefix . ".cena_bez_dph_zakazka,
                        -- group_concat(CONCAT(TOV.cislo_overeni,'/',TOV.rok_overeni,' (',DATE_FORMAT(TOV.datum_overeni,'%d.%m.%Y'),')') separator ', ') as overeni,
                        CONCAT(TKL.nazev_klient,IFNULL(CONCAT('<br/>',IFNULL(TKLKO.jmeno_klient_kontaktni_osoba,''),' ',IFNULL(TKLKO.prijmeni_klient_kontaktni_osoba,'')),''),IFNULL(CONCAT(' (',TKLKO.telefon_klient_kontaktni_osoba,')'),'')) as klient_ko,
                        IFNULL(STU.nazev_uzivatel,'') as uzivatel
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN cis__stav_zakazka CSZ ON CSZ.id_stav_zakazka = " . $zdrojova_entita_prefix . ".id_stav_zakazka
                  LEFT JOIN tab__klient TKL ON TKL.id_klient=" . $zdrojova_entita_prefix . ".id_klient AND TKL.je_aktivni=1 AND TKL.je_systemovy=0
                  LEFT JOIN tab__klient_kontaktni_osoba TKLKO ON TKLKO.id_klient_kontaktni_osoba = " . $zdrojova_entita_prefix . ".id_klient_kontaktni_osoba AND TKLKO.je_aktivni=1 AND TKLKO.je_systemovy=0
                  LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi = TZ.id_katastralni_uzemi_zakazka
                  -- LEFT JOIN tab__overeni TOV ON TOV.id_zakazka_zdroj = TZ.id_zakazka AND TOV.je_aktivni=1 AND TOV.je_systemovy=0
                  LEFT JOIN sys_tab__uzivatel STU on STU.id_uzivatel=" . $zdrojova_entita_prefix . ".id_uzivatel
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 " . $filter . "
                  
                  -- GROUP BY " . $zdrojova_entita_prefix . ".id_zakazka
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