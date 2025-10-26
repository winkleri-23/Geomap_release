<?php
error_reporting(E_ALL);
include "../includes/globalni-funkce.php";
include "../includes/class-config.php";
include "../includes/class-mysql.php";

$idRezervace = isset($_GET['id']) ? intval($_GET['id']) : 0;

$GLOBALS["global_config"] = new config();
$sql = new mysql();
header('Content-type: text/plain; charset=utf-8');
try {
    if(!$idRezervace) throw new Exception('Chyba_ID');
    $navrat = array();

    // Seznam objektu
    $q = "  SELECT  OB.id_objekt,
                    OB.nazev_objekt,
                    MAX(CASE WHEN RE.id_rezervace = $idRezervace THEN 1 ELSE 0 END) as je_aktualni
            FROM    objekt OB
                    LEFT OUTER JOIN rezervace RE ON RE.id_objekt = OB.id_objekt AND RE.je_aktivni = 1
            WHERE   OB.je_aktivni = 1
            GROUP BY
                    OB.id_objekt,
                    OB.nazev_objekt
    ";
    $sql->dotaz($q);
    $navrat['objekt'] = $sql->dotaz2array();
    
    $q = "  SELECT  DATE_FORMAT(RE.datum_od_rezervace, '%d.%m.%Y') as datumOd,
                    DATE_FORMAT(RE.datum_do_rezervace, '%d.%m.%Y') as datumDo
            FROM    rezervace RE
            WHERE   RE.id_rezervace = $idRezervace
    ";
    $sql->dotaz($q);
    $navrat['rezervace'] = $sql->dotaz2array(true);
    
    echo json_encode($navrat);
} catch(Exception $e) {
    echo json_encode($e->getMessage());
}
