<?php

class Modul__objednavka extends ModulAbstract {

    private $stav;
    private $stavDokonceno = 2;
    private $stavStorno = 3;

    public function __construct() {
        $this->nactiModul("objednavka");
    }

    public function AkceAktualizovat() {
        $this->stav = $this->vratStav();
        $this->jeVystup = false;
        $this->aktualizuj();
    }

    public function AkceSmazat() {
        $this->stav = $this->vratStav();
        $this->jeVystup = false;
        $this->smaz();
    }

    public function AkceVlozit() {
        $this->jeVystup = false;
        $this->aktualizuj();
        $this->stav = $this->vratStav();
    }

    public function DokoncovaciCinnost() {
        if ($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            $this->prepocitejObjednavku();
            $this->odectiZbozi();
        }
        if ($this->Akce == "vlozit") {
            
        }
        return false;
    }

    private function prepocitejObjednavku() {
        $id_sortiment_slevovy_kod = Sql::get()->hodnota("SELECT id_sortiment_slevovy_kod FROM tab__objednavka WHERE id_objednavka=" . $this->IdZaznam);
        if ($id_sortiment_slevovy_kod > 0) {
            $idObjednavka = intval($this->IdZaznam);
            $q = "SELECT vyse_slevy_absolutni_kc_sortiment_slevovy_kod,vyse_slevy_relativni_kc_sortiment_slevovy_kod,COUNT(VSSKS.id_sortiment_slevovy_kod__sortiment) > 0 as omezeni FROM tab__sortiment_slevovy_kod TSSK LEFT JOIN vaz__sortiment_slevovy_kod__sortiment VSSKS ON VSSKS.id_sortiment_slevovy_kod = TSSK.id_sortiment_slevovy_kod WHERE TSSK.id_sortiment_slevovy_kod = " . $id_sortiment_slevovy_kod;
            $pole_slev = Sql::get()->pole($q, true);

            $abs = $pole_slev['vyse_slevy_absolutni_kc_sortiment_slevovy_kod'];
            $rel = $pole_slev['vyse_slevy_relativni_kc_sortiment_slevovy_kod'];
            $omezeni = $pole_slev['omezeni'];

            if (Nastaveni::DEBUG) {
                Func::Log("objednavka.php prepocitejObjednavku() zpracovani slev, id:" . $id_sortiment_slevovy_kod . ", query:" . $q . ",abs:" . $abs . ", rel:" . $rel);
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
                        (Func::Log("objednavka.php zpracovani slev, iterace polozek, id_objednavka_polozka : " . $polozka['id_objednavka_polozka'] . ":bezDPH:" . $bezDPH . ",sDPH:" . $sDPH . ",OK:" . $ok));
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
        } else {
            $polozky = Sql::get()->pole("
                SELECT
                    TOBPO.id_objednavka_polozka,
                    TSO.nazev_sortiment as nazev_objednavka_polozka,
                    TSO.cena_kc_bez_dph_sortiment as cena_bez_dph_objednavka_polozka,
                    TSO.cena_kc_s_dph_sortiment as cena_s_dph_objednavka_polozka,
                    (TSO.cena_kc_s_dph_sortiment - TSO.cena_kc_bez_dph_sortiment) as dph_objednavka_polozka,
                    TOBPO.pocet_kusu_objednavka_polozka,
                    (TSO.cena_kc_bez_dph_sortiment * TOBPO.pocet_kusu_objednavka_polozka) as cena_celkem_bez_dph_objednavka_polozka,
                    (TSO.cena_kc_s_dph_sortiment * TOBPO.pocet_kusu_objednavka_polozka) as cena_celkem_s_dph_objednavka_polozka,
                    ((TSO.cena_kc_s_dph_sortiment - TSO.cena_kc_bez_dph_sortiment) * TOBPO.pocet_kusu_objednavka_polozka) as celkem_dph_objednavka_polozka
                FROM
                    tab__objednavka TOB
                    INNER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
                    INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TOBPO.id_sortiment AND TSO.je_aktivni = 1
                WHERE
                    TOB.id_objednavka = " . intval($this->IdZaznam) . "
                    AND TOBPO.je_aktivni = 1
                ");
            if (!is_array($polozky))
                return false;

            foreach ($polozky as $polozka) {
                $q = "UPDATE tab__objednavka_polozka SET ";
                foreach ($polozka as $nazev => $hodnota) {
                    if ($nazev != "id_objednavka_polozka") {
                        $q .= "$nazev = '" . Sql::get()->escape_string($hodnota) . "', ";
                    }
                }
                $q .= "je_aktivni = 1 WHERE id_objednavka_polozka = " . intval($polozka["id_objednavka_polozka"]);
                Sql::get()->query($q);
            }

            if (Sql::get()->multi_query("
                SELECT
                    @bezDPH := SUM(TOBPO.cena_celkem_bez_dph_objednavka_polozka),
                    @sDPH := SUM(TOBPO.cena_celkem_s_dph_objednavka_polozka),
                    @DPH := SUM(TOBPO.celkem_dph_objednavka_polozka)
                FROM
                    tab__objednavka TOB
                    INNER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
                WHERE
                    TOB.id_objednavka = " . intval($this->IdZaznam) . ";

                UPDATE tab__objednavka SET
                    cena_bez_dph_objednavka = @bezDPH,
                    cena_s_dph_objednavka = @sDPH,
                    dph_objednavka = @DPH
                WHERE id_objednavka = " . intval($this->IdZaznam) . ";
                ")) {
                do {
                    if ($result = Sql::get()->store_result())
                        $result->free();
                } while (Sql::get()->next_result());
            }
            //pridame postovne
            $q = "UPDATE tab__objednavka SET
                    cena_bez_dph_objednavka = cena_bez_dph_objednavka+cena_kc_bez_dph_sortiment_platba_dodavka,
                    cena_s_dph_objednavka = cena_s_dph_objednavka+cena_kc_s_dph_sortiment_platba_dodavka,
                    dph_objednavka = dph_objednavka+(cena_kc_s_dph_sortiment_platba_dodavka-cena_kc_bez_dph_sortiment_platba_dodavka)
                WHERE id_objednavka = " . intval($this->IdZaznam);
            Sql::get()->query($q);
        }
    }

    private function odectiZbozi() {
        if (Nastaveni::DEBUG) {
            Func::Log("objednavka.php OdectiZbozi() start");
        }
        $stavPred = $this->stav;
        $stavPo = $this->vratStav();


        if (Nastaveni::DEBUG) {
            Func::Log("objednavka.php odectiZbozi() stavPo[aktivni]:" . $stavPo["aktivni"] . ", stavPred[aktivni]:" . $stavPred["aktivni"] . ", stavPred[id]:" . $stavPred["id"] . ", stavPo[id]:" . $stavPo["id"] . ", this->stavDokonceno:" . $this->stavDokonceno . ",stavPred[pocet]:" . $stavPred["pocet"] . ",stavPo[pocet]" . $stavPo['pocet']);
        }
        if ($stavPo["aktivni"] == 0 && $stavPred["aktivni"] == 1) {
            // pricist stav pred aka smazana objednavka
            foreach ($stavPred["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), intval($sortiment["pocet"]));
            }
        } elseif ($stavPred["id"] != $this->stavStorno && $stavPo["id"] == $this->stavStorno) {
            // pricist stav pred aka puvodne cokoliv nove storno
            foreach ($stavPred["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), intval($sortiment["pocet"]));
            }
        } elseif ($stavPred["id"] == $this->stavStorno && $stavPo["id"] != $this->stavStorno) {
            // odecist stav po aka puvodne storno nove cokoliv
            foreach ($stavPo["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), (intval($sortiment["pocet"]) * -1));
            }
        } elseif ($stavPred["id"] != $this->stavStorno && $stavPo["id"] != $this->stavStorno && $stavPred["pocet"] != $stavPo["pocet"]) {
            // porovnat pocet sortimentu a rozhodnout
            $arrSortiment = array();
            foreach ($stavPred["sortiment"] as $sortiment) {
                $arrSortiment[intval($sortiment["id"])] = array("pred" => $sortiment["pocet"], "po" => 0);
            }
            foreach ($stavPo["sortiment"] as $sortiment) {
                if (isset($arrSortiment[intval($sortiment["id"])])) {
                    $arrSortiment[intval($sortiment["id"])]["po"] = intval($sortiment["pocet"]);
                } else {
                    $arrSortiment[intval($sortiment["id"])] = array("pred" => 0, "po" => intval($sortiment["pocet"]));
                }
            }

            foreach ($arrSortiment as $id => $pocet) {
                $this->zmenitPocetSortimentu($id, ($pocet["pred"] - $pocet["po"]));
            }
        }
    }

    public static function zmenitPocetSortimentu($idSortiment, $zmena) {
        $q = "UPDATE tab__sortiment SET
            pocet_kusu_sortiment = (pocet_kusu_sortiment" . (intval($zmena) > 0 ? "+" : "") . intval($zmena) . ")
        WHERE
            id_sortiment = " . $idSortiment . "
        ";
        if (Nastaveni::DEBUG) {
            Func::Log("zmeniPocetSortimentu() - ID sortimentu: " . $idSortiment . "; zmena: " . $zmena . ", query:" . $q);
        }
        Sql::get()->query($q);
    }

    public static function nastavitVS($id_objednavka) {
        if ($id_objednavka < 10) {
            $id_objednavka = "000" . $id_objednavka;
        } else if ($id_objednavka < 100) {
            $id_objednavka = "00" . $id_objednavka;
        } else if ($id_objednavka < 1000) {
            $id_objednavka = "0" . $id_objednavka;
        }
        $q = "UPDATE tab__objednavka SET
            vs_objednavka = CONCAT(year(NOW()),'" . $id_objednavka . "')
        WHERE
            id_objednavka = " . $id_objednavka . "
        ";
        if (Nastaveni::DEBUG) {
            Func::Log("nastavitVS() - ID objednavka: " . $id_objednavka . "; query:" . $q);
        }
        Sql::get()->query($q);
    }

    private function vratStav() {
        $stav = array();

        $arr = Sql::get()->pole("
        SELECT
            TOB.id_stav_objednavka as id,
            SUM(pocet_kusu_objednavka_polozka) as pocet,
            TOB.je_aktivni as aktivni
        FROM
            tab__objednavka TOB
            LEFT OUTER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
        WHERE
            TOB.id_objednavka = " . intval($this->IdZaznam) . "
        GROUP BY
            TOB.id_stav_objednavka,
            TOB.je_aktivni
        ", true);
        if (Nastaveni::DEBUG) {
            Func::Log("Vracim stav objednavky");
        }
        $stav["id"] = intval($arr["id"]);
        $stav["pocet"] = intval($arr["pocet"]);
        $stav["aktivni"] = intval($arr["aktivni"]);
        $stav["sortiment"] = Sql::get()->pole("
        SELECT
            TOBPO.id_sortiment as id,
            TOBPO.pocet_kusu_objednavka_polozka as pocet
        FROM
            tab__objednavka_polozka TOBPO
        WHERE
            TOBPO.id_objednavka = " . intval($this->IdZaznam) . "
            AND TOBPO.je_aktivni = 1
        ");
        if (Nastaveni::DEBUG) {
            Func::Log("objednavka.php vratStav()");
            Func::Log(print_r($stav, true));
        }

        return $stav;
    }

}
