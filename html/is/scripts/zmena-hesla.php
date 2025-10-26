<?php
include '../autoload.php';

try {
    $callback = $_POST["callback"];
    $verifikace = new VerifikaceZmenyHesla;
    if(isset($_GET["kod"], $_GET["email"])) {
        $verifikace->login = $_GET["email"];
        $verifikace->vrat();
        Func::zapisCookie("zmena_hesla",array("login" => $verifikace->login, "kod" => $verifikace->kod));
        $navrat = "OK";
    }
} catch(Exception $e) {
    $zprava = $e->getMessage();
    $navrat = "CHYBA";
}

Func::zapisCookie("navrat", $navrat);
header("Location: http://" . $_SERVER["SERVER_NAME"] . "/cs/?navrat=" . $navrat . "&kod=" . $verifikace->kod . "&email=" . $verifikace->login);
