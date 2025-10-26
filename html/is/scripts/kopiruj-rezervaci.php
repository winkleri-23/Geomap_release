<?
error_reporting(E_ALL);
include "../includes/globalni-funkce.php";
include "../includes/class-config.php";
include "../includes/class-mysql.php";
include "../includes/class-opravneni.php";

$rezervace   = isset($_GET['rezervace'])? intval($_GET['rezervace']) : 0;
$objekt      = isset($_GET['objekt'])   ? intval($_GET['objekt'])    : 0;
$interval    = isset($_GET['interval']) ? $_GET['interval']          : 0;
$datumOd     = isset($_GET['od'])       ? $_GET['od']                : 0;
$datumDo     = isset($_GET['do'])       ? $_GET['do']                : 0;

$GLOBALS["global_config"] = new config();
$sql = new mysql();
$opravneni = new opravneni();
$idUzivatel = intval(unserialize(stripslashes($_COOKIE["id_uzivatel"])));

header('Content-type: text/plain; charset=utf-8');

try {
    if($rezervace == 0)
        throw new Exception('Chyba_Rezervace');
    if($objekt == 0)
        throw new Exception('Chyba_Objekt');
    if(!preg_match("/(tyden|mesic|neopakovat)/", $interval))
        throw new Exception('Chyba_Interval');
    if(!preg_match("/\d{2}\.\d{2}\.\d{4}/", $datumOd))
        throw new Exception('Chyba_DatumOd');
    if(!preg_match("/\d{2}\.\d{2}\.\d{4}/", $datumDo))
        throw new Exception('Chyba_DatumDo');
    if($idUzivatel == 0)
        throw new Exception('Chyba_Uzivatel');

    preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumOd, $m);
    list($datumOd, $den, $mesic, $rok) = $m;
    $stampOd = mktime(null, null, null, intval($mesic), intval($den), intval($rok));

    preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumDo, $m);
    list($datumDo, $den, $mesic, $rok) = $m;
    $stampDo = mktime(null, null, null, intval($mesic), intval($den), intval($rok));

    $SQLInterval = $interval == 'mesic' ? 'MONTH' :
                  ($interval == 'tyden' ? 'WEEK'  : false);

    if($SQLInterval) {
        $SQLDatumOd = "DATE_ADD(datum_od_rezervace, INTERVAL %s $SQLInterval)";
        $SQLDatumDo = "DATE_ADD(datum_do_rezervace, INTERVAL %s $SQLInterval)";
        $opakovat = true;
    } else {
        $SQLDatumOd = "CONCAT('" . date('Y-m-d', $stampOd) . "',' ',DATE_FORMAT(datum_od_rezervace,'%%H:%%i:00'))";
        $SQLDatumDo = "CONCAT('" . date('Y-m-d', $stampDo) . "',' ',DATE_FORMAT(datum_do_rezervace,'%%H:%%i:00'))";
        $opakovat = true;
    }
    
    preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumOd, $m);
    list($datumOd, $den, $mesic, $rok) = $m;

    $q = "
    INSERT INTO rezervace (
        id_objekt,          id_stav_rezervace,          nazev_objekt,       nazev_rezervace,    je_samoobsluha,
        ulice_rezervace,    mesto_rezervace,            psc_rezervace,      ic_rc_rezervace,
        jmeno_rezervace,    telefon_rezervace,          e_mail_rezervace,   datum_od_rezervace,
        datum_do_rezervace, pocet_osob_rezervace,       poznamka_rezervace, id_typ_rezervace,
        cena_rezervace,     poznamka_spravce_rezervace, id_uzivatel_vlozeno,datum_vlozeno,
        id_uzivatel_zmena,  datum_zmena,                je_aktivni,         je_systemovy
    )
    ";
    
    $i = 0;
    $stampAkt = $stampOd;
    while ($stampAkt <= $stampDo && $opakovat) {
        if($i > 0) $q .= "\n\nUNION\n\n";

        $q .= "
        SELECT
            $objekt,            id_stav_rezervace,          OB.nazev_objekt,    nazev_rezervace,    je_samoobsluha,
            ulice_rezervace,    mesto_rezervace,            psc_rezervace,      ic_rc_rezervace,
            jmeno_rezervace,    telefon_rezervace,          e_mail_rezervace,   " . sprintf($SQLDatumOd, $i) . ",
            " . sprintf($SQLDatumDo, $i) . ",
                                pocet_osob_rezervace,       poznamka_rezervace, id_typ_rezervace,
            cena_rezervace,     poznamka_spravce_rezervace, $idUzivatel,        NOW(),
            NULL,               NULL,                       RE.je_aktivni,      RE.je_systemovy
        FROM
            rezervace RE
            LEFT OUTER JOIN objekt OB ON OB.id_objekt = $objekt
        WHERE
            id_rezervace = " . $rezervace . "
            AND " . sprintf($SQLDatumOd, $i) . " >= CAST(CONCAT('" . date('Y-m-d',$stampOd) . "',' ',DATE_FORMAT(datum_od_rezervace,'%H:%i:00')) as DATETIME)
            AND " . sprintf($SQLDatumOd, $i) . " <= CAST(CONCAT('" . date('Y-m-d',$stampDo) . "',' ',DATE_FORMAT(datum_do_rezervace,'%H:%i:00')) as DATETIME)
        ";

        $i++;
        
        if($interval == 'tyden')
            $stampAkt = mktime(null, null, null, intval($mesic),    intval($den)+$i*7, intval($rok));
        elseif($interval == 'mesic')
            $stampAkt = mktime(null, null, null, intval($mesic)+$i, intval($den),      intval($rok));
        elseif($interval == 'neopakovat')
            $stampAkt = mktime(null, null, null, intval($mesic),    intval($den),      intval($rok));

        if(empty($SQLInterval)) {
            $opakovat = false;
        }
    }
    
    if($sql->dotaz($q))
        echo json_encode('OK');
    else
        echo json_encode('Chyba_Vkladani');

} catch(Exception $e) {
    echo json_encode($e->getMessage());
}
