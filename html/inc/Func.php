<?php

class Func {
    /* static function aktualizujCetnostKlicoveSlovo() {

      $q = 'SELECT TKLSL1.id_klicove_slovo,
      COUNT(VSTKLSL.id_klicove_slovo) + COUNT(VCLKLSL.id_klicove_slovo) + COUNT(VVIKLSL.id_klicove_slovo) AS pocet
      FROM
      tab__klicove_slovo TKLSL1
      LEFT OUTER JOIN vaz__clanek__klicove_slovo VCLKLSL ON VCLKLSL.id_klicove_slovo = TKLSL1.id_klicove_slovo
      LEFT OUTER JOIN vaz__stranka__klicove_slovo VSTKLSL ON VSTKLSL.id_klicove_slovo = TKLSL1.id_klicove_slovo
      LEFT OUTER JOIN vaz__video__klicove_slovo VVIKLSL ON VVIKLSL.id_klicove_slovo = TKLSL1.id_klicove_slovo
      INNER JOIN tab__klicove_slovo TKLSL2 ON TKLSL2.id_klicove_slovo IN (VSTKLSL.id_klicove_slovo,VVIKLSL.id_klicove_slovo)
      GROUP BY id_klicove_slovo';

      $pole = Sql::get()->pole($q);

      foreach ($pole as $zaznam) {
      $q = 'UPDATE tab__klicove_slovo SET cetnost_klicove_slovo = ' . $zaznam['pocet'] . ' WHERE id_klicove_slovo = ' . $zaznam['id_klicove_slovo'] . ' LIMIT 1';
      Sql::get()->query($q);
      }
      } */

    static function getElementNode($xml, $elementName) {
        $elementSeznam = $xml->getElementsByTagName($elementName);
        $elementNode = null;
        for ($e = 0; $e < $elementSeznam->length; $e++) {
            $elementNode = $elementSeznam->item($e);
        }
        return $elementNode;
    }

    static function getElementValue($xml, $elementName, $default = "") {
        $elementValue = "";
        $elementNode = self::getElementNode($xml, $elementName);
        if ($elementNode != null) {
            $elementValue = trim($elementNode->nodeValue);
        }

        if (strlen($elementValue) == 0) {
            $elementValue = $default;
        }

        return $elementValue;
    }

    static function vratModul($nazevModulu) {
        $className = "Modul__" . $nazevModulu;
        if (class_exists($className, true)) {
            return new $className();
        } elseif ($nazevModulu != "") {
            return new ModulObecny($nazevModulu);
        }
    }

    static function vratModulSeznam($editovatelne = false, $opravnene = false) {
        $adresar = Nastaveni::GET("CestaModul");
        $vratitZaznam = true;
        $modulSeznam = array();
        if ($Dir = opendir($adresar)) {
            while (($soubor = readdir($Dir)) !== false) {
                if (preg_match("/([a-zA-Z0-9\_]+)\.(xml)/", $soubor, $arrNazev)) {

                    $nazevModul = $arrNazev[1];
                    Func::Log("modul " . $nazevModul . " start");
                    $m = new ModulObecny($nazevModul);

                    if ($editovatelne) {
                        $vratitZaznam = $m->editovatelne;
                    } else {
                        $vratitZaznam = true;
                    }

                    if ($vratitZaznam == true) {
                        try {
                            $m->overPrava();
                            $vratitZaznam = true;
                        } catch (Exception $e) {
                            $vratitZaznam = false;
                        }
                    }

                    if ($vratitZaznam == true) {
                        $ModulPopisek = $m->NazevModul;
                        $ModulNazev = $m->NazevModul;
                        $SkupinaModulu = $m->SkupinaModulu;

                        $xpath = new DOMXPath($m->XMLDefinice);
                        $popisek = $xpath->query("/modul/obecne_informace/popisek");
                        $ico = $xpath->query("/modul");
                        for ($p = 0; $p < $popisek->length; $p++)
                            $ModulPopisek = $popisek->item($p)->nodeValue;
                        for ($p = 0; $p < $ico->length; $p++)
                            $icoName = $ico->item($p)->getAttribute("ico");


                        $modulSeznam[] = array
                            (
                            "nazev_modul" => $ModulNazev,
                            "popisek_modul" => Preklad::get()->translate($ModulPopisek),
                            "skupina_modulu" => $SkupinaModulu,
                            "ico_modul" => $icoName
                        );
                    }
                }

                $vratitZaznam = true;
            }
            closedir($Dir);
        }

        return $modulSeznam;
    }

    static function vratModulXML($editovatelne = false, $opravnene = false) {
        Func::Log("vratModulXML start");
        $arrModul = self::vratModulSeznam($editovatelne, $opravnene);

        $XMLModul = self::array2XML($arrModul, "modul_seznam", "modul");
        Func::Log("vratModulXML done");
        return $XMLModul;
    }

    static function promenna(&$promenna) {
        echo "<pre>";
        htmlspecialchars(var_dump($promenna));
        echo "</pre>";
    }

    static function iso88592_utf8($text) {
        $trans = array
            (
            chr(160) => ' ', chr(161) => 'Ą', chr(162) => '˘', chr(163) => 'Ł', chr(164) => '¤', chr(165) => 'Ľ',
            chr(166) => 'Ś', chr(167) => '§', chr(168) => '¨', chr(169) => 'Š', chr(170) => 'Ş', chr(171) => 'Ť',
            chr(172) => 'Ź', chr(173) => '­', chr(174) => 'Ž', chr(175) => 'Ż', chr(176) => '°', chr(177) => 'ą',
            chr(178) => '˛', chr(179) => 'ł', chr(180) => '´', chr(181) => 'ľ', chr(182) => 'ś', chr(183) => 'ˇ',
            chr(184) => '¸', chr(185) => 'š', chr(186) => 'ş', chr(187) => 'ť', chr(188) => 'ź', chr(189) => '˝',
            chr(190) => 'ž', chr(191) => 'ż', chr(192) => 'Ŕ', chr(193) => 'Á', chr(194) => 'Â', chr(195) => 'Ă',
            chr(196) => 'Ä', chr(197) => 'Ĺ', chr(198) => 'Ć', chr(199) => 'Ç', chr(200) => 'Č', chr(201) => 'É',
            chr(202) => 'Ę', chr(203) => 'Ë', chr(204) => 'Ě', chr(205) => 'Í', chr(206) => 'Î', chr(207) => 'Ď',
            chr(208) => 'Đ', chr(209) => 'Ń', chr(210) => 'Ň', chr(211) => 'Ó', chr(212) => 'Ô', chr(213) => 'Ő',
            chr(214) => 'Ö', chr(215) => '×', chr(216) => 'Ř', chr(217) => 'Ů', chr(218) => 'Ú', chr(219) => 'Ű',
            chr(220) => 'Ü', chr(221) => 'Ý', chr(222) => 'Ţ', chr(223) => 'ß', chr(224) => 'ŕ', chr(225) => 'á',
            chr(226) => 'â', chr(227) => 'ă', chr(228) => 'ä', chr(229) => 'ĺ', chr(230) => 'ć', chr(231) => 'ç',
            chr(232) => 'č', chr(233) => 'é', chr(234) => 'ę', chr(235) => 'ë', chr(236) => 'ě', chr(237) => 'í',
            chr(238) => 'î', chr(239) => 'ď', chr(240) => 'đ', chr(241) => 'ń', chr(242) => 'ň', chr(243) => 'ó',
            chr(244) => 'ô', chr(245) => 'ő', chr(246) => 'ö', chr(247) => '÷', chr(248) => 'ř', chr(249) => 'ů',
            chr(250) => 'ú', chr(251) => 'ű', chr(252) => 'ü', chr(253) => 'ý', chr(254) => 'ţ', chr(255) => '˙'
        );

        return strtr($text, $trans);
    }

    static function prectiParametr($nazevParametr) {
        global $_STORE;
        $parametrSeznam = explode("/", $nazevParametr);
        $parametrGlobals = array_merge_recursive($_POST, $_GET, $_STORE);

        foreach ($parametrSeznam as $parametr) {
            if (isset($parametrGlobals[$parametr])) {
                $parametrGlobals = $parametrGlobals[$parametr];
            } else {
                $parametrGlobals = false;
                break;
            }
        }

        return $parametrGlobals;
    }

    static function zapisParametr($nazevParametr, $hodnotaParametr) {
        global $_STORE;
        $_STORE[$nazevParametr] = $hodnotaParametr;
    }

    static function overParametr($nazevParametr, $hodnotaParametr) {
        $zadanaHodnota = self::prectiParametr($nazevParametr);
        return ($zadanaHodnota == $hodnotaParametr);
    }

    static function zapisCookie($name, $value, $expire = false) {
        $_SESSION[$name] = $value;
        /*
          $expire = ($expire === false) ? (time()+60*60*24*30) : (time()+$expire);
          $value = urlencode(serialize($value));
          $path = "/";
          $domain = $_SERVER["SERVER_NAME"];
          $secure = false;
          $httponly = true;

          setrawcookie( $name , $value , $expire , $path , $domain , $secure , $httponly );
         */
    }

    static function prectiCookie($nazev) {
        return (isset($_SESSION[$nazev]) ? $_SESSION[$nazev] : false);

        /*
          if(isset($_COOKIE[$nazev]))
          {
          $cookie = unserialize(stripslashes($_COOKIE[$nazev]));
          return $cookie;
          }
          else
          {
          return false;
          }
         */
    }

    static function nahradHodnotu($nazev, $hodnota, $html) {
        $vysledek = preg_replace("/%$nazev%/", $hodnota, $html);
        return $vysledek;
    }

    static function filesizeVystup($size) {
        $i = 0;
        $iec = array("B", "kB", "MB", "GB", "TB", "PB", "EB", "ZB", "YB");

        while (($size / 1024) > 1) {
            $size = $size / 1024;
            $i++;
        }

        return substr($size, 0, strpos($size, '.') + 3) . $iec[$i];
    }

    static function vratTextProUri($text, $delka = 100, $modul = false, $idZaznam = false) {
        $charMap = array
            (
            "_" => "-", "0" => "0", "1" => "1", "2" => "2", "3" => "3", "4" => "4", "5" => "5", "6" => "6", "7" => "7", "8" => "8", "9" => "9", "a" => "a", "á" => "a", "ä" => "a",
            "b" => "b", "c" => "c", "ć" => "c", "č" => "c", "d" => "d", "ď" => "d", "e" => "e", "é" => "e", "ě" => "e", "ë" => "e", "f" => "f", "g" => "g", "h" => "h", "i" => "i",
            "í" => "i", "j" => "j", "k" => "k", "l" => "l", "ĺ" => "l", "ľ" => "l", "m" => "m", "n" => "n", "ń" => "n", "ň" => "n", "o" => "o", "ó" => "o", "ö" => "o", "p" => "p",
            "q" => "q", "r" => "r", "ŕ" => "r", "ř" => "r", "s" => "s", "ś" => "s", "š" => "s", "t" => "t", "ť" => "t", "u" => "u", "ú" => "u", "ů" => "u", "ü" => "u", "v" => "v",
            "w" => "w", "x" => "x", "y" => "y", "ý" => "y", "z" => "z", "ź" => "z", "ž" => "z", "A" => "A", "Á" => "A", "Ä" => "A", "B" => "B", "C" => "C", "Ć" => "C", "Č" => "C",
            "D" => "D", "Ď" => "D", "E" => "E", "É" => "E", "Ě" => "E", "Ë" => "E", "F" => "F", "G" => "G", "H" => "H", "I" => "I", "Í" => "I", "J" => "J", "K" => "K", "L" => "L",
            "Ĺ" => "L", "Ľ" => "l", "M" => "M", "N" => "N", "Ń" => "N", "Ň" => "N", "O" => "O", "Ó" => "O", "Ö" => "O", "P" => "P", "Q" => "Q", "R" => "R", "Ŕ" => "R", "Ř" => "R",
            "S" => "S", "Ś" => "S", "Š" => "S", "T" => "T", "Ť" => "T", "U" => "U", "Ú" => "U", "Ů" => "U", "Ü" => "U", "V" => "V", "W" => "W", "X" => "X", "Y" => "Y", "Ý" => "Y",
            "Z" => "Z", "Ź" => "Z", "Ž" => "Z"
        );

        $textProUri = strtr($text, $charMap);
        $textProUri = preg_replace("#[^0-9a-zA-Z_]+#", "-", $textProUri);
        $textProUri = preg_replace("#(\-$)|(^\-)#", "", $textProUri);
        $textProUri = substr($textProUri, 0, $delka);
        $textProUri = strtolower($textProUri);

        if ($modul != false && $idZaznam != false) {
            $pocet = intval(Sql::get()->hodnota("
            SELECT
                COUNT(id_zaznam)
            FROM
                sys_tab__strom
            WHERE
                modul = '$modul'
                AND id_zaznam <> $idZaznam
                AND nazev_pro_uri_zaznam = '$textProUri'
            "));
            if ($pocet > 0) {
                $textProUri = Sql::get()->hodnota("
                SELECT
                    CONCAT('$textProUri',IFNULL(CONCAT('-',NULLIF(MAX(CAST(RIGHT(nazev_pro_uri_zaznam,LENGTH(nazev_pro_uri_zaznam)-LENGTH('$textProUri')-1) as SIGNED INTEGER)+1),0)),''))
                FROM
                    sys_tab__strom STS
                WHERE
                    STS.nazev_pro_uri_zaznam REGEXP '^$textProUri(-[0-9]+){0,1}$'
                ");
            }
        }

        return $textProUri;
    }

    static function vytvorXML($root = "root") {
        $XML = new DOMDocument("1.0", "UTF-8");
        $nRoot = $XML->createElement($root);
        $XML->appendChild($nRoot);
        return $XML;
    }

    static function vratXMLParametr() {
        global $_STORE;
        $parametrGlobals = array_merge_recursive($_POST, $_GET, $_STORE);
        return self::array2XML($parametrGlobals, "parametr_seznam", "parametr");
    }

    static function vratXMLCookie() {
        $cookie = array();
        foreach ($_SESSION as $name => $value) {
            $cookie[$name] = self::prectiCookie($name);
        }
        return self::array2XML($cookie, "cookie_seznam", "cookie");
        /*
          $cookie = array();
          foreach($_COOKIE as $name => $value) {
          $cookie[$name] = self::prectiCookie($name);
          }
          return self::array2XML($cookie, "cookie_seznam", "cookie");
         */
    }

    static function array2XML($pole, $nazevRoot, $nazevElementSeznam = false) {
        $XML = self::vytvorXML($nazevRoot);

        if (is_array($pole)) {
            foreach ($pole as $nazevElement => $hodnotaElement) {
                if (preg_match("/^amp;.*$/", $nazevElement)) {
                    $nazevElement = substr($nazevElement, 4, strlen($nazevElement) - 4);
                }
                if (is_int($nazevElement)) {
                    $nazevElement = $nazevElementSeznam;
                }
                if (is_array($hodnotaElement)) {
                    $XMLChild = self::array2XML($hodnotaElement, $nazevElement, $nazevElement);
                    $nChild = $XML->importNode($XMLChild->documentElement, true);
                    $XML->documentElement->appendChild($nChild);
                } else {
                    $nNode = $XML->createElement($nazevElement, $hodnotaElement);
                    $XML->documentElement->appendChild($nNode);
                }
            }
        }

        return $XML;
    }

    static function debug($FILE, $LINE, $MESSAGE = "") {
        echo "<pre>Debug: " . $FILE . ":" . $LINE . " - Zprava: " . $MESSAGE . "</pre><br/>";
        flush();
    }

    static function vratNazevTransformace() {
        $rezim = self::prectiParametr("rezim") ? self::prectiParametr("rezim") : "prezentace";
        $xsl = "";

        switch ($rezim) {
            case "admin" : $xsl = "admin.xsl";
                break;
            case "ciselnik" : $xsl = "ciselnik.xsl";
                break;
            default : $xsl = "prezentace.xsl";
                break;
        }

        return $xsl;
    }

    static function vratTransformaci($xslNazev = null, $parametry = array()) {
        if ($xslNazev == null) {
            if (isset($GLOBALS["XSL"])) {
                $xslNazev = $GLOBALS["XSL"];
            } else {
                $xslNazev = self::vratNazevTransformace();
            }
        }


        $xslCesta = $_SERVER['DOCUMENT_ROOT'] . "/xsl/" . $xslNazev;

        if (file_exists($xslCesta)) {
            $DOMXSL = new DOMDocument("1.0", "UTF-8");
            $DOMXSL->load($xslCesta);
            $XSLProc = new XSLTProcessor();
            foreach ($parametry as $name => $value) {
                $XSLProc->setParameter("", $name, $value);
            }
            $XSLProc->importStyleSheet($DOMXSL);
            return $XSLProc;
        } else {
            throw new Exception("Nelze najít transformaci \"$xslCesta\"");
        }
    }

    static function transformujXML($XML, $xslCesta = null, $parametry = array()) {
        if ($XML != null) {
            $XSL = self::vratTransformaci($xslCesta, $parametry);
            return $XSL->transformToXML($XML);
        } else {
            return $XML;
        }
    }

    static function checkEmail($email) {
        return preg_match("/(?<user>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\"))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\")))*)@(?<domain>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\]))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\])))*)/", $email, $matches);
        /*
          if(preg_match("/(?<user>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\"))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\"(?:(?:[^\"\\\r\n])|(?:\\.))*\")))*)@(?<domain>(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\]))(?:\.(?:(?:[^ \t\(\)\<\>@,;\:\\\"\.\[\]\r\n]+)|(?:\[(?:(?:[^\[\]\\\r\n])|(?:\\.))*\])))*)/", $email, $matches))
          {
          if(function_exists("checkdnsrr"))
          {
          if(checkdnsrr($matches[1] . ".", "MX")) return true;
          if(checkdnsrr($matches[1] . ".", "A")) return true;
          }
          else
          {
          list($userName, $hostName) = split("@", $email);

          if(!empty($hostName))
          {
          $recType = "MX";
          exec("nslookup -type=$recType $hostName", $result);
          foreach ($result as $line)
          {
          if(eregi("^$hostName",$line))
          {
          return true;
          }
          }
          }
          }
          }
          return false;
         */
    }

    static function vratReferer() {
        if (isset($_SERVER["HTTP_REFERER"]) && !empty($_SERVER["HTTP_REFERER"]))
            $referer = $_SERVER["HTTP_REFERER"];
        else
            $referer = "/";
        return $referer;
    }

    static function vratHttpHost() {
        $httpHost = "//" . $_SERVER["HTTP_HOST"];
        return $httpHost;
    }

    static function overReferer() {
        $refererArr = parse_url(self::vratReferer());
        $referer = array_key_exists("host", $refererArr) ? $refererArr["host"] : "";

        $httpHostArr = parse_url(self::vratHttpHost());
        $httpHost = array_key_exists("host", $httpHostArr) ? $httpHostArr["host"] : "";

        return ($referer == $httpHost);
    }

    static function crc($file) {
        if (file_exists($file)) {
            $crc = md5_file($file);
            return $crc;
        } else {
            return false;
        }
    }

    static function Log($Zprava = false, $Soubor = false, $Radek = false) {
        date_default_timezone_set("Europe/Prague");

        $Soubor = preg_replace("/((.*)([\\])([a-zA-Z0-9]*\.php))/", "\\4", $Soubor);

        if (!isset($GLOBALS["time"])) {
            $GLOBALS["time"] = microtime(true);
        }
        $time = microtime(true) - $GLOBALS["time"];

        $Datum = Date("d. m. Y G:i:s");
        $Text = "[" . $Datum . "] ";
        $Text .= "(" . round($time * 1000) . " ms) ";
        if ($Soubor) {
            $Text .= $Soubor;

            if ($Radek) {
                $Text .= ":" . $Radek;
            }

            $Text .= "; ";
        }

        $Text .= $Zprava;

        $Cesta = $_SERVER['DOCUMENT_ROOT'] . "/logs/AppLog-" . Date("Y-m-d") . ".log";

        $fp = fopen($Cesta, "ab");
        if ($Zprava) {
            fwrite($fp, $Text);
            fwrite($fp, "\r\n");
        }
        fclose($fp);
    }

    static function redir($url, $info = false) {
        global $REDIR;
        if ($url != "") {
            preg_match("#^([a-zA-Z]{3,5}://)?(.+)$#", $url, $regs);
            if (empty($regs[1])) {
                $url = self::vratHttpHost() . $url;
            }
            if ($info) {
                if (preg_match("#(.+)\?(.*)#", $url))
                    $url .= "&";
                else
                    $url .= "?";

                $url .= "info=" . urlencode($info);
            }
            $REDIR = $url;
            //Func::promenna($REDIR);
        }
    }

    static function vratNahodnyRetezec($delka) {
        $dostupneZnaky = "123456789aAbBcCdDeEfFgGhHiIjJkKlLmMnNoOpPqQrRsStTuUvVwWxX+-*/@";
        $heslo = "";
        $poradiZnak = 0;

        for ($i = 0; $i < $delka; $i++) {
            $poradiZnak = rand(0, strlen($dostupneZnaky));
            $heslo .= substr($dostupneZnaky, $poradiZnak, 1);
        }
        return $heslo;
    }

    static function vygenerujKod() {
        $dostupneZnaky = "123456789ABCDEFGHIJKLMNPQRSTUVWXYZ";
        $kod = "";
        $znak = 0;
        for ($i = 0; $i < 10; $i++) {
            $znak = rand(0, strlen($dostupneZnaky));
            $kod .= substr($dostupneZnaky, $znak, 1);
        }

        return $kod;
    }

    static function hodnotaProSql($hodnota) {
        return Sql::get()->escape_string($hodnota);
    }

    static function zmenVelikostObrazku($zdrojove_url, $nove_url, $max_sirka, $max_vyska) {
        try {
            list($puvodni_sirka, $puvodni_vyska, $mime, $attr) = getimagesize($zdrojove_url);
            $max_sirka = $max_sirka > 0 ? $max_sirka : $puvodni_sirka;
            $max_vyska = $max_vyska > 0 ? $max_vyska : $puvodni_vyska;
        } catch (Exception $e) {
            throw new Exception(Preklad::get()->translate("php-error-invalid-image", array($zdrojove_url)));
        }

        switch (image_type_to_mime_type($mime)) {
            case "image/jpeg":
                $puvodni_obrazek = imagecreatefromjpeg($zdrojove_url);
                break;
            case "image/png":
                $puvodni_obrazek = imagecreatefrompng($zdrojove_url);
                break;
            case "image/gif":
                $puvodni_obrazek = imagecreatefromgif($zdrojove_url);
                break;
            default:
                throw new Exception(Preklad::get()->translate("php-error-file-unsupported-type", array($zdrojove_url)));
                break;
        }

        $ratio = $puvodni_sirka / $puvodni_vyska;
        if ($max_sirka / $max_vyska > $ratio) {
            $sirka = round($max_vyska * $ratio);
            $vyska = $max_vyska;
        } else {
            $sirka = $max_sirka;
            $vyska = round($max_sirka / $ratio);
        }

        $novy_obrazek = imagecreatetruecolor($sirka, $vyska);

        // preneseme transparentni barvu
        $trans = imagecolortransparent($puvodni_obrazek);
        if ($trans >= 0) {
            imagepalettecopy($novy_obrazek, $puvodni_obrazek);
            imagefill($novy_obrazek, 0, 0, $trans);
            imagecolortransparent($novy_obrazek, $trans);
        }

        // zkopirujeme obsah obrazku
        imagecopyresampled($novy_obrazek, $puvodni_obrazek, 0, 0, 0, 0, $sirka, $vyska, $puvodni_sirka, $puvodni_vyska);

        if ($zdrojove_url == $nove_url) {
            unlink($nove_url);
        }

        switch (image_type_to_mime_type($mime)) {
            case "image/jpeg":
                imagejpeg($novy_obrazek, $nove_url, 100);
                break;
            case "image/png":
                imagepng($novy_obrazek, $nove_url);
                break;
            case "image/gif":
                imagegif($novy_obrazek, $nove_url);
                break;
            default:
                imagegd($novy_obrazek, $nove_url);
                break;
        }

        imagedestroy($puvodni_obrazek);
        imagedestroy($novy_obrazek);
        return array
            (
            "sirka" => $sirka,
            "vyska" => $vyska
        );
    }

    static function smazCacheDetailProjektu($idProjekt) {
        $q = "  SELECT  CONCAT('/list/',nazev_pro_uri_projekt,'/')
                FROM    tab__projekt
                WHERE   id_projekt = " . strval(intval($idProjekt));
        $nazevProUri = Sql::get()->hodnota($q);

        $q = "  DELETE FROM sys_tab__cache
                WHERE param_cache LIKE '$nazevProUri%'";
        Sql::get()->query($q);
    }

    static function zpracujParametr($data, $nazev, $nazev_sql, $typ) {
        $sql = '';
        $parametr = "";
        if (isset($data[$nazev])) {
            //if ($data[$nazev] != "") {
            $parametr = ($data[$nazev]);
            switch ($typ) {
                case 'string':
                    $sql = " " . $nazev_sql . "='" . $parametr . "',";
                    break;
                case 'string_single':
                    $sql = $parametr;
                    break;
                case 'int':
                    if ($data[$nazev] != '') {
                        $parametr = intval($data[$nazev]);
                        if ($parametr < 0) {
                            
                        } else {
                            $sql = " " . $nazev_sql . "='" . $parametr . "',";
                        }
                    } else {
                        $sql = " " . $nazev_sql . "=NULL,";
                    }
                    break;
                case 'int_single':
                    if ($data[$nazev] != '') {
                        //Func::Log($nazev.">notempty>".$data[$nazev]);
                        $parametr = intval($data[$nazev]);
                        if ($parametr < 0) {
                            $parametr = 0;
                        } else {
                            $sql = $parametr;
                        }
                        //Func::Log($nazev.">sql>".$sql);
                    }
                    break;
            }
            //}
        }

        return $sql;
    }

    static function vyhodnotParametr($data, $nazev, $hodnota, $typ) {
        $sql = '';
        $parametr = "";
        if (isset($data[$nazev])) {
            if ($data[$nazev] != "") {
                $parametr = ($data[$nazev]);
                switch ($typ) {
                    case 'string':
                        if ($parametr != '') {
                            $sql = $parametr;
                        } else {
                            $sql = $hodnota;
                        }
                        break;
                    case 'string_single':
                        if ($parametr != '') {
                            $sql = $hodnota;
                        }
                        break;
                    case 'int':
                        $parametr = intval($data[$nazev]);
                        if ($parametr > 0) {
                            $sql = $parametr;
                        } else {
                            $sql = $hodnota;
                        }
                        break;
                    case 'int_single':
                        $parametr = intval($data[$nazev]);
                        if ($parametr > 0) {
                            $sql = $hodnota;
                        }
                        break;
                    case 'int_null':
                        $parametr = intval($data[$nazev]);

                        $sql = $hodnota;

                        break;
                }
            }
        }
        if (Nastaveni::DEBUG) {
            Func::Log("Func.php vyhodnotParametr data:" . $data . ", nazev:" . $nazev . ", hodnota:" . $hodnota . ", typ:" . $typ . ", sql:" . $sql);
        }
        return $sql;
    }

    static function odesliMailing($id_mailing, $dialogKomu) {
        $sql = "SELECT TM.subjekt_mailing, TM.obsah_mailing, TM.nazev_pro_uri_mailing, TMK.nazev_pro_uri_mailing_kampan FROM tab__mailing TM left join tab__mailing_kampan TMK ON TMK.id_mailing_kampan = TM.id_mailing_kampan WHERE id_mailing=" . $id_mailing . " LIMIT 1";
        $data_pole = Sql::get()->pole($sql, true);
        $subjekt = $data_pole['subjekt_mailing'];
        $telo = $data_pole['obsah_mailing'];

        $nazev_pro_uri_mailing_kampan = $data_pole['nazev_pro_uri_mailing_kampan'];
        $nazev_pro_uri_mailing = $data_pole['nazev_pro_uri_mailing'];
        /* Func::Log("subjekt:" . $subjekt);
          Func::Log("telo:" . $telo);
          Func::Log("nazev_pro_uri_mailing_kampan:" . $nazev_pro_uri_mailing_kampan);
          Func::Log("nazev_pro_uri_mailing:" . $nazev_pro_uri_mailing); */
        $telo = '<html>
		<head>
				<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
         <style type="text/css">         
            html {-webkit-text-size-adjust:none;}
            body {font-family:Verdana;font-size:13px;background-color:silver; padding:0; margin:0; width:100%; margin:0 auto;}
            p {margin:0em 0em 0.3em 0em;}
        </style>
		</head>
	<body>
  <table border="0" cellspacing="0" cellpadding="0" style="font-family:Verdana;font-size:13px;background-color:#E74C3C;border-radius:10px;width:99%;">
    <tr>
        <td style="width:1.5em;">&#160;</td>
        <td style="padding-top:20px;padding-bottom:20px;">
          <table style="width:100%;background-color:white;border-radius:10px;padding-bottom:10px;">
            <tr><td colspan="4" style="font-size:0.2em;">&#160;</td></tr>
            <tr>
              <td style="width:1em;">&#160;</td>
              <td><img src="http://www.cako.cz/images/mail/logo-cako.png" height="50px"/></td>
              <td style="vertical-align:middle;"><h1 style="font-size:1em;padding:0px;margin:0px;">' . $subjekt . '</h1></td>
              <td style="width:1em;">&#160;</td>
            </tr>
            <tr><td colspan="4" style="font-size:0.2em;">&#160;</td></tr>
            <tr>
              <td style="width:1em;">&#160;</td>
              <td colspan="2" style="padding-top:10px;border-top:2px solid #E74C3C;">' . $telo . '</td>
               <td style="width:1em;">&#160;</td>
            </tr>';

        $sql = "SELECT 
                    VMC.id_clanek,
                        TCL.nazev_clanek,
                        TCL.perex_clanek,
                        CONCAT(TST.cesta_stranka,CONCAT(TCL.nazev_pro_uri_clanek,'/')) as cesta_clanek,
                        STS.nazev_soubor
                FROM
                    vaz__mailing__clanek VMC
                    LEFT JOIN tab__clanek TCL ON TCL.id_clanek=VMC.id_clanek AND TCL.je_aktivni=1 AND TCL.je_publikovano_clanek=1
                    LEFT JOIN sys_tab__soubor STS ON STS.id_soubor = TCL.id_soubor_obrazek AND STS.je_aktivni=1 
                    LEFT JOIN tab__stranka TST ON  TST.id_stranka = TCL.id_stranka  AND TST.je_aktivni = 1
                WHERE VMC.id_mailing = " . $id_mailing;
        $clanky = '';
        $pole_clanky = Sql::get()->pole($sql);
        foreach ($pole_clanky as $clanek) {
            $clanky.='<tr>
                      <td style="vertical-align:top;max-width:20%;">' . ($clanek['nazev_soubor'] != '' ? '<a href="http://www.cako.cz' . $clanek['cesta_clanek'] . '"><img src="http://www.cako.cz/upload/obrazek/nahled/' . $clanek['nazev_soubor'] . '" alt="image" width="90%" style="border-radius:5px;"/></a>' : '') .
                    '</td>
                      <td style="width:1em;">&#160;</td>
                      <td style="vertical-align:top;">
                        <h3 style="font-size:1.1em;padding-top:0px;"><a href="http://www.cako.cz' . $clanek['cesta_clanek'] . '" style="color:#E74C3C;">' . $clanek['nazev_clanek'] . '</a></h3>
                        <p>' . $clanek['perex_clanek'] . '</p>
                        <p style="text-align:right;"><a href="http://www.cako.cz' . $clanek['cesta_clanek'] . '" style="color:#E74C3C;">číst dále +</a></p>
                      </td>
                  </tr>
                  <tr>  
                    <td colspan="3" style="font-size:0.5em;">&#160;</td>
                  </tr>';
        }
        //Func::Log("clanky:" . $clanky);
        if ($clanky != '') {
            $telo.='<tr>
                        <td style="width:1em;">&#160;</td>
                        <td colspan="2">
                          <table>' . $clanky . '</table>
                        </td>
                         <td style="width:1em;">&#160;</td>
                      </tr>';
        }


        $b = Sql::get()->hodnota("SELECT bezpecnostni_kod FROM tab__mailing_adresy WHERE nazev_mailing_adresy='" . $dialogKomu . "' AND je_aktivni=1 LIMIT 1");
        $telo.='</table><table style="width:100%;color:white;border-radius:10px;">
            <tr>
              <td style="width:1em;">&#160;</td>
              <td><p style="font-size:0.8em;">Nechcete-li od nás nadále dostávat aktuality, klikněte na odkaz <a href="http://www.cako.cz/scripts/newsletter.php?b=' . $b . '&e=' . $dialogKomu . '" style="text-decoration:underline;color:yellow;">odhlásit odběr newsletteru</a>.</p></td>
              <td style="width:1em;">&#160;</td>
            </tr>
          </table>
        </td>
        <td style="width:1.5em;">&#160;</td>
    </tr>
  </table>
 
  </body>
</html>';
        $dom = new DOMDocument;
        @$dom->loadHTML($telo);
        foreach ($dom->getElementsByTagName('a') as $node) {
            //Func::Log($node->nodeValue . '|' . $node->getAttribute("href") . "|" . substr($node->getAttribute("href"), 0, 26) . "|\n");
            if (substr($node->getAttribute("href"), 0, 18) == 'http://www.cako.cz') {
                if (substr($node->getAttribute("href"), 0, 27) != 'http://www.cako.cz/scripts/') {
                    $url = $node->getAttribute("href") . "?utm_source=mailing&utm_content=" . $nazev_pro_uri_mailing . "&utm_medium=email&utm_campaign=" . $nazev_pro_uri_mailing_kampan;
                    //Func::Log("match, new url:" . $url);
                    $node->setAttribute('href', $url);
                }
            }
        }
        $telo = $dom->saveHTML();
        //Func::Log("telo final:" . $telo);$result = 1;

        try {
            $mail = new Mail;
            $mail->setFrom(Nastaveni::GET("EmailNewsletter"), Nastaveni::GET("EmailNewsletterName"))
                    ->setTo($dialogKomu)
                    ->setSubject($subjekt)
                    ->setBodyHtml($telo)
                    ->send();
            $result = 1;
        } catch (Exception $e) {
            $result = 0;
        }
        return $result;
    }

    static function mailingPocet($id_mailing) {
        $sql_omezeni = '';

        $je_omezeni_typ_mailing = Sql::get()->hodnota("SELECT count(id_typ_mailing) FROM vaz__mailing__typ_mailing WHERE id_mailing=" . $id_mailing);
        //echo "je_omezeni_typ_mailing:" . $je_omezeni_typ_mailing;
        if (intval($je_omezeni_typ_mailing) > 0) {
            $sql_omezeni.= "AND id_mailing_adresy IN (SELECT id_mailing_adresy FROM vaz__mailing_adresy__typ_mailing WHERE id_typ_mailing IN (SELECT id_typ_mailing FROM vaz__mailing__typ_mailing WHERE id_mailing=" . $id_mailing . ")) ";
        }
        $je_omezeni_typ_mailing_adresy = Sql::get()->hodnota("SELECT count(id_typ_mailing_adresy) FROM vaz__mailing__typ_mailing_adresy WHERE id_mailing=" . $id_mailing);

        if (intval($je_omezeni_typ_mailing_adresy) > 0) {
            $sql_omezeni.= "AND id_typ_mailing_adresy IN (SELECT id_typ_mailing_adresy FROM vaz__mailing__typ_mailing_adresy  WHERE id_mailing=" . $id_mailing . ") ";
        }

        $sql = "SELECT count(id_mailing_adresy) FROM tab__mailing_adresy "
                . "WHERE "
                . "je_povolene_zasilani_mailing_adresy=1 AND je_aktivni=1 "
                . $sql_omezeni;
        return Sql::get()->hodnota($sql);
    }

}
