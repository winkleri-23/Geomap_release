<?php
class Preklad
{
    private static $_instPreklad;
    private $_preklad = array();
    private $_lang;
    private $categorized = array();
    
    private function __construct()
    {
        $this->setLang();
    }

    public static function get()
    {
        if(!isset(self::$_instPreklad)) {
            self::$_instPreklad = new Preklad();
        }

        return self::$_instPreklad;
    }

    public function translate($fraze, $parametry = array())
	{
        $vysledek = isset($this->_preklad[$fraze]) ? $this->_preklad[$fraze] : $fraze;

        if(count($parametry) > 0)
        {
            $vysledek = vsprintf($vysledek, $parametry);
        }

        return $vysledek;
    }

    public function load()
    {
        if(Func::overParametr("rezim","admin")) {
            $where = " AND STPR.je_pro_administraci_preklad = 1";
        } else {
            $where = " AND STPR.je_pro_prezentaci_preklad = 1";
        }
        
        $arrPreklad = Sql::get()->pole("
        SELECT
            STPR.nazev_preklad as nazev,
            IFNULL(NULLIF(TRIM(STPRJAVA.hodnota_preklad_jazykova_varianta),''),STPR.nazev_preklad) as preklad
        FROM
            sys_tab__preklad STPR
            LEFT OUTER JOIN cis__jazyk CJA ON
                CJA.kod_jazyk = '" . $this->_lang . "'
            LEFT OUTER JOIN sys_tab__preklad_jazykova_varianta STPRJAVA ON
                STPRJAVA.id_preklad = STPR.id_preklad
                AND STPRJAVA.je_aktivni = 1
                AND STPRJAVA.id_jazyk = CJA.id_jazyk
        WHERE
            STPR.je_aktivni = 1
            " . $where . "
        ");

        foreach($arrPreklad as $preklad) {
            $this->_preklad[$preklad["nazev"]] = $preklad["preklad"];
        }
    }
    
    public function xml()
    {
        if(Func::overParametr("rezim","admin")) {
            $where = " AND STPR.je_pro_administraci_preklad = 1";
        } else {
            $where = " AND STPR.je_pro_prezentaci_preklad = 1";
        }

        $xml = Sql::get()->xml("
        SELECT
            1 as Tag,
            null as Parent,
            STPR.nazev_preklad as `fraze!1!ident!idref`,
            null as `preklad!2!lang!idref`,
            null as `preklad!2`
        FROM
            sys_tab__preklad STPR
        WHERE
            STPR.je_aktivni = 1
            " . $where . "

        UNION
        
        SELECT
            2 as Tag,
            1 as Parent,
            STPR.nazev_preklad as `fraze!1!ident!idref`,
            CJA.kod_jazyk as `preklad!2!lang!idref`,
            IFNULL(NULLIF(TRIM(STPRJAVA.hodnota_preklad_jazykova_varianta),''),STPR.nazev_preklad) as `preklad!2`
        FROM
            sys_tab__preklad STPR
            LEFT OUTER JOIN cis__jazyk CJA ON CJA.kod_jazyk = '" . $this->_lang . "'
            LEFT OUTER JOIN sys_tab__preklad_jazykova_varianta STPRJAVA ON
                STPRJAVA.id_preklad = STPR.id_preklad
                AND STPRJAVA.je_aktivni = 1
                AND STPRJAVA.id_jazyk = CJA.id_jazyk
        WHERE
            STPR.je_aktivni = 1
            " . $where . "

        ORDER BY
            `fraze!1!ident!idref`,
            `preklad!2!lang!idref`,
            `preklad!2`,
            Tag,
            Parent
        ", "fraze_seznam");
        
        return $xml;
    }

    public function setLang($predanyKod = false)
    {
        $vychoziKod = "cs";

        if(isset($_POST["lang"]) && $this->validateLang($_POST["lang"]))
        {
            $kod = $_POST["lang"];
        }
        elseif($this->validateLang($predanyKod))
        {
            $kod = $predanyKod;
        }
        elseif($this->validateLang(Func::prectiCookie("lang")))
        {
            $kod = Func::prectiCookie("lang");
        }
        else
        {
            $kod = $vychoziKod;
        }

        if($kod != $this->_lang)
        {
            $this->_lang = $kod;
            Func::zapisCookie("lang",$this->_lang);
            
            if(strlen(Func::prectiParametr("lang")) != 2)
            {
                Func::zapisParametr("lang", $this->_lang);
            }
            
            $this->load();
        }

        return $this->_lang;
    }

    private function lang($druheVolani = false)
    {
        if(strlen($this->_lang) == 2)
        {
            return $this->_lang;
        }
        elseif($druheVolani == false)
        {
            $this->SetLang();
            return $this->lang(true);
        }
        return "cs";
    }

    private function validateLang($kod)
    {
        if(preg_match("/[a-z][a-z]/",$kod) && $kod != $this->_lang)
        {
            $vracenyKod = Sql::get()->hodnota("SELECT kod_jazyk FROM cis__jazyk WHERE kod_jazyk = '$kod' AND je_aktivni = 1");

            if(strlen($vracenyKod) == 2)
            {
                return true;
            }
        }
        elseif(preg_match("/[a-z][a-z]/",$kod) && $kod == $this->_lang)
        {
            return true;
        }
        
        return false;
    }
    
    public function setCategory($xml)
    {
        $preklad = $this->getTranslateModule($xml);
        if(count($preklad) > 0)
        {
            $nazevModulu = $xml->getElementsByTagName("modul")->item(0)->getAttribute("nazev");

            $sql = "INSERT INTO sys_vaz__preklad__kategorie_preklad (id_preklad, id_kategorie_preklad)\n";
            $sql .= "SELECT STPR.id_preklad, SCKAPR.id_kategorie_preklad FROM sys_tab__preklad STPR ";
            $sql .= "INNER JOIN sys_cis__kategorie_preklad SCKAPR ON SCKAPR.modul_kategorie_preklad = '" . $nazevModulu . "' ";
            $sql .= "WHERE STPR.nazev_preklad IN ('" . implode("','", $preklad) . "') ";
            $sql .= "AND STPR.id_preklad NOT IN (SELECT id_preklad FROM sys_vaz__preklad__kategorie_preklad WHERE id_kategorie_preklad IN (SELECT id_kategorie_preklad FROM sys_cis__kategorie_preklad WHERE modul_kategorie_preklad = '" . $nazevModulu . "'));\n";

            $this->categorized[$nazevModulu] = true;
            Sql::get()->query($sql);
        }
        
        if(!isset($this->categorized["admin"]) || !isset($this->categorized["prezentace"]))
        {
            $preklad = $this->getTranslateXSL();
            $preklad["admin"] = array_merge($preklad["admin"], $this->getTranslatePHP());

            foreach($preklad as $rozhrani => $preklady)
            {
                $sql = "INSERT INTO sys_vaz__preklad__kategorie_preklad (id_preklad, id_kategorie_preklad)\n";
                $sql .= "SELECT STPR.id_preklad, SCKAPR.id_kategorie_preklad FROM sys_tab__preklad STPR ";
                $sql .= "INNER JOIN sys_cis__kategorie_preklad SCKAPR ON (SCKAPR.je_administrace_kategorie_preklad = 1 AND 'admin' = '$rozhrani') OR (SCKAPR.je_prezentace_kategorie_preklad = 1 AND 'prezentace' = '$rozhrani') ";
                $sql .= "WHERE STPR.nazev_preklad IN ('" . implode("','", $preklady) . "') ";
                $sql .= "AND STPR.id_preklad NOT IN (SELECT id_preklad FROM sys_vaz__preklad__kategorie_preklad WHERE id_kategorie_preklad IN (SELECT id_kategorie_preklad FROM sys_cis__kategorie_preklad WHERE (SCKAPR.je_administrace_kategorie_preklad = 1 AND 'admin' = '$rozhrani') OR (SCKAPR.je_prezentace_kategorie_preklad = 1 AND 'prezentace' = '$rozhrani')));\n";

                $this->categorized[$rozhrani] = true;
                Sql::get()->query($sql);
            }
        }
    }
    
    private function getTranslateModule($xml)
    {
        $preklad = array();
        $nazevModulu = $xml->getElementsByTagName("modul")->item(0)->getAttribute("nazev");
        if(!isset($this->categorized[$nazevModulu])) {
            // Popisek
            foreach($xml->getElementsByTagName("popisek") as $item) {
                $preklad[] = $item->nodeValue;
            }
            // Napoveda
            foreach($xml->getElementsByTagName("napoveda") as $item) {
                $preklad[] = $item->nodeValue;
            }
            // Razeni
            foreach($xml->getElementsByTagName("razeni") as $item) {
                $preklad[] = $item->getAttribute("popisek");
            }
            // Predfiltr
            foreach($xml->getElementsByTagName("predfiltr") as $item) {
                $preklad[] = $item->getAttribute("popisek");
            }
            // Akce
            foreach($xml->getElementsByTagName("akce") as $item) {
                $preklad[] = $item->getAttribute("popisek");
            }

            // Polozky ciselniku
            foreach($xml->getElementsByTagName("ciselnik") as $item) {
                $table = $item->getElementsByTagName("tabulka")->item(0)->getAttribute("nazev");
                $nazev = $item->getElementsByTagName("nazev_sloupec")->item(0)->getAttribute("nazev");

                if($item->getElementsByTagName("sql")->length > 0) {
                    $ciselnik = Sql::get()->pole($item->getElementsByTagName("sql")->item(0)->nodeValue);
                } else {
                    $ciselnik = Sql::get()->pole("SELECT DISTINCT $nazev as nazev FROM $table");
                }

                foreach($ciselnik as $ciselnikPolozka) {
                    //$preklad[] = $ciselnikPolozka["nazev"];
                    $preklad[] = (isset($ciselnikPolozka["nazev"]) ? $ciselnikPolozka["nazev"]:null);

                }
            }
            
            // skupina modulu
            $preklad[] = "group-modul-" . $xml->firstChild->getAttribute("skupina_modulu");
        }
        $preklad = array_unique($preklad);
        return $preklad;
    }
    
    private function getTranslateXSL()
    {
        $adresar = Nastaveni::GET("CestaTransformace");
        $preklad = array("admin" => array(), "prezentace" => array());
        if($dir = opendir($adresar))
        {
            while(($soubor = readdir($dir)) !== false)
            {
                if(preg_match("/(admin|prezentace)(\-([a-zA-Z0-9\-]+))?\.(xsl)/", $soubor, $arrNazev))
                {
                    $XML = new DOMDocument("1.0", "UTF-8");
                    $XML->load($adresar . "/" . $soubor);
                    $node = $XML->getElementsByTagNameNS("http://www.w3.org/1999/XSL/Transform", "value-of");
                    for($i = 0; $i < $node->length; $i++)
                    {
                        if(preg_match("/key\(\'preklad\'\,\'([a-zA-Z0-9\-\_]+)\'\)/i", $node->item($i)->getAttribute("select"), $arrMatch))
                        {
                            $preklad[$arrNazev[1]][] = $arrMatch[1];
                        }
                    }
                }
            }
        }
        
        $preklad = array_unique($preklad);
        return $preklad;
    }
    
    private function getTranslatePHP()
    {
        $adresare = array("inc", "inc/Modul", "scripts");
        $preklad = array();

        foreach($adresare as $adresar)
        {
            if($dir = opendir($adresar))
            {
                while(($soubor = readdir($dir)) !== false)
                {
                    if(preg_match("/([a-zA-Z0-9\_\-]+)\.php/", $soubor, $arrNazev))
                    {
                        $path = $adresar . "/" . $soubor;
                        $fp = fopen($path, "rb");
                        $data = fread($fp, filesize($path));
                        if(preg_match_all("/Preklad\:\:get\(\)->translate\([\"\']([a-z0-9\-\_]+)[\"\']/i", $data, $matches))
                        {
                            $preklad = array_merge($preklad, $matches[1]);
                        }
                    }
                }
            }
        }
        $preklad = array_unique($preklad);
        return $preklad;
    }
}
