<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$filters = "";

$data = array();
foreach ($_POST as $k => $v) {
    //Func::Log($k . ">>>" . $v);
    if ($k == "filters") {
        $filters = $v;
    } else {
        $data[$k] = Sql::get()->escape_string($v);
    }
}
foreach ($_GET as $k => $v) {
    //Func::Log($k . ">>>" . $v);
    if ($k == "filters") {
        $filters = $v;
    } else {
        $data[$k] = Sql::get()->escape_string($v);
    }
}
$full = 0;
if (isset($data["full"])) {
    if ($data["full"] != "") {
        $full = intval($data["full"]);
        if ($full < 0) {
            $full = 0;
        }
    }
}
$json_result = array();
if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $json_result['result'] = "1";

    //role
    $q = "SELECT 
            id_role, 
            popisek_role 
            
          FROM 
            sys_tab__role 
          
          WHERE 
            id_role IN (SELECT id_role FROM `sys_vaz__uzivatel__role` WHERE id_uzivatel=" . $Auth->idUzivatel . " AND je_aktivni=1 AND je_systemovy=0) 
              
          ORDER BY popisek_role ASC";
    $json_result['roles'] = Sql::get()->poleFullAll($q);





    //zakladni udaje o uzivateli
    $q = "SELECT 
            STU.id_uzivatel, 
            STU.nazev_uzivatel, 
            STU.login_uzivatel, 
            DATE_FORMAT(STU.datum_posledni_prihlaseni_uzivatel,'%d.%m.%y %T') as datum_posledni_prihlaseni_uzivatel
            
          
          FROM sys_tab__uzivatel STU
          
          
          WHERE 
              STU.id_uzivatel =" . $Auth->idUzivatel . " AND 
              STU.je_aktivni=1 AND 
              STU.je_systemovy=0";
    $json_result['data'] = Sql::get()->poleFull($q);
    if ($full == 1) {
        //zakladni udaje zakazkach
        $q = "SELECT 
            TZ.cislo_zakazka,
            TZ.rok_zakazka,
            TZ.popis_zakazka,
            TK.nazev_klient,
            TKU.ku_nazev,
            IFNULL(STU.nazev_uzivatel,'') as uzivatel,
            IFNULL(STU.telefon_uzivatel,'') as inicialy
          
          FROM tab__zakazka TZ
          LEFT JOIN tab__klient TK ON TK.id_klient = TZ.id_klient
          LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi=TZ.id_katastralni_uzemi_zakazka
          LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel=TZ.id_uzivatel
          WHERE 
              TZ.id_stav_zakazka=1 AND
              TZ.je_aktivni=1 AND 
              TZ.je_systemovy=0
              
          ORDER BY
            TZ.cislo_zakazka DESC";
        $json_result['zalozene'] = Sql::get()->poleFullAll($q);

        $q = "SELECT 
            TZ.cislo_zakazka,
            TZ.rok_zakazka,
            TZ.popis_zakazka,
            TK.nazev_klient,
            TKU.ku_nazev,
            IFNULL(STU.nazev_uzivatel,'') as uzivatel,
            IFNULL(STU.telefon_uzivatel,'') as inicialy
          
          FROM tab__zakazka TZ
          LEFT JOIN tab__klient TK ON TK.id_klient = TZ.id_klient
          LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi=TZ.id_katastralni_uzemi_zakazka
          LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel=TZ.id_uzivatel

          WHERE 
              TZ.id_stav_zakazka=2 AND
              TZ.je_aktivni=1 AND 
              TZ.je_systemovy=0
              
          ORDER BY
            TZ.cislo_zakazka DESC";
        $json_result['ke_zmereni'] = Sql::get()->poleFullAll($q);

        $q = "SELECT 
            TZ.cislo_zakazka,
            TZ.rok_zakazka,
            TZ.popis_zakazka,
            TK.nazev_klient,
            TKU.ku_nazev,
            IFNULL(STU.nazev_uzivatel,'') as uzivatel,
            IFNULL(STU.telefon_uzivatel,'') as inicialy
          
          FROM tab__zakazka TZ
          LEFT JOIN tab__klient TK ON TK.id_klient = TZ.id_klient
          LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi=TZ.id_katastralni_uzemi_zakazka
           LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel=TZ.id_uzivatel
          WHERE 
              TZ.id_stav_zakazka=4 AND
              TZ.je_aktivni=1 AND 
              TZ.je_systemovy=0
              
          ORDER BY
            TZ.cislo_zakazka DESC";
        $json_result['na_katastru'] = Sql::get()->poleFullAll($q);

        $q = "SELECT 
            TZ.cislo_zakazka,
            TZ.rok_zakazka,
            TZ.popis_zakazka,
            TK.nazev_klient,
            TKU.ku_nazev,
            IFNULL(STU.nazev_uzivatel,'') as uzivatel,
            IFNULL(STU.telefon_uzivatel,'') as inicialy
          
          FROM tab__zakazka TZ
          LEFT JOIN tab__klient TK ON TK.id_klient = TZ.id_klient
          LEFT JOIN tab__katastralni_uzemi TKU ON TKU.id_katastralni_uzemi=TZ.id_katastralni_uzemi_zakazka
         LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel=TZ.id_uzivatel
          WHERE 
              TZ.id_stav_zakazka=7 AND
              TZ.je_aktivni=1 AND 
              TZ.je_systemovy=0
              
          ORDER BY
            TZ.cislo_zakazka DESC";
        $json_result['cekajici'] = Sql::get()->poleFullAll($q);

        $q = "SELECT 
                TZ.id_stav_zakazka,
                count(TZ.id_stav_zakazka) as pocet
          FROM tab__zakazka TZ
          
          
          WHERE 
              
              TZ.je_aktivni=1 AND 
              TZ.je_systemovy=0
           GROUP BY TZ.id_stav_zakazka";
        $json_result['pocty_zakazek'] = Sql::get()->poleFullAll($q);
        
        $q = "SELECT 
                        TVZ.id_autor_vzkaznik,
                        STU.nazev_uzivatel
                  FROM tab__vzkaznik TVZ
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TVZ.id_autor_vzkaznik AND STU.je_aktivni=1 AND STU.je_systemovy=0
                  
                  WHERE 
                        TVZ.je_aktivni=1 AND TVZ.je_systemovy=0 and (TVZ.datum_vzkaznik_od < NOW()) AND (TVZ.datum_vzkaznik_do > NOW())
                        AND TVZ.je_dovolena=0
                  GROUP BY TVZ.id_autor_vzkaznik";
        $json_result['vzkaznikIds'] = Sql::get()->poleFullAll($q);
        $q = "SELECT 
                        TVZ.id_vzkaznik AS id,
                        TVZ.popis_vzkaznik,
                        DATE_FORMAT(TVZ.datum_vzkaznik_od,'%d.%m.%Y') as datum_vzkaznik_od,
                        DATE_FORMAT(TVZ.datum_vzkaznik_do,'%d.%m.%Y') as datum_vzkaznik_do,
                        TVZ.id_autor_vzkaznik,
                        STU.nazev_uzivatel,
                        TVZ.je_dovolena  
                        
                       
                  FROM tab__vzkaznik TVZ
                  LEFT JOIN sys_tab__uzivatel STU ON STU.id_uzivatel = TVZ.id_autor_vzkaznik AND STU.je_aktivni=1 AND STU.je_systemovy=0
                  
                  WHERE 
                        TVZ.je_aktivni=1 AND TVZ.je_systemovy=0 and (TVZ.datum_vzkaznik_od < NOW()) AND (TVZ.datum_vzkaznik_do > NOW())
                  
                  ORDER BY TVZ.id_autor_vzkaznik,TVZ.datum_vzkaznik_do ASC";
        $json_result['vzkaznik'] = Sql::get()->poleFullAll($q);
    }
} else {
    $json_result['result'] = "-1";
}
echo json_encode($json_result);
?>
