<?php

include "../autoload.php";
Func::zapisParametr("rezim", "prezentace");

$callback = @$_POST["c"];
$chyba = array();
$action = "";
$navrat = "";
$odeslat = intval($_POST["odeslat"]);
$noreg = intval($_POST["noreg"]);
$k = ($_POST["k"]);
if (Nastaveni::DEBUG) {
    Func::Log("vlozit-objednavku() k:" . $k);
}
$objednavka = new Objednavka($k);

$chyba = $objednavka->overDataObjednavky($_POST);

if (count($chyba) > 0) {
    $action = "order";
    $navrat = "ERROR";
} elseif ($odeslat == 0) {
    $action = "summary";
} elseif ($odeslat == 1) {

    if ($objednavka->vlozitObjednavku($_POST)) {
        //$objednavka->odeslatPotvrzeni($_POST);

        $kosik = new Kosik();
        $kosik->vymazat();
        $action = "sent";
        $navrat = "OK";
    } else {
        $action = "sent";
        $navrat = "ERROR";
    }
}

Func::zapisCookie("objednavka", $_POST);
Func::zapisCookie("navrat", $chyba);

header("Location: $callback?action=$action&result=$navrat&noreg=$noreg");
