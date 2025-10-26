<?php

class Main {

    private $header = array();
    private $jeVystup = true;
    private $jeCache = true;
    private $jeNalezeno = false;
    private $XML;
    private $Cache;
    private $Auth;

    /* definuje id aktualni stranky */
    private $id_stranka = null;
    private $id_clanek = null;

    /* definuje id typu aktualni stranky */
    private $id_typ_stranka = null;

    public function __construct() {

        Func::Log();

        //Func::Log("start");
        if (Nastaveni::DEBUG) {
            Func::Log("UrlRewrite start");
        }
        new UrlRewrite();
        if (Nastaveni::DEBUG) {
            Func::Log("UrlRewrite done");
        }
        $kj = Func::prectiParametr("kod_jazyk");
        Func::zapisParametr("id_jazyk", Sql::get()->hodnota("SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk='" . $kj . "' LIMIT 1"));

        //Func::Log("rezim:".Func::prectiParametr("rezim"));
        ob_start();
        date_default_timezone_set("Europe/Prague");
        Preklad::get()->setLang();
        Func::zapisParametr("zprava", Func::prectiCookie("zprava"));

        $this->Cache = new Cache();
        /* if (strlen(Func::prectiParametr("nazev_pro_uri")) == 0) {
          $this->Cache->useCache = false;
          } */

        $this->Cache->get();

        if ($this->Cache->isContent === false) {
            try {
                if (Func::overParametr("rezim", "admin")) {
                    if (Nastaveni::DEBUG) {
                        Func::Log("start vratXMLAdmin time: ");
                    }
                    $this->vratXMLAdmin();
                    if (Nastaveni::DEBUG) {
                        Func::Log("stop vratXMLAdmin time: ");
                    }
                } elseif (Func::overParametr("rezim", "prezentace")) {
                    //Func::Log("rezim overen");

                    $this->vratXMLPrezentace();
                }
            } catch (Exception $e) {
                $this->zpracujVyjimku($e);
            }

            if ($this->jeVystup) {
                $this->pridejModulAdmin();
                $this->pridejVystup(Func::vratXMLCookie());
                $this->pridejPreklad();
                if (Nastaveni::DEBUG) {
                    Func::Log("stop pridejPreklad time: ");
                }
                $this->pridejLang();
                $this->pridejJazykAdmin();
                $this->pridejSkupinaModuluAdmin();

                if (Nastaveni::DEBUG) {
                    Func::Log("stop pridejSkupinaModuluAdmin time: ");
                }
                $this->pridejVystup(Func::vratXMLParametr());
            }
        }
        if (Nastaveni::DEBUG) {
            Func::Log("stop construct time: ");
        }
    }

    public function __destruct() {
        global $REDIR;

        if (strlen($REDIR) > 0) {
            header("Location: " . $REDIR);
            exit;
        } elseif ($this->Cache->useCache === true && $this->Cache->isContent === true) {
            $this->Cache->output();
            ob_end_flush();
        } else {
            if ($this->jeVystup) {
                if (intval(Func::prectiParametr("debug_xml_mode")) === 1) {
                    //if (1 === 1) {
                    header("Content-type: text/xml; charset=UTF-8");
                    echo $this->XML->saveXML();
                    ob_end_flush();
                } else {
                    $this->odesliHeader();
                    echo Func::transformujXML($this->XML);
                    unset($_SESSION["useCache"]);
                    unset($_SESSION["zprava"]);
                    unset($_SESSION["navrat"]);
                    $this->Cache->set();
                    ob_end_flush();
                }
            } else {
                $this->odesliHeader();
            }
        }

        if ($this->Cache->useCache === true) {
            @Func::Log($_SERVER["REDIRECT_URL"] . " (cache)");
        } else {
            if (isset($_SERVER["REDIRECT_URL"])) {
                @Func::Log($_SERVER["REDIRECT_URL"]);
            }
        }
        /* if (Nastaveni::DEBUG) {
          Func::Log("stop __destruct time: " . (microtime(true) - $time_start));
          } */
    }

    private function odesliHeader() {
        foreach ($this->header as $header) {
            header($header);
        }
    }

    private function pridejHeader($header) {
        $this->header = array_merge($this->header, $header);
    }

    private function pridejVystup($XML) {
        if ($this->jeVystup == true && $XML != null) {
            if ($this->XML == null) {
                $this->XML = Func::vytvorXML();
            }

            $nNode = $this->XML->importNode($XML->firstChild, true);
            $this->XML->firstChild->appendChild($nNode);
        }
    }

    private function vratXMLAdmin() {
        $this->Auth = new Auth;

        $this->jeVystup = true;
        $nazevModul = Func::prectiParametr("modul");
        $modul = Func::vratModul($nazevModul);

        if ($modul != null) {
            $modul->Akce = Func::prectiParametr("akce");
            $modul->IdZaznam = Func::prectiParametr("id_zaznam") == false ? null : Func::prectiParametr("id_zaznam");
            $modul->Predfiltr = Func::prectiParametr("predfiltr") == false ? $modul->Predfiltr : Func::prectiParametr("predfiltr");
            Func::zapisParametr("predfiltr", $modul->Predfiltr);
            Func::zapisParametr("domena", $_SERVER["SERVER_NAME"]);
            $modul->provedAkci();
            $this->jeVystup = $modul->jeVystup;
            $this->pridejHeader($modul->vratHeader());
            $this->pridejVystup($modul->XMLVystup);
            $this->pridejVystup($modul->XMLDefinice);
            $this->pridejVystup($modul->vratXMLCiselnikPolozka());
        }

        /* if ($this->jeVystup) {
          $this->pridejVystup(Func::vratModulXML());
          } */
    }

    private function vratXMLPrezentace() {
        if (Nastaveni::DEBUG) {
            Func::Log("vratXMLPrezentace() start");
        }
        $jeAuth = false;
        try {
            $this->Auth = new Auth;
            $jeAuth = true;
        } catch (Exception $e) {
            $this->zpracujVyjimku($e);
        }
        //Func::log("jeVystup");
        $this->jeVystup = true;

        if ($this->jeVystup) {
            //Func::log("zpracovanoURIs");
            $this->zpracujURI();

            $this->pridejClanek();
            $this->pridejPromoHP();
            $this->vratNavigaci();
            $this->pridejAktualniUri();
            $this->pridejFulltext();
            $this->pridejNahodneCislo();
            $this->pridejLang();
            $this->pridejJazykSeznam();
            $this->pridejRecaptchaPublic();
            $this->pridejFormAntispam();
            $this->vratVysledekFulltextu();
            //$this->pridejTagCloudSeznam();
            $this->pridejKonstantaSeznam();
            $this->pridejKosik();
            $this->pridejZeme();
            $this->pridejClanekAktualni();
            // Zpracování 404
            if ($this->jeNalezeno == false) {
                $this->Cache->useCache = false;
                throw new Exception(Preklad::get()->translate("php-error-404"), 404);
            }

            // Po přihlášení
            if ($jeAuth == true) {
                if ($this->Auth->idUzivatel > 0) {
                    $this->pridejXMLPrezentacePoPrihlaseni();
                    $this->pridejMailingy();
                }
            }
        }
    }

    private function zpracujVyjimku($e) {
        if (!$this->XML) {
            $this->XML = Func::vytvorXML();
        }

        if ($this->XML->getElementsByTagName("root")->length == 0) {
            $this->XML->appendChild($this->XML->createElement("root"));
        }

        $nChyba = $this->XML->firstChild->appendChild($this->XML->createElement("chyba"));
        $nChyba->appendChild($this->XML->createElement("zprava", $e->getMessage()));
        $nChyba->appendChild($this->XML->createElement("soubor", $e->getFile()));
        $nChyba->appendChild($this->XML->createElement("radka", $e->getLine()));
        $nChyba->appendChild($this->XML->createElement("trace", $e->getTraceAsString()));
        $nChyba->appendChild($this->XML->createElement("code", $e->getCode()));

        if ($e->getCode() == 301) {
            header("HTTP/1.0 301 Moved Permanently");
        } elseif ($e->getCode() == 400) {
            header("HTTP/1.0 400 Bad Request");
        } elseif ($e->getCode() == 401) {
            header("HTTP/1.0 401 Unauthorized");
            $this->jeVystup = true;
        } elseif ($e->getCode() == 403) {
            header("HTTP/1.0 403 Forbidden");
            $this->jeVystup = true;
        } elseif ($e->getCode() == 404) {
            header("HTTP/1.0 404 Not Found");
            $this->jeVystup = true;
        }
    }

    private function zpracujURI() {
        if (Nastaveni::DEBUG) {
            Func::Log("zpracujURI() start");
        }
        $nazevProUri = preg_replace("|/(.+)/|", "\\1", Func::prectiParametr("nazev_pro_uri"));
        $nazevProUriSeznam = array_reverse(explode("/", $nazevProUri));

        $q = "SELECT DISTINCT STROM.id_zaznam, STROM.modul FROM sys_tab__strom STROM %s";
        $qJoin = "INNER JOIN sys_tab__strom as STR%s ON (STR%s.nazev_pro_uri_zaznam = '%s' AND STR%s.id_zaznam = STR%s.id_zaznam%s AND STR%s.modul = STR%s.modul%s) %%s";

        for ($i = 0; $i < count($nazevProUriSeznam); $i++) {
            $doplnekSloupec = ($i === 0) ? ("") : ("_nadrizeny");
            $iNadrizeny = ($i === 0) ? ("OM") : ($i - 1);
            $uriJoin = sprintf($qJoin, $i, $i, $nazevProUriSeznam[$i], $i, $iNadrizeny, $doplnekSloupec, $i, $iNadrizeny, $doplnekSloupec);
            $q = sprintf($q, $uriJoin);
        }

        $q = sprintf($q, "");
        //Func::log("zpracuj URI query:".$q);
        $zaznamSeznam = Sql::get()->pole($q);

        if (is_array($zaznamSeznam)) {
            for ($i = 0; $i < count($zaznamSeznam); $i++) {
                if ($modul = Func::vratModul($zaznamSeznam[$i]["modul"])) {
                    try {
                        $modul->Akce = "detail";
                        $modul->IdZaznam = $zaznamSeznam[$i]["id_zaznam"];
                        $modul->vratJazyk(false);
                        $modul->provedAkci();
                        $this->pridejVystup($modul->XMLVystup);

                        if ($modul->jeNalezeno)
                            $this->jeNalezeno = true;
                        if ($modul->NazevModul == "clanek") {
                            $this->id_clanek = $modul->IdZaznam;
                        }
                        if ($modul->NazevModul == "stranka") {
                            $this->id_typ_stranka = $modul->vratIdTypStranka();
                            $this->id_stranka = $modul->IdZaznam;
                            if (($this->id_typ_stranka == 3) || ($this->id_typ_stranka == 12) || ($this->id_typ_stranka == 13)) {
                                $this->Cache->useCache = false;
                            }
                            
                        }
                    } catch (Exception $e) {
                        $this->zpracujVyjimku($e);
                        if ($e->getCode() == 401)
                            $this->jeNalezeno = true;
                    }
                }
            }
        }
    }

    
    
    private function pridejKonstantaSeznam() {
        try {
            if ($this->jeVystup) {
                if ($modul = Func::vratModul("konstanta")) {
                    $modul->RootElement = "konstanta_seznam";
                    $modul->Where = "TKO.id_jazyk = " . Func::prectiParametr('id_jazyk');
                    $modul->Akce = "seznam";
                    $modul->provedAkci();
                    $this->pridejVystup($modul->XMLVystup);
                }
            }
        } catch (Exception $e) {
            $this->zpracujVyjimku($e);
        }
    }

    private function pridejTagCloudSeznam() {
        if ($this->jeVystup) {
            if ($modul = Func::vratModul("klicove_slovo")) {
                $modul->Akce = "seznam";
                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        }
    }

    private function vratNavigaci() {
        try {
            if ($modul = Func::vratModul("stranka")) {
                $modul->vratNavigaci();
                $this->pridejVystup($modul->XMLVystup);
            }
        } catch (Exception $e) {
            $this->zpracujVyjimku($e);
        }
    }

    private function pridejAktualniUri() {
        $this->XML->firstChild->appendChild($this->XML->createElement("aktualni-url", $_SERVER["HTTP_HOST"]));
    }

    private function pridejFulltext() {
        if (strlen(Func::prectiParametr("w")) > 0) {
            $fulltext = new Fulltext();
            $xml = $fulltext->hledej();
            if (is_object($xml)) {
                $this->pridejVystup($xml);
            }
        } elseif ((strlen(Func::prectiParametr("kl")) > 0)) {
            if ($modul = Func::vratModul("stranka")) {

                $modul->RootElement = "stranka_vyhledavani_klicova_seznam"; //stranka_vyhledavani_klicova_seznam
                $modul->Akce = "seznam";
                //$modul->Where    = "MATCH (TST.nazev_stranka,TST.obsah_stranka) AGAINST ('" . addslashes(Func::prectiParametr("kl")) . "')";
                $modul->Where = "(TST.je_aktivni = 1 AND TST.je_publikovano_stranka=1 AND TST.id_stranka IN (SELECT VSTKLSL.id_stranka
                                    FROM vaz__stranka__klicove_slovo VSTKLSL
                                    WHERE VSTKLSL.id_klicove_slovo IN (SELECT TKLSL.id_klicove_slovo
                                    FROM tab__klicove_slovo TKLSL
                                    WHERE TKLSL.je_aktivni = 1 AND (MATCH (TKLSL.nazev_klicove_slovo) AGAINST ('" . addslashes(Func::prectiParametr("kl")) . "'))))
                                    ) OR
                                        (TST.je_aktivni = 1 AND TST.id_stranka IN(
                                        SELECT VSTKLSL.id_stranka 
                                        FROM vaz__stranka__klicove_slovo VSTKLSL
                                        WHERE VSTKLSL.id_klicove_slovo IN (
                                                                                SELECT VVIKLSL.id_video 
                                                                                FROM vaz__video__klicove_slovo VVIKLSL
                                                                                WHERE VVIKLSL.id_klicove_slovo IN (
                                                                                                                    SELECT TKLSL.id_klicove_slovo
                                                                                                                    FROM tab__klicove_slovo TKLSL
                                                                                                                    WHERE TKLSL.je_aktivni = 1 AND (MATCH (TKLSL.nazev_klicove_slovo) AGAINST ('" . addslashes(Func::prectiParametr("kl")) . "'))
                                                                                                                    )          
                                                                            )
                                        ))                                       
                                    
                                    
                                    ";

                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        }
    }

    private function pridejJazykSeznam() {
        try {
            if ($modul = Func::vratModul("jazyk")) {
                $modul->Akce = "seznam";
                $modul->Where = "CJA.je_pro_prezentaci_jazyk = 1";
                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        } catch (Exception $e) {
            $this->zpracujVyjimku($e);
        }
    }

    private function pridejNahodneCislo() {
        $rand = rand(0, 1000000) / 1000000;
        $this->XML->firstChild->appendChild($this->XML->createElement("nahodne-cislo", $rand));
    }

    private function pridejLang() {
        global $LANG;
        //Func::zapisParametr("lang",$LANG);
    }

    private function pridejRecaptchaPublic() {
        Func::zapisParametr('recaptcha_public', Nastaveni::GET('recaptcha_public'));
    }

    private function pridejFormAntispam() {
        $as = Nastaveni::GET("antispam");
        $otazka = array_rand($as, 1);
        Func::zapisParametr('form_antispam_otazka', $otazka);
    }

    private function pridejPreklad() {
        $this->XMLPreklad = Preklad::get()->xml();
        $this->pridejVystup($this->XMLPreklad);
    }

    private function pridejKosik() {
        if (Func::overParametr("rezim", "prezentace")) {
            $kosik = new Kosik;
            $this->pridejVystup($kosik->vratSouhrn());
            $this->pridejVystup($kosik->vratDetail());
        }
    }

    private function pridejJazykAdmin() {
        if (Func::overParametr("rezim", "admin")) {
            $dotaz = '
            SELECT
                1 as Tag,
                null as Parent,
                CJA.id_jazyk as "jazyk!1!id!idref",
                CJA.nazev_jazyk as "jazyk!1!nazev!idref",
                CJA.kod_jazyk as "jazyk!1!kod!idref"
            FROM
                cis__jazyk CJA
            WHERE
                CJA.je_aktivni = 1
                AND CJA.je_pro_administraci_jazyk = 1
            ';
            $vysledek = Sql::get()->xml($dotaz, "jazyk_seznam");
            $this->pridejVystup($vysledek);
        }
    }

    private function pridejZeme() {
        if (Func::overParametr("rezim", "prezentace")) {
            $dotaz = "
            SELECT
                1 as Tag,
                null as Parent,
                CZE.id_zeme as `zeme!1!id!idref`,
                CZE.nazev_zeme as `zeme!1!nazev!idref`
            FROM
                cis__zeme CZE
            WHERE
                CZE.je_aktivni = 1
            ";
            $vysledek = Sql::get()->xml($dotaz, "zeme_seznam");
            $this->pridejVystup($vysledek);
        }
    }

    private function pridejSkupinaModuluAdmin() {
        if (Func::overParametr("rezim", "admin")) {
            $dotaz = '
            SELECT
                1 as Tag,
                null as Parent,
                SSKMO.id_skupina_modulu as "skupina!1!id!idref",
                SSKMO.poradi_skupina_modulu as "skupina!1!poradi!idref",
                SSKMO.nazev_skupina_modulu as "skupina!1!nazev!idref",
                SSKMO.ico as "skupina!1!ico!idref",
                SSKMO.class as "skupina!1!class!idref"
            FROM
                sys_tab__skupina_modulu SSKMO
            WHERE
                SSKMO.je_aktivni = 1
            ';
            $vysledek = Sql::get()->xml($dotaz, "skupina_modulu_seznam");
            $this->pridejVystup($vysledek);
        }
    }

    private function pridejModulAdmin() {
        if ($this->Auth) {
            if ($this->Auth->idUzivatel > 0) {
                if (Func::overParametr("rezim", "admin")) {
                    $dotaz = '
                        SELECT DISTINCT
                            1 as Tag,
                            null as Parent,
                            STM.nazev_modul as "modul!1!nazev_modul!element",
                            STM.popisek_modul as "modul!1!popisek_modul!element",
                            STM.skupina_modulu as "modul!1!skupina_modulu!element",
                            STM.ico as "modul!1!ico_modul!element"
                        FROM
                            sys_vaz__uzivatel__role SVUR 
                            LEFT JOIN sys_vaz__role__modul SVRM ON SVUR.id_role=SVRM.id_role 
                            LEFT JOIN sys_tab__modul STM ON SVRM.id_modul = STM.id_modul
                        WHERE
                            STM.je_aktivni = 1 AND
                            SVUR.id_uzivatel=' . $this->Auth->idUzivatel . '
                        ';
                    //Func::Log($dotaz);
                    $vysledek = Sql::get()->xml($dotaz, "modul_seznam");
                    $this->pridejVystup($vysledek);
                }
            }
        }
    }

    private function pridejMailingy() {
        if ($this->Auth) {
            if ($this->Auth->idUzivatel > 0) {
                $id_mailing_adresy = Sql::get()->hodnota("SELECT id_mailing_adresy FROM tab__mailing_adresy WHERE nazev_mailing_adresy = '" . $this->Auth->login . "'");
                $dotaz = '
                        SELECT DISTINCT
                            1 as Tag,
                            null as Parent,
                            TTM.nazev_typ_mailing as "mailing!1!nazev_typ_mailing!element",
                            VMATM.id_mailing_adresy_typ_mailing as "mailing!1!id_mailing_adresy_typ_mailing!element",
                            TTM.je_verejne_publikovany as "mailing!1!je_verejne_publikovany!element",
                            TTM.id_typ_mailing as "mailing!1!id_typ_mailing!element"
                        FROM
							tab__typ_mailing TTM 
                            LEFT JOIN vaz__mailing_adresy__typ_mailing VMATM ON VMATM.id_typ_mailing = TTM.id_typ_mailing AND VMATM.id_mailing_adresy IN (' . $id_mailing_adresy . ')
                        WHERE
                            TTM.je_aktivni = 1';
                //Func::Log($dotaz);
                $vysledek = Sql::get()->xml($dotaz, "mailing_seznam");
                //Func::Log($vysledek);
                $this->pridejVystup($vysledek);
            }
        }
    }

    private function pridejXMLPrezentacePoPrihlaseni() {
        if ($this->jeVystup) {
            if ($this->Auth->jePrihlasen()) {
                if ($modul = Func::vratModul("uzivatel")) {
                    $modul->RootElement = "prihlaseny_uzivatel_detail";
                    $modul->Akce = "detail";
                    $modul->IdZaznam = $this->Auth->idUzivatel;
                    $modul->provedAkci();
                    $this->pridejVystup($modul->XMLVystup);
                }
            }
        }
    }

    private function pridejXMLTypMailing() {
        if ($this->jeVystup) {
            if ($modul = Func::vratModul("typ_mailing")) {
                $modul->RootElement = "typ_mailing_seznam";
                $modul->Akce = "seznam";
                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        }
    }

    private function pridejClanek() {
        if ($this->jeVystup) {
            //Func::Log("id_typ_stranka:".$this->id_typ_stranka);
            //Func::Log("id_stranka:".$this->id_stranka);
            if ($this->id_typ_stranka != null) {
                if ($modul = Func::vratModul("clanek")) {
                    $modul->RootElement = "clanek_seznam";
                    $modul->Akce = "seznam";

                    //TCL.id_clanek IN (SELECT id_clanek FROM vaz__stranka__clanek WHERE id_stranka IN (%id_zaznam%)) OR TCL.id_stranka IN (%id_zaznam%)
                    $modul->Where = "(TCL.je_aktivni = 1) AND (TCL.je_publikovano_clanek = 1) AND (NOW() BETWEEN IFNULL(TCL.datum_publikovani_zahajeni_clanek, NOW()) AND IFNULL(TCL.datum_publikovani_ukonceni_clanek,NOW())) AND (TCL.id_clanek IN (SELECT id_clanek FROM vaz__stranka__clanek WHERE id_stranka IN (" . $this->id_stranka . ")) OR TCL.id_stranka IN (" . $this->id_stranka . "))";
                    $modul->OrderBy = "datum_razeni";
                    $modul->OrderBySmer = "DESC";
                    $modul->skupinaSeznam = array("obecne_informace", "systemove_informace");
                    /* seznam článků sestupne */
                    if ($this->id_typ_stranka == 3) {
                        
                    } else if ($this->id_typ_stranka == 12) {
                        /* seznam článků vzestupne */
                        $modul->OrderBySmer = "ASC";
                    } else if ($this->id_typ_stranka == 13) {
                        /* archiv článků */
                        $modul->Where = "(TCL.je_aktivni = 1) AND (TCL.je_publikovano_clanek = 1) AND NOT(NOW() BETWEEN IFNULL(TCL.datum_publikovani_zahajeni_clanek, NOW())  AND IFNULL(TCL.datum_publikovani_ukonceni_clanek,NOW())) AND (TCL.id_clanek IN (SELECT id_clanek FROM vaz__stranka__clanek WHERE id_stranka IN (SELECT id_stranka FROM tab__stranka WHERE id_stranka_archiv=" . $this->id_stranka . ")) OR     TCL.id_stranka IN (SELECT id_stranka FROM tab__stranka WHERE id_stranka_archiv=" . $this->id_stranka . "))";
                    }
                    //$modul->zaznamuNaStranku = 20;
                    //Func::Log("where:".$modul->Where);
                    $modul->provedAkci();
                    $this->pridejVystup($modul->XMLVystup);
                }
            }
        }
    }

    private function pridejPromoHP() {
        if ($this->jeVystup) {
            if ($modul = Func::vratModul("promo")) {
                $modul->RootElement = "promo_hp_seznam";
                $modul->Akce = "seznam";
                $modul->Where = "(TPR.je_aktivni = 1) AND (TPR.je_publikovano_promo = 1) AND (TPR.id_typ_promo=1)";
                $modul->OrderBy = "poradi_promo";
                $modul->OrderBySmer = "ASC";
                $modul->skupinaSeznam = array("obecne_informace");
                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        }
    }

    private function pridejClanekAktualni() {
        if ($this->jeVystup) {
            if ($modul = Func::vratModul("clanek")) {
                $modul->RootElement = "clanek_novinka_seznam";
                $modul->Akce = "seznam";
                $modul->Where = "(TCL.je_aktivni = 1) AND (TCL.je_publikovano_clanek = 1) AND (NOW() BETWEEN IFNULL(TCL.datum_publikovani_zahajeni_clanek, NOW()) AND IFNULL(TCL.datum_publikovani_ukonceni_clanek,NOW()))";
                $modul->OrderBy = "datum_razeni";
                $modul->OrderBySmer = "DESC";
                $modul->skupinaSeznam = array("obecne_informace");
                $modul->zaznamuNaStranku = 4;
                $modul->provedAkci();
                $this->pridejVystup($modul->XMLVystup);
            }
        }
    }

    private function vratVysledekFulltextu() {
        try {
            if (Func::prectiParametr("nazev_pro_uri") == "/vyhledavani/") {
                $sql = Sql::get();
                $vyraz = Sql::get()->escape_string(Func::prectiParametr("w"));
                $stranka = intval(Func::prectiParametr("p")) ? intval(Func::prectiParametr("p")) : 1;
                $zaznamu = 10;

                $q = implode("\n", file("sql/fulltext.sql"));
                $q = sprintf($q, $vyraz, $vyraz, (($stranka - 1) * $zaznamu), $zaznamu);
                $xml = Func::vytvorXML("fulltext_seznam");
                if ($sql->multi_query($q)) {
                    $nStrankovani = $xml->firstChild->appendChild($xml->createElement("strankovani"));
                    $nStrankovani->appendChild($xml->createElement("pocet_zaznamu_na_stranku", $zaznamu));
                    $nStrankovani->appendChild($xml->createElement("aktualni_stranka", $stranka));
                    do {
                        if ($vysledek = $sql->store_result()) {
                            while ($arr = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                                // zjistíme počet záznamů
                                if (isset($arr['pocet_zaznamu'])) {
                                    $nStrankovani->appendChild($xml->createElement("pocet_zaznamu_celkem", $arr['pocet_zaznamu']));
                                    $nStrankovani->appendChild($xml->createElement("pocet_stranek_celkem", ceil($arr['pocet_zaznamu'] / $zaznamu)));
                                    $nStrankovani->appendChild($xml->createElement("pocet_zaznamu_zacatek", $stranka * $zaznamu - $zaznamu + 1));
                                    $nStrankovani->appendChild($xml->createElement("pocet_zaznamu_konec", $stranka * $zaznamu));
                                }

                                // zjistíme, zda výsledek obsahuje více sloupců = výsledek hledání
                                if (isset($arr["datum"])) {
                                    $obsah = htmlspecialchars(strip_tags($arr["obsah"]));
                                    $obsah = preg_replace("/\{[a-z]+\|[0-9]+\}/", "", $obsah);
                                    $nFulltext = $xml->createElement("fulltext", $obsah);
                                    $nFulltext->setAttribute("nazev", $arr["nazev"]);
                                    $nFulltext->setAttribute("uri", $arr["uri"]);
                                    $nFulltext->setAttribute("datum", $arr["datum"]);
                                    $xml->firstChild->appendChild($nFulltext);
                                }
                            }
                            $vysledek->free();
                        }
                    } while ($sql->next_result());
                }
                $this->pridejVystup($xml);
            }
        } catch (Exception $e) {
            $this->zpracujVyjimku($e);
        }
    }

}
