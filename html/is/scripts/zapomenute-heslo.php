<?php
include '../autoload.php';

try {
    $callback = $_POST["callback"];
    $verifikace = new VerifikaceZmenyHesla;
    if(isset($_POST["e_mail_uzivatel"], $_POST["zmena_hesla"])) {
        if($verifikace->odesli($_POST["e_mail_uzivatel"])) {
            $navrat = "OK";
        } else {
            $navrat = "CHYBA";
        }
    }
} catch(Exception $e) {
    $zprava = $e->getMessage();
    $navrat = "CHYBA";
}

Func::zapisCookie("navrat", $navrat);
header("Location: " . $callback);
