<?php

header("Content-type: text/javascript;charset=utf-8");
header('pragma: no-cache');
header('expires: 0'); // i.e. contents have already expired

include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$result = "var link_list_array  = new Array(";

if ($Auth->idUzivatel > 0) {





    $q = "SELECT 
                TDO.nazev_dokument, SSO.filename_soubor
            FROM
                sys_tab__soubor SSO
                    INNER JOIN
                tab__dokument TDO ON (TDO.id_soubor_dokument = SSO.id_soubor
                    AND TDO.je_aktivni = 1)
                    
            WHERE
                TDO.je_aktivni = 1
                    AND TDO.je_systemovy = 0
            ORDER BY TDO.id_dokument DESC";
    $pole_dokumenty = Sql::get()->pole($q);
    $countDoc=0;
    foreach ($pole_dokumenty as &$dokument) {
        $countDoc++;
        //$id_dokument = $dokument['id_dokument'];
        $nazev_dokument = str_replace('"', '\"', $dokument['nazev_dokument']);
        $filename_soubor = $dokument['filename_soubor'];
        //$datum = $dokument['datum'];
        //$nazev_uzivatel = $dokument['nazev_uzivatel'];
        //Func::Log("id:" . $id_dokument . ", nazev:" . $nazev_dokument);
        $result.='{title: \'' . $nazev_dokument . '\', value: \'/upload/soubor/original/'. $filename_soubor . '\'},';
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