<?php
include "../autoload.php";
Func::zapisParametr("rezim","prezentace");

$pocet = intval($_POST["pocet"]);
$idSortiment = intval($_POST["id_sortiment"]);
$akce = $_POST["akce"];
$callback = $_POST["callback"];

if($idSortiment > 0 && strlen($callback) > 0 && strlen($akce) > 0) {
    $kosik = new Kosik();
    
    if($kosik->aktualizovat($akce, $pocet, $idSortiment)) {
        $navrat = "OK";
    } else {
        $navrat = "ERROR";
    }
} else {
    $navrat = "ERROR";
}

header("Location: $callback?action=addToBasket&result=$navrat&id_sortiment=$idSortiment");
