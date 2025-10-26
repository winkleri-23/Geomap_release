<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";
Func::zapisParametr("rezim", "prezentace");
$json_result = array();
$json_result_data = array();

$q = "SELECT 
            TSO.datum_udalosti,
            TSOP.nazev_sortiment_preklad
        FROM
            tab__sortiment TSO
                LEFT JOIN tab__sortiment_preklad TSOP ON TSOP.id_sortiment=TSO.id_sortiment
        WHERE
            (TSO.je_aktivni = 1) AND (TSO.id_sortiment!=209)
                
                AND (TSO.je_publikovano_sortiment = 1)
                AND (TSO.datum_udalosti > NOW())
                AND (TSO.id_sortiment IN (SELECT 
                    id_sortiment
                FROM
                    tab__sortiment_preklad
                WHERE
                    id_stranka = 20))
        ORDER BY TSO.datum_udalosti ASC LIMIT 1";
$json_result['data'] = Sql::get()->poleFull($q);
//$json_result['datacounter'] =
//--AND (TSO.je_zobrazeno_seznam_akci = 1) 

$enddate = Sql::get()->hodnota("SELECT TSO.datum_udalosti FROM tab__sortiment TSO WHERE
            (TSO.je_aktivni = 1)  AND (TSO.id_sortiment!=209)
                
                AND (TSO.je_publikovano_sortiment = 1)
                AND (TSO.datum_udalosti > NOW())
                AND (TSO.id_sortiment IN (SELECT 
                    id_sortiment
                FROM
                    tab__sortiment_preklad
                WHERE
                    id_stranka = 20))
        ORDER BY TSO.datum_udalosti ASC LIMIT 1");
//$startdate = (new DateTime())->format('Y-m-d H:i:s');
if ($json_result['data'].length>0){
  $startdate = new DateTime();
  $startdate = $startdate->format('Y-m-d H:i:s');
  $diff = strtotime($enddate) - strtotime($startdate);
  
  // immediately convert to days
  $temp = $diff / 86400; // 60 sec/min*60 min/hr*24 hr/day=86400 sec/day
  // days
  $days = floor($temp);
  $json_result_data['days']=$days;
  $temp = 24 * ($temp - $days);
  // hours
  $hours = floor($temp);
  $json_result_data['hours']=$hours;
  $temp = 60 * ($temp - $hours);
  // minutes
  $minutes = floor($temp);
  $json_result_data['minutes']=$minutes;
  $temp = 60 * ($temp - $minutes);
  // seconds
  $seconds = floor($temp);
  $json_result_data['second']=$seconds;
  
  //echo "Result: {$days}d {$hours}h {$minutes}m {$seconds}s<br/>\n";
  $json_result['counter']=$json_result_data;
}
echo json_encode($json_result);
