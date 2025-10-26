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

$zdrojova_entita_prefix = "TKU";
$zdrojova_entita = "tab__katastralni_uzemi";
$zdrojova_entita_id = "id_katastralni_uzemi";
$zdrojova_entita_nazev = "KU_NAZEV";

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
  Func::Log("limit:".$limit); */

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


if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
//$json_result['result'] = "1";
//Func::Log("type:" . $type);
//Func::Log("page:" . $page);

    $je_admin = Security::checkSecurityByClientId($Auth->idUzivatel);
    if ($je_admin == '1') {
        if ($suggest == 'true') {
            $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " as id,
                        CONCAT(" . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",' / '," . $zdrojova_entita_prefix . ".OKRES_NAZEV) as value
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . " LIKE '" . $searchString . "%'";
            //Func::Log($q);
            echo json_encode(Sql::get()->poleFullAllNoCounter($q));
        } else {
            if ($intId > 0) {
                $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " AS id,
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",
                        " . $zdrojova_entita_prefix . ".KU_KOD,
                        " . $zdrojova_entita_prefix . ".OBEC_NAZEV,
                        " . $zdrojova_entita_prefix . ".KRAJ_NAZEV
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN    cis__typ_ciselna_rada CTSR ON CTSR.id_typ_ciselna_rada = " . $zdrojova_entita_prefix . ".id_typ_ciselna_rada
                  LEFT JOIN    sys_tab__uzivatel STU ON STU.id_uzivatel = " . $zdrojova_entita_prefix . ".id_uzivatel_systemu

                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . "=" . $intId;
                //Func::Log($q);
                echo json_encode(Sql::get()->poleFull($q));
            } else {
                $q = "SELECT 
                            COUNT(*) AS count 

                          FROM 
                             " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                          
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
                        " . $zdrojova_entita_prefix . ".KU_KOD,
                        " . $zdrojova_entita_prefix . ".OBEC_NAZEV,
                        " . $zdrojova_entita_prefix . ".KRAJ_NAZEV
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  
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