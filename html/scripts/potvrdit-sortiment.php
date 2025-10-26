<?php

header("Content-type: text/html;charset=utf-8");
include '../autoload.php';
$zprava = '';
try {
    $verifikace = new VerifikaceZaslaniSortimentu;
    if (isset($_GET["kod"], $_GET["id"])) {

        $verifikace->kod = $_GET["kod"];
        $verifikace->id_objednavka = $_GET["id"];
        if ($verifikace->over()) {
            $zprava = $verifikace->potvrdit();
        } else {
            $zprava = 'Bohužel se nepodařilo ověřit tento bezpečnostní kód, je možné, že je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny.';
        }
    } else {
        $zprava = 'Bohužel se nepodařilo ověřit tento bezpečnostní kód, nebyl totiž zadán. Žádné změny nebyly provedeny.';
    }
} catch (Exception $e) {

    $zprava = 'Bohužel se nepodařilo ověřit tento bezpečnostní kód, došlo k systémové chybě. Žádné změny ve stavu objednávky nebyly provedeny.';
}
echo '<html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /><title>Verifikace zaslání sortimentu z objednávky</title></head><body style="background-color:silver;"><div style="background-color:white;padding:30px;width:400px;height:200px;border:3px solid black;border-radius:10px;color:black;font-family:Verdana;font-size:20px;font-weight:100;text-align:center;margin:100px auto 0px auto;">' . $zprava . '</div></body></html>';
