<?

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');
$id_termin_aktivity = isset($_GET['id_termin_aktivity']) ? intval($_GET['id_termin_aktivity']) : 0;
$interval = isset($_GET['interval']) ? $_GET['interval'] : 0;
$datumOd = isset($_GET['od']) ? $_GET['od'] : 0;
$datumDo = isset($_GET['do']) ? $_GET['do'] : 0;
$Auth = new Auth();
if ($Auth->idUzivatel > 0) {


    $idUzivatel = $Auth->idUzivatel;

    header('Content-type: text/plain; charset=utf-8');

    try {
        if ($id_termin_aktivity == 0)
            throw new Exception('Chyba_Rezervace');

        if (!preg_match("/(tyden|mesic|neopakovat)/", $interval))
            throw new Exception('Chyba_Interval');
        if (!preg_match("/\d{2}\.\d{2}\.\d{4}/", $datumOd))
            throw new Exception('Chyba_DatumOd');
        if (!preg_match("/\d{2}\.\d{2}\.\d{4}/", $datumDo))
            throw new Exception('Chyba_DatumDo');
        if ($idUzivatel == 0)
            throw new Exception('Chyba_Uzivatel');

        preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumOd, $m);
        list($datumOd, $den, $mesic, $rok) = $m;
        //echo "stamp od -> den:".$den."mesic:".$mesic."rok:".$rok;
        $stampOd = mktime(null, null, null, intval($mesic), intval($den), intval($rok));

        preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumDo, $m);
        list($datumDo, $den, $mesic, $rok) = $m;
        $stampDo = mktime(null, null, null, intval($mesic), intval($den), intval($rok));

        $SQLInterval = $interval == 'mesic' ? 'MONTH' :
                ($interval == 'tyden' ? 'WEEK' : false);

        if ($SQLInterval) {
            $SQLDatumOd = "DATE_ADD(datum_konani, INTERVAL %s $SQLInterval)";
            $SQLDatumUzavreni = "DATE_ADD(datum_uzavreni_rezervace, INTERVAL %s $SQLInterval)";
            $opakovat = true;
        } else {
            $SQLDatumOd = "CONCAT('" . date('Y-m-d', $stampOd) . "',' ',DATE_FORMAT(datum_konani,'%%H:%%i:00'))";
            $SQLDatumUzavreni = "CONCAT('" . date('Y-m-d', $stampOd) . "',' ',DATE_FORMAT(datum_uzavreni_rezervace,'%%H:%%i:00'))";
            $opakovat = true;
        }

        preg_match("/^(\d{2})\.(\d{2})\.(\d{4})$/", $datumOd, $m);
        list($datumOd, $den, $mesic, $rok) = $m;

        $q = "
    INSERT INTO tab__termin_aktivity (
        id_typ_aktivity,
        datum_konani,
        nazev_termin,
        datum_uzavreni_rezervace,
        hodina_uzavreni_rezervace,
        cas_konani,
        id_uzivatel_vlozeno,
        datum_vlozeno,
        je_aktivni,         
        je_systemovy
    )
    ";

        $i = 1;
        $stampAkt = $stampOd;
        
        while ($stampAkt <= $stampDo && $opakovat) {
            
            if ($i > 1)
                $q .= "\n\nUNION\n\n";

            $q .= "
        SELECT
          id_typ_aktivity,
          " . sprintf($SQLDatumOd, $i) . ",
          nazev_termin,
          " . sprintf($SQLDatumUzavreni, $i) . ",
          hodina_uzavreni_rezervace,
          cas_konani,
          $idUzivatel,
          NOW(),
          TTA.je_aktivni,         
          TTA.je_systemovy
            
        FROM
            tab__termin_aktivity TTA

        WHERE
            id_termin_aktivity = " . $id_termin_aktivity . "
            
        ";

            $i++;

            if ($interval == 'tyden')
                $stampAkt = mktime(null, null, null, intval($mesic), intval($den) + $i * 7, intval($rok));
            elseif ($interval == 'mesic')
                $stampAkt = mktime(null, null, null, intval($mesic) + $i, intval($den), intval($rok));
            elseif ($interval == 'neopakovat')
                $stampAkt = mktime(null, null, null, intval($mesic), intval($den), intval($rok));

            if (empty($SQLInterval)) {
                $opakovat = false;
            }
        }
        //echo $q;
        if (Sql::get()->query($q))
            echo json_encode('OK');
        else
            echo json_encode('Chyba_Vkladani');
        
    } catch (Exception $e) {
        echo json_encode($e->getMessage());
    }
}