<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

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
$id_mailing = intval(Func::zpracujParametr($data, 'i', '', 'int_single'));
if ($Auth->idUzivatel > 0) {

    $json_result['result'] = 1;
    $json_result['data'] = Func::mailingPocet($id_mailing);
} else {
    $json_result['result'] = 0;
}
/*
 * result 0 = no code
 * result 1 = valid code
 * result 2 = invalid code
 * 
 */
echo json_encode($json_result);
?>