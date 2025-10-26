<?php

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');
$json_result = array();
$data = array();
foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}

if (isset($data['id'])) {
    $Auth = new Auth;

    if ($Auth->idUzivatel > 0) {
        $id_stranka = intval($data['id']);
        $q = "  SELECT 
                    TVODO.id_vodoznak, 
                    TVODO.nazev_vodoznak, 
                    TST.id_vodoznak as id_stranka_vodoznak
                FROM
                    tab__vodoznak TVODO
                LEFT JOIN tab__stranka TST ON TST.id_stranka=19 AND TST.id_vodoznak=TVODO.id_vodoznak AND TST.je_aktivni=1
                WHERE
                    TVODO.je_aktivni = 1";
        $json_result['vodoznak'] = Sql::get()->poleFullAll($q);
    } else {
        $json_result['result'] = '-1';
    }
} else {
    $json_result['result'] = '0';
}
echo json_encode($json_result);
