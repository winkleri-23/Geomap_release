<?php

class Modul {

    public $RootElement = null;
    public $Predfiltr = "vsechny";
    public $OrderBy = null;
    public $OrderBySmer = "ASC";
    public $Akce = "seznam";
    public $IdZaznam = null;
    public $kodJazyk = null;
    public $idJazyk = null;
    public $Where = null;
    public $zaznamuNaStranku = null;
    public $XMLDefinice = null;
    public $XMLVystup = null;
    public $jeVystup = true;
    public $jeNalezeno = false;
    public $skupinaSeznam = array();
    public $pridatStrankovani = false;
    public $editovatelne = false;
    public $publikovatelne = false;
    public $NazevModul = null;
    public $SkupinaModulu = null;
    public $pridatNavazujici = true;
    private $indexace = "";
    private $idUzivatel = 0;
    private $sql = array("SELECT" => array(), "FROM" => array(), "JOIN" => array(), "ORDER" => array(), "WHERE" => array());
    private $CestaXMLDefinice = null;
    private $Cache;
    protected $sqlPravoZapis = false;
    protected $idZaznamSeznam = false;
    public $pravoZapis = null;

    const NAHRADA_HESLA = "************";

    protected function nactiModul($NazevModul) {
        $this->Cache = new Cache();
        $this->NazevModul = $NazevModul;
        $this->CestaXMLDefinice = $_SERVER['DOCUMENT_ROOT'] . "/" . Nastaveni::GET("CestaModul") . "/%NazevModul%.xml";

        if ($this->vratCestaXMLDefinice()) {
            $this->XMLDefinice = new DOMDocument("1.0", "UTF-8");
            $this->XMLDefinice->preserveWhiteSpace = false;
            $this->XMLDefinice->formatOutput = true;
            $this->XMLDefinice->load($this->VratCestaXMLDefinice());

            $this->zaznamuNaStranku = Func::getElementValue($this->XMLDefinice, "zaznamu_na_stranku");
            $this->editovatelne = (intval($this->XMLDefinice->firstChild->getAttribute("editovatelne")) === 1);
            $this->publikovatelne = (intval($this->XMLDefinice->firstChild->getAttribute("publikovatelne")) === 1);
            $this->SkupinaModulu = $this->XMLDefinice->firstChild->getAttribute("skupina_modulu");

            if (Func::overParametr("rezim", "admin") && !Func::prectiParametr("modul")) {
                Preklad::get()->setCategory($this->XMLDefinice);
            }
        }
    }

    public function overPrava() {
        $Auth = new Auth;
        $jeOpravnen = false;
        $xpath = new DOMXPath($this->XMLDefinice);
        $rezim = Func::prectiParametr("rezim");
        $nazevRole = "";
        $this->idUzivatel = intval($Auth->idUzivatel);

        // Overeni prava na modul
        $roleSeznam = $xpath->query("/modul/role_seznam/role");
        for ($r = 0; $r < $roleSeznam->length; $r++) {
            $role = $roleSeznam->item($r);
            $nazevRole = $role->getAttribute("role");
            $nazevRezim = $role->getAttribute("rezim");

            if ($jeOpravnen == false && Func::overParametr("rezim", $nazevRezim)) {
                try {
                    $jeOpravnen = $Auth->overOpravneni($nazevRole);
                    $role->setAttribute("povoleno", "1");
                } catch (Exception $e) {
                    $jeOpravnen == false;
                    $role->setAttribute("povoleno", "0");
                }
            } else {
                $role->setAttribute("povoleno", "0");
            }
        }
        if ($jeOpravnen == false)
            throw new Exception(Preklad::get()->translate("php-error-authorization-modul", array($rezim, $this->NazevModul)));


        // overeni prava na akci
        if ($jeOpravnen == true) {
            $jeOpravnen = false;
            $akceSeznam = $xpath->query("/modul/akce_seznam/akce");

            for ($a = 0; $a < $akceSeznam->length; $a++) {
                $akce = $akceSeznam->item($a);
                $nazevRole = $akce->getAttribute("role");
                $nazevAkce = $akce->getAttribute("nazev");
                $nazevRezim = $akce->getAttribute("rezim");

                if ($jeOpravnen == false && $nazevAkce == $this->Akce && Func::overParametr("rezim", $nazevRezim)) {
                    try {
                        $jeOpravnen = $Auth->overOpravneni($nazevRole);
                    } catch (Exception $e) {
                        $jeOpravnen = false;
                    }
                }

                try {
                    $Auth->overOpravneni($nazevRole);
                    $akce->setAttribute("povoleno", "1");
                } catch (Exception $e) {
                    $akce->setAttribute("povoleno", "0");
                }
            }
        }
        if ($jeOpravnen == false)
            throw new Exception(Preklad::get()->translate("php-error-authorization-modul-action", array($rezim, $this->NazevModul, $this->Akce)));


        // overeni prava na predfiltry
        if ($jeOpravnen) {
            $predfiltrSeznam = $xpath->query("/modul/predfiltr_seznam/predfiltr");
            for ($p = 0; $p < $predfiltrSeznam->length; $p++) {
                $predfiltr = $predfiltrSeznam->item($p);
                $nazevRezim = $predfiltr->getAttribute("rezim");
                $nazevRole = $predfiltr->getAttribute("role");

                try {
                    $Auth->overOpravneni($nazevRole);

                    if (!Func::overParametr("rezim", $nazevRezim) && $nazevRezim != "")
                        throw new Exception;

                    $predfiltr->setAttribute("povoleno", "1");
                } catch (Exception $e) {
                    $predfiltr->setAttribute("povoleno", "0");
                }
            }
        }
    }

    protected function aktualizujStrom() {
        if (Nastaveni::DEBUG) {
            Func::Log("modul.php aktualizujStrom() start");
        }
        $Query = "DELETE FROM sys_tab__strom WHERE id_zaznam = {$this->IdZaznam} AND modul = '{$this->NazevModul}'";
        Sql::get()->query($Query);
        if (Nastaveni::DEBUG) {
            Func::Log("modul.php 1. delete query:" . $Query);
        }
        $infoDB = $this->vratInfoDatabaze();
        $Query = "DELETE FROM sys_tab__strom WHERE modul = '{$this->NazevModul}' AND id_zaznam NOT IN (SELECT " . $infoDB["id_sloupec"]["nazev"] . " FROM " . $infoDB["tabulka"]["nazev"] . " WHERE je_aktivni = 1)";
        Sql::get()->query($Query);
        if (Nastaveni::DEBUG) {
            Func::Log("modul.php 2. delete query:" . $Query);
        }
        if ($this->publikovatelne == true) {
            $this->Cache->clear();

            $jeRoot = true;

            $nazevProUri = $this->vratNazevProUri();
            $xpath = new DOMXPath($this->XMLDefinice);
            $nadrizenaInformace = $xpath->query("/modul/nadrizena_informace_seznam/nadrizena_informace");
            if ($nadrizenaInformace->length > 0) {
                for ($i = 0; $i < $nadrizenaInformace->length; $i++) {
                    $nazevModul = $nadrizenaInformace->item($i)->getAttribute("modul");
                    $modul = Func::vratModul($nazevModul);
                    $Where = preg_replace("#\%id_zaznam\%#", strval($this->IdZaznam), $nadrizenaInformace->item($i)->nodeValue);

                    $infoDB = $modul->vratInfoDatabaze();
                    $QueryId = "SELECT {$infoDB["id_sloupec"]["nazev"]} as id_zaznam FROM {$infoDB["tabulka"]["nazev"]} as {$infoDB["tabulka"]["alias"]} WHERE ({$Where})";

                    $idSeznam = Sql::get()->pole($QueryId);
                    if (is_array($idSeznam)) {
                        foreach ($idSeznam as $id) {
                            $jeRoot = false;
                            $modul->IdZaznam = $id;

                            $Query = "
							INSERT INTO sys_tab__strom (id_zaznam, id_zaznam_nadrizeny, modul, modul_nadrizeny, nazev_pro_uri_zaznam)
							SELECT
								{$this->IdZaznam} as id_zaznam,
								{$infoDB["id_sloupec"]["nazev"]} as id_zaznam_nadrizeny,
								'{$this->NazevModul}' as modul,
								'{$modul->NazevModul}' as modul_nadrizeny,
								'{$nazevProUri}' as nazev_pro_uri_zaznam
							FROM
								{$infoDB["tabulka"]["nazev"]}
							WHERE
								({$infoDB["id_sloupec"]["nazev"]} = {$id["id_zaznam"]}) AND (je_aktivni = 1)
							";
                            if (Nastaveni::DEBUG) {
                                Func::Log("modul.php insert query:" . $Query);
                            }
                            Sql::get()->query($Query);
                        }
                    }
                }
            }

            if ($jeRoot) {
                $infoDB = $this->vratInfoDatabaze();
                $Query = "
				INSERT INTO sys_tab__strom (id_zaznam, id_zaznam_nadrizeny, modul, modul_nadrizeny, nazev_pro_uri_zaznam)
				SELECT
					{$infoDB["id_sloupec"]["nazev"]} as id_zaznam,
					NULL as id_zaznam_nadrizeny,
					'{$this->NazevModul}' as modul,
					NULL as modul_nadrizeny,
					'{$nazevProUri}' as nazev_pro_uri_zaznam
				FROM
					{$infoDB["tabulka"]["nazev"]}
				WHERE
					({$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}) AND (je_aktivni = 1)
				";
                Sql::get()->query($Query);
                if (Nastaveni::DEBUG) {
                    Func::Log("modul.php insert jeRoot query:" . $Query);
                }
            }
        }
    }

    private function vratCestaXMLDefinice() {
        $Cesta = preg_replace("/%NazevModul%/", $this->NazevModul, $this->CestaXMLDefinice);
        if (file_exists($Cesta)) {
            return $Cesta;
        } else {
            $this->CestaXMLDefinice = null;
            return false;
        }
    }

    protected function vrat() {
        $this->overPrava();

        // Deklarace promennych a ziskani info
        $xpath = new DOMXPath($this->XMLDefinice);
        $infoDB = $this->vratInfoDatabaze();
        $infoDBSkupina = null;
        $infoDBPolozka = null;
        $TagZaznam = 1;
        $TagSkupina = 1;
        $TagPolozka = 1;
        $ParentZaznam = 0;
        $ParentSkupina = 0;
        $ParentPolozka = 0;
        $zasobnikTag = $TagZaznam;

        // Pridani zakladnich selectu
        $this->sqlSelectAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), "Tag", strval($TagZaznam), "sys");
        $this->sqlSelectAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), "Parent", "NULL", "sys");
        $this->sqlFromAdd($TagZaznam, $infoDB["tabulka"]["nazev"], $infoDB["tabulka"]["alias"]);

        // Pridani selectu pro order by
        if ($this->OrderBy) {
            $sqlPolozka = $infoDB["tabulka"]["alias"] . "." . $this->OrderBy;
            $this->sqlSelectAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), $this->OrderBy, $sqlPolozka, "razeni");
            $this->sqlOrderAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), $this->OrderBy, "hide", $this->OrderBySmer);
        }

        $razeni = $xpath->query("/modul/razeni_seznam/razeni");
        for ($r = 0; $r < $razeni->length; $r++) {
            $sqlPolozka = $infoDB["tabulka"]["alias"] . "." . $razeni->item($r)->getAttribute("nazev");
            $this->sqlSelectAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), $razeni->item($r)->getAttribute("nazev"), $sqlPolozka, "element");
            $this->sqlOrderAdd($TagZaznam, $ParentZaznam, strtolower($this->NazevModul), $razeni->item($r)->getAttribute("nazev"), "element", $razeni->item($r)->getAttribute("smer_razeni"));
        }

        $polozka_pro_nahrazeni = Array();

        // Prochazeni skupin
        $skupina_seznam = $xpath->query("/modul/skupina_seznam/skupina");
        for ($s = 0; $s < $skupina_seznam->length; $s++) {
            $skupina = $skupina_seznam->item($s);
            $infoDBSkupina = $this->vratInfoDatabaze($skupina->getAttribute("nazev"));


            // pokud není skupina v povolených, neprovedem
            if ((array_search($skupina->getAttribute("nazev"), $this->skupinaSeznam) === false) && (count($this->skupinaSeznam) > 0))
                continue;


            $ParentSkupina = $TagZaznam;
            $zasobnikTag += 1;
            $TagSkupina = $zasobnikTag;

            // Pridani obalovaciho elementu v pripade seznamu
            if (intval($skupina->getAttribute("seznam")) == 1) {
                // Pridani zakladnich selectu a from klauzuli pro obalovaci element
                $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev") . "_seznam", "Tag", strval($TagSkupina), "sys");
                $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev") . "_seznam", "Parent", strval($ParentSkupina), "sys");
                $this->sqlFromAdd($TagSkupina, $infoDB["tabulka"]["nazev"], $infoDB["tabulka"]["alias"]);

                $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev") . "_seznam", "razeni", "1", "razeni");
                $this->sqlOrderAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev") . "_seznam", "razeni", "hide");

                $ParentSkupina = $TagSkupina;
                $zasobnikTag += 1;
                $TagSkupina = $zasobnikTag;

                $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBSkupina["id_sloupec"]["nazev"], $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBSkupina["id_sloupec"]["nazev"], "element");
                $this->sqlOrderAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBSkupina["id_sloupec"]["nazev"], "element");
            }

            // Pridani zakladnich selectu a from klauzuli pro element
            $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "Tag", strval($TagSkupina), "sys");
            $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "Parent", strval($ParentSkupina), "sys");
            $this->sqlFromAdd($TagSkupina, $infoDB["tabulka"]["nazev"], $infoDB["tabulka"]["alias"]);

            if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                $this->sqlJoinAdd($TagSkupina, $infoDBSkupina["tabulka"]["nazev"], $infoDBSkupina["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
            } else {
                $this->sqlJoinAdd($TagSkupina, $infoDBSkupina["tabulka"]["nazev"], $infoDBSkupina["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
            }

            // Prochazeni polozek
            $polozka_seznam = $xpath->query("polozka_seznam/polozka", $skupina);
            for ($p = 0; $p < $polozka_seznam->length; $p++) {
                $TagPolozka = $TagSkupina;
                $ParentPolozka = $ParentSkupina;

                $polozka = $polozka_seznam->item($p);
                $infoDBPolozka = $this->vratInfoDatabaze($skupina->getAttribute("nazev"), $polozka->getAttribute("nazev"));

                // Vyber jednotlivych polozek
                if ($polozka->getAttribute("datovy_typ") == "ciselnik") {
                    // pridani selectu pro ciselnik
                    $infoDBCiselnik = $this->vratInfoCiselnik($skupina->getAttribute("nazev"), $polozka->getAttribute("nazev"));

                    $sqlPolozka = $infoDBCiselnik["tabulka"]["alias"] . "." . $infoDBCiselnik["id_sloupec"]["nazev"];
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBCiselnik["id_sloupec"]["alias"], $sqlPolozka, "element");

                    $sqlPolozka = $infoDBCiselnik["tabulka"]["alias"] . "." . $infoDBCiselnik["nazev_sloupec"]["nazev"];
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBCiselnik["nazev_sloupec"]["alias"], $sqlPolozka, "element");

                    foreach ($infoDBCiselnik["doplnkovy_sloupec"] as $doplnkovySloupec) {
                        $sqlPolozka = $infoDBCiselnik["tabulka"]["alias"] . "." . $doplnkovySloupec["nazev"];
                        $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $doplnkovySloupec["alias"], $sqlPolozka, "element");
                    }

                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }

                    if ($infoDBCiselnik["sql"]) {
                        $sqlTabulka = "(" . $infoDBCiselnik["sql"] . ")";
                    } else {
                        $sqlTabulka = $infoDBCiselnik["tabulka"]["nazev"];
                    }

                    if (strlen($infoDBPolozka["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $sqlTabulka, $infoDBCiselnik["tabulka"]["alias"], $infoDBPolozka["tabulka"]["provazujici_sloupec"], $infoDBPolozka["tabulka"]["alias"], $infoDBPolozka["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $sqlTabulka, $infoDBCiselnik["tabulka"]["alias"], $infoDBCiselnik["id_sloupec"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBPolozka["nazev_sloupec"]["nazev"]);
                    }
                } elseif ($polozka->getAttribute("datovy_typ") == "logicky_stav") {
                    // pridani selectu pro logicky stav
                    $AliasLogickyStav = "LS_" . $infoDBPolozka["nazev_sloupec"]["nazev"];
                    $TabulkaLogickyStav = "cis__logicky_stav";
                    $IdSloupecLogickyStav = "id_logicky_stav";
                    $NazevSloupecLogickyStav = "nazev_logicky_stav";

                    $sqlPolozka = $AliasLogickyStav . "." . $IdSloupecLogickyStav;
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "id_" . $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");

                    $sqlPolozka = $AliasLogickyStav . "." . $NazevSloupecLogickyStav;
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "nazev_" . $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");

                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }

                    $this->sqlJoinAdd($TagSkupina, $TabulkaLogickyStav, $AliasLogickyStav, $IdSloupecLogickyStav, $infoDBPolozka["tabulka"]["alias"], $infoDBPolozka["nazev_sloupec"]["nazev"]);
                } elseif ($polozka->getAttribute("datovy_typ") == "datum") {
                    // pridani selectu pro datum
                    if ($infoDBPolozka["nazev_sloupec"]["maska"] != null) {
                        $sqlPolozka = $infoDBPolozka["nazev_sloupec"]["maska"];
                    } else {
                        $sqlPolozka = "DATE_FORMAT(" . $infoDBPolozka["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . ",'%d.%m.%Y')";
                    }

                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");
                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }
                } elseif ($polozka->getAttribute("datovy_typ") == "datumcas") {
                    // pridani selectu pro datum
                    if ($infoDBPolozka["nazev_sloupec"]["maska"] != null) {
                        $sqlPolozka = $infoDBPolozka["nazev_sloupec"]["maska"];
                    } else {
                        $sqlPolozka = "DATE_FORMAT(" . $infoDBPolozka["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . ",'%d.%m.%Y %H:%i:%S')";
                    }

                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");
                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }
                } elseif ($polozka->getAttribute("datovy_typ") == "soubor") {
                    // pridani selectu pro soubor
                    $AliasSoubor = "SSO_" . $infoDBPolozka["nazev_sloupec"]["nazev"];
                    $TabulkaSoubor = "sys_tab__soubor";
                    $IdSloupecSoubor = "id_soubor";

                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "id_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . $IdSloupecSoubor, "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "nazev_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "nazev_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "id_typ_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "id_typ_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "filename_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "filename_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "sirka_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "sirka_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "sirka_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "sirka_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "sirka_original_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "sirka_original_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "sirka_max_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "sirka_max_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "sirka_max_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "sirka_max_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "vyska_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "vyska_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "vyska_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "vyska_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "vyska_original_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "vyska_original_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "vyska_max_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "vyska_max_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "vyska_max_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "vyska_max_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_original_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_original_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_vystup_nahled_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_vystup_nahled_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_vystup_zvetsena_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_vystup_zvetsena_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "velikost_vystup_original_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "velikost_vystup_original_soubor", "element");
                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), "nazev_velikost_soubor_" . $infoDBPolozka["nazev_sloupec"]["alias"], $AliasSoubor . "." . "nazev_velikost_soubor", "element");

                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }
                    $this->sqlJoinAdd($TagSkupina, $TabulkaSoubor, $AliasSoubor, $IdSloupecSoubor, $infoDBPolozka["tabulka"]["alias"], $infoDBPolozka["nazev_sloupec"]["nazev"]);
                } elseif ($polozka->getAttribute("datovy_typ") == "heslo") {
                    // pridani selectu pro ostatni polozky
                    if ($infoDBPolozka["nazev_sloupec"]["maska"] != null) {
                        $sqlPolozka = $infoDBPolozka["nazev_sloupec"]["maska"];
                    } else {
                        $sqlPolozka = "'" . self::NAHRADA_HESLA . "'";
                    }

                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");
                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }
                } else {
                    // pridani selectu pro ostatni polozky
                    if ($infoDBPolozka["nazev_sloupec"]["maska"] != null) {
                        $sqlPolozka = $infoDBPolozka["nazev_sloupec"]["maska"];
                    } else {
                        $sqlPolozka = $infoDBPolozka["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"];
                    }

                    $this->sqlSelectAdd($TagSkupina, $ParentSkupina, $skupina->getAttribute("nazev"), $infoDBPolozka["nazev_sloupec"]["alias"], $sqlPolozka, "element");
                    if (strlen($infoDBSkupina["tabulka"]["provazujici_sloupec"]) > 0) {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"], $infoDB["tabulka"]["alias"], $infoDBSkupina["tabulka"]["provazujici_sloupec"]);
                    } else {
                        $this->sqlJoinAdd($TagSkupina, $infoDBPolozka["tabulka"]["nazev"], $infoDBPolozka["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"], $infoDB["tabulka"]["alias"], $infoDB["id_sloupec"]["nazev"]);
                    }

                    $polozka_pro_nahrazeni[] = array("skupina" => $skupina->getAttribute("nazev"), "polozka" => $infoDBPolozka["nazev_sloupec"]["alias"]);
                }
            }
        }

        // Pridani tag a parent do order by
        $this->sqlOrderAdd(99, "NULL", null, "Tag", "sys");
        $this->sqlOrderAdd(99, "NULL", null, "Parent", "sys");

        // pridani where klauzule
        $this->sqlWhereAdd();

        // Sestaveni dotazu
        $Query = $this->sqlSestav();
        //Func::Promenna($Query);
        //if($this->NazevModul == "projekt") Func::promenna($Query);

        if (!$this->RootElement) {
            $this->RootElement = strtolower($this->NazevModul) . "_" . $this->Akce;
        }

        $this->XMLVystup = Sql::get()->xml($Query, $this->RootElement, Func::overParametr("rezim", "admin"));

        if (!is_object($this->XMLVystup))
            return false;

        // Nahrazeni kodu obrazku XML daty
        if (Func::overParametr("rezim", "prezentace")) {
            $XPath = new DOMXPath($this->XMLVystup);
            foreach ($polozka_pro_nahrazeni as $polozka) {

                $cesta = "//" . $this->RootElement . "/*" . "/" . $polozka["skupina"] . "/" . $polozka["polozka"];
                $nodeList = $XPath->query($cesta);

                foreach ($nodeList as $node) {

                    //Func::Log("NODE content: " . $node->nodeValue . "\n\n");

                    while (preg_match("/\{([a-z_]+)\|([0-9]+)\}/", $node->nodeValue, $Regs)) {
                        //Func::Log("regs1: " . $Regs[1]);
                        switch ($Regs[1]) {
                            case 'img';
                                $NazevModul = 'obrazek';
                                break;
                            case 'file';
                                $NazevModul = 'dokument';
                                break;
                            case 'uzivatel';
                                $NazevModul = 'uzivatel';
                                break;
                            case 'dokument_url';
                                $NazevModul = 'dokument';
                                break;
                            default:
                                $NazevModul = $Regs[1];
                                break;
                        }
                        $NazevIdentifikator = $Regs[1];
                        $IdZaznam = intval($Regs[2]);
                        $vystup = "";
                        //Func::Log("NazevIdentifikator:" . $NazevIdentifikator);
                        //Func::Log("IdZaznam:" . $IdZaznam);
                        if ($modul = Func::vratModul($NazevModul)) {
                            $modul->RootElement = $NazevModul . "_detail";
                            $modul->IdZaznam = $IdZaznam;
                            $modul->kodJazyk = $this->kodJazyk;

                            $myQ = 'SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk=\'' . $this->kodJazyk . '\'';
                            //Func::log("myQ:".$myQ);
                            //Func::log("myQ result:".Sql::get()->hodnota($myQ));

                            $modul->idJazyk = Sql::get()->hodnota($myQ);
                            if ($NazevIdentifikator == "dokument_url") {
                                $vystup = $modul->vratHTMLLink();
                            } else {
                                $vystup = $modul->vratHTML();
                            }
                        }

                        $node->nodeValue = preg_replace('/>/', '&gt;', preg_replace('/</', '&lt;', preg_replace('/&/', '&amp;', preg_replace("/\{" . $NazevIdentifikator . "\|" . $IdZaznam . "\}/", $vystup, $node->nodeValue)
                        )));
                    }
                }
            }
        }

        // overeni zda byl pridan nejaky zaznam
        if ($this->XMLVystup->firstChild->hasChildNodes())
            $this->jeNalezeno = true;

        // pridani strankovani
        if ($this->pridatStrankovani == true) {
            $strankovani = $this->vratInfoStrankovani();
            $XMLStrankovani = Func::array2XML($strankovani, "strankovani");
            $nStrankovani = $this->XMLVystup->importNode($XMLStrankovani->firstChild, true);
            $this->XMLVystup->firstChild->appendChild($nStrankovani);
        }

        if (Func::overParametr("rezim", "admin")) {
            if ($arrId = $this->overPravoZapis($this->idZaznamSeznam)) {
                $rootZaznam = strtolower($this->NazevModul);
                $XQ = "/{$this->RootElement}/{$rootZaznam}";
                $xpath = new DOMXPath($this->XMLVystup);
                $zaznam = $xpath->query($XQ);
                for ($z = 0; $z < $zaznam->length; $z++) {
                    $idZaznam = $xpath->query("{$infoDB["id_sloupec"]["alias"]}", $zaznam->item($z))->item(0)->nodeValue;
                    $zaznam->item($z)->setAttribute("pravo_zapis", "0");

                    foreach ($arrId as $id) {
                        if (intval($idZaznam) == intval($id)) {
                            $zaznam->item($z)->setAttribute("pravo_zapis", "1");
                        }
                    }
                }
            }

            $this->XMLDataAdmin();
        }

        // pridani navazujicich dat
        if ($this->pridatNavazujici) {
            $rootZaznam = strtolower($this->NazevModul);
            $XQ = "/{$this->RootElement}/{$rootZaznam}";
            $xpath = new DOMXPath($this->XMLVystup);
            $zaznam = $xpath->query($XQ);
            for ($z = 0; $z < $zaznam->length; $z++) {
                $idZaznam = $xpath->query("{$infoDB["id_sloupec"]["alias"]}", $zaznam->item($z))->item(0)->nodeValue;

                if ($idZaznam > 0) {
                    $nNavazujici = $this->vratNavazujiciData($idZaznam);
                    if ($nNavazujici) {
                        for ($c = 0; $c < $nNavazujici->firstChild->childNodes->length; $c++) {
                            $zaznam->item($z)->appendChild($this->XMLVystup->importNode($nNavazujici->firstChild->childNodes->item($c), true));
                        }
                    }
                }
            }
        }
    }

    private function overPravoZapis($idZaznam) {
        // Přidání příznaku pro právo zápisu
        if ($this->sqlPravoZapis) {
            $q = $this->sqlPravoZapis;
            $q = preg_replace("/%id_zaznam%/", $idZaznam, $q);
            $q = preg_replace("/%id_uzivatel%/", ($this->idUzivatel ? $this->idUzivatel : 0), $q);
            $arrId = Sql::get()->pole($q);
            if (is_array($arrId)) {
                $navrat = array();
                foreach ($arrId as $arrIdItem) {
                    $navrat[] = intval($arrIdItem["id"]);
                }
                return $navrat;
            }
        }
        return false;
    }

    private function vratNavazujiciData($idZaznam) {
        $nXML = Func::vytvorXML();
        if (is_object($this->XMLVystup)) {
            $infoNavazujici = $this->vratInfoNavazujici();
            foreach ($infoNavazujici as $Navazujici) {
                $modul = Func::vratModul($Navazujici["modul_navazujici"]);
                if ($modul != null) {
                    $infoDB = $this->vratInfoDatabaze();
                    $modul->Akce = $Navazujici["akce_navazujici"];
                    $modul->RootElement = $Navazujici["root"];
                    if ($Navazujici["order_by"] != null) {
                        $modul->OrderBy = $Navazujici["order_by"];
                    }
                    if ($Navazujici["order_by_smer"] != null) {
                        $modul->OrderBySmer = $Navazujici["order_by_smer"];
                    }
                    if ($Navazujici["where"] != "") {
                        $Navazujici["where"] = preg_replace("/%id_zaznam%/", $idZaznam, $Navazujici["where"]);
                        $modul->Where = "({$Navazujici["where"]})";
                        $modul->vratJazyk();
                        $modul->provedAkci();
                        if ($modul->jeVystup) {
                            $xpath = new DOMXPath($modul->XMLVystup);
                            $RootZaznam = strtolower($modul->NazevModul);
                            if ($xpath->query("/{$modul->RootElement}/{$RootZaznam}")->length > 0) {
                                $nXML->firstChild->appendChild($nXML->importNode($modul->XMLVystup->firstChild, true));
                            } else {
                                $nXML->firstChild->appendChild($nXML->createElement($modul->RootElement));
                            }
                        }
                    }
                }
            }
        }

        return $nXML;
    }

    public function vratInfoNavazujici() {
        $this->overPrava();

        $rezim = Func::prectiParametr("rezim");
        $akce = $this->Akce;

        $infoNavazujici = array();
        $xpath = new DOMXPath($this->XMLDefinice);
        $Query = "/modul/navazujici_modul_seznam/navazujici_modul[@rezim='{$rezim}' and @akce='{$akce}']";

        $nav = $xpath->query($Query);
        for ($n = 0; $n < $nav->length; $n++) {
            $nModulNavazujici = $nav->item($n)->getAttribute("modul_navazujici");
            $nRezim = $nav->item($n)->getAttribute("rezim");
            $nWhere = $nav->item($n)->nodeValue;
            $nAkce = $nav->item($n)->getAttribute("akce");
            $nAkceNavazujici = $nav->item($n)->getAttribute("akce_navazujici");
            $nRoot = $nav->item($n)->getAttribute("root");
            $nOrderBy = $nav->item($n)->getAttribute("order_by");
            $nOrderBySmer = $nav->item($n)->getAttribute("order_by_smer");

            $infoNavazujici[] = array
                (
                "modul_navazujici" => $nModulNavazujici,
                "rezim" => $nRezim,
                "where" => $nWhere,
                "akce" => $nAkce,
                "akce_navazujici" => $nAkceNavazujici,
                "root" => $nRoot,
                "order_by" => $nOrderBy,
                "order_by_smer" => $nOrderBySmer
            );
        }

        return $infoNavazujici;
    }

    private function sqlVyberId() {
        $infoDB = $this->vratInfoDatabaze();
        $infoStr = $this->vratInfoStrankovani();
        $where = "(" . implode(" AND ", $this->sql["WHERE"]) . ")";
        $Query = "SELECT {$infoDB["tabulka"]["alias"]}.{$infoDB["id_sloupec"]["nazev"]} as id FROM {$infoDB["tabulka"]["nazev"]} as {$infoDB["tabulka"]["alias"]} WHERE {$where} ORDER BY ";

        foreach ($this->sql["ORDER"][1] as $klic => $order) {
            if ($klic > 0) {
                $Query .= ", ";
            }

            $Query .= $order["AliasPolozka"] . " " . $order["Smer"];
        }

        $Query .= " LIMIT {$infoStr["pocet_zaznamu_zacatek"]}, {$infoStr["pocet_zaznamu_na_stranku"]}";

        //Func::promenna($Query);
        $zaznam = Sql::get()->pole($Query);
        $zaznamSeznam = "";
        if ($zaznam!=null && $zaznam!=false) {
        for ($i = 0; $i < sizeof($zaznam); $i++) {
            if ($i > 0) {
                $zaznamSeznam .= ",";
            }
            $zaznamSeznam .= $zaznam[$i]["id"];
        }
        }
        $zaznamSeznam = ($zaznamSeznam == "") ? "-2" : $zaznamSeznam;
        return $zaznamSeznam;
    }

    private function sqlSelectAdd($TagPolozka, $ParentPolozka, $NazevParent, $AliasPolozka, $SqlPolozka, $TypNode) {
        $this->sql["SELECT"][$TagPolozka][] = array
            (
            "Tag" => $TagPolozka,
            "Parent" => $ParentPolozka,
            "NazevParent" => $NazevParent,
            "AliasPolozka" => $AliasPolozka,
            "SqlPolozka" => preg_replace("/%id_uzivatel%/", (intval($this->idUzivatel) ? strval($this->idUzivatel) : "-1"), $SqlPolozka),
            "TypNode" => $TypNode
        );
    }

    private function sqlFromAdd($TagPolozka, $Tabulka, $Alias) {
        $this->sql["FROM"][$TagPolozka][$Alias] = "FROM {$Tabulka} as {$Alias}";
    }

    private function sqlJoinAdd($TagPolozka, $Tabulka, $Alias, $IdSloupec, $AliasNadrizeny, $IdSloupecNadrizeny) {
        $OverAktivni = false;

        if (preg_match("/(tab|cis)__.*/", $Tabulka) || $Tabulka == "sys_tab__uzivatel" || $Tabulka == "sys_tab__soubor") {
            $OverAktivni = true;
        }

        if (!array_key_exists($Alias, $this->sql["FROM"][$TagPolozka])) {
            if ($OverAktivni == true) {
                $this->sql["JOIN"][$TagPolozka][$Alias] = "LEFT OUTER JOIN {$Tabulka} as {$Alias} ON ({$Alias}.{$IdSloupec} = {$AliasNadrizeny}.{$IdSloupecNadrizeny} AND {$Alias}.je_aktivni = 1)";
            } else {
                $this->sql["JOIN"][$TagPolozka][$Alias] = "LEFT OUTER JOIN {$Tabulka} as {$Alias} ON ({$Alias}.{$IdSloupec} = {$AliasNadrizeny}.{$IdSloupecNadrizeny})";
            }
        }
    }

    private function sqlOrderAdd($TagPolozka, $ParentPolozka, $NazevParent, $AliasPolozka, $TypNode, $Smer = "ASC") {
        $this->sql["ORDER"][$TagPolozka][] = array
            (
            "Tag" => $TagPolozka,
            "Parent" => $ParentPolozka,
            "NazevParent" => $NazevParent,
            "AliasPolozka" => $AliasPolozka,
            "TypNode" => $TypNode,
            "Smer" => $Smer
        );
    }

    private function sqlWhereAdd() {
        $this->sql["WHERE"] = array();
        $infoDBZaznam = $this->vratInfoDatabaze();
        try {
            $auth = new Auth;
            $idUzivatel = $auth->idUzivatel;
        } catch (Exception $e) {
            $idUzivatel = 0;
        }


        // pridani WHERE klauzule z predfiltru
        $xpath = new DOMXPath($this->XMLDefinice);
        $rezim = Func::prectiParametr("rezim");
        $predfiltr = $xpath->query("/modul/predfiltr_seznam/predfiltr[(@nazev='" . $this->Predfiltr . "' and @rezim='" . $rezim . "') or (@nazev='" . $this->Predfiltr . "' and not(@rezim))]");

        for ($p = 0; $p < $predfiltr->length; $p++) {
            if (Func::overParametr("akce", "seznam")) {
                $posledniPredfiltr = array(
                    "modul" => $this->NazevModul,
                    "predfiltr" => $predfiltr->item($p)->getAttribute('nazev')
                );
                Func::zapisCookie("posledni_predfiltr", $posledniPredfiltr);
            }
            $this->sql["WHERE"][] = preg_replace("/%id_uzivatel%/", strval($idUzivatel), "(" . $predfiltr->item($p)->nodeValue . ")");
        }


        // Pridani WHERE z ID zaznamu
        if ($this->IdZaznam != null && $this->Akce != "seznam" && $this->Akce != "export") {
            $this->sql["WHERE"][] = $infoDBZaznam["tabulka"]["alias"] . "." . $infoDBZaznam["id_sloupec"]["nazev"] . " = " . $this->IdZaznam;
        }


        // Pridani uzivatelske WHERE
        if ($this->Where) {
            $infoDBZaznam = $this->vratInfoDatabaze();
            $this->sql["WHERE"][] = preg_replace("/%id_uzivatel%/", strval($idUzivatel), $this->Where);
        }

        // Pridani WHERE pro kod jazyka
        if ($this->kodJazyk) {
            $infoDBZaznam = $this->vratInfoDatabaze();
            $this->sql["WHERE"][] = $infoDBZaznam["tabulka"]["alias"] . ".id_jazyk IN (SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . $this->kodJazyk . "')";
        }

        // Pridani WHERE klauzule z filtrovani
        $filtrNovy = Func::prectiParametr("filtr");
        $filtr = Func::prectiCookie("filtr");

        if (($this->Akce == "seznam" || $this->Akce == "export") && Func::overParametr("rezim", "admin")) {
            if (isset($filtrNovy[$this->NazevModul]) && is_array($filtrNovy[$this->NazevModul]) && count($filtrNovy[$this->NazevModul]) > 0) {
                $filtr = $filtrNovy;
                Func::zapisCookie("filtr", $filtr);
            }

            if (Func::overParametr("zrusFiltr", "true")) {
                unset($filtr);
                Func::zapisCookie("filtr", null);
                Func::redir("/admin/" . $this->NazevModul . "/" . $this->Predfiltr . "/");
            }
        }

        if (isset($filtr[$this->NazevModul]) && is_array($filtr[$this->NazevModul])) {
            $xpath = new DOMXPath($this->XMLDefinice);

            $skupina = $xpath->query("/modul/skupina_seznam/skupina[polozka_seznam/polozka/@filtrovatelne='1']");
            for ($s = 0; $s < $skupina->length; $s++) {
                $skupinaNazev = $skupina->item($s)->getAttribute("nazev");

                $polozka = $xpath->query("polozka_seznam/polozka[@filtrovatelne='1']", $skupina->item($s));
                for ($p = 0; $p < $polozka->length; $p++) {
                    $polozkaNazev = $polozka->item($p)->getAttribute("nazev");
                    if (isset($filtr[$this->NazevModul][$skupinaNazev][$polozkaNazev])) {
                        $infoDBPolozka = $this->vratInfoDatabaze($skupinaNazev, $polozkaNazev);
                        $infoDBSkupina = $this->vratInfoDatabaze($skupinaNazev);
                        $infoDBZaznam = $this->vratInfoDatabaze();

                        $polozkaNazev = $polozka->item($p)->getAttribute("nazev");
                        $polozkaDatovyTyp = $polozka->item($p)->getAttribute("datovy_typ");
                        $polozkaSeznam = intval($skupina->item($s)->getAttribute("seznam"));

                        if ($polozkaSeznam == 1) {
                            $sqlPolozka = "(" . $infoDBZaznam["tabulka"]["alias"] . "." . $infoDBZaznam["id_sloupec"]["nazev"] . " IN (";
                            $sqlPolozka .= "SELECT " . $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBZaznam["id_sloupec"]["nazev"] . " ";
                            $sqlPolozka .= "FROM " . $infoDBSkupina["tabulka"]["nazev"] . " as " . $infoDBSkupina["tabulka"]["alias"] . " WHERE (";
                            $sqlPolozka .= "%where%";
                            $sqlPolozka .= ")))";
                        } else {
                            $sqlPolozka = "(%where%)";
                        }

                        $hledane = trim(strval($filtr[$this->NazevModul][$skupinaNazev][$polozkaNazev]));

                        if ($hledane) {
                            $hledane = preg_replace("#'#", "''", $hledane);
                            $hledane = preg_replace("# #", "%", $hledane);

                            if ($polozkaDatovyTyp == "ciselnik") {
                                $sqlWhere = $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . " = " . $hledane;
                            } elseif ($polozkaDatovyTyp == "logicky_stav") {
                                $sqlWhere = $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . "  = " . $hledane;
                            } elseif ($polozkaDatovyTyp == "cislo") {
                                $sqlWhere = $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . "  = " . $hledane;
                            } else {
                                $sqlWhere = $infoDBSkupina["tabulka"]["alias"] . "." . $infoDBPolozka["nazev_sloupec"]["nazev"] . " LIKE '%" . $hledane . "%'";
                            }

                            $sqlPolozka = preg_replace("#%where%#", $sqlWhere, $sqlPolozka);

                            $this->sql["WHERE"][] = $sqlPolozka;
                        }
                    }
                }
            }
        }
    }

    private function sqlSestav() {
        $sqlOdsazeni = "\t";
        $sqlRadek = "\n";
        $sqlAs = " AS ";
        $sqlUvozeni = "\"";
        $sqlOddeleni = "!";
        $sqlNull = "NULL";
        $sqlSelect = "\nSELECT\n";
        $sqlUnion = "\nUNION\n";
        $sqlWhere = "\nWHERE\n";
        $sqlOrder = "\nORDER BY\n";

        $sqlArray = array();

        $infoDB = $this->vratInfoDatabaze();
        $this->idZaznamSeznam = $this->sqlVyberId();
        $where = "{$infoDB["tabulka"]["alias"]}.{$infoDB["id_sloupec"]["nazev"]} IN (" . $this->idZaznamSeznam . ")";

        for ($Tag = 1; $Tag <= count($this->sql["SELECT"]); $Tag++) {
            $sqlArray[$Tag] = $sqlSelect;
            $selectArray = array();

            // Vygenerovani SELECT
            // Systemova hlavicka
            for ($t = 0; $t <= count($this->sql["SELECT"][$Tag]); $t++) {
                if (isset($this->sql["SELECT"][$Tag][$t]["TypNode"]) && $this->sql["SELECT"][$Tag][$t]["TypNode"] == "sys") {
                    $sloupec = $sqlOdsazeni;
                    $sloupec .= $this->sql["SELECT"][$Tag][$t]["SqlPolozka"];
                    $sloupec .= $sqlAs;
                    $sloupec .= $this->sql["SELECT"][$Tag][$t]["AliasPolozka"];
                    $selectArray[] = $sloupec;
                }
            }

            // Data
            for ($s = 1; $s <= count($this->sql["SELECT"]); $s++) {
                for ($p = 0; $p < count($this->sql["SELECT"][$s]); $p++) {
                    if ($this->sql["SELECT"][$s][$p]["TypNode"] != "sys") {
                        $sloupec = $sqlOdsazeni;

                        // Zjisteni zda pouzit null nebo sql do hodnoty
                        if ($s == $Tag) {
                            $sqlPolozka = $this->sql["SELECT"][$s][$p]["SqlPolozka"];
                        } else {
                            $sqlPolozka = $sqlNull;
                            $iTag = $Tag;
                            while ($iTag > 0) {
                                $iTag = $this->sql["SELECT"][$iTag][1]["Parent"];

                                if ($iTag == $s && array_key_exists($iTag, $this->sql["ORDER"])) {
                                    foreach ($this->sql["ORDER"][$iTag] as $o) {

                                        if ($this->sql["SELECT"][$s][$p]["AliasPolozka"] == $o["AliasPolozka"]) {
                                            $sqlPolozka = $this->sql["SELECT"][$s][$p]["SqlPolozka"];
                                        }
                                    }
                                }
                            }
                        }

                        $sloupec .= $sqlPolozka;
                        $sloupec .= $sqlAs;
                        $sloupec .= $sqlUvozeni;
                        $sloupec .= $this->sql["SELECT"][$s][$p]["NazevParent"];
                        $sloupec .= $sqlOddeleni;
                        $sloupec .= $this->sql["SELECT"][$s][$p]["Tag"];
                        $sloupec .= $sqlOddeleni;
                        $sloupec .= $this->sql["SELECT"][$s][$p]["AliasPolozka"];
                        $sloupec .= $sqlOddeleni;
                        $sloupec .= preg_replace("/(razeni){1}/", "hide", $this->sql["SELECT"][$s][$p]["TypNode"]);
                        $sloupec .= $sqlUvozeni;
                        $selectArray[] = $sloupec;
                    }
                }
            }

            $sqlArray[$Tag] .= implode("," . $sqlRadek, $selectArray);

            // vygenerovani FROM klauzule
            if (array_key_exists($Tag, $this->sql["FROM"])) {
                foreach ($this->sql["FROM"][$Tag] as $From) {
                    $sqlArray[$Tag] .= $sqlRadek . $From . $sqlRadek;
                }
            }

            // vygenerovani JOIN klauzule
            if (array_key_exists($Tag, $this->sql["JOIN"])) {
                foreach ($this->sql["JOIN"][$Tag] as $Join) {
                    $sqlArray[$Tag] .= $Join;
                    $sqlArray[$Tag] .= $sqlRadek;
                }
            }

            // vygenerovani WHERE klauzule
            if (count($this->sql["WHERE"]) > 0) {
                $sqlArray[$Tag] .= $sqlWhere . $where;
                $sqlArray[$Tag] .= $sqlRadek;
            }
        }

        $sql = implode($sqlUnion, $sqlArray);

        // vygenerovani ORDER BY klauzule
        $sqlArray = array();
        foreach ($this->sql["ORDER"] as $Tag => $Order) {
            foreach ($this->sql["ORDER"][$Tag] as $OrderPolozka) {
                $sloupec = "";

                if ($OrderPolozka["TypNode"] == "sys") {
                    $sloupec .= $OrderPolozka["AliasPolozka"];
                } else {
                    $sloupec .= $sqlUvozeni;
                    $sloupec .= $OrderPolozka["NazevParent"];
                    $sloupec .= $sqlOddeleni;
                    $sloupec .= $OrderPolozka["Tag"];
                    $sloupec .= $sqlOddeleni;
                    $sloupec .= $OrderPolozka["AliasPolozka"];
                    $sloupec .= $sqlOddeleni;
                    $sloupec .= preg_replace("/(razeni){1}/", "hide", $OrderPolozka["TypNode"]);
                    $sloupec .= $sqlUvozeni;
                    $sloupec .= " ";
                    $sloupec .= $OrderPolozka["Smer"];
                }

                $sqlArray[] = $sloupec;
            }
        }
        $sqlArray[] = "1";
        $sqlSloupce = implode("," . $sqlRadek . $sqlOdsazeni, $sqlArray);
        $sqlSloupce = $sqlOrder . $sqlOdsazeni . $sqlSloupce;

        $sql .= $sqlSloupce;

        return $sql;
    }

    private function vratInfoDatabaze($skupina = null, $polozka = null) {
        // definice promennych
        $XPath = new DOMXPath($this->XMLDefinice);
        $Query = "";
        $databaze = array
            (
            "tabulka" => array("nazev" => null, "alias" => null, "maska" => null, "provazujici_sloupec" => null),
            "id_sloupec" => array("nazev" => null, "alias" => null, "maska" => null),
            "nazev_sloupec" => array("nazev" => null, "alias" => null, "maska" => null),
            "nazev_pro_uri_sloupec" => array("nazev" => null, "alias" => null, "maska" => null)
        );

        // nastaveni xpath
        if ($skupina != null && $polozka != null) {
            $Query = "/modul/skupina_seznam/skupina[@nazev='$skupina']/polozka_seznam/polozka[@nazev='$polozka']/databaze/child::*";
        } elseif ($skupina != null) {
            $Query = "/modul/skupina_seznam/skupina[@nazev='$skupina']/databaze/child::*";
        } else {
            $Query = "/modul/databaze/child::*";
        }

        // nastaveni hodnot z xpath
        $vysledek = $XPath->query($Query);
        for ($i = 0; $i < $vysledek->length; $i++) {
            $databaze[$vysledek->item($i)->nodeName]["nazev"] = $vysledek->item($i)->getAttribute("nazev");
            $databaze[$vysledek->item($i)->nodeName]["alias"] = ($vysledek->item($i)->getAttribute("alias") == "") ? $vysledek->item($i)->getAttribute("nazev") : $vysledek->item($i)->getAttribute("alias");
            $databaze[$vysledek->item($i)->nodeName]["maska"] = $vysledek->item($i)->nodeValue;
            if ($vysledek->item($i)->nodeName == "tabulka") {
                $databaze[$vysledek->item($i)->nodeName]["provazujici_sloupec"] = $vysledek->item($i)->getAttribute("provazujici_sloupec");
            }
        }

        // nastaveni hodnot z nadrizenych
        if ($polozka != null) {
            $polozka = null;
            $d = $this->vratInfoDatabaze($skupina, $polozka);
        } elseif ($skupina != null) {
            $skupina = null;
            $d = $this->vratInfoDatabaze($skupina, $polozka);
        } else {
            $d = $databaze;
        }

        // doplneni chybejicich
        foreach ($databaze as $nazevPolozky => $hodnotaPolozky) {
            foreach ($hodnotaPolozky as $nazevAtributu => $hodnotaAtributu) {
                if (($hodnotaAtributu == null) && ($nazevPolozky == "id_sloupec" || $nazevPolozky == "tabulka")) {
                    $databaze[$nazevPolozky][$nazevAtributu] = $d[$nazevPolozky][$nazevAtributu];
                }
            }
        }

        // navrat info databaze
        return $databaze;
    }

    private function vratInfoCiselnik($skupina, $polozka) {
        $infoCiselnik = array();
        $xpath = new DOMXPath($this->XMLDefinice);
        $Query = "/modul/skupina_seznam/skupina[@nazev='{$skupina}']/polozka_seznam/polozka[@nazev='{$polozka}']/ciselnik";

        $ciselnik = $xpath->query($Query);
        for ($c = 0; $c < $ciselnik->length; $c++) {
            $nodeTabulka = Func::getElementNode($ciselnik->item($c), "tabulka");
            $nodeIdSloupec = Func::getElementNode($ciselnik->item($c), "id_sloupec");
            $nodeNazevSloupec = Func::getElementNode($ciselnik->item($c), "nazev_sloupec");

            $infoCiselnik["tabulka"] = array
                (
                "nazev" => $nodeTabulka->getAttribute("nazev"),
                "alias" => ($nodeTabulka->getAttribute("alias") == "" ? $nodeTabulka->getAttribute("nazev") : $nodeTabulka->getAttribute("alias"))
            );

            $infoCiselnik["id_sloupec"] = array
                (
                "nazev" => $nodeIdSloupec->getAttribute("nazev"),
                "alias" => ($nodeIdSloupec->getAttribute("alias") == "" ? $nodeIdSloupec->getAttribute("nazev") : $nodeIdSloupec->getAttribute("alias"))
            );

            $infoCiselnik["nazev_sloupec"] = array
                (
                "nazev" => $nodeNazevSloupec->getAttribute("nazev"),
                "alias" => ($nodeNazevSloupec->getAttribute("alias") == "" ? $nodeNazevSloupec->getAttribute("nazev") : $nodeNazevSloupec->getAttribute("alias"))
            );

            $infoCiselnik["sql"] = Func::getElementValue($ciselnik->item($c), "sql");

            $infoCiselnik["doplnkovy_sloupec"] = array();

            $doplnkovySloupec = $ciselnik->item($c)->getElementsByTagName("doplnkovy_sloupec");
            for ($d = 0; $d < $doplnkovySloupec->length; $d++) {
                $infoCiselnik["doplnkovy_sloupec"][] = array
                    (
                    "nazev" => $doplnkovySloupec->item($d)->getAttribute("nazev"),
                    "alias" => $doplnkovySloupec->item($d)->getAttribute("alias") == "" ? $doplnkovySloupec->item($d)->getAttribute("nazev") : $doplnkovySloupec->item($d)->getAttribute("alias")
                );
            }
        }

        return $infoCiselnik;
    }

    private function vratInfoVelikostObrazek($skupina, $polozka) {
        $xpath = new DOMXPath($this->XMLDefinice);
        $velikostSeznam = array();

        $vysledek = $xpath->query("/modul/skupina_seznam/skupina[@nazev='{$skupina}']/polozka_seznam/polozka[@nazev='{$polozka}']/velikost_obrazek_seznam/velikost_obrazek");
        for ($i = 0; $i < $vysledek->length; $i++) {
            $velikost = $vysledek->item($i);
            $nazev = $velikost->getAttribute("nazev");
            $velikostSeznam[$nazev] = array
                (
                "nazev" => intval($velikost->getAttribute("nazev")),
                "popisek" => intval($velikost->getAttribute("popisek")),
                "sirka_nahled" => intval($velikost->getAttribute("sirka_nahled")),
                "vyska_nahled" => intval($velikost->getAttribute("vyska_nahled")),
                "sirka_zvetsena" => intval($velikost->getAttribute("sirka_zvetsena")),
                "vyska_zvetsena" => intval($velikost->getAttribute("vyska_zvetsena"))
            );
        }

        return $velikostSeznam;
    }

    private function vratInfoStrankovani() {
        $this->sqlWhereAdd();

        $where = "(" . implode(" AND ", $this->sql["WHERE"]) . ")";
        $infoDB = $this->vratInfoDatabaze();
        $Q = "SELECT COUNT({$infoDB["tabulka"]["alias"]}.{$infoDB["id_sloupec"]["nazev"]}) FROM {$infoDB["tabulka"]["nazev"]} as {$infoDB["tabulka"]["alias"]} WHERE ({$where})";
        $zaznamu = intval(Sql::get()->hodnota($Q));
        $stranekCelkem = ceil($zaznamu / $this->zaznamuNaStranku);

        $aktualniStranka = Func::prectiParametr("cislo_stranky_" . $this->NazevModul);
        if (!(($aktualniStranka > 0) && ($aktualniStranka <= $stranekCelkem))) {
            $aktualniStranka = 1;
        }

        $zacatek = $this->zaznamuNaStranku * $aktualniStranka - $this->zaznamuNaStranku;
        $konec = $zacatek + $this->zaznamuNaStranku;
        if ($konec > $zaznamu) {
            $konec = $zaznamu;
        }

        $arr["pocet_zaznamu_na_stranku"] = $this->zaznamuNaStranku;
        $arr["pocet_zaznamu_celkem"] = $zaznamu;
        $arr["pocet_stranek_celkem"] = $stranekCelkem;
        $arr["aktualni_stranka"] = $aktualniStranka;
        $arr["pocet_zaznamu_zacatek"] = $zacatek;
        $arr["pocet_zaznamu_konec"] = $konec;

        return $arr;
    }

    public function vratHeader() {
        $this->overPrava();
        $redir = trim(Func::prectiParametr("redir"));
        $hlavickaSeznam = array();

        if ($this->XMLDefinice != null && empty($redir)) {
            $xpath = new DOMXPath($this->XMLDefinice);
            $hlavicka = $xpath->query("/modul/hlavicka_seznam/hlavicka");
            for ($h = 0; $h < $hlavicka->length; $h++) {
                if (strpos($hlavicka->item($h)->getAttribute("akce"), $this->Akce) !== false) {
                    $hodnotaHlavicka = $hlavicka->item($h)->nodeValue;
                    if (Func::overParametr("akce", "aktualizovat") || Func::overParametr("akce", "vlozit") || Func::overParametr("akce", "smazat")) {
                        $hodnotaHlavicka = "Location: /admin/" . $this->NazevModul . "/";
                        $posledniPredfiltr = Func::prectiCookie("posledni_predfiltr");
                        if (isset($posledniPredfiltr["predfiltr"]) && $posledniPredfiltr["modul"] == $this->NazevModul) {
                            $hodnotaHlavicka .= $posledniPredfiltr["predfiltr"] . "/";
                        }
                    }
                    $hlavickaSeznam[] = $hodnotaHlavicka;
                }
            }
        }

        if (!empty($redir)) {
            Func::redir($redir);
        }

        return $hlavickaSeznam;
    }

    public function vratXMLCiselnikPolozka() {
        $this->overPrava();

        $XMLCiselnikSeznam = Func::vytvorXML("ciselnik_seznam");
        $xpath = new DOMXPath($this->XMLDefinice);

        $skupina = $xpath->query("/modul/skupina_seznam/skupina[polozka_seznam/polozka/ciselnik/@typ='jednoduchy']");
        for ($s = 0; $s < $skupina->length; $s++) {
            $nazevSkupina = $skupina->item($s)->getAttribute("nazev");
            $polozka = $xpath->query("polozka_seznam/polozka[ciselnik/@typ='jednoduchy']", $skupina->item($s));
            for ($p = 0; $p < $polozka->length; $p++) {
                $nazevPolozka = $polozka->item($p)->getAttribute("nazev");
                $infoCiselnik = $this->vratInfoCiselnik($nazevSkupina, $nazevPolozka);

                $Query = "SELECT\n\t1 as Tag,\n\tnull as Parent,\n\t";
                $Query .= "{$infoCiselnik["tabulka"]["alias"]}.{$infoCiselnik["id_sloupec"]["nazev"]} as 'polozka!1!id_polozka!element',\n\t";
                $Query .= "{$infoCiselnik["tabulka"]["alias"]}.{$infoCiselnik["nazev_sloupec"]["nazev"]} as 'polozka!1!nazev_polozka!element'\n";

                if ($infoCiselnik["sql"] == "") {
                    $Query .= "FROM\n\t{$infoCiselnik["tabulka"]["nazev"]} as {$infoCiselnik["tabulka"]["alias"]}\n\t";
                } else {
                    $Query .= "FROM\n\t({$infoCiselnik["sql"]}) as {$infoCiselnik["tabulka"]["alias"]}\n\t";
                }

                $Query .= "WHERE ({$infoCiselnik["tabulka"]["alias"]}.je_aktivni = 1)";

                $XMLVysledek = Sql::get()->xml($Query, "ciselnik");
                if (is_object($XMLVysledek)) {
                    $XMLVysledek->firstChild->setAttribute("skupina", $nazevSkupina);
                    $XMLVysledek->firstChild->setAttribute("polozka", $nazevPolozka);

                    $nCiselnik = $XMLCiselnikSeznam->importNode($XMLVysledek->firstChild, true);
                    $XMLCiselnikSeznam->firstChild->appendChild($nCiselnik);
                }
            }
        }

        return $XMLCiselnikSeznam;
    }

    public function XMLDataAdmin() {
        $this->overPrava();
        $XSLDOM = new DOMDocument("1.0", "UTF-8");
        $XSLDOM->loadXML(Func::transformujXML($this->XMLDefinice, "admin-transformace-dat.xsl", array("root" => $this->RootElement, "root_zaznam" => strtolower($this->NazevModul))));
        $XSLProc = new XSLTProcessor();
        $XSLProc->importStyleSheet($XSLDOM);
        $this->XMLVystup = $XSLProc->transformToDoc($this->XMLVystup);
        //$this->XMLVystup = $XSLDOM;
    }

    public function aktualizuj() {
        $this->overPrava();

        $infoDB = $this->vratInfoDatabaze();
        $xpath = new DOMXPath($this->XMLDefinice);
        $aktualizovatNazevProUri = true;

        if (!array_key_exists("editace", $_POST)) {
            throw new Exception("Nejsou data k editaci.");
        }

        $arrId = $this->overPravoZapis($this->IdZaznam);
        if (is_array($arrId) && (count($arrId) == 0 || $arrId[0] != $this->IdZaznam)) {
            throw new Exception(Preklad::get()->translate("php-error-authorization-modul", array($rezim, $this->NazevModul)));
        }
        $globalAutofillUri = false;
        $skupinaSeznam = $xpath->query("/modul/skupina_seznam/skupina[polozka_seznam/polozka/@editovatelne=1]");
        for ($s = 0; $s < $skupinaSeznam->length; $s++) {
            $nazevSkupina = $skupinaSeznam->item($s)->getAttribute("nazev");
            $popisekSkupina = Func::getElementValue($skupinaSeznam->item($s), "popisek");
            $infoDBSkupina = $this->vratInfoDatabaze($nazevSkupina);
            $jeSeznam = $skupinaSeznam->item($s)->getAttribute("seznam") == "1" ? true : false;
            $jeSloupecJeAktivni = false;

            $skupinaHodnota = array();
            $skupinaId = array();

            if ($jeSeznam == false) {
                $skupinaHodnota[1] = $_POST["editace"][$nazevSkupina];
                $skupinaHodnota[1]["id"] = $this->IdZaznam;
            } else {
                if (isset($_POST["editace"][$nazevSkupina]) && is_array($_POST["editace"][$nazevSkupina])) {
                    $i = 0;
                    foreach ($_POST["editace"][$nazevSkupina] as $index => $hodnota) {
                        $i++;
                        $skupinaHodnota[$i] = $hodnota;
                        $skupinaHodnota[$i]["index"] = $index;
                    }
                }
            }

            for ($h = 1; $h <= count($skupinaHodnota); $h++) {
                $sloupce = array();
                $hodnoty = array();
                $idZaznamSkupina = intval($skupinaHodnota[$h]["id"]);

                $polozkaSeznam = $xpath->query("polozka_seznam/polozka[@editovatelne=1]", $skupinaSeznam->item($s));
                for ($p = 0; $p < $polozkaSeznam->length; $p++) {
                    $jeFulltext = ($polozkaSeznam->item($p)->getAttribute("fulltext") == "1");
                    $nazevPolozka = $polozkaSeznam->item($p)->getAttribute("nazev");
                    $popisekPolozka = Func::getElementValue($polozkaSeznam->item($p), "popisek");
                    $datovyTyp = $polozkaSeznam->item($p)->getAttribute("datovy_typ");
                    $jePovinna = ($polozkaSeznam->item($p)->getAttribute("povinne") == "1");
                    $autofillUri = ($polozkaSeznam->item($p)->getAttribute("autofill_uri") == "1");
                    $infoDBPolozka = $this->vratInfoDatabaze($nazevSkupina, $nazevPolozka);

                    $hodnotaPolozka = array_key_exists($nazevPolozka, $skupinaHodnota[$h]) ? ($skupinaHodnota[$h][$nazevPolozka]) : "";

                    if ($autofillUri) {
                        $globalAutofillUri = true;
                    }
                    if ($infoDBPolozka["nazev_sloupec"]["nazev"] == $infoDB["nazev_pro_uri_sloupec"]["nazev"]) {
                        $aktualizovatNazevProUri = false;
                    }


                    try {
                        if ($jeFulltext) {
                            $this->pridejFulltext($hodnotaPolozka);
                        }

                        if ($datovyTyp == "soubor") {
                            $soubor = new ModulSoubor($nazevSkupina, $nazevPolozka, $hodnotaPolozka["id_soubor"], $this->vratInfoVelikostObrazek($nazevSkupina, $nazevPolozka));
                            if (count($soubor->velikostInfo) > 0) {
                                $soubor->velikostVybrana = $hodnotaPolozka["velikost"];
                                $soubor->typSoubor = "obrazek";
                            } else {
                                $soubor->typSoubor = "soubor";
                            }

                            if ((isset($hodnotaPolozka["smazat"]) && intval($hodnotaPolozka["smazat"]) == 1)) {
                                $soubor->smazSoubory();
                                $soubor->idSoubor = "NULL";
                            } else {
                                if (array_key_exists("index", $skupinaHodnota[$h])) {
                                    $index = $skupinaHodnota[$h]["index"];
                                } else {
                                    $index = false;
                                }
                                $soubor->aktualizuj($index);
                            }

                            $sloupce[] = $nazevPolozka;
                            $hodnoty[] = $soubor->idSoubor;
                        } elseif ($datovyTyp == "cele_cislo" || $datovyTyp == "desetinne_cislo" || $datovyTyp == "ciselnik" || $datovyTyp == "formular") {
                            $sloupce[] = $infoDBPolozka["nazev_sloupec"]["nazev"];
                            $hodnoty[] = $this->overHodnotuProUlozeni($datovyTyp, $hodnotaPolozka, $jePovinna);
                        } elseif ($datovyTyp == "logicky_stav") {
                            $sloupce[] = $infoDBPolozka["nazev_sloupec"]["nazev"];
                            $hodnoty[] = $this->overHodnotuProUlozeni($datovyTyp, $hodnotaPolozka, $jePovinna) == "1" ? "1" : "0";
                        } elseif ($datovyTyp == "heslo") {
                            if ($hodnotaPolozka != self::NAHRADA_HESLA) {
                                $sloupce[] = $infoDBPolozka["nazev_sloupec"]["nazev"];
                                $hodnoty[] = "'" . ($this->overHodnotuProUlozeni($datovyTyp, $hodnotaPolozka, $jePovinna)) . "'";
                            }
                        } /* elseif ($datovyTyp == "heslo") {
                          Func::Log("v2");
                          $sloupce[] = $infoDBPolozka["nazev_sloupec"]["nazev"];
                          $hodnota = ($this->overHodnotuProUlozeni($datovyTyp, ($hodnotaPolozka), $jePovinna));
                          if ($hodnota == "NULL")
                          $hodnoty[] = $hodnota;
                          else
                          $hodnoty[] = "'" . $hodnota . "'";
                          } */ else {
                            $sloupce[] = $infoDBPolozka["nazev_sloupec"]["nazev"];
                            $hodnota = strval($this->overHodnotuProUlozeni($datovyTyp, stripslashes($hodnotaPolozka), $jePovinna));

                            //Func::Log("nazevPolozka:" . $nazevPolozka . "hodnota:" . $hodnota . "|autofillUri:" . $autofillUri);
                            if ($hodnota == "NULL" && $autofillUri) {
                                $nazevZaznam = $this->vratNazevZaznamu();
                                $hodnota = Func::vratTextProUri($nazevZaznam, 80, $this->NazevModul, $this->IdZaznam);
                            }

                            if ($hodnota == "NULL")
                                $hodnoty[] = $hodnota;
                            else
                                $hodnoty[] = "'" . $hodnota . "'";
                        }
                    } catch (Exception $e) {
                        throw new Exception(Preklad::get()->translate("php-error-occurred") . " ({$popisekSkupina} -> {$popisekPolozka}): " . $e->getMessage());
                        break 3;
                    }
                }


                $Q = "SELECT * FROM {$infoDBSkupina["tabulka"]["nazev"]} LIMIT 0";
                $vysledek = Sql::get()->query($Q);
                if (!$vysledek) {
                    $error = Sql::get()->errno . ": " . Sql::get()->error;
                    Sql::get()->rollback();
                    throw new Exception(Preklad::get()->translate("php-error-table-information") . "\n$error\n{$Q}");
                    break 2;
                }

                while ($sloupec = $vysledek->fetch_field()) {
                    if ($idZaznamSkupina <= 0 && $sloupec->name == "id_uzivatel_vlozeno") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = $this->idUzivatel;
                    } elseif ($idZaznamSkupina <= 0 && $sloupec->name == "datum_vlozeno") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = "NOW()";
                    } elseif ($idZaznamSkupina > 0 && $sloupec->name == "id_uzivatel_zmena") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = $this->idUzivatel;
                    } elseif ($idZaznamSkupina > 0 && $sloupec->name == "datum_zmena") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = "NOW()";
                    } elseif ($sloupec->name == "je_aktivni") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = "1";
                        $jeSloupecJeAktivni = true;
                    } elseif ($sloupec->name == "je_systemovy") {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = "0";
                    } elseif (($sloupec->name == $infoDB["id_sloupec"]["nazev"]) && ($infoDBSkupina["tabulka"]["nazev"] !== $infoDB["tabulka"]["nazev"])) {
                        $sloupce[] = $sloupec->name;
                        $hodnoty[] = strval($this->IdZaznam);
                    }
                }

                if ($idZaznamSkupina > 0) {
                    $Q = "UPDATE {$infoDBSkupina["tabulka"]["nazev"]} SET %sloupce_hodnoty% WHERE {$infoDBSkupina["id_sloupec"]["nazev"]} = $idZaznamSkupina";
                    $sloupceHodnoty = array();
                    for ($sl = 0; $sl < count($sloupce); $sl++) {
                        if ($hodnoty[$sl] === "") {
                            $hodnoty[$sl] = "NULL";
                        }
                        $sloupceHodnoty[] = $sloupce[$sl] . " = " . $hodnoty[$sl];
                        if (Nastaveni::DEBUG_SQL) {
                            Func::Log("Modul.php aktualizuj() item value " . $hodnoty[$sl]);
                        }
                    }
                    $strSloupceHodnoty = implode(",", $sloupceHodnoty);
                    if (Nastaveni::DEBUG_SQL) {
                        Func::Log("Modul.php aktualizuj() strSloupceHodnoty " . $strSloupceHodnoty);
                    }
                    //$Q = preg_replace("#%sloupce_hodnoty%#", $strSloupceHodnoty, $Q);
                    $Q = str_replace("%sloupce_hodnoty%", $strSloupceHodnoty, $Q);
                    $skupinaId[] = $idZaznamSkupina;
                    if (Nastaveni::DEBUG_SQL) {
                        Func::Log("Modul.php aktualizuj() update SQL final string:" . $Q);
                    }
                    if (!Sql::get()->query($Q)) {
                        $error = Sql::get()->errno . ": " . Sql::get()->error;
                        Sql::get()->rollback();
                        throw new Exception(Preklad::get()->translate("php-error-update-table") . "\n$error\n{$Q}");
                        break 2;
                    }
                } else {
                    $Q = "INSERT INTO {$infoDBSkupina["tabulka"]["nazev"]} (%sloupce%) VALUES (%hodnoty%)";
                    $strSloupce = implode(",", $sloupce);

                    for ($sl = 0; $sl < count($sloupce); $sl++) {
                        if ($hodnoty[$sl] === "") {
                            $hodnoty[$sl] = "NULL";
                        }
                    }

                    $srtHodnoty = implode(",", $hodnoty);
                    $Q = preg_replace("#%sloupce%#", $strSloupce, $Q);
                    $Q = preg_replace("#%hodnoty%#", $srtHodnoty, $Q);

                    if (Sql::get()->query($Q) === true) {
                        $idZaznamSkupina = Sql::get()->insert_id;
                        $skupinaId[] = $idZaznamSkupina;

                        if ($infoDBSkupina["tabulka"]["nazev"] == $infoDB["tabulka"]["nazev"]) {
                            $this->IdZaznam = $idZaznamSkupina;
                        }
                    } else {
                        $error = Sql::get()->errno . ": " . Sql::get()->error;
                        Sql::get()->rollback();
                        throw new Exception(Preklad::get()->translate("php-error-insert-post") . "\n$error\n{$Q}");
                        break 2;
                    }
                }
            }

            if ($jeSeznam == true) {
                $skupinaId[] = "-1";
                $strSkupinaId = implode(",", $skupinaId);

                if ($jeSloupecJeAktivni == true) {
                    $Q = "UPDATE {$infoDBSkupina["tabulka"]["nazev"]} SET je_aktivni = 0 WHERE {$infoDBSkupina["id_sloupec"]["nazev"]} NOT IN ($strSkupinaId) AND {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}";
                } else {
                    $Q = "DELETE FROM {$infoDBSkupina["tabulka"]["nazev"]} WHERE {$infoDBSkupina["id_sloupec"]["nazev"]} NOT IN ($strSkupinaId) AND {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}";
                }

                if (!Sql::get()->query($Q)) {
                    $error = Sql::get()->errno . ": " . Sql::get()->error;
                    Sql::get()->rollback();
                    throw new Exception(Preklad::get()->translate("php-error-update-table") . "\n$error\n{$Q}");
                    break 1;
                }
            }
        }

        if (($this->publikovatelne && $aktualizovatNazevProUri == true) || $globalAutofillUri) {
            $nazevZaznam = $this->vratNazevZaznamu();
            $nazevProUri = Func::vratTextProUri($nazevZaznam, 80, $this->NazevModul, $this->IdZaznam);
            Sql::get()->query("UPDATE {$infoDB["tabulka"]["nazev"]} SET {$infoDB["nazev_pro_uri_sloupec"]["nazev"]} = '$nazevProUri' WHERE {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}");
        }

        $this->aktualizujStrom();

        if (!empty($this->indexace)) {
            $this->vratJazyk();
            $nazevZaznam = $this->vratNazevZaznamu();
            $Fulltext = new Fulltext();
            $Fulltext->indexace_vloz($this->IdZaznam, $this->NazevModul, $this->kodJazyk, $nazevZaznam, $this->indexace);
        }
    }

    private function pridejFulltext($hodnota) {
        if (is_array($hodnota)) {
            foreach ($hodnota as $str) {
                $this->pridejFulltext($str);
            }
        } elseif (is_string($hodnota)) {
            $this->indexace .= " " . strip_tags($hodnota);
        } elseif (is_int($hodnota)) {
            $this->indexace .= " " . $hodnota;
        }
    }

    public function vratJazyk($jazykZaznamu = true) {
        $this->overPrava();
        $infoDB = $this->vratInfoDatabaze();
        $idJazyk = Sql::get()->hodnota("SELECT id_jazyk FROM {$infoDB["tabulka"]["nazev"]} WHERE {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}");
        if ($idJazyk) {
            $this->idJazyk = $idJazyk;
        }
        $jeJazykoveZavisle = ($this->XMLDefinice->firstChild->getAttribute("jazykove_zavisle") == "1") ? true : false;
        if ($jeJazykoveZavisle == true && $this->IdZaznam > 0 && $jazykZaznamu == true) {

            $kodJazyk = Sql::get()->hodnota("SELECT kod_jazyk FROM cis__jazyk WHERE id_jazyk IN (SELECT id_jazyk FROM {$infoDB["tabulka"]["nazev"]} WHERE {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam})");

            if ($kodJazyk) {
                $this->kodJazyk = $kodJazyk;
            }
        } elseif ($jeJazykoveZavisle == true) {
            $this->kodJazyk = Func::prectiParametr("kod_jazyk");
        } else {
            $this->kodJazyk = null;
        }
    }

    private function vratNazevZaznamu() {
        $infoDB = $this->vratInfoDatabaze();
        $nazevZaznam = Sql::get()->hodnota("SELECT {$infoDB["nazev_sloupec"]["nazev"]} FROM {$infoDB["tabulka"]["nazev"]} WHERE {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}");
        return $nazevZaznam;
    }

    private function vratNazevProUri() {
        if ($this->publikovatelne) {
            $infoDB = $this->vratInfoDatabaze();
            $Q = "SELECT {$infoDB["nazev_pro_uri_sloupec"]["nazev"]} FROM {$infoDB["tabulka"]["nazev"]} WHERE ";
            if ($this->IdZaznam > 0) {
                $Q .= "({$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam})";
            } elseif ($this->Where && $this->Where != "") {
                $Q .= "({$this->Where})";
            } else {
                $Q .= "(1=2)";
            }
            if (Nastaveni::DEBUG) {
                Func::Log("modul.php vratNazevProUri() query:" . $Q);
            }
            $nazevZaznam = Sql::get()->hodnota($Q);
            return $nazevZaznam;
        } else {
            return "";
        }
    }

    private function overHodnotuProUlozeni($datovyTyp, $hodnota, $povinnaPolozka) {
        $hodnota = preg_replace("#'#", "''", $hodnota);
        $hodnota = preg_replace("#^(<!-- Generated by XStandard version ([0-9\.]{7}) on ([0-9T:\-]{19}) -->)#", "", $hodnota);
        $hodnota = trim($hodnota);
        $hodnota = strlen($hodnota) == 0 ? "" : $hodnota;

        $testVyplnena = htmlspecialchars($hodnota);
        $testVyplnena = strip_tags($testVyplnena);
        $testVyplnena = trim($testVyplnena);

        $vystupniHodnota = "";


        if (strlen($testVyplnena) == 0 && $povinnaPolozka == true) {
            throw new Exception(Preklad::get()->translate("php-required-item"));
        }

        if (strlen($testVyplnena) > 0) {
            if ($datovyTyp == "datum") {
                if (preg_match("#([0-9]{1,2})\.[ ]?([0-9]{1,2})\.[ ]?([0-9]{4})#", $hodnota, $d)) {
                    $vystupniHodnota = sprintf("%04s-%02s-%02s 00:00:00", $d[3], $d[2], $d[1]);
                    if ($vystupniHodnota == "0000-00-00 00:00:00") {
                        $vystupniHodnota = "NULL";
                    }
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-date"));
                }
            } else if ($datovyTyp == "datumcas") {
                if (preg_match("#([0-9]{1,2})\.[ ]?([0-9]{1,2})\.[ ]?([0-9]{4}) ([0-9]{1,2}):([0-9]{1,2}):([0-9]{1,2})#", $hodnota, $d)) {
                    $vystupniHodnota = sprintf("%04s-%02s-%02s %02s:%02s:%02s", $d[3], $d[2], $d[1], $d[4], $d[5], $d[6]);
                    if ($vystupniHodnota == "0000-00-00 00:00:00") {
                        $vystupniHodnota = "NULL";
                    }
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-date"));
                }
            } elseif ($datovyTyp == "cele_cislo") {
                if (preg_match("#[0-9]{1,12}#", $hodnota)) {
                    $vystupniHodnota = $hodnota;
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-integer-number"));
                }
            } elseif ($datovyTyp == "desetinne_cislo") {
                if (preg_match("#[0-9]{1,12}([,.][0-9]{1,12}){0,1}#", $hodnota)) {
                    $vystupniHodnota = preg_replace("#,#", ".", $hodnota);
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-decimal-number"));
                }
            } elseif ($datovyTyp == "heslo") {
                if (preg_match("/(?=^.{6,}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Za-z]).*$/", $hodnota)) {
                    //$vystupniHodnota = md5($hodnota);
                    $vystupniHodnota = password_hash($hodnota, PASSWORD_BCRYPT, array("cost" => 10));
                } else {
                    throw new Exception(Preklad::get()->translate("php-simple-password"));
                }
            } elseif ($datovyTyp == "nazev_pro_uri") {
                $vystupniHodnota = Func::vratTextProUri($hodnota, 80, $this->NazevModul, $this->IdZaznam);
            } elseif ($datovyTyp == "e_mail") {
                if (preg_match("/(?<user>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\"))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\")))*)@(?<domain>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\]))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\])))*)/", $hodnota)) {
                    if (Func::checkEmail($hodnota)) {
                        $vystupniHodnota = $hodnota;
                    } else {
                        throw new Exception(Preklad::get()->translate("php-nonexist-email"));
                    }
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-email"));
                }
            } elseif ($datovyTyp == "ciselnik" || $datovyTyp == "formular" || $datovyTyp == "soubor") {
                if (preg_match("/[0-9]{1,12}/", $hodnota)) {
                    $vystupniHodnota = $hodnota;
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-integer-number"));
                }
            } elseif ($datovyTyp == "logicky_stav") {
                if (preg_match("#[0-1]{0,1}#", $hodnota)) {
                    $vystupniHodnota = intval($hodnota);
                } else {
                    throw new Exception(Preklad::get()->translate("php-invalid-logic-state"));
                }
            } else {
                $vystupniHodnota = $hodnota;
            }
        } else {
            $vystupniHodnota = "NULL";
        }

        if (Nastaveni::DEBUG_SQL) {
            Func::Log("overHodnotuProUlozeni, typ: " . $datovyTyp . ", hodnota: " . $hodnota . ", vysledek=" . $vystupniHodnota);
        }
        return $vystupniHodnota;
    }

    public function smaz() {
        $this->overPrava();

        $infoDB = $this->vratInfoDatabaze();
        if (Sql::get()->query("UPDATE {$infoDB["tabulka"]["nazev"]} SET je_aktivni = 0 WHERE {$infoDB["id_sloupec"]["nazev"]} = {$this->IdZaznam}")) {
            $this->smazFulltext();
            $this->aktualizujStrom();
            return true;
        } else {
            return false;
        }
    }

    private function smazFulltext() {
        $q = "DELETE FROM sys_tab__fulltext WHERE id_zaznam = {$this->IdZaznam} AND modul = '{$this->NazevModul}'";
        Sql::get()->query($q);
    }

}
