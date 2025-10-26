<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();


$data = array();
foreach ($_POST as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);
foreach ($_GET as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);

    $je_smazano = Sql::get()->update("TRUNCATE TABLE sys_tab__cache;");

?>