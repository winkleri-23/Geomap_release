<?php
include '../autoload.php';

$verifikace = new VerifikaceEmailu;

if(isset($_GET["email"], $_GET["kod"])) {
    $callback = "http://" . $_SERVER["SERVER_NAME"] . "/";
    if($verifikace->over($_GET["email"], $_GET["kod"])) {
        $navrat = "OK";
        $zprava = "Verifikace proběhla úspěšně. Nyní se můžete přihlásit.";
    } else {
        $navrat = "CHYBA";
        $zprava = "Verifikace e-mailu nebyla úspěšná. Kontaktujte prosím administrátora.";
    }
}
elseif(isset($_POST["znovuzaslani"], $_POST["e_mail_uzivatel"])) {
    $callback = $_POST["callback"];
    if($verifikace->zaslatZnovu($_POST["e_mail_uzivatel"])) {
        $navrat = "OK";
    } else {
        $navrat = "CHYBA";
    }
    $zprava = $navrat;
}

if(intval(isset($_GET["ajax"])) === 1) {
    echo json_encode($navrat);
} else {
    Func::zapisCookie("zprava", $zprava);
    header("Location: " . $callback);
}
