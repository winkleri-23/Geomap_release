<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {

    $je_admin = Security::checkSecurityByAdminId($Auth->idUzivatel);
    if ($je_admin == '1') {
        echo "ADMIN OK<br/>";
        $q = "SELECT * FROM tab__overeni_pracovni WHERE je_aktivni=1 order by rok_overeni ASC, cislo_overeni ASC";
        $pole = Sql::get()->pole($q);
        foreach ($pole as &$zaznam) {

            $id_zakazka = $zaznam['id_zakazka'];
            $cislo_overeni = $zaznam['cislo_overeni'];
            $rok_overeni = $zaznam['rok_overeni'];
            $datum_overeni = $zaznam['datum_overeni'];
            $popis_overeni = $zaznam['popis_overeni'];
            $id_uzivatel_zpracovatel = $zaznam['id_uzivatel_zpracovatel'];
            $id_katastralni_uzemi_overeni = $zaznam['id_katastralni_uzemi_overeni'];
            $interni_poznamka_overeni = $zaznam['interni_poznamka_overeni'];
            $pocet_vytisku = $zaznam['pocet_vytisku'];
            $id_typ_overeni = $zaznam['id_typ_overeni'];

            echo "c: " . $cislo_overeni . "/" . $rok_overeni . "<br/>";

            //ciselna rada
            if ($id_typ_overeni == '1') {
                $q = "SELECT id_ciselna_rada from tab__ciselna_rada WHERE id_typ_ciselna_rada=2 AND rok_ciselna_rada=" . $rok_overeni . " AND je_uzavrena_ciselna_rada=0 LIMIT 1";
            } else {
                $q = "SELECT id_ciselna_rada from tab__ciselna_rada WHERE id_typ_ciselna_rada=3 AND rok_ciselna_rada=" . $rok_overeni . " AND je_uzavrena_ciselna_rada=0 LIMIT 1";
            }
            $id_ciselna_rada = Sql::get()->hodnota($q);

            //jdeme na OV

            $q = "INSERT INTO tab__overeni (id_ciselna_rada,cislo_overeni,rok_overeni,datum_overeni,popis_overeni,id_uzivatel_zpracovatel,id_katastralni_uzemi_overeni,interni_poznamka_overeni,pocet_vytisku,id_typ_overeni)" .
                    "VALUES (" . $id_ciselna_rada . "," . $cislo_overeni . "," . $rok_overeni . ",'" . $datum_overeni . "','" . $popis_overeni . "'," . $id_uzivatel_zpracovatel . "," . $id_katastralni_uzemi_overeni . ",'" . $interni_poznamka_overeni . "'," . $pocet_vytisku . "," . $id_typ_overeni . ")";

            $hodnota = Sql::get()->update($q);
            $hodnota_id = Sql::get()->insert_id;
            if ($hodnota_id == "0") {
                Func::Log($q);
            }
            echo " - OVERENI new id:" . $hodnota_id . "<br/>";
        }
    }
} else {

    echo "SECURITY NENE";
}