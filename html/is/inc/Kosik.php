<?php
class Kosik {
    private $Auth = false;
    public  $pocetPolozek = 0;
    public  $pocetKusu = 0;
    public  $celkovaCenaBezDPH = 0;
    public  $celkovaCenaSDPH = 0;
    public  $kod = false;
    public  $idUzivatel = 0;
    public  $login = "";
    
    public function __construct()
    {
        try {
            $this->Auth = new Auth;
            if(intval($this->Auth->idUzivatel) == 0) throw new Exception();
            $this->idUzivatel = $this->Auth->idUzivatel;
            $this->login = $this->Auth->login;
            $this->prevedKosik();

        } catch(Exception $e) {
            $this->kod = strlen(Func::prectiCookie("kodKosiku")) > 0 ? Func::prectiCookie("kodKosiku") : Func::vratNahodnyRetezec(50);
            Func::zapisCookie("kodKosiku",$this->kod);
        }
        $this->souhrn();
    }
    
    public function aktualizovat($akce, $pocet, $idSortiment)
    {
        $q = "SELECT id_kosik FROM tab__kosik WHERE id_sortiment = $idSortiment AND je_aktivni = 1";
        $q .= (($this->idUzivatel > 0) ? " AND id_uzivatel = " . $this->idUzivatel : " AND kod_kosik = '" . $this->kod . "'");
        $idKosik = intval(Sql::get()->hodnota($q));
        
        if($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) > 0) {
            $q = "UPDATE tab__kosik SET pocet_kusu_kosik = $pocet WHERE id_kosik = $idKosik";

        } elseif($idKosik > 0 && $akce == "aktualizovat" && intval($pocet) == 0) {
            $q = "DELETE FROM tab__kosik WHERE id_kosik = $idKosik";

        } elseif($idKosik > 0 && $akce == "pridat") {
            $q = "UPDATE tab__kosik SET pocet_kusu_kosik = pocet_kusu_kosik + $pocet WHERE id_kosik = $idKosik";

        } else {
            $q = "
            INSERT INTO tab__kosik (
                id_uzivatel, kod_kosik, id_sortiment, pocet_kusu_kosik, datum_vlozeno, je_aktivni
            ) VALUES (
                " . ($this->idUzivatel > 0 ? $this->idUzivatel : "NULL") . ", '" . $this->kod . "', $idSortiment, $pocet, NOW(), 1
            )";
        }

        if(Sql::get()->query($q)) {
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
    
    private function souhrn()
    {
        $agregace = Sql::get()->pole("
        SELECT
            COUNT(TKO.id_kosik) as pocet_polozek,
            SUM(TKO.pocet_kusu_kosik) as pocet_kusu,
            SUM(TSO.cena_bez_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_bez_dph,
            SUM(TSO.cena_s_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_s_dph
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
    }
    
    public function vratDetail()
    {
        $q = "
        SELECT
            1 as Tag,
            null as Parent,
            TSO.id_sortiment as `sortiment!1!id!idref`,
            TSO.nazev_sortiment as `sortiment!1!nazev!element`,
            TSO.skladove_cislo_sortiment as `sortiment!1!skladove_cislo!element`,
            TSO.nazev_pro_uri_sortiment as `sortiment!1!nazev_pro_uri!element`,
            TKO.pocet_kusu_kosik as `sortiment!1!pocet_kusu!element`,
            TSO.cena_bez_dph_sortiment as `sortiment!1!cena_bez_dph!element`,
            TSO.cena_s_dph_sortiment as `sortiment!1!cena_s_dph!element`,
            (TSO.cena_bez_dph_sortiment*TKO.pocet_kusu_kosik) as `sortiment!1!celkova_cena_bez_dph!element`,
            (TSO.cena_s_dph_sortiment*TKO.pocet_kusu_kosik) as `sortiment!1!celkova_cena_s_dph!element`
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
        WHERE
            " . (($this->idUzivatel > 0) ? "TKO.id_uzivatel = " . $this->idUzivatel : "TKO.kod_kosik = '" . $this->kod . "'") . "
            AND TKO.je_aktivni = 1
            AND TSO.je_aktivni = 1
        ";
        return Sql::get()->xml($q, "kosik_detail");
    }
    
    private function prevedKosik()
    {
        if(intval($this->idUzivatel) > 0 && strlen(Func::prectiCookie("kodKosiku")) > 0) {
            $q = "UPDATE tab__kosik SET id_uzivatel = " . intval($this->idUzivatel) . ", kod_kosik = '' WHERE kod_kosik = '" . Func::prectiCookie("kodKosiku") . "'";
            if(Sql::get()->query($q)) {
                Func::zapisCookie("kodKosiku","");
                return true;
            }
        }
        return false;
    }
    
    public function vymazat()
    {
        return Sql::get()->query("DELETE FROM tab__kosik WHERE id_uzivatel = " . intval($this->idUzivatel));
    }
}
