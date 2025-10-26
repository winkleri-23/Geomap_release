<?php

header("Content-type: text/javascript;charset=utf-8");
header('pragma: no-cache');
header('expires: 0'); // i.e. contents have already expired

include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$result = "var image_list_array   = new Array(";

if ($Auth->idUzivatel > 0) {





    $q = "SELECT 
                TOB.nazev_obrazek, SSO.filename_soubor
            FROM
                sys_tab__soubor SSO
                    INNER JOIN
                tab__obrazek TOB ON (TOB.id_soubor_obrazek = SSO.id_soubor
                    AND TOB.je_aktivni = 1)
                    LEFT JOIN
                sys_tab__uzivatel STU ON STU.id_uzivatel = TOB.id_uzivatel_vlozeno
            WHERE
                TOB.je_aktivni = 1
                    AND TOB.je_systemovy = 0
            ORDER BY TOB.id_obrazek DESC";
    
    $pole_dokumenty = Sql::get()->pole($q);
    $countDoc=0;
    foreach ($pole_dokumenty as &$dokument) {
        $countDoc++;
        $nazev_dokument = str_replace('"', '\"', $dokument['nazev_obrazek']);
        
        $filename_soubor = $dokument['filename_soubor'];
        //Func::Log("id:" . $id_dokument . ", nazev:" . $nazev_dokument);
        $result.='{title: \'' . $nazev_dokument . ' \',value:\'/upload/obrazek/nahled/'. $filename_soubor . '\'},';
    }
    if ($countDoc>0){
      $result = substr($result, 0, strlen($result) - 1);
    }
    $result.=");";
    echo $result;
    //Func::Log($q);
    //$json_result = array();
    //$json_result['mesto_klient'] = Sql::get()->poleFullAllSelect($q);
} else {

    echo $result;
}
?>