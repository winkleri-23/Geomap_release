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

$zdrojova_entita_prefix = "STU";
$zdrojova_entita = "sys_tab__uzivatel";
$zdrojova_entita_id = "id_uzivatel";
$zdrojova_entita_nazev = "nazev_uzivatel";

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
        if ($intId > 0) {
            $q = "SELECT 
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . " AS id,
                        " . $zdrojova_entita_prefix . "." . $zdrojova_entita_nazev . ",
                        " . $zdrojova_entita_prefix . ".jmeno_uzivatel,
                        " . $zdrojova_entita_prefix . ".prijmeni_uzivatel,
                        " . $zdrojova_entita_prefix . ".login_uzivatel,
                        " . $zdrojova_entita_prefix . ".e_mail_uzivatel,
                        " . $zdrojova_entita_prefix . ".je_zpracovatel_overeni,
                        CASE " . $zdrojova_entita_prefix . ".je_zpracovatel_overeni
                            WHEN '1' THEN 'Ano'
                            ELSE 'Ne'
                        END as je_zpracovatel_overeni_nazev,
                        CASE SVUR.id_role
                            WHEN '1' THEN '1'
                            ELSE '0'
                        END as spravce,
                        CASE SVUR1.id_role
                            WHEN '2' THEN '1'
                            ELSE '0'
                        END as uzivatel,
                        " . $zdrojova_entita_prefix . ".telefon_uzivatel as inicialy
                        
                        
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN sys_vaz__uzivatel__role SVUR ON SVUR.id_uzivatel = STU.id_uzivatel AND SVUR.id_role=1
                  LEFT JOIN sys_vaz__uzivatel__role SVUR1 ON SVUR1.id_uzivatel = STU.id_uzivatel AND SVUR1.id_role=2
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 AND " . $zdrojova_entita_prefix . "." . $zdrojova_entita_id . "=" . $intId;
            //Func::Log($q);
            echo json_encode(Sql::get()->poleFull($q));
        } else {
            $q = "SELECT 
                            COUNT(*) AS count 

                          FROM 
                             " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                          LEFT JOIN sys_vaz__uzivatel__role SVUR ON SVUR.id_uzivatel = STU.id_uzivatel AND SVUR.id_role=1
                             LEFT JOIN sys_vaz__uzivatel__role SVUR1 ON SVUR1.id_uzivatel = STU.id_uzivatel AND SVUR1.id_role=2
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
                        " . $zdrojova_entita_prefix . ".jmeno_uzivatel,
                        " . $zdrojova_entita_prefix . ".prijmeni_uzivatel,
                        " . $zdrojova_entita_prefix . ".login_uzivatel,
                        " . $zdrojova_entita_prefix . ".e_mail_uzivatel,
                        " . $zdrojova_entita_prefix . ".je_zpracovatel_overeni,
                        CASE " . $zdrojova_entita_prefix . ".je_zpracovatel_overeni
                            WHEN '1' THEN 'Ano'
                            ELSE 'Ne'
                        END as je_zpracovatel_overeni_nazev,
                        SVUR.id_role as id_role_uzivatel,
                        SVUR1.id_role as id_role_spravce,
                        " . $zdrojova_entita_prefix . ".telefon_uzivatel as inicialy
                       
                  FROM " . $zdrojova_entita . " " . $zdrojova_entita_prefix . "
                  LEFT JOIN sys_vaz__uzivatel__role SVUR ON SVUR.id_uzivatel = STU.id_uzivatel AND SVUR.id_role=1
                  LEFT JOIN sys_vaz__uzivatel__role SVUR1 ON SVUR1.id_uzivatel = STU.id_uzivatel AND SVUR1.id_role=2
                  
                  WHERE 
                        " . $zdrojova_entita_prefix . ".je_aktivni=1 AND " . $zdrojova_entita_prefix . ".je_systemovy=0 " . $filter . "
                  
                  ORDER BY " . $sidx . " " . $sord . "
                  
                  LIMIT " . $start . "," . $limit;
            //Func::Log($q);
            echo json_encode(Sql::get()->poleFullAllRows($q, $page, $total_pages, $count));
        }
    }
} else {
    $json_result['result'] = "-1";
    echo json_encode($json_result);
}