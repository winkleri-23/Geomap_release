<?php

include "../autoload.php";
Func::zapisParametr("rezim","prezentace");

$Auth = new Auth;

if(isset($_GET["id"]) && intval($Auth->idUzivatel) > 0)
{
    $idTemaDiskuze = intval($_GET["id"]);
    $uri = Sql::get()->hodnota("
    SELECT
        CONCAT(
            '/', CJA.kod_jazyk,
            TST.cesta_stranka,
            IFNULL(CONCAT(TCL.nazev_pro_uri_clanek,'/'),''),
            IFNULL(CONCAT(TSO.nazev_pro_uri_sortiment,'/'),'')
        ) as cesta
    FROM
        tab__tema_diskuze TTEDI
        LEFT OUTER JOIN tab__clanek TCL ON TCL.id_tema_diskuze = TTEDI.id_tema_diskuze
        LEFT OUTER JOIN tab__sortiment TSO ON TSO.id_tema_diskuze = TTEDI.id_tema_diskuze
        LEFT OUTER JOIN vaz__stranka__sortiment VSTSO ON VSTSO.id_sortiment = TSO.id_sortiment
        LEFT OUTER JOIN tab__stranka TST ON (
            TST.id_tema_diskuze = TTEDI.id_tema_diskuze
            OR TST.id_stranka = TCL.id_stranka
            OR TST.id_stranka = VSTSO.id_stranka
        )
        LEFT OUTER JOIN cis__jazyk CJA ON CJA.id_jazyk = TST.id_jazyk
    WHERE
        TTEDI.id_tema_diskuze = " . $idTemaDiskuze . "
    ORDER BY
        LENGTH(TST.cesta_stranka)
    LIMIT 1
    ");
    
    echo $uri;
}
