<?php

class Kosik {

    private $Auth = false;
    public $pocetPolozek = 0;
    public $pocetKusu = 0;
    public $celkovaCenaBezDPH = 0;
    public $celkovaCenaSDPH = 0;
    public $kod = false;
    public $idUzivatel = 0;
    public $login = "";

    public function __construct() {
        try {
            $this->Auth = new Auth;
            if (intval($this->Auth->idUzivatel) == 0)
                throw new Exception();
            $this->idUzivatel = $this->Auth->idUzivatel;
            $this->login = $this->Auth->login;
            $this->prevedKosik();
        } catch (Exception $e) {
            $this->kod = strlen(Func::prectiCookie("kodKosiku")) > 0 ? Func::prectiCookie("kodKosiku") : Func::vratNahodnyRetezec(50);
            Func::zapisCookie("kodKosiku", $this->kod);
            if (Nastaveni::DEBUG) {
                Func::Log("kosik() construct, kodKosiku:" . $this->kod);
            }
        }
        $this->souhrn();
    }

    public function pocetKusu($idSortiment) {
        $q = "SELECT id_kosik FROM tab__kosik WHERE id_sortiment = $idSortiment AND je_aktivni = 1";
        $q .= (($this->idUzivatel > 0) ? " AND id_uzivatel = " . $this->idUzivatel : " AND kod_kosik = '" . $this->kod . "'");
        $idKosik = intval(Sql::get()->hodnota($q));
        $q = "SELECT pocet_kusu_kosik FROM tab__kosik WHERE id_sortiment=" . $idSortiment . " AND id_kosik=" . $idKosik;
        //Func::Log($q);
        return Sql::get()->hodnota($q);
    }

    public function aktualizovat($akce, $pocet, $idSortiment) {
        $q = "SELECT id_kosik FROM tab__kosik WHERE id_sortiment = $idSortiment AND je_aktivni = 1";
        $q .= (($this->idUzivatel > 0) ? " AND id_uzivatel = " . $this->idUzivatel : " AND kod_kosik = '" . $this->kod . "'");
        $idKosik = intval(Sql::get()->hodnota($q));
        if (Nastaveni::DEBUG) {
            Func::Log("kosik.php aktualizovat(), idKosik=" . $idKosik);
        }
        if ($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) > 0) {
            //check availability?
            $q_available = "SELECT pocet_kusu_sortiment FROM tab__sortiment WHERE id_sortiment=" . $idSortiment . " LIMIT 1";
            $pocet_dostupny = intval(Sql::get()->hodnota($q_available));
            if ($pocet <= $pocet_dostupny) {
                
            } else {
                $pocet = $pocet_dostupny;
            }
            $q = "UPDATE tab__kosik SET pocet_kusu_kosik = $pocet WHERE id_kosik = $idKosik";
        } elseif ($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) == 0) {
            $q = "DELETE FROM tab__kosik WHERE id_kosik = $idKosik";
        } elseif ($idKosik > 0 && $akce == "pridat") {
            $q = "UPDATE tab__kosik SET pocet_kusu_kosik = pocet_kusu_kosik + $pocet WHERE id_kosik = $idKosik";
        } else {
            $q = "
            INSERT INTO tab__kosik (
                id_uzivatel, kod_kosik, id_sortiment, pocet_kusu_kosik, datum_vlozeno, je_aktivni
            ) VALUES (
                " . ($this->idUzivatel > 0 ? $this->idUzivatel : "NULL") . ", '" . $this->kod . "', $idSortiment, $pocet, NOW(), 1
            )";
        }
        if (Nastaveni::DEBUG) {
            Func::Log("kosik.php aktualizovat(), q=" . $q);
        }
        if (Sql::get()->query($q)) {
            //check na hak
            if ($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) > 0) {
                $q = "UPDATE tab__kosik SET pocet_kusu_kosik=$pocet WHERE " . (($this->idUzivatel > 0) ? " id_uzivatel = " . $this->idUzivatel : " kod_kosik = '" . $this->kod . "'") . " AND id_sortiment IN (SELECT TSO.id_sortiment FROM tab__sortiment TSO WHERE TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment_hak FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_sortiment=" . $idSortiment . "))";
                if (Nastaveni::DEBUG) {
                    Func::Log("kosik.php pridat-hak aktualizovat: " . $q);
                }
                Sql::get()->query($q);
            } elseif ($idKosik > 0 && $akce == "pridat") {
                $q = "UPDATE tab__kosik SET pocet_kusu_kosik = pocet_kusu_kosik + $pocet WHERE " . (($this->idUzivatel > 0) ? " id_uzivatel = " . $this->idUzivatel : " kod_kosik = '" . $this->kod . "'") . " AND id_sortiment IN (SELECT TSO.id_sortiment FROM tab__sortiment TSO WHERE TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment_hak FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_sortiment=" . $idSortiment . "))";
                if (Nastaveni::DEBUG) {
                    Func::Log("kosik.php pridat-hak aktualizovat: " . $q);
                }
                Sql::get()->query($q);
            } elseif ($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) == 0) {
                $q = "DELETE FROM tab__kosik WHERE " . (($this->idUzivatel > 0) ? " id_uzivatel = " . $this->idUzivatel : " kod_kosik = '" . $this->kod . "'") . " AND id_sortiment IN (SELECT TSO.id_sortiment FROM tab__sortiment TSO WHERE TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment_hak FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_sortiment=" . $idSortiment . "))";
                if (Nastaveni::DEBUG) {
                    Func::Log("kosik.php pridat-hak aktualizovat na 0: " . $q);
                }
                Sql::get()->query($q);
            } else {
                $q = "
                        INSERT INTO tab__kosik (
                            id_uzivatel, kod_kosik, id_sortiment, pocet_kusu_kosik, datum_vlozeno, je_aktivni
                        ) SELECT 
                            " . ($this->idUzivatel > 0 ? $this->idUzivatel : "NULL") . ", '" . $this->kod . "', TSO.id_sortiment, $pocet, NOW(), 1
                         FROM tab__sortiment TSO WHERE TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment_hak FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_sortiment=" . $idSortiment . ")";
                if (Nastaveni::DEBUG) {
                    Func::Log("kosik.php pridat-hak: " . $q);
                }
                Sql::get()->query($q);
            }


            $this->souhrn();
            return true;
        } else {
            return false;
        }
    }

    public function vratSouhrn() {
        $XML = Func::vytvorXML("kosik_souhrn");
        $XML->firstChild->appendChild($XML->createElement("pocet_polozek", intval($this->pocetPolozek)));
        $XML->firstChild->appendChild($XML->createElement("pocet_kusu", intval($this->pocetKusu)));
        $XML->firstChild->appendChild($XML->createElement("celkova_cena_bez_dph", intval($this->celkovaCenaBezDPH)));
        $XML->firstChild->appendChild($XML->createElement("celkova_cena_s_dph", intval($this->celkovaCenaSDPH)));
        return $XML;
    }

    private function souhrn() {
        $agregace = Sql::get()->pole("
        SELECT
            COUNT(TKO.id_kosik) as pocet_polozek,
            SUM(TKO.pocet_kusu_kosik) as pocet_kusu,
            SUM(TSO.cena_kc_bez_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_bez_dph,
            SUM(TSO.cena_kc_s_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_s_dph
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
        WHERE
        " . (($this->idUzivatel > 0) ? "TKO.id_uzivatel = " . $this->idUzivatel : "TKO.kod_kosik = '" . $this->kod . "'")
                , true);
        $this->pocetPolozek = $agregace["pocet_polozek"];
        $this->pocetKusu = $agregace["pocet_kusu"];
        $this->celkovaCenaBezDPH = $agregace["celkova_cena_bez_dph"];
        $this->celkovaCenaSDPH = $agregace["celkova_cena_s_dph"];
        if (Nastaveni::DEBUG) {
            Func::Log("kosik souhrn(): pocetPolozek=" . $this->pocetPolozek . ";pocetKusu=" . $this->pocetKusu . ",celkovaCenaBezDPH=" . $this->celkovaCenaBezDPH . ",celkovaCenaSDPH=" . $this->celkovaCenaSDPH);
        }
    }

    public function vratDetail() {
        $q = "
        SELECT
            1 as Tag,
            null as Parent,
            TSO.id_sortiment as `sortiment!1!id!idref`,
            TSO.nazev_sortiment as `sortiment!1!nazev!element`,
            -- TSO.skladove_cislo_sortiment as `sortiment!1!skladove_cislo!element`,
            TSO.id_dostupnost as `sortiment!1!id_dostupnost!element`,
            CD.nazev_dostupnost_cz as `sortiment!1!nazev_dostupnost_cz!element`,
            TSO.nazev_pro_uri_sortiment as `sortiment!1!nazev_pro_uri_sortiment!element`,
            TKO.pocet_kusu_kosik as `sortiment!1!pocet_kusu!element`,
            TSO.cena_kc_bez_dph_sortiment as `sortiment!1!cena_bez_dph!element`,
            TSO.cena_kc_s_dph_sortiment as `sortiment!1!cena_s_dph!element`,
            (TSO.cena_kc_bez_dph_sortiment*TKO.pocet_kusu_kosik) as `sortiment!1!celkova_cena_bez_dph!element`,
            (TSO.cena_kc_s_dph_sortiment*TKO.pocet_kusu_kosik) as `sortiment!1!celkova_cena_s_dph!element`,
            TSO.id_soubor_obrazek_hlavni_sortiment as `sortiment!1!id_soubor_obrazek_hlavni_sortiment!element`,
            STO.nazev_soubor as `sortiment!1!nazev_soubor!element`,
            TSOP.nazev_sortiment_preklad  as `sortiment!1!nazev_sortiment_preklad!element`,
            TSOP.anotace_sortiment_preklad  as `sortiment!1!anotace_sortiment_preklad!element`,
            CONCAT(TST.cesta_stranka,CONCAT(TSO.nazev_pro_uri_sortiment,'/'))   as `sortiment!1!cesta_sortiment!element`,
            TSO.je_zakazano_samostatne_objednat  as `sortiment!1!je_zakazano_samostatne_objednat!element`
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
            LEFT JOIN sys_tab__soubor STO ON STO.id_soubor = TSO.id_soubor_obrazek_hlavni_sortiment
            LEFT JOIN tab__sortiment_preklad TSOP ON TSOP.id_sortiment = TSO.id_sortiment AND TSOP.id_jazyk=1
            LEFT JOIN tab__stranka TST ON TST.id_stranka = TSOP.id_stranka AND TST.je_aktivni=1
            LEFT JOIN cis__dostupnost CD ON CD.id_dostupnost=TSO.id_dostupnost
        WHERE
            " . (($this->idUzivatel > 0) ? "TKO.id_uzivatel = " . $this->idUzivatel : "TKO.kod_kosik = '" . $this->kod . "'") . "
            AND TKO.je_aktivni = 1
            AND TSO.je_aktivni = 1
        ORDER BY TKO.id_kosik ASC
        ";
        return Sql::get()->xml($q, "kosik_detail");
    }

    private function prevedKosik() {
        if (intval($this->idUzivatel) > 0 && strlen(Func::prectiCookie("kodKosiku")) > 0) {
            $q = "UPDATE tab__kosik SET id_uzivatel = " . intval($this->idUzivatel) . ", kod_kosik = '' WHERE kod_kosik = '" . Func::prectiCookie("kodKosiku") . "'";
            if (Sql::get()->query($q)) {
                Func::zapisCookie("kodKosiku", "");
                return true;
            }
        }
        return false;
    }

    public function vymazat() {
        $q = "DELETE FROM tab__kosik WHERE " . (($this->idUzivatel > 0) ? "id_uzivatel = " . $this->idUzivatel : "kod_kosik = '" . $this->kod . "'");
        if (Nastaveni::DEBUG) {
            Func::Log("Kosik.php() vymazat() query:" . $q);
        }
        return Sql::get()->query($q);
    }

}
