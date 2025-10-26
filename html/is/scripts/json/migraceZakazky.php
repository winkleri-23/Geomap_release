<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {

    $je_admin = Security::checkSecurityByAdminId($Auth->idUzivatel);
    if ($je_admin == '1') {
        echo "ADMIN OK<br/>";
        $q = "SELECT * FROM tab__zakazka_pracovni WHERE je_aktivni=1 order by rok_zakazka ASC, cislo_zakazka ASC";
        $pole = Sql::get()->pole($q);
        foreach ($pole as &$zaznam) {

            $id_zakazka = $zaznam['id_zakazka'];
            $cislo_zakazka = $zaznam['cislo_zakazka'];
            $rok_zakazka = $zaznam['rok_zakazka'];
            $popis_zakazka = $zaznam['popis_zakazka'];
            $klient = $zaznam['klient'];
            $klient_ko = $zaznam['klient_ko'];
            $id_ku_nazev = $zaznam['id_ku_nazev'];
            $datum_prijeti_zakazka = $zaznam['datum_prijeti_zakazka'];
            $datum_ukonceni_zakazka = $zaznam['datum_ukonceni_zakazka'];
            $interni_poznamka_zakazka = $zaznam['interni_poznamka_zakazka'];
            $zpmz = $zaznam['zpmz'];
            echo "c: " . $cislo_zakazka . "/" . $rok_zakazka . ", klient:" . $klient . ", KO:" . $klient_ko . "<br/>";

            //check klient
            $q = "SELECT id_klient FROM tab__klient WHERE nazev_klient='" . $klient . "' AND je_aktivni=1 AND je_systemovy=0 LIMIT 1";
            $id_klient = Sql::get()->hodnota($q);
            if (intval($id_klient) > 0) {
                //mame klienta
                echo " - KLIENT mame ID:" . $id_klient . "<br/>";
            } else {
                //zakladame klienta
                $q = "INSERT INTO
                         tab__klient (nazev_klient,je_aktivni,je_systemovy)
                    VALUES ('" . $klient . "',1,0)";
                $hodnota = Sql::get()->update($q);
                $id_klient = Sql::get()->insert_id;
                echo " - KLIENT mame nove ID:" . $id_klient . "<br/>";
            }
            //KO
            if ($klient_ko != '') {
                $q = "SELECT id_klient_kontaktni_osoba FROM tab__klient_kontaktni_osoba WHERE id_klient=" . $id_klient . " AND jmeno_klient_kontaktni_osoba='" . $klient_ko . "' AND je_aktivni=1 AND je_systemovy=0";
                $id_klient_kontaktni_osoba = Sql::get()->hodnota($q);
                if (intval($id_klient_kontaktni_osoba) > 0) {
                    //mame KO
                    echo " - KLIENT KO mame ID:" . $id_klient_kontaktni_osoba . "<br/>";
                } else {
                    $q = "INSERT INTO
                         tab__klient_kontaktni_osoba (jmeno_klient_kontaktni_osoba,id_klient,je_aktivni,je_systemovy)
                    VALUES ('" . $klient_ko . "'," . $id_klient . ",1,0)";
                    $hodnota = Sql::get()->update($q);
                    $id_klient_kontaktni_osoba = Sql::get()->insert_id;
                    echo " - KLIENT KO mame nove ID:" . $id_klient_kontaktni_osoba . "<br/>";
                }
            } else {
                $id_klient_kontaktni_osoba = "NULL";
            }
            //jdeme na ZAK

            $q = "INSERT INTO
                         tab__zakazka (id_stav_zakazka,id_klient,popis_zakazka,id_klient_kontaktni_osoba,pozadovany_termin_zakazka,interni_poznamka_zakazka,zpmz_zakazka,id_katastralni_uzemi_zakazka,cislo_zakazka,rok_zakazka,datum_prijeti_zakazka,je_aktivni,je_systemovy)
                    VALUES (5,'" . $id_klient . "','" . $popis_zakazka . "'," . $id_klient_kontaktni_osoba . ",'" . $datum_ukonceni_zakazka . "','" . $interni_poznamka_zakazka . "','" . $zpmz . "','" . $id_ku_nazev . "','" . $cislo_zakazka . "','" . $rok_zakazka . "','" . $datum_prijeti_zakazka . "',1,0)";

            $hodnota = Sql::get()->update($q);
            $hodnota_id = Sql::get()->insert_id;
            echo " - ZAKAZKA new id:" . $hodnota_id . "<br/>";
        }
    }
} else {

    echo "SECURITY NENE";
}