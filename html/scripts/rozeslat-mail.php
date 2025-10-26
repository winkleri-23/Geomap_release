<?php

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');

$data = array();

foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}

$Auth = new Auth;
$result = '';
if (intval($Auth->idUzivatel) > 0) {

    $id_mailing = Func::zpracujParametr($data, 'id_mailing', '', 'int_single');
    $dialogKomu = Func::zpracujParametr($data, 'dialogKomu', '', 'string_single');

    if (Nastaveni::DEBUG) {
        Func::Log("rozeslat-mail.php, zakaznik_dialogKomu=" . $dialogKomu);
    }

    if ($id_mailing > 0 && $dialogKomu != '') {
        $r = intval(Func::odesliMailing($id_mailing, $dialogKomu));
        if ($r == 1) {
            $result.='Zasláno bez problémů na adresu: ' . $dialogKomu . ' ';
        } else {
            $result.='Problém při zasílání na adresu: ' . $dialogKomu . ', chyba:' . $e->getMessage() . ' ';
        }
    }
} else {
    $result.='CHYBNE_PARAMETRY';
}
echo $result;
