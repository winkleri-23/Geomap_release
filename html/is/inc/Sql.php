<?php

class Sql extends mysqli {

    private static $_instSql;
    public $sql;
    public $vysledek;

    public static function get() {
        if (!isset(self::$_instSql)) {
            self::$_instSql = new Sql();
        }

        return self::$_instSql;
    }

    private function __construct() {
        parent::__construct(Nastaveni::GET("DBHost"), Nastaveni::GET("DBUzivatel"), Nastaveni::GET("DBHeslo"), Nastaveni::GET("DBNazev"));

        if ($this->warning_count > 0) {
            die(Preklad::get()->translate("php-error-connect-to-db"));
        } else {
            $this->query("SET CHARACTER SET 'utf8'", false);
            $this->query("SET NAMES 'utf8'", false);
            $this->query("SET COLLATION_CONNECTION='utf8_czech_ci'", false);
            $this->query("SET sql_mode='ANSI'", false);
        }
    }

    public function xml($dotaz, $nazevRoot, $zobrazitPrazdne = false) {
        $vysledek = $this->query($dotaz);
        //Func::Log($dotaz);
        //Func::Log("vysledek>".$vysledek."<");
        if (!$vysledek)
            return false;

        // deklarace pracovních arrays
        $struktura = array(); // uložení informací o nodech
        $element = array(); // uložení informací o otevřených nodech
        // deklarace XML DOM dokumentu
        $xmldom = new DOMDocument("1.0", "UTF-8");
        $element[0] = $xmldom->createElement($nazevRoot);
        $xmldom->appendChild($element[0]);

        // získání informací o sloupcích
        $sloupec = $vysledek->fetch_fields();
        for ($i = 0; $i < count($sloupec); $i++) {
            $casti = explode("!", $sloupec[$i]->name);
            if ($sloupec[$i]->name != "Tag" && $sloupec[$i]->name != "Parent") {
                /*
                  $struktura[$casti[1]][$casti[2]]["nazevNadrizenyNode"] = (isset($casti[0]) ? $casti[0] : null);
                  $struktura[$casti[1]][$casti[2]]["nazevNode"] = (isset($casti[2]) ? $casti[2] : null);
                  $struktura[$casti[1]][$casti[2]]["druhNode"] = (isset($casti[3]) ? ($casti[3] != "" ? $casti[3] : "element") : 'element');
                  $struktura[$casti[1]][$casti[2]]["NazevSloupec"] = (isset($sloupec[$i]->name) ? $sloupec[$i]->name : null);
                 */

                @$struktura[$casti[1]][$casti[2]]["nazevNadrizenyNode"] = $casti[0];
                @$struktura[$casti[1]][$casti[2]]["nazevNode"] = $casti[2];
                @$struktura[$casti[1]][$casti[2]]["druhNode"] = $casti[3] != "" ? $casti[3] : "element";
                @$struktura[$casti[1]][$casti[2]]["NazevSloupec"] = $sloupec[$i]->name;
            }
        }

        // Procházení výsledku dotazu
        while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
            // deklarace ID tagu a ID parentu
            $idTag = $radek["Tag"];
            $idParent = $radek["Parent"] > 0 ? $radek["Parent"] : 0;
            $prvniPrubeh = true;
            foreach ($struktura[$idTag] as $sloupec) {
                // pokud jde o první sloupec, vytvoříme nový element
                if ($prvniPrubeh) {
                    $element[$idTag] = $xmldom->createElement($sloupec["nazevNadrizenyNode"]);
                    $prvniPrubeh = false;
                }

                // pokud nod obsahuje hodnotu, pokračujeme ve zpracování
                if (strlen($radek[$sloupec["NazevSloupec"]]) > 0 || $zobrazitPrazdne) {
                    if ($sloupec["druhNode"] == "element") {
                        //vytvoření podřízeného nodu typu ELEMENT
                        $textNode = $xmldom->createTextNode($radek[$sloupec["NazevSloupec"]]);
                        if (strlen($sloupec["nazevNode"]) > 0) {
                            $podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
                            $podrizenyNode->appendChild($textNode);
                            $element[$idTag]->appendChild($podrizenyNode);
                        } else {
                            $element[$idTag]->appendChild($textNode);
                        }
                    } elseif ($sloupec["druhNode"] == "cdata") {
                        //vytvoření podřízeného nodu typu CDATA v elementu
                        $textNode = $xmldom->createCDATASection($radek[$sloupec["NazevSloupec"]]);
                        if (strlen($sloupec["nazevNode"]) > 0) {
                            $podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
                            $podrizenyNode->appendChild($textNode);
                            $element[$idTag]->appendChild($podrizenyNode);
                        } else {
                            $element[$idTag]->appendChild($textNode);
                        }
                    } elseif ($sloupec["druhNode"] == "xml") {
                        //vytvoření podřízeného nodu typu ELEMENT
                        $DOM = new DOMDocument();
                        $vysledek = $DOM->loadXML($radek[$sloupec["NazevSloupec"]]);
                        if ($vysledek) {
                            $xml_node = $xmldom->importNode($DOM->firstChild, true);
                            if (strlen($sloupec["nazevNode"]) > 0) {
                                $podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
                                $podrizenyNode->appendChild($xml_node);
                                $element[$idTag]->appendChild($podrizenyNode);
                            } else {
                                $element[$idTag]->appendChild($DOM->firstChild);
                            }
                        }
                    } elseif ($sloupec["druhNode"] == "idref") {
                        //vytvoření podřízeného nodu typu IDREF
                        $podrizenyNode = $xmldom->createAttribute($sloupec["nazevNode"]);
                        $textNode = $xmldom->createTextNode($radek[$sloupec["NazevSloupec"]]);
                        $podrizenyNode->appendChild($textNode);
                        $element[$idTag]->appendChild($podrizenyNode);
                    }

                    // přiřazení k nadřízenému elementu dle parent ID
                    $element[$idParent]->appendChild($element[$idTag]);
                }
            }
        }

        return $xmldom;
    }

    public function pole($dotaz, $jedenRadek = false) {
        //Func::Log("mysql->pole var>dotaz:". $dotaz);
        $vysledek = $this->query($dotaz);
        if (!$vysledek)
        //Func::Log("mysql->pole var>dotaz> not vysledek");
            return false;

        $data = array();
        while ($radek = $vysledek->fetch_assoc()) {
            if ($jedenRadek) {
                $data = $radek;
            } else {
                $data[] = $radek;
            }
        }
        //Func::Log("mysql->pole var> data:". $data);
        return $data;
    }

    public function polePocet($dotaz) {
        //Func::Log("mysql->pole var>dotaz:". $dotaz);
        $vysledek = $this->query($dotaz);
        $c = 0;
        if (!$vysledek)
        //Func::Log("mysql->pole var>dotaz> not vysledek");
            return 0;


        while ($radek = $vysledek->fetch_assoc()) {
            $c++;
        }
        //Func::Log("mysql->pole var> data:". $data);
        return $c;
    }

    public function hodnota($dotaz) {
        //Func::Log("dotaz:".$dotaz);
        $vysledek = $this->query($dotaz);
        if (!$vysledek)
            return false;

        $radek = $vysledek->fetch_array(MYSQLI_NUM);
        $data = $radek[0];
        //Func::Log("$data:".$data);
        return $data;
    }

    public function update($dotaz) {

        $vysledek = $this->query($dotaz);
        //Func::Log("dotaz:".$dotaz);
        //Func::Log("vysledek:".$vysledek);
        if (!$vysledek) {
            return false;
        } else {
            return $this->affected_rows;
        }
    }

    public function query($query = false, $log = true) {
        //Func::promenna($query);
        $casStart = microtime();
        if ($query)
            $this->dotaz = $query;
        $vysledek = parent::query($this->dotaz);
        //Func::Log("vysledek:".$vysledek);
        /* if ($log === true) {
          $cas = microtime() - $casStart;
          Func::Log("sql->query (" . round($cas * 1000) . " ms)", __FILE__, __LINE__);
          Func::Log("sql->query: " . $this->dotaz, __FILE__, __LINE__);
          } */

        //Func::Log("sql->query: " . $this->dotaz);
        return $vysledek;
    }

    public function poleFull($query) {
        $pole = array();
        //Func::Log($query);
        $vysledek = $this->query($query);

        //Func::Log("vysledek:".$vysledek);
        if (!$vysledek) {
            //Func::Log($query);
            return $pole;
        }

        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                foreach ($radek as $key => $element) {
                    $pole[$key] = nl2br($element);
                }
            }
            return $pole;
        }
    }

    public function poleFullAll($query) {
        $pole = array();
        $vysledek = $this->query($query);
        $i = 0;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                $pole_radek = array();
                $i++;
                foreach ($radek as $key => $element) {
                    $pole_radek[$key] = nl2br($element);
                }
                $pole[$i] = $pole_radek;
                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }
        return $pole;
    }
    public function poleFullAllNoCounter($query) {
        $pole = array();
        $vysledek = $this->query($query);
        $i = 0;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                $pole_radek = array();
                $i++;
                foreach ($radek as $key => $element) {
                    $pole_radek[$key] = nl2br($element);
                }
                $pole[] = $pole_radek;
                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }
        return $pole;
    }
    

    public function poleFullAllSelect($query) {
        $pole = array();
        $vysledek = $this->query($query);
        $result = "";
        $i = 0;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                $pole_radek = array();
                $i++;
                $k = "";
                $v = "";
                foreach ($radek as $key => $element) {
                    //$pole_radek[$key] = nl2br($element);
                    if ($key == "id") {
                        $k = $element;
                    } else {
                        $v = $element;
                    }
                }
                $result.=$k . ":" . $v . ";";
                //$pole[$i] = $pole_radek;

                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }


        return substr($result, 0, strlen($result) - 1);
    }

    public function poleFullAllSimple($query) {
        $pole = array();
        $vysledek = $this->query($query);
        $i = 0;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                $pole_radek = array();
                $i++;
                foreach ($radek as $key => $element) {
                    array_push($pole_radek, nl2br($element));
                }
                array_push($pole, $pole_radek);
                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }
        return $pole;
    }

    public function poleFullAllSimpleItem($query) {
        $pole = array();
        $vysledek = $this->query($query);
        $i = 0;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {

                $i++;
                foreach ($radek as $key => $element) {
                    $pole[] = nl2br($element);
                }

                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }
        return $pole;
    }

    public function poleFullAllRows($query, $page, $total_pages, $count) {
        $pole = array();
        $rows = array();
        $vysledek = $this->query($query);

        $pole["page"] = $page;
        $pole["total"] = $total_pages;
        $pole["records"] = $count;
        $i = 1;
        if ($vysledek) {
            while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                $row = array();
                $row["id"] = $radek["id"];
                $pole_radek = array();
                foreach ($radek as $key => $element) {
                    array_push($pole_radek, nl2br($element));
                    //$pole_radek[$key] = nl2br($element);
                    //array($row[id], $row[invdate], $row[name], $row[amount], $row[tax], $row[total], $row[note]);
                }
                //Func::Log("radek:".$radek);
                $row["cell"] = $pole_radek;
                $i++;
                array_push($rows, $row);
                /* $id_objekt = $radek["id_objekt"];
                  $nazev_objekt = $radek["nazev_objekt"];
                  $pole[$id_objekt] = $nazev_objekt;
                 */
            }
        }
        $pole["rows"] = $rows;
        return $pole;
    }

}
