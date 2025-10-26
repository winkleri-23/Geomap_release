<?php

class Objednavka {

    private $Auth = false;
    public $pocetPolozek = 0;
    public $pocetKusu = 0;
    public $celkovaCenaBezDPH = 0;
    public $celkovaCenaSDPH = 0;
    public $kod = false;
    public $idUzivatel = 0;
    public $login = "";
    public $kod_kosik = "";

    public function __construct($k) {
        $this->Auth = new Auth;

        if (intval($this->Auth->idUzivatel) == 0) {
            //throw new Exception();
            $this->idUzivatel = 0;
            $this->login = '';
            $this->kod_kosik = $k;
        } else {

            $this->idUzivatel = $this->Auth->idUzivatel;
            $this->login = $this->Auth->login;
        }
    }

    public function overDataObjednavky($data) {
        $chyba = array();

        if (!preg_match("/.+/", @$data["jmeno_uzivatel"]))
            $chyba[] = "jmeno_uzivatel";

        if (!preg_match("/.+/", @$data["prijmeni_uzivatel"]))
            $chyba[] = "prijmeni_uzivatel";

        if (!preg_match("/[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+/", @$data["email_uzivatel"]))
            $chyba[] = "email_uzivatel";

        if (!preg_match("/([0-9]{8})?/", @$data["ic_firma_uzivatel"]))
            $chyba[] = "ic_firma_uzivatel";

        if (!preg_match("/(CZ[0-9]{8})?/", @$data["dic_firma_uzivatel"]))
            $chyba[] = "dic_firma_uzivatel";

        /* if (!preg_match("/.+/", $data["telefon_uzivatel"]))
          $chyba[] = "telefon_uzivatel"; */

        if (!preg_match("/.+/", @$data["ulice_adresa_uzivatel"]))
            $chyba[] = "ulice_adresa_uzivatel";

        if (!preg_match("/.+/", @$data["obec_adresa_uzivatel"]))
            $chyba[] = "obec_adresa_uzivatel";

        if (!preg_match("/.+/", @$data["cislo_adresa_uzivatel"]))
            $chyba[] = "cislo_adresa_uzivatel";

        if (!preg_match("/[0-9]{3}[ ]?[0-9]{2}/", @$data["psc_adresa_uzivatel"]))
            $chyba[] = "psc_adresa_uzivatel";

        if (!preg_match("/([0-9]{3}[ ]?[0-9]{2})?/", @$data["psc_dodaci_adresa_objednavka"]))
            $chyba[] = "psc_dodaci_adresa_objednavka";

        if (intval($data["souhlas"]) == 0)
            $chyba[] = "souhlas";
        if (intval($data["platba"]) == 0)
            $chyba[] = "platba";
        if ($this->overPolozkyObjednavky()) {
            
        } else {
            $chyba[] = "pocetkusu";
        }
        return $chyba;
    }

    public function overPolozkyObjednavky() {
        $r = true;
        $kosik = new Kosik();
        $q_where_on = (($this->idUzivatel > 0) ? " TKO.id_uzivatel = " . $this->idUzivatel : " TKO.kod_kosik = '" . $this->kod_kosik . "'");
        //zablokujeme zbozi
        $q = "
                    SELECT
                        TSO.id_sortiment,
                        TSO.pocet_kusu_sortiment,
                        TKO.pocet_kusu_kosik
                    FROM tab__sortiment TSO
                    INNER JOIN tab__kosik TKO ON
                        " . $q_where_on . "
                        AND TKO.id_sortiment = TSO.id_sortiment
                    WHERE
                        TSO.je_aktivni = 1
                        AND TKO.je_aktivni = 1
                    ";
        $pole_kosik = Sql::get()->pole($q);
        foreach ($pole_kosik as $kosik_item) {
            $idSortiment = intval($kosik_item['id_sortiment']);
            $pocet_kusu_sortiment = intval($kosik_item['pocet_kusu_sortiment']);
            $pocet_kusu_kosik = intval($kosik_item['pocet_kusu_kosik']);
            if ($pocet_kusu_sortiment >= $pocet_kusu_kosik) {
                
            } else {
                $kosik->aktualizovat('aktualizovat', $pocet_kusu_sortiment, $idSortiment);
                $r = false;
            }
        }
        return $r;
    }

    public function vlozitObjednavku($data) {
        if (count($this->overDataObjednavky($data)) > 0)
            return false;

        $idJazyk = intval(Sql::get()->hodnota("
        SELECT
            id_jazyk
        FROM
            cis__jazyk
        WHERE
            kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'
        "));
        $id_sortiment_slevovy_kod = "NULL";
        $slevovy_kod = $data["slevovy_kod"];
        if ($slevovy_kod != '') {
            $id_sortiment_slevovy_kod = Sql::get()->hodnota("SELECT id_sortiment_slevovy_kod FROM tab__sortiment_slevovy_kod TSSK WHERE (TSSK.oznaceni_sortiment_slevovy_kod='" . $slevovy_kod . "') AND (IFNULL(TSSK.skutecny_pocet_pouziti_sortiment_slevovy_kod,0)<IFNULL(TSSK.max_pocet_pouziti_sortiment_slevovy_kod,9999999)) AND (TSSK.je_aktivni = 1) AND (TSSK.je_publikovano_sortiment_slevovy_kod = 1) AND (NOW() BETWEEN IFNULL(TSSK.datum_zahajeni_platnosti_sortiment_slevovy_kod, NOW()) AND IFNULL(TSSK.datum_ukonceni_platnosti_sortiment_slevovy_kod,NOW())) LIMIT 1");
            if (!($id_sortiment_slevovy_kod > 0)) {
                $id_sortiment_slevovy_kod = "NULL";
            }
        }

        $datum = date("Y-m-d H:i:s");
        $email = (($this->login != '') ? $this->login : $data["email_uzivatel"]);
        $id_uzivatel = (($this->idUzivatel > 0) ? $this->idUzivatel : 0);
        $q = "
        INSERT INTO tab__objednavka (
            id_jazyk, nazev_objednavka, datum_objednavka, id_uzivatel, id_stav_objednavka, id_sortiment_platba_dodavka, id_sortiment_slevovy_kod, nazev_firma_objednavka, ic_firma_objednavka,
            dic_firma_objednavka, jmeno_objednavka, prijmeni_objednavka, e_mail_objednavka, telefon_objednavka, ulice_adresa_objednavka,
            cislo_adresa_objednavka, psc_adresa_objednavka, obec_adresa_objednavka, cast_obce_adresa_objednavka, ulice_dodaci_adresa_objednavka,
            cislo_dodaci_adresa_objednavka, obec_dodaci_adresa_objednavka, cast_obce_dodaci_adresa_objednavka, psc_dodaci_adresa_objednavka,
            cena_bez_dph_objednavka, cena_s_dph_objednavka, dph_objednavka, uzivatelska_poznamka_objednavka, id_uzivatel_vlozeno, datum_vlozeno,
            je_aktivni, je_systemovy,
            cena_kc_bez_dph_sortiment_platba_dodavka,cena_kc_s_dph_sortiment_platba_dodavka,sazba_dph_sortiment_platba_dodavka
            
        )
        SELECT
            $idJazyk,
            '$datum - " . Sql::get()->escape_string($data["prijmeni_uzivatel"] . ", " . $data["jmeno_uzivatel"] . " (" . $email . ")") . "',
            NOW(),
            " . $id_uzivatel . ",
            1,
            '" . Sql::get()->escape_string($data["platba"]) . "',
            $id_sortiment_slevovy_kod,
            '" . Sql::get()->escape_string($data["nazev_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ic_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["dic_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["jmeno_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["prijmeni_uzivatel"]) . "',
            '" . $email . "',
            '" . Sql::get()->escape_string($data["telefon_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ulice_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["cislo_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["psc_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["obec_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["cast_obce_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ulice_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["cislo_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["psc_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["obec_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["cast_obce_dodaci_adresa_objednavka"]) . "',
             SUM(TSO.cena_kc_bez_dph_sortiment*TKO.pocet_kusu_kosik),
            SUM(TSO.cena_kc_s_dph_sortiment*TKO.pocet_kusu_kosik),
            SUM(TSO.cena_kc_s_dph_sortiment*TKO.pocet_kusu_kosik)-SUM(TSO.cena_kc_bez_dph_sortiment*TKO.pocet_kusu_kosik),
            '" . Sql::get()->escape_string($data["poznamka_objednavka"]) . "',
            " . $id_uzivatel . ",
            NOW(),
            1,
            0,
            TSPD.cena_kc_bez_dph_sortiment_platba_dodavka,
            TSPD.cena_kc_s_dph_sortiment_platba_dodavka,
            CDPH.sazba_dph
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
            LEFT JOIN tab__sortiment_platba_dodavka TSPD ON TSPD.id_sortiment_platba_dodavka=" . Sql::get()->escape_string($data["platba"]) . " AND TSPD.je_aktivni=1
            LEFT JOIN cis__dph CDPH ON CDPH.id_dph = TSPD.id_dph AND CDPH.je_aktivni=1 
        WHERE
        ";
        //--TKO.id_uzivatel = " . $this->idUzivatel . "
        $q_where = (($this->idUzivatel > 0) ? " id_uzivatel = " . $this->idUzivatel : " kod_kosik = '" . $this->kod_kosik . "'");


        $q.=$q_where;
        if (Nastaveni::DEBUG) {
            Func::Log("Objednavka.php vlozitObjednavku() insert SQL:" . $q);
        }
        if (!Sql::get()->query($q))
            return false;

        $idObjednavka = intval(Sql::get()->insert_id);
        if (Nastaveni::DEBUG) {
            Func::Log("Objednavka.php vlozitObjednavku() inserted id:" . $idObjednavka);
        }
        $q_where_on = (($this->idUzivatel > 0) ? " TKO.id_uzivatel = " . $this->idUzivatel : " TKO.kod_kosik = '" . $this->kod_kosik . "'");
        $q = "
        INSERT INTO tab__objednavka_polozka (
            id_objednavka,
            id_sortiment,
            nazev_objednavka_polozka,
            cena_bez_dph_objednavka_polozka,
            cena_s_dph_objednavka_polozka,
            dph_objednavka_polozka,
            cena_celkem_bez_dph_objednavka_polozka,
            cena_celkem_s_dph_objednavka_polozka,
            celkem_dph_objednavka_polozka,
            pocet_kusu_objednavka_polozka,
            id_uzivatel_vlozeno,
            datum_vlozeno,
            je_aktivni,
            je_systemovy,
            sazba_dph_objednavka_polozka
        )
        SELECT
            " . $idObjednavka . ",
            TSO.id_sortiment,
            TSO.nazev_sortiment,
            TSO.cena_kc_bez_dph_sortiment,
            TSO.cena_kc_s_dph_sortiment,
            TSO.cena_kc_s_dph_sortiment - TSO.cena_kc_bez_dph_sortiment,
            TSO.cena_kc_bez_dph_sortiment * TKO.pocet_kusu_kosik,
            TSO.cena_kc_s_dph_sortiment * TKO.pocet_kusu_kosik,
            (TSO.cena_kc_s_dph_sortiment - TSO.cena_kc_bez_dph_sortiment) * TKO.pocet_kusu_kosik,
            TKO.pocet_kusu_kosik,
            " . intval($this->idUzivatel) . ",
            NOW(),
            1,
            0,
            CDPH.sazba_dph
        FROM tab__sortiment TSO
        INNER JOIN tab__kosik TKO ON
            " . $q_where_on . "
            AND TKO.id_sortiment = TSO.id_sortiment
        LEFT JOIN cis__dph CDPH ON CDPH.id_dph = TSO.id_dph AND CDPH.je_aktivni=1     
        WHERE
            TSO.je_aktivni = 1
            AND TKO.je_aktivni = 1
        ";
        //--TKO.id_uzivatel = " . intval($this->idUzivatel) . "

        if (Nastaveni::DEBUG) {
            Func::Log("Objednavka.php vlozitObjednavku() insert SQL polozky:" . $q);
        }
        if (!Sql::get()->query($q)) {
            Sql::get()->query("DELETE FROM tab__objednavka WHERE id_objednavka = $idObjednavka");
            return false;
        } else {
            //generujeme VS
            Modul__objednavka::nastavitVS($idObjednavka);


            //aktualizujeme soucet s postovnym
            $q = "UPDATE tab__objednavka SET
                    cena_bez_dph_objednavka = cena_bez_dph_objednavka+cena_kc_bez_dph_sortiment_platba_dodavka,
                    cena_s_dph_objednavka = cena_s_dph_objednavka+cena_kc_s_dph_sortiment_platba_dodavka,
                    dph_objednavka = dph_objednavka+(cena_kc_s_dph_sortiment_platba_dodavka-cena_kc_bez_dph_sortiment_platba_dodavka)
                WHERE id_objednavka = " . $idObjednavka;
            Sql::get()->query($q);
            if (Nastaveni::DEBUG) {
                Func::Log("Objednavka.php vlozitObjednavku() postovne update SQL polozky:" . $q);
            }

            //zablokujeme zbozi
            $q = "
                    SELECT
                        TSO.id_sortiment,
                        TKO.pocet_kusu_kosik
                    FROM tab__sortiment TSO
                    INNER JOIN tab__kosik TKO ON
                        " . $q_where_on . "
                        AND TKO.id_sortiment = TSO.id_sortiment
                    WHERE
                        TSO.je_aktivni = 1
                        AND TKO.je_aktivni = 1
                    ";
            $pole_kosik = Sql::get()->pole($q);
            foreach ($pole_kosik as $kosik) {
                Modul__objednavka::zmenitPocetSortimentu($kosik['id_sortiment'], (-1) * $kosik['pocet_kusu_kosik']);
            }
            //slevy ....
            if ($id_sortiment_slevovy_kod > 0) {
                $q = "SELECT vyse_slevy_absolutni_kc_sortiment_slevovy_kod,vyse_slevy_relativni_kc_sortiment_slevovy_kod,COUNT(VSSKS.id_sortiment_slevovy_kod__sortiment) > 0 as omezeni FROM tab__sortiment_slevovy_kod TSSK LEFT JOIN vaz__sortiment_slevovy_kod__sortiment VSSKS ON VSSKS.id_sortiment_slevovy_kod = TSSK.id_sortiment_slevovy_kod WHERE TSSK.id_sortiment_slevovy_kod = " . $id_sortiment_slevovy_kod;
                $pole_slev = Sql::get()->pole($q, true);

                $abs = $pole_slev['vyse_slevy_absolutni_kc_sortiment_slevovy_kod'];
                $rel = $pole_slev['vyse_slevy_relativni_kc_sortiment_slevovy_kod'];
                $omezeni = $pole_slev['omezeni'];

                if (Nastaveni::DEBUG) {
                    Func::Log("Objednavka.php zpracovani slev, id:" . $id_sortiment_slevovy_kod . ", query:" . $q . ",abs:" . $abs . ", rel:" . $rel);
                }
                if ($rel > 0) {
                    $celkova_cena_bez_DPH = 0;
                    $celkova_cena_s_DPH = 0;
                    $celkova_sleva_s_DPH = 0;

                    //ponizime vsechny polozky o velikost slevy, zaciname se polozkami sortimentu
                    $polozky = Sql::get()->pole("
                        SELECT
                            TOBPO.id_objednavka_polozka,
                            TOBPO.cena_bez_dph_objednavka_polozka,
                            TOBPO.cena_s_dph_objednavka_polozka,
                            TOBPO.pocet_kusu_objednavka_polozka,
                            VSSKS.id_sortiment_slevovy_kod__sortiment as ok
                        FROM
                            tab__objednavka TOB
                            INNER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
                            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TOBPO.id_sortiment AND TSO.je_aktivni = 1
                            LEFT JOIN tab__sortiment_slevovy_kod TSSK ON TSSK.id_sortiment_slevovy_kod=TOB.id_sortiment_slevovy_kod
                            LEFT JOIN vaz__sortiment_slevovy_kod__sortiment VSSKS ON VSSKS.id_sortiment = TSO.id_sortiment
                        WHERE
                            TOB.id_objednavka = " . $idObjednavka . "
                            AND TOBPO.je_aktivni = 1
                        ");
                    if (!is_array($polozky))
                        return false;
                    foreach ($polozky as $polozka) {
                        $bezDPH = $polozka['cena_bez_dph_objednavka_polozka'];
                        $sDPH = $polozka['cena_s_dph_objednavka_polozka'];
                        $kusu = intval($polozka['pocet_kusu_objednavka_polozka']);
                        $ok = intval($polozka['ok']);
                        if (Nastaveni::DEBUG) {
                            (Func::Log("Objednavka.php zpracovani slev, iterace polozek, id_objednavka_polozka : " . $polozka['id_objednavka_polozka'] . ":bezDPH:" . $bezDPH . ",sDPH:" . $sDPH . ",OK:" . $ok));
                        }
                        if ($ok > 0) {
                            $bezDPH_celkem = $bezDPH * $kusu;
                            $sDPH_celkem = $sDPH * $kusu;
                            $bezDPH_sleva = $bezDPH_celkem * ($rel) / 100;
                            $sDPH_sleva = $sDPH_celkem * ($rel) / 100;
                            $celkova_cena_bez_DPH+=$bezDPH_celkem * (100 - $rel) / 100;
                            $celkova_cena_s_DPH+=$sDPH_celkem * (100 - $rel) / 100;
                            $celkova_sleva_s_DPH+=$sDPH_sleva;
                            $q = "UPDATE tab__objednavka_polozka SET ";
                            $q.= "sleva_bez_dph_objednavka_polozka='" . $bezDPH_sleva . "',";
                            $q.= "sleva_s_dph_objednavka_polozka='" . $sDPH_sleva . "'";
                            $q .= " WHERE id_objednavka_polozka = " . intval($polozka["id_objednavka_polozka"]);
                            Sql::get()->query($q);
                            if (Nastaveni::DEBUG) {
                                Func::Log("Objednavka.php zpracovani slev, update ceny slevy polozky:" . $polozka['id_objednavka_polozka'] . ", update query:" . $q);
                            }
                        } else {
                            //nelze aplikovat slevu na polozku
                            $bezDPH_celkem = $bezDPH * $kusu;
                            $sDPH_celkem = $sDPH * $kusu;
                            $celkova_cena_bez_DPH+=$bezDPH_celkem;
                            $celkova_cena_s_DPH+=$sDPH_celkem;
                        }
                    }
                    //dopocitame slevu na postovne a celkovou cenu

                    $q = "SELECT cena_kc_s_dph_sortiment_platba_dodavka,cena_kc_bez_dph_sortiment_platba_dodavka FROM tab__objednavka WHERE id_objednavka = " . $idObjednavka;
                    $pole_dodavka = Sql::get()->pole($q, true);
                    $bezDPH = $pole_dodavka['cena_kc_bez_dph_sortiment_platba_dodavka'];
                    $sDPH = $pole_dodavka['cena_kc_s_dph_sortiment_platba_dodavka'];
                    if ($omezeni != '1') {
                        $bezDPH_sleva = $bezDPH * ($rel) / 100;
                        $sDPH_sleva = $sDPH * ($rel) / 100;
                        $celkova_cena_bez_DPH+=$bezDPH * (100 - $rel) / 100;
                        $celkova_cena_s_DPH+=$sDPH * (100 - $rel) / 100;
                        $celkova_sleva_s_DPH+=$sDPH_sleva;
                        $celkove_dph = $celkova_cena_s_DPH - $celkova_cena_bez_DPH;
                        $q = "UPDATE tab__objednavka SET
                                cena_kc_bez_dph_sortiment_platba_dodavka_sleva = '" . $bezDPH_sleva . "',
                                cena_kc_s_dph_sortiment_platba_dodavka_sleva = '" . $sDPH_sleva . "',
                                cena_bez_dph_objednavka='" . $celkova_cena_bez_DPH . "',    
                                cena_s_dph_objednavka='" . $celkova_cena_s_DPH . "',  
                                cena_s_dph_objednavka_sleva='" . $celkova_sleva_s_DPH . "',  
                                dph_objednavka='" . $celkove_dph . "'
                                    
                            WHERE id_objednavka = " . $idObjednavka;
                    } else {
                        //na postovne nelze aplikovat slevu, je jen na vybrane polozky
                        $celkova_cena_bez_DPH+=$bezDPH;
                        $celkova_cena_s_DPH+=$sDPH;
                        $celkove_dph = $celkova_cena_s_DPH - $celkova_cena_bez_DPH;
                        $q = "UPDATE tab__objednavka SET
                                cena_bez_dph_objednavka='" . $celkova_cena_bez_DPH . "',    
                                cena_s_dph_objednavka='" . $celkova_cena_s_DPH . "',  
                                cena_s_dph_objednavka_sleva='" . $celkova_sleva_s_DPH . "',  
                                dph_objednavka='" . $celkove_dph . "'
                                    
                            WHERE id_objednavka = " . $idObjednavka;
                    }

                    Sql::get()->query($q);
                    if (Nastaveni::DEBUG) {
                        Func::Log("Objednavka.php vlozitObjednavku() postovne a celek sleva update SQL polozky:" . $q);
                    }
                    //doocitame celkovou cenu a celkovou slevu
                } else if ($abs > 0) {
                    
                }
            }
            //$this->odeslatPotvrzeni($idObjednavka);
        }
        return true;
    }

    public static function odeslatPotvrzeni($id_objednavka, $zakaznik_dialogKomu = null) {
        $idJazyk = 1; //intval(Sql::get()->hodnota("SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'"));
        $predmet = strip_tags(Sql::get()->hodnota("SELECT hodnota_text_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'potvrzeni_objednavky_predmet'"));
        $telo = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'potvrzeni_objednavky_text_mailu'");
        $paticka = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'potvrzeni_objednavky_paticka_mailu'");

        $souhrn = Sql::get()->pole("
                                    SELECT
                                        TOB.cena_s_dph_objednavka as celkova_cena_s_dph,
                                        TOB.cena_kc_s_dph_sortiment_platba_dodavka,
                                        TOB.cena_kc_s_dph_sortiment_platba_dodavka_sleva,
                                        TOB.cena_s_dph_objednavka_sleva,
                                        SUM(TOBP.pocet_kusu_objednavka_polozka) as celkem_kusu,
                                        TOB.vs_objednavka,
                                        TOB.jmeno_objednavka,
                                        TOB.prijmeni_objednavka,
                                        TOB.e_mail_objednavka,
                                        TOB.telefon_objednavka,
                                        TOB.ulice_adresa_objednavka,
                                        TOB.cislo_adresa_objednavka,
                                        TOB.psc_adresa_objednavka,
                                        TOB.obec_adresa_objednavka,
                                        TOB.cast_obce_adresa_objednavka,
                                        TOB.ulice_dodaci_adresa_objednavka,
                                        TOB.cislo_dodaci_adresa_objednavka,
                                        TOB.obec_dodaci_adresa_objednavka,
                                        TOB.cast_obce_dodaci_adresa_objednavka,
                                        TOB.psc_dodaci_adresa_objednavka,
                                        TOB.uzivatelska_poznamka_objednavka,
                                        TOB.nazev_firma_objednavka,
                                        TOB.ic_firma_objednavka,	
                                        TOB.dic_firma_objednavka,
                                        TSSK.vyse_slevy_absolutni_kc_sortiment_slevovy_kod,
                                        TSSK.vyse_slevy_relativni_kc_sortiment_slevovy_kod,
                                        TSSK.oznaceni_sortiment_slevovy_kod,
                                        TOB.cena_kc_s_dph_sortiment_platba_dodavka,
                                        TOB.cena_kc_s_dph_sortiment_platba_dodavka_sleva,
                                        TSPD.id_sortiment_platba_dodavka,                                        
                                        TSPD.nazev_sortiment_platba_dodavka,
                                        TSPD.popis_sortiment_platba_dodavka
                                    FROM
                                        tab__objednavka TOB
                                        LEFT JOIN tab__objednavka_polozka TOBP ON TOBP.id_objednavka = " . $id_objednavka . "
                                        LEFT JOIN tab__sortiment_slevovy_kod TSSK ON TSSK.id_sortiment_slevovy_kod = TOB.id_sortiment_slevovy_kod 
                                        LEFT JOIN tab__sortiment_platba_dodavka TSPD ON TSPD.id_sortiment_platba_dodavka = TOB.id_sortiment_platba_dodavka
                                    WHERE
                                        TOB.id_objednavka=" . $id_objednavka, true);

        $polozky = Sql::get()->pole("SELECT 
                                        TBO.id_objednavka,
                                        TBOP.id_objednavka_polozka,
                                        TBOP.pocet_kusu_objednavka_polozka,
                                        TSP.nazev_sortiment_preklad,
                                        TBOP.cena_s_dph_objednavka_polozka,
                                        TBOP.cena_celkem_s_dph_objednavka_polozka,
                                        TBOP.sleva_s_dph_objednavka_polozka
                                    FROM tab__objednavka TBO
                                        INNER JOIN tab__objednavka_polozka TBOP ON TBOP.id_objednavka = " . $id_objednavka . " AND TBOP.je_aktivni=1
                                        LEFT JOIN tab__sortiment TSO ON TSO.id_sortiment = TBOP.id_sortiment AND TSO.je_aktivni=1
                                        LEFT JOIN tab__sortiment_preklad TSP ON TSP.id_sortiment = TSO.id_sortiment AND TSP.je_aktivni=1 AND TSP.id_jazyk = 1
                                    WHERE
                                        TBO.id_objednavka = " . $id_objednavka . "
                                        AND TBO.je_aktivni=1
        
        ");

        if (!is_array($polozky) || count($polozky) == 0)
            return false;

        $telo .= "<table border=\"1\">";
        $telo .= "<tr>";
        $telo .= "<th align='left'>Položka objednávky</th>";
        //$telo .= "<th>Cena bez DPH</th>";
        $telo .= "<th>Cena za kus s DPH</th>";
        //$telo .= "<th>DPH</th>";
        $telo .= "<th>Počet kusů</th>";
        //$telo .= "<th>Cena celkem bez DPH</th>";
        $telo .= "<th>Cena celkem s DPH</th>";
        //$telo .= "<th>DPH celkem</th>";
        $telo .= "</tr>";
        $sleva = '';
        if ($souhrn['vyse_slevy_relativni_kc_sortiment_slevovy_kod'] != '') {
            $sleva = 'poskytnutá sleva ' . $souhrn['vyse_slevy_relativni_kc_sortiment_slevovy_kod'] . '% (slevový kód: ' . $souhrn['oznaceni_sortiment_slevovy_kod'] . ')';
        } else if ($souhrn['vyse_slevy_absolutni_kc_sortiment_slevovy_kod'] != '') {
            $sleva = 'poskytnutá sleva ' . $souhrn['vyse_slevy_absolutni_kc_sortiment_slevovy_kod'] . 'Kč s DPH';
        }
        foreach ($polozky as $polozka) {
            $telo .= "<tr>";
            $telo .= "<td>" . $polozka["nazev_sortiment_preklad"] . "</th>";
            //$telo .= "<td>" . $polozka["cena_bez_dph"] . "</th>";
            $telo .= "<td align=center>" . $polozka["cena_s_dph_objednavka_polozka"] . "</th>";
            //$telo .= "<td>" . $polozka["dph"] . "</th>";
            $telo .= "<td align=center>" . $polozka["pocet_kusu_objednavka_polozka"] . "</th>";
            //$telo .= "<td>" . $polozka["cena_celkem_bez_dph"] . "</th>";
            $telo .= "<td align=center>" . $polozka["cena_celkem_s_dph_objednavka_polozka"] . "</th>";
            //$telo .= "<td>" . $polozka["celkem_dph"] . "</th>";
            $telo .= "</tr>";
            if ($polozka["sleva_s_dph_objednavka_polozka"] != '') {
                $telo .= "<tr>";
                $telo .= "<td>-&#160;" . $sleva . "</th>";
                //$telo .= "<td>" . $polozka["cena_bez_dph"] . "</th>";
                $telo .= "<td align=center>- " . $polozka["sleva_s_dph_objednavka_polozka"] . "</th>";
                //$telo .= "<td>" . $polozka["dph"] . "</th>";
                $telo .= "<td align='center'>1</th>";
                //$telo .= "<td>" . $polozka["cena_celkem_bez_dph"] . "</th>";
                $telo .= "<td align='center'>- " . $polozka["sleva_s_dph_objednavka_polozka"] . "</th>";
                //$telo .= "<td>" . $polozka["celkem_dph"] . "</th>";
                $telo .= "</tr>";
            }
        }
        //doprava
        $telo .= "<tr>";
        $telo .= "<td>Doprava a platba: " . $souhrn["nazev_sortiment_platba_dodavka"] . "</th>";
        //$telo .= "<td>" . $polozka["cena_bez_dph"] . "</th>";
        $telo .= "<td align=center>" . $souhrn["cena_kc_s_dph_sortiment_platba_dodavka"] . "</th>";
        //$telo .= "<td>" . $polozka["dph"] . "</th>";
        $telo .= "<td align=center>1</th>";
        //$telo .= "<td>" . $polozka["cena_celkem_bez_dph"] . "</th>";
        $telo .= "<td align=center>" . $souhrn["cena_kc_s_dph_sortiment_platba_dodavka"] . "</th>";
        //$telo .= "<td>" . $polozka["celkem_dph"] . "</th>";
        $telo .= "</tr>";
        if ($souhrn['cena_kc_s_dph_sortiment_platba_dodavka_sleva']) {
            $telo .= "<tr>";
            $telo .= "<td>-&#160;" . $sleva . "</th>";
            //$telo .= "<td>" . $polozka["cena_bez_dph"] . "</th>";
            $telo .= "<td align=center>- " . $souhrn["cena_kc_s_dph_sortiment_platba_dodavka_sleva"] . "</th>";
            //$telo .= "<td>" . $polozka["dph"] . "</th>";
            $telo .= "<td align=center>1</th>";
            //$telo .= "<td>" . $polozka["cena_celkem_bez_dph"] . "</th>";
            $telo .= "<td align=center>- " . $souhrn["cena_kc_s_dph_sortiment_platba_dodavka_sleva"] . "</th>";
            //$telo .= "<td>" . $polozka["celkem_dph"] . "</th>";
            $telo .= "</tr>";
        }
        //suma
        $telo .= "<tr>";
        $telo .= "<th colspan='3' align='right'>Celkem: </th>";
        //$telo .= "<th>" . $souhrn["celkem_kusu"] . " ks</th>";
        //$telo .= "<th>" . $souhrn["celkova_cena_bez_dph"] . "</th>";
        $telo .= "<th>" . $souhrn["celkova_cena_s_dph"] . " Kč s DPH</th>";

        //$telo .= "<th>" . strval(intval($souhrn["celkova_cena_s_dph"]) - intval($souhrn["celkova_cena_bez_dph"])) . "</th>";
        $telo .= "</tr>";
        $telo .= "</table>";
        $telo .= "<br /><br />";
        $telo .= "<h3>Informace o objednateli: </h3>";
        $telo .= "<p><strong>Jméno:</strong> " . $souhrn["jmeno_objednavka"] . " " . $souhrn["prijmeni_objednavka"] . "</p>";
        if ($souhrn['nazev_firma_objednavka'] != '') {
            $telo .= "<p><strong>Firma:</strong> " . $souhrn["nazev_firma_objednavka"] . "</p>";
        }
        if ($souhrn["ic_firma_objednavka"] != '') {
            $telo .= "<p>IČ: " . $souhrn["ic_firma_objednavka"] . "</p>";
        }
        if ($souhrn["dic_firma_objednavka"] != '') {
            $telo .= "<p>DIČ: " . $souhrn["dic_firma_objednavka"] . "</p>";
        }
        $telo .= "<p><strong>Telefon:</strong> " . $souhrn["telefon_objednavka"] . "<br/>";
        $telo .= "<strong>E-mail:</strong> " . $souhrn["e_mail_objednavka"] . "<br/>";
        $telo .= "<strong>Fakturační adresa:</strong> " . $souhrn["ulice_adresa_objednavka"] . " " . $souhrn["cislo_adresa_objednavka"] . ", " . $souhrn["psc_adresa_objednavka"] . " " . $souhrn["obec_adresa_objednavka"] . " " . $souhrn["cast_obce_adresa_objednavka"] . "<br/>";
        $telo .= "<strong>Dodací adresa:</strong> " . $souhrn["ulice_dodaci_adresa_objednavka"] . " " . $souhrn["cislo_dodaci_adresa_objednavka"] . ", " . $souhrn["psc_dodaci_adresa_objednavka"] . " " . $souhrn["obec_dodaci_adresa_objednavka"] . " " . $souhrn["cast_obce_dodaci_adresa_objednavka"] . "</p>";
        if ($souhrn['uzivatelska_poznamka_objednavka'] != '') {
            $telo .= "<p><strong>Poznámka:</strong> " . $souhrn['uzivatelska_poznamka_objednavka'] . "</p>";
        }
        $telo .= "<h3>Platební a dodací informace</h3>";
        $telo .= "<p><strong>Zvolený způsob platby a úhrady:</strong> " . $souhrn['nazev_sortiment_platba_dodavka'] . "</p>";
        $telo .= "<p><strong>Doplňující informace:</strong> " . $souhrn['popis_sortiment_platba_dodavka'] . "</p>";
        if (intval($souhrn['id_sortiment_platba_dodavka']) < 3) {
            $telo.="<p>Pro úhradu objednávky použijte <strong>bankovní účet: 197373301/0600</strong></p>";
            $telo.="<p>Pro provedení platby použijte <strong>variabilní symbol: " . $souhrn['vs_objednavka'] . "</strong></p>";
        }
        $telo.=$paticka;
        $html = $telo;
        $text = preg_replace("/<br[ ]\/>/", "\n", $telo);
        $text = preg_replace("/<\/p>/", "\n", $text);
        $text = strip_tags($text);
        //return $html;
        $mail = new Mail();
        $komu = $souhrn["e_mail_objednavka"];
        if ($zakaznik_dialogKomu != null) {
            $komu = $zakaznik_dialogKomu;
        }
        //Func::Log("body:" . $html);
        //Func::Log("komu:" . $komu);
        $result = $mail->setBodyText($text)
                ->setBodyHtml($html)
                ->setFrom(Nastaveni::GET("EmailObjednavky"), Nastaveni::GET("EmailObjednavkyName"))
                ->setTo($komu)
                ->setSubject($predmet)
                ->send();
        return $result;
        //->setTo($this->login)
        //$souhrn["e_mail_objednavka"] 
    }

    /*
      public function vratHTMLObjednavky($idObjednavka)
      {

      }
     */
}
