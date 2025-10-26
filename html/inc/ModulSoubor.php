<?php

class ModulSoubor {

    public $pripona;
    public $idSoubor;
    public $nazevSouboru;
    public $nazevSkupina;
    public $nazevPolozka;
    public $velikostInfo;
    public $velikostVybrana;
    public $typSoubor;
    public $forceAktualizace;
    private $cestaOriginal;
    private $cestaZvetsena;
    private $cestaNahled;

    public function __construct($nazevSkupina, $nazevPolozka, $idSoubor, $velikostInfo, $forceAktualizace = false) {
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php __construct nazevSkupina:" . $nazevSkupina . ", nazevPolozka:" . $nazevPolozka . ", idSoubor:" . $idSoubor);
        }
        $this->nazevSkupina = $nazevSkupina;
        $this->nazevPolozka = $nazevPolozka;
        $this->idSoubor = $idSoubor;
        $this->velikostInfo = $velikostInfo;
        $this->forceAktualizace = $forceAktualizace;
    }

    public function aktualizuj($index = false) {
        if ($this->nahrajSoubor($index)) {
            $this->zapisDoDB();
        }
    }

    public function aktualizujVodoznak() {
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php aktualizujVodoznak()");
        }
        $skupina = 'obrazek';
        $polozka = 'id_soubor_obrazek';
        $stranka = new Modul__stranka();
        $xpath = new DOMXPath($stranka->XMLDefinice);
        $velikostSeznam = array();

        $vysledek = $xpath->query("/modul/skupina_seznam/skupina[@nazev='" . $skupina . "']/polozka_seznam/polozka[@nazev='" . $polozka . "']/velikost_obrazek_seznam/velikost_obrazek");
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
            if (Nastaveni::DEBUG) {
                Func::Log("ModulSoubor.php aktualizujVodoznak() nazev velikost:" . $velikost->getAttribute("nazev"));
            }
        }
        $this->velikostInfo = $velikostSeznam;

        $nazevSouboru = $this->vratDBNazevSouboru();
        $nazevVelikostSouboru = $this->vratDBNazevVelikostSoubor();
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php aktualizujVodoznak() nazevSouboru:" . $nazevSouboru . ", nazevVelikostSouboru:" . $nazevVelikostSouboru);
        }
        if ($nazevSouboru) {
            $this->typSoubor = "obrazek";
            $this->pripona = strtolower(preg_replace("#^(.*)\.([a-z]{1,4})$#", "\\2", $nazevSouboru));
            $this->nazevSouboru = preg_replace("#^(.*)\.([a-z]{1,4})$#", "\\1", $nazevSouboru);
            $this->cestaOriginal = $_SERVER['DOCUMENT_ROOT'] . '/' . "upload/" . $this->typSoubor . "/original/" . $this->nazevSouboru . "." . $this->pripona;
            $this->velikostVybrana = $nazevVelikostSouboru;

            $this->forceAktualizace = true;
            $this->aktualizujVelikostObrazku();
            $this->zapisDoDB();
            return true;
        } else {
            return false;
        }
    }

    public function vratDBNazevSouboru() {
        if ($this->idSoubor > 0) {
            $filename = Sql::get()->hodnota("SELECT filename_soubor FROM sys_tab__soubor WHERE id_soubor = {$this->idSoubor} LIMIT 1");
            return $filename;
        } else {
            return false;
        }
    }

    private function vratDBNazevVelikostSoubor() {
        if ($this->idSoubor > 0) {
            $filename = Sql::get()->hodnota("SELECT nazev_velikost_soubor FROM sys_tab__soubor WHERE id_soubor = {$this->idSoubor} LIMIT 1");
            return $filename;
        } else {
            return false;
        }
    }

    private function nahrajSoubor($index) {
        $nazevSouboru = ($index > 0) ? $_POST["editace"][$this->nazevSkupina][$index][$this->nazevPolozka]["filename"] : $_POST["editace"][$this->nazevSkupina][$this->nazevPolozka]["filename"];
        if (file_exists("upload/obrazek/original/" . $nazevSouboru)) {
            $this->typSoubor = "obrazek";
        } elseif (file_exists("upload/soubor/original/" . $nazevSouboru)) {
            $this->typSoubor = "soubor";
        }
        //Func::Log("Skupina: " . $this->nazevSkupina . "; Polozka: " . $this->nazevPolozka . "; Index: " . $index . "; Nazev souboru: " . $nazevSouboru . "; POST: " . var_export($_POST, true));

        if ($this->typSoubor) {
            /*
              $this->pripona = eregi_replace("^(.*)\.([a-z]{1,4})$","\\2",$nazevSouboru);
              $this->nazevSouboru = eregi_replace("^(.*)\.([a-z]{1,4})$","\\1",$nazevSouboru);
             */
            $this->pripona = strtolower(preg_replace("/^(.*)\.([a-z0-9]{1,4})$/", "\\2", $nazevSouboru));
            $this->nazevSouboru = Func::vratTextProUri(preg_replace("/^(.*)\.([a-z0-9]{1,4})$/", "\\1", $nazevSouboru), 150);

            $this->cestaOriginal = "upload/" . $this->typSoubor . "/original/" . $this->nazevSouboru . "." . $this->pripona;
            $nazevVelikostSouboru = $this->vratDBNazevVelikostSoubor();
            if (Nastaveni::DEBUG) {
                Func::Log("ModulSoubor.php nahrajSoubor() this->velikostVybrana:" . $this->velikostVybrana . ", nazevVelikostSouboru:" . $nazevVelikostSouboru);
            }
            if ($this->typSoubor == "obrazek" && $this->velikostVybrana == $nazevVelikostSouboru && !$this->forceAktualizace) {
                if (Nastaveni::DEBUG) {
                    Func::Log("ModulSoubor.php nahrajSoubor() skipping aktualizujVelikostObrazku");
                }
                return false;
            } else if ($this->typSoubor == "obrazek") {
                $this->aktualizujVelikostObrazku();
                return true;
            } else {
                $this->aktualizujVelikostObrazku();
                return true;
            }
        } else {
            $nazevSouboru = $this->vratDBNazevSouboru();
            $nazevVelikostSouboru = $this->vratDBNazevVelikostSoubor();
            if (Nastaveni::DEBUG) {
                Func::Log("ModulSoubor.php nahrajSoubor() this->velikostVybrana:" . $this->velikostVybrana . ", nazevVelikostSouboru:" . $nazevVelikostSouboru);
            }
            if ($this->velikostVybrana == $nazevVelikostSouboru && !$this->forceAktualizace) {
                if (Nastaveni::DEBUG) {
                    Func::Log("ModulSoubor.php nahrajSoubor() skipping aktualizujVelikostObrazku");
                }
                return false;
            } else {
                if ($nazevSouboru) {
                    $this->pripona = strtolower(preg_replace("#^(.*)\.([a-z]{1,4})$#", "\\2", $nazevSouboru));
                    $this->nazevSouboru = preg_replace("#^(.*)\.([a-z]{1,4})$#", "\\1", $nazevSouboru);
                    $this->cestaOriginal = "upload/" . $this->typSoubor . "/original/" . $this->nazevSouboru . "." . $this->pripona;
                    $this->aktualizujVelikostObrazku();
                    return true;
                } else {
                    return false;
                }
            }
        }
    }

    private function aktualizujVelikostObrazku() {
        $this->velikostInfo["__aktualni"] = array();
        $this->velikostInfo["__aktualni"]["velikost_original"] = filesize($this->cestaOriginal);
        $this->velikostInfo["__aktualni"]["velikost_vystup_original"] = Func::filesizeVystup(filesize($this->cestaOriginal));
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php aktualizujVelikostObrazku() cestaOriginal:" . $this->cestaOriginal);
        }
        if ($this->typSoubor == "obrazek") {
            try {
                @$velikostOriginal = getimagesize($this->cestaOriginal);
                $this->velikostInfo["__aktualni"]["sirka_original"] = intval($velikostOriginal[0]);
                $this->velikostInfo["__aktualni"]["vyska_original"] = intval($velikostOriginal[1]);

                $this->cestaZvetsena = $_SERVER['DOCUMENT_ROOT'] . '/' . "upload/{$this->typSoubor}/zvetsena/" . $this->nazevSouboru . "." . $this->pripona;
                if (Nastaveni::DEBUG) {
                    Func::Log("ModulSoubor.php aktualizujVelikostObrazku() this->cestaZvetsena:" . $this->cestaZvetsena);
                }
                $velikost = $this->zmenVelikostObrazku($this->cestaOriginal, $this->cestaZvetsena, $this->velikostInfo[$this->velikostVybrana]["sirka_zvetsena"], $this->velikostInfo[$this->velikostVybrana]["vyska_zvetsena"]);
                $this->velikostInfo["__aktualni"]["sirka_zvetsena"] = intval($velikost["sirka"]);
                $this->velikostInfo["__aktualni"]["vyska_zvetsena"] = intval($velikost["vyska"]);
                $this->velikostInfo["__aktualni"]["velikost_zvetsena"] = filesize($this->cestaZvetsena);
                $this->velikostInfo["__aktualni"]["velikost_vystup_zvetsena"] = Func::filesizeVystup(filesize($this->cestaZvetsena));

                $this->cestaNahled = $_SERVER['DOCUMENT_ROOT'] . '/' . "upload/{$this->typSoubor}/nahled/" . $this->nazevSouboru . "." . $this->pripona;
                if (Nastaveni::DEBUG) {
                    Func::Log("ModulSoubor.php aktualizujVelikostObrazku() this->cestaNahled:" . $this->cestaNahled);
                }
                $velikost = $this->zmenVelikostObrazku($this->cestaOriginal, $this->cestaNahled, $this->velikostInfo[$this->velikostVybrana]["sirka_nahled"], $this->velikostInfo[$this->velikostVybrana]["vyska_nahled"]);
                $this->velikostInfo["__aktualni"]["sirka_nahled"] = intval($velikost["sirka"]);
                $this->velikostInfo["__aktualni"]["vyska_nahled"] = intval($velikost["vyska"]);
                $this->velikostInfo["__aktualni"]["velikost_nahled"] = filesize($this->cestaNahled);
                $this->velikostInfo["__aktualni"]["velikost_vystup_nahled"] = Func::filesizeVystup(filesize($this->cestaNahled));
            } catch (Exception $e) {
                $this->cestaZvetsena = "";
                $this->cestaNahled = "";
            }
        }
    }

    private function zapisDoDB() {
        $sloupce = array();
        $hodnoty = array();

        $sloupce[] = "nazev_soubor";
        $hodnoty[] = $this->nazevSouboru . "." . $this->pripona;
        $sloupce[] = "filename_soubor";
        $hodnoty[] = $this->nazevSouboru . "." . $this->pripona;
        $sloupce[] = "velikost_original_soubor";
        $hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_original"];
        $sloupce[] = "velikost_vystup_original_soubor";
        $hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_vystup_original"];
        $sloupce[] = "je_systemovy";
        $hodnoty[] = "0";

        if (($this->nazevSouboru . "." . $this->pripona) == '.') {
            $sloupce[] = "je_aktivni";
            $hodnoty[] = "0";
        } else {
            $sloupce[] = "je_aktivni";
            $hodnoty[] = "1";
        }


        if ($this->typSoubor == "obrazek") {
            $sloupce[] = "id_typ_soubor";
            $hodnoty[] = "1";
            $sloupce[] = "nazev_velikost_soubor";
            $hodnoty[] = $this->velikostVybrana;
            $sloupce[] = "sirka_nahled_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["sirka_nahled"];
            $sloupce[] = "sirka_zvetsena_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["sirka_zvetsena"];
            $sloupce[] = "sirka_original_soubor";
            $hodnoty[] = $this->velikostInfo["__aktualni"]["sirka_original"];
            $sloupce[] = "sirka_max_nahled_soubor";
            $hodnoty[] = $this->velikostInfo[$this->velikostVybrana]["sirka_nahled"];
            $sloupce[] = "sirka_max_zvetsena_soubor";
            $hodnoty[] = $this->velikostInfo[$this->velikostVybrana]["sirka_zvetsena"];
            $sloupce[] = "vyska_nahled_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["vyska_nahled"];
            $sloupce[] = "vyska_zvetsena_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["vyska_zvetsena"];
            $sloupce[] = "vyska_original_soubor";
            $hodnoty[] = $this->velikostInfo["__aktualni"]["vyska_original"];
            $sloupce[] = "vyska_max_nahled_soubor";
            $hodnoty[] = $this->velikostInfo[$this->velikostVybrana]["vyska_nahled"];
            $sloupce[] = "vyska_max_zvetsena_soubor";
            $hodnoty[] = $this->velikostInfo[$this->velikostVybrana]["vyska_zvetsena"];
            $sloupce[] = "velikost_nahled_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_nahled"];
            $sloupce[] = "velikost_zvetsena_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_zvetsena"];
            $sloupce[] = "velikost_vystup_nahled_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_vystup_nahled"];
            $sloupce[] = "velikost_vystup_zvetsena_soubor";
            @$hodnoty[] = $this->velikostInfo["__aktualni"]["velikost_vystup_zvetsena"];
        } else {
            $sloupce[] = "id_typ_soubor";
            $hodnoty[] = "2";
        }

        if ($this->idSoubor > 0) {
            $sloupce[] = "id_uzivatel_zmena";
            $hodnoty[] = "0";
            $sloupce[] = "datum_zmena";
            $hodnoty[] = "NOW()";

            $strSloupceHodnoty = "";
            for ($i = 0; $i < count($sloupce); $i++) {
                if ($i > 0) {
                    $strSloupceHodnoty .= ", ";
                }
                $strSloupceHodnoty .= $sloupce[$i] . " = '" . $hodnoty[$i] . "'";
            }
            $Q = sprintf("UPDATE sys_tab__soubor SET %s WHERE id_soubor = %s", $strSloupceHodnoty, $this->idSoubor);
        } else {
            $sloupce[] = "id_uzivatel_vlozeno";
            $hodnoty[] = "0";
            $sloupce[] = "datum_vlozeno";
            $hodnoty[] = "NOW()";

            $strSloupce = implode(",", $sloupce);
            $strHodnoty = "'" . implode("','", $hodnoty) . "'";

            $Q = sprintf("INSERT INTO sys_tab__soubor (%s) VALUES (%s)", $strSloupce, $strHodnoty);
        }
        $Q = preg_replace("#'NOW\(\)'#", "NOW()", $Q);
        $Q = preg_replace("#'([0-9]+)'#", "\\1", $Q);

        if (!empty($this->nazevSouboru) || $this->idSoubor > 0) {
            $vysledek = Sql::get()->query($Q);

            if (($this->idSoubor > 0) == false) {
                $this->idSoubor = Sql::get()->insert_id;
            }

            return $vysledek;
        } else {
            return true;
        }
    }

    public function smazSoubory() {
        $aktualniFilename = $this->vratDBNazevSouboru();
        //Func::Log("aktualniFilename:".$aktualniFilename);
        if ($aktualniFilename) {
            if ($this->typSoubor == "obrazek") {
                $a1 = @unlink("upload/obrazek/nahled/" . $aktualniFilename);
                $a2 = @unlink("upload/obrazek/original/" . $aktualniFilename);
                $a3 = @unlink("upload/obrazek/zvetsena/" . $aktualniFilename);
                //Func::Log("a1:".$a1);
            } else {
                @unlink("upload/soubor/original/" . $aktualniFilename);
            }
        }
    }

    public function zmenVelikostObrazku($zdrojove_url, $nove_url, $max_sirka, $max_vyska) {
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php zmenVelikostObrazku() zdrojove_url:" . $zdrojove_url . ", nove_url:" . $nove_url . ", max_sirka:" . $max_sirka . ", max_vyska:" . $max_vyska);
        }
        try {
            @list($puvodni_sirka, $puvodni_vyska, $mime, $attr) = getimagesize($zdrojove_url);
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
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php zmenVelikostObrazku() imagecopyresampled start");
        }
        imagecopyresampled($novy_obrazek, $puvodni_obrazek, 0, 0, 0, 0, $sirka, $vyska, $puvodni_sirka, $puvodni_vyska);
        if (Nastaveni::DEBUG) {
            Func::Log("ModulSoubor.php zmenVelikostObrazku() imagecopyresampled stop");
        }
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

}
