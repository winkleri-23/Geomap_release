<?php

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');

if (isset($_GET['id'])) {
    $Auth = new Auth;

    if ($Auth->idUzivatel > 0) {
        $id_sortiment = intval($_GET['id']);
        $q = "  SELECT * FROM (SELECT 
                    TSO.id_sortiment, TSO.nazev_sortiment,DATE_FORMAT(TSO.datum_udalosti,'%d.%m.%Y') as datum_udalosti,TSO.datum_udalosti>NOW() as future
                FROM
                    tab__sortiment TSO
                WHERE
                    TSO.id_sortiment IN (SELECT 
                            id_sortiment
                        FROM
                            tab__objednavka
                        WHERE
                            je_aktivni = 1) AND
                 TSO.datum_udalosti > NOW()
                ORDER BY TSO.datum_udalosti ASC) as a

                UNION 
                SELECT * FROM 
                (SELECT 
                    TSO1.id_sortiment, TSO1.nazev_sortiment,DATE_FORMAT(TSO1.datum_udalosti,'%d.%m.%Y') as datum_udalosti,TSO1.datum_udalosti>NOW() as future
                FROM
                    tab__sortiment TSO1
                WHERE
                    TSO1.id_sortiment IN (SELECT 
                            id_sortiment
                        FROM
                            tab__objednavka
                        WHERE
                            je_aktivni = 1) AND
                 TSO1.datum_udalosti < NOW()
                ORDER BY TSO1.datum_udalosti DESC) as b
        ";
        $jsonArray['sortiment'] = Sql::get()->poleFullAll($q);
        $q="SELECT 
                CSO.id_stav_objednavka,
                    STPJV.hodnota_preklad_jazykova_varianta
            FROM
                cis__stav_objednavka CSO
                    LEFT JOIN
                sys_tab__preklad STP ON STP.nazev_preklad = CSO.nazev_stav_objednavka
                    LEFT JOIN
                sys_tab__preklad_jazykova_varianta STPJV ON STPJV.id_preklad = STP.id_preklad
                    AND STPJV.id_jazyk = 1
            GROUP BY CSO.id_stav_objednavka";
        $jsonArray['stav'] = Sql::get()->poleFullAll($q);
        $q="SELECT 
                id_sortiment_platba_dodavka,
                nazev_sortiment_platba_dodavka 
            FROM tab__sortiment_platba_dodavka
                WHERE je_aktivni=1";
        $jsonArray['doprava'] = Sql::get()->poleFullAll($q);
        echo json_encode($jsonArray);
    } else {
        echo json_encode(array('vysledek' => 'CHYBA_UZIVATELE'));
    }
} else {
    echo json_encode(array('vysledek' => 'CHYBA_PARAMETRU'));
}
