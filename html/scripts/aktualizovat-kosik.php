<?php

include "../autoload.php";
Func::zapisParametr("rezim", "prezentace");
$data = array();

foreach ($_POST as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);
foreach ($_GET as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);

$navrat = '';
//$pocet = intval($_POST["sp"]);
$pocet = "";
if (isset($data["sp"])) {
    if ($data["sp"] != "") {
        $pocet = intval($data["sp"]);
        if ($pocet < 0) {
            $navrat = 'ERROR';
        }
    }
}
if (($pocet == 0) && ($data["sp"] != '0')) {
    $navrat = 'ERROR';
}
$idSortiment = intval($_POST["si"]);
$akce = $_POST["akce"];
$callback = $_POST["c"];

if (Nastaveni::DEBUG) {
    Func::Log("aktualizovat-kosik.php, idSortiment=" . $idSortiment . ", callback=" . $callback . ", akce=" . $akce);
}
$pocet_original = 0;
$u = "";
if ($navrat == '') {
    if ($idSortiment > 0 && strlen($callback) > 0 && strlen($akce) > 0) {
        $kosik = new Kosik();
        $pocet_original = $kosik->pocetKusu($idSortiment);
        if ($kosik->aktualizovat($akce, $pocet, $idSortiment)) {
            $navrat = "OK";
        } else {
            $navrat = "ERROR";
        }
        if ($pocet != $kosik->pocetKusu($idSortiment)) {
            $u = "np";
        }
        $pocet = $kosik->pocetKusu($idSortiment);
        if ($pocet == '') {
            $pocet = 0;
        }

        $pocet_original = $kosik->pocetKusu($idSortiment) - $pocet_original;
    } else {
        $navrat = "ERROR";
    }
}
if (Nastaveni::DEBUG) {
    Func::Log("aktualizovat-kosik.php, navrat=" . $navrat);
}

header("Location: $callback?action=$akce&r=$navrat&si=$idSortiment&sp=$pocet&spo=$pocet_original&u=$u");
