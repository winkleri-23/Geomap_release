<?php
class SpravaPrekladu {
    function __construct() {
        Func::zapisParametr("rezim","admin");
        try {
            $auth = new Auth;
        } catch (Exception $e) {
            $this->neprihlasenyUzivatel();
            
        }
    }

    function neprihlasenyUzivatel(){
        $xml = Func::vytvorXML("sprava_prekladu");
        $root = $xml->firstChild;

        $neprihlasen = $xml->createElement("neprihlasen");
        $neprihlasenObsah = $xml->createTextNode('Pro vstup do této části musíte být přihlášen a musíte být administrátor!');
        $neprihlasen->appendChild($neprihlasenObsah);
        $root->appendChild($neprihlasen);

        $xslt_cesta = "admin-sprava-prekladu.xsl";
        $vystupHTML =  Func::transformujXML($xml, $xslt_cesta);
        echo $vystupHTML;
        die();
    }
    
    function ulozPreklady(){


        foreach($_REQUEST['formular'] as $idPrekladu => $value) {
            $q = "
            UPDATE sys_tab__preklad SET
                je_pro_prezentaci_preklad = '" . $value['prezentace'] . "',
                je_pro_administraci_preklad  = '" . $value['administrace'] . "'
            WHERE
                id_preklad = " . $idPrekladu . "
            ";
            //echo '('. $idPrekladu. ')  '.$q.'<br />';
            if (Sql::get()->query($q)) {
                $preklady  = $value['jazykova_varianta'];
                $kategorie = $value['kategorie'];
                //echo 'upraveno<hr />';
                foreach($preklady as $key => $value) {
                
                    $qPocetZaznamu = "
                    SELECT
                        COUNT(id_preklad_jazykova_varianta)
                    FROM
                        sys_tab__preklad_jazykova_varianta
                    WHERE
                        id_preklad = " . $idPrekladu."
                        AND id_jazyk = " . intval($key) . "
                    ";
                    $pocetZaznamu = intval(Sql::get()->hodnota($qPocetZaznamu));
                    //die($qPocetZaznamu .' - '.$pocetZaznamu);  
   
                    
                    $je_aktivni = empty($value['hodnota_prekladu']) ? 0 : 1;
                    if (!empty($value['hodnota_prekladu']) ) {
                            if($pocetZaznamu == 0) {
                                $q = "
                                INSERT INTO sys_tab__preklad_jazykova_varianta (
                                    id_preklad,
                                    id_jazyk,
                                    je_aktivni,
                                    hodnota_preklad_jazykova_varianta
                                ) VALUES (
                                    '". $idPrekladu ."',
                                    '" . $key . "',
                                    '" . $je_aktivni . "',
                                    '" . $value['hodnota_prekladu'] . "'
                                )
                                ";
        
                            } else {
                                $q = "
                                UPDATE sys_tab__preklad_jazykova_varianta SET
                                    hodnota_preklad_jazykova_varianta = '" . $value['hodnota_prekladu'] . "',
                                    je_aktivni = '" . $je_aktivni . "'
                                WHERE
                                    id_jazyk = " . $key . "
                                    AND id_preklad = " . $idPrekladu . "
                                ";
          
                            }
                            Sql::get()->query($q);                    	
                    } else{
                                $qNeakativni = "                    
                                UPDATE sys_tab__preklad_jazykova_varianta 
                                SET
                                     je_aktivni = 0
                                WHERE
                                    id_jazyk = " . $key . "
                                    AND id_preklad = " . $idPrekladu . "
                                ";                    
                    
                      Sql::get()->query($qNeakativni); 
                    }

                }
                
                if(is_array($kategorie)) {
                    foreach($kategorie as $key => $value) {
                        $existujiciKategorie[] = $key;

                        $pocetZaznamu = intval(Sql::get()->hodnota("
                        SELECT
                            COUNT(id_preklad_kategorie_preklad)
                        FROM
                            sys_vaz__preklad__kategorie_preklad
                        WHERE
                            id_preklad = " . $idPrekladu . "
                            AND id_kategorie_preklad = $key
                        "));
                        
                        if($pocetZaznamu == 0) {
                            Sql::get()->query("
                            INSERT INTO  sys_vaz__preklad__kategorie_preklad (
                                id_preklad,
                                id_kategorie_preklad
                            ) VALUES (
                                '". $idPrekladu ."',
                                '".$key."'
                            )
                            ");
                        }
                    }
                }

                Sql::get()->query("
                DELETE FROM
                    sys_vaz__preklad__kategorie_preklad
                WHERE
                    id_preklad = " . $idPrekladu . "
                    " . (
                        empty($existujiciKategorie)
                            ? ""
                            : " AND id_kategorie_preklad NOT IN (" . implode(',', $existujiciKategorie) . ")"
                    ) . "
                ");
            }
        }
        
        Func::zapisCookie('ulozeno','1');
        header("Location: /scripts/sprava-prekladu.php");
    }

    function zobrazFiltry(){
        if($_REQUEST["filtrujeme"] == 1) {
            Func::zapisCookie("pro_prezentaci", $_REQUEST["pro_prezentaci"]);
            Func::zapisCookie("pro_administraci", $_REQUEST["pro_administraci"]);
            Func::zapisCookie("ident", $_REQUEST["ident"]);
            Func::zapisCookie("fulltext_jazykova_varianta", $_REQUEST["fulltext_jazykova_varianta"]);
            Func::zapisCookie("jazyk", $_REQUEST["jazyk"]);
            Func::zapisCookie("kategorie", $_REQUEST["kategorie"]);
        }
        
        $filtrovani = array();
        
        $filtrovani[1] = array();
        $filtrovani[1]["nazev"] = "jazyk";
        $filtrovani[1]["popis"] = "Dle jazyka";
        $filtrovani[1]["hodnota"] = Func::prectiCookie("jazyk");
        $filtrovani[1]["typ"] = "select"; 
        $filtrovani[1]["ciselnikSQL"] = "
        SELECT
            1 as Tag,
            null as Parent,
            id_jazyk as `ciselnik_polozka!1!id!element`,
            nazev_jazyk as `ciselnik_polozka!1!nazev!element`
        FROM
            cis__jazyk
        WHERE
            je_aktivni = 1
        ORDER BY
            id_jazyk
        ";

        $filtrovani[2] = array();
        $filtrovani[2]["nazev"] = "ident";
        $filtrovani[2]["popis"] = "Identifikátor";
        $filtrovani[2]["hodnota"] = Func::prectiCookie("ident");
        $filtrovani[2]["typ"] = "varchar";

        $filtrovani[3] = array();
        $filtrovani[3]["nazev"] = "kategorie";
        $filtrovani[3]["popis"] = "Dle kategorie";
        $filtrovani[3]["hodnota"] = Func::prectiCookie("kategorie");
        $filtrovani[3]["typ"] = "select";   
        $filtrovani[3]["ciselnikSQL"] = "
        SELECT
            1 as Tag,
            null as Parent,
            id_kategorie_preklad as `ciselnik_polozka!1!id!element`,
            nazev_kategorie_preklad as `ciselnik_polozka!1!nazev!element`
        FROM
            sys_cis__kategorie_preklad
        WHERE
            je_aktivni = 1
        ORDER BY
            nazev_kategorie_preklad
        ";
        
        $filtrovani[4] = array();
        $filtrovani[4]["nazev"] = "fulltext_jazykova_varianta";
        $filtrovani[4]["popis"] = "Hodnota překladu";
        $filtrovani[4]["hodnota"] = Func::prectiCookie("fulltext_jazykova_varianta");
        $filtrovani[4]["typ"] = "varchar";

        $filtrovani[5] = array();
        $filtrovani[5]["nazev"] = "pro_prezentaci";
        $filtrovani[5]["popis"] = "Pro prezentaci";
        $filtrovani[5]["hodnota"] = Func::prectiCookie("pro_prezentaci");
        $filtrovani[5]["typ"] = "checkbox";

        $filtrovani[6] = array();
        $filtrovani[6]["nazev"] = "pro_administraci";
        $filtrovani[6]["popis"] = "Pro administraci";
        $filtrovani[6]["hodnota"] = Func::prectiCookie("pro_administraci");
        $filtrovani[6]["typ"] = "checkbox";

        $filtrPolozkaXML = Func::vytvorXML("filtr_seznam");
        $root = $filtrPolozkaXML->firstChild;

        foreach($filtrovani as $key => $value) {
            $filtr = $filtrPolozkaXML->createElement("filtr");
            $root->appendChild($filtr);
            
            $nazev = $filtrPolozkaXML->createElement("nazev", $value['nazev']);
            $filtr->appendChild($nazev);
            
            $popis = $filtrPolozkaXML->createElement("popis", $value['popis']);
            $filtr->appendChild($popis);
            
            $hodnota = $filtrPolozkaXML->createElement("hodnota", $value['hodnota']);
            $filtr->appendChild($hodnota);

            $typ = $filtrPolozkaXML->createElement("typ", $value['typ']);
            $filtr->appendChild($typ);

            if($value["typ"] == "checkbox" && $_REQUEST[$value["nazev"]] == 1) {
                $vybrano = $filtrPolozkaXML->createElement("vybrano", "1");
                $filtr->appendChild($vybrano);
            } elseif($value["typ"] == "select") {
                $ciselnikFiltryXML = Sql::get()->xml($value["ciselnikSQL"], "ciselnik");
                $filtr->appendChild($filtrPolozkaXML->importNode($ciselnikFiltryXML->firstChild, true));
            }
        }  
        
        return $filtrPolozkaXML;
    }
    
    function vratCiselnikKategorie() {
        $xml = Sql::get()->xml("
        SELECT
            1 as Tag,
            null as Parent,
            id_kategorie_preklad as `kategorie!1!id!element`,
            nazev_kategorie_preklad as `kategorie!1!nazev!element`
        FROM
            sys_cis__kategorie_preklad
        WHERE
            je_aktivni = 1
        ORDER BY
            nazev_kategorie_preklad
        ", "kategorie_seznam");

        return $xml;
    }
    
    function vratCiselnikJazyk() {
        if (!empty($_REQUEST["jazyk"])) {
            $whereJazyk = 'AND id_jazyk = '.$_REQUEST["jazyk"];	
        }
    
    
        $xml = Sql::get()->xml("
        SELECT
            1 as Tag,
            null as Parent,
            id_jazyk as `jazyk!1!id!element`,
            nazev_jazyk as `jazyk!1!nazev!element`
        FROM
            cis__jazyk
        WHERE
            je_aktivni = 1
            $whereJazyk
        ORDER BY
            id_jazyk
        ", "jazyk_seznam");

        return $xml;
    }

    function zobrazPreklady() {
        $xml = Func::vytvorXML("sprava_prekladu");
        $root = $xml->firstChild;

        $ulozenoCookie =  Func::prectiCookie('ulozeno');
        if (!empty($ulozenoCookie)) {
            $ulozeno = $xml->createElement("ulozeno");
            $ulozenoObsah = $xml->createTextNode('Uloženo');
            $ulozeno->appendChild($ulozenoObsah);
            $root->appendChild($ulozeno);
            Func::zapisCookie('ulozeno','');
        }

        $filtryXML = $this->zobrazFiltry();
        $xml->firstChild->appendChild($xml->importNode($filtryXML->firstChild, true));
        
        $ciselnikKategoriiXML = $this->vratCiselnikKategorie();
        $xml->firstChild->appendChild($xml->importNode($ciselnikKategoriiXML->firstChild, true));

        $ciselnikJazykuXML = $this->vratCiselnikJazyk();
        $xml->firstChild->appendChild($xml->importNode($ciselnikJazykuXML->firstChild, true));
        

        $proPrezentaci = (intval($_REQUEST["pro_prezentaci"]) > 0 ? intval($_REQUEST["pro_prezentaci"]) : intval(Func::prectiCookie("pro_prezentaci")));
        if($proPrezentaci == 1) {
            $whereProPrezentaci = " AND STPR.je_pro_prezentaci_preklad = 1 ";
        }
        
        $proAdministraci = (intval($_REQUEST["pro_administraci"]) > 0 ? intval($_REQUEST["pro_administraci"]) : intval(Func::prectiCookie("pro_administraci")));
        if($proAdministraci) {
            $whereProAdministraci = " AND STPR.je_pro_administraci_preklad = 1 ";
        }
        
        $ident = (!empty($_REQUEST["ident"]) ? $_REQUEST["ident"] : Func::prectiCookie("ident"));
        if(!empty($ident)) {
            $whereFulltext = " AND STPR.nazev_preklad LIKE '%" . $ident . "%' ";
        }
        

        
        $idJazyk = (intval($_REQUEST["jazyk"]) > 0 ? intval($_REQUEST["jazyk"]) : intval(Func::prectiCookie("jazyk")));
        if(intval($idJazyk) > 0) {
            $whereJazyk = " AND STPRJAVA.id_jazyk = " . $idJazyk;
            $joinJazykovaVarianta = " JOIN sys_tab__preklad_jazykova_varianta STPRJAVA ON STPRJAVA.id_preklad = STPR.id_preklad  "; 
        }
        
        $jazykovaVarianta = (!empty($_REQUEST["fulltext_jazykova_varianta"]) ? $_REQUEST["fulltext_jazykova_varianta"] : Func::prectiCookie("fulltext_jazykova_varianta"));
        if(!empty($jazykovaVarianta)) {
        
            if(intval($idJazyk) > 0) {
               $subWhereJazyk = " AND STPRJAVA.id_jazyk = " . $idJazyk . "";
               $subWhereJazyk2 = " AND STPRJAVA2.id_jazyk = " . $idJazyk . "";
            }        
            $whereJazykovaVarianta = " AND (STPRJAVA.hodnota_preklad_jazykova_varianta LIKE '%" . $jazykovaVarianta . "%' $subWhereJazyk )";
            $joinJazykovaVarianta = " JOIN sys_tab__preklad_jazykova_varianta STPRJAVA ON STPRJAVA.id_preklad = STPR.id_preklad  "; 

           $whereJazykovaVarianta2 = " AND (STPRJAVA2.hodnota_preklad_jazykova_varianta LIKE '%" . $jazykovaVarianta . "%' $subWhereJazyk2 )";
           $joinJazykovaVarianta2 = " JOIN sys_tab__preklad_jazykova_varianta STPRJAVA2 ON STPRJAVA2.id_preklad = STPR.id_preklad  "; 
        }        
        
        
        $idKategorie = (!empty($_REQUEST["kategorie"]) ? $_REQUEST["kategorie"] : Func::prectiCookie("kategorie"));
          if(!empty($idKategorie)) {
             $whereKategorie =  " AND SVPRKAPR.id_kategorie_preklad = " . $idKategorie; 
             $joinKategorie =  " RIGHT JOIN sys_vaz__preklad__kategorie_preklad SVPRKAPR ON SVPRKAPR.id_preklad = STPR.id_preklad"; 
             $whereKategorie2 =  " AND SVPRKAPR2.id_kategorie_preklad = " . $idKategorie; 
             $joinKategorie2 =  " RIGHT JOIN sys_vaz__preklad__kategorie_preklad SVPRKAPR2 ON SVPRKAPR2.id_preklad = STPR.id_preklad"; 
        }       



        $dotaz = "
        SELECT
            1 as Tag,
            null as Parent,
            STPR.id_preklad as `preklad!1!id!idref`,
            STPR.nazev_preklad as `preklad!1!nazev!idref`,
            STPR.je_pro_prezentaci_preklad as `preklad!1!prezentace!idref`,
            STPR.je_pro_administraci_preklad as `preklad!1!administrace!idref`,
            null as `jazykova_varianta!2!id!idref`,
            null as `jazykova_varianta!2!jazyk!idref`,
            null as `jazykova_varianta!2!jazyk_nazev!idref`,
            null as `jazykova_varianta!2!!element`,
            null as `kategorie!3!id!idref`,
            null as `kategorie!3!!element`
        FROM
            sys_tab__preklad STPR
            " . $joinKategorie . $joinJazykovaVarianta . " 
        WHERE
            STPR.je_aktivni = 1
            "   
                . $whereFulltext 
                . $whereProPrezentaci 
                . $whereProAdministraci                  
                . $whereKategorie
                . $whereJazykovaVarianta
                
                . "


        UNION
        
        SELECT
            2 as Tag,
            1 as Parent,
            STPR.id_preklad as `preklad!1!id!idref`,
            STPR.nazev_preklad as `preklad!1!nazev!idref`,
            null as `preklad!1!prezentace!idref`,
            null as `preklad!1!administrace!idref`,
            STPRJAVA.id_preklad_jazykova_varianta as `jazykova_varianta!2!id!idref`,
            STPRJAVA.id_jazyk as `jazykova_varianta!2!jazyk!idref`,
            CJA.nazev_jazyk as `jazykova_varianta!2!jazyk_nazev!idref`,
            STPRJAVA.hodnota_preklad_jazykova_varianta as `jazykova_varianta!2!!element`,
            null as `kategorie!3!id!idref`,
            null as `kategorie!3!!element`
        FROM
            sys_tab__preklad STPR
            JOIN sys_tab__preklad_jazykova_varianta STPRJAVA ON STPRJAVA.id_preklad = STPR.id_preklad 
            JOIN cis__jazyk  CJA ON CJA.id_jazyk = STPRJAVA.id_jazyk
            $joinKategorie
            $joinJazykovaVarianta2 
        WHERE
            STPR.je_aktivni = 1
            AND STPRJAVA.je_aktivni = 1
            "
            . $whereFulltext  
            . $whereJazyk 
            . $whereKategorie 
            . $whereJazykovaVarianta2 
            . $whereProPrezentaci 
            . $whereProAdministraci               
            
            . "

        UNION
        
        SELECT
            3 as Tag,
            1 as Parent,
            STPR.id_preklad as `preklad!1!id!idref`,
            STPR.nazev_preklad as `preklad!1!nazev!idref`,
            null as `preklad!1!prezentace!idref`,
            null as `preklad!1!administrace!idref`,
            null as `jazykova_varianta!2!id!idref`,
            null as `jazykova_varianta!2!jazyk!idref`,
            null as `jazykova_varianta!2!jazyk_nazev!idref`,
            null as `jazykova_varianta!2!!element`,
            SCKAPR.id_kategorie_preklad as `kategorie!3!id!idref`,
            SCKAPR.nazev_kategorie_preklad as `kategorie!3!!element`
        FROM
            sys_tab__preklad STPR
            JOIN sys_vaz__preklad__kategorie_preklad SVPRKAPR ON SVPRKAPR.id_preklad = STPR.id_preklad
            LEFT JOIN sys_cis__kategorie_preklad SCKAPR ON SCKAPR.id_kategorie_preklad = SVPRKAPR.id_kategorie_preklad
            $joinKategorie2
            $joinJazykovaVarianta 
       WHERE
            STPR.je_aktivni = 1
            "
            . $whereFulltext  
            . $whereKategorie2
            . $whereJazykovaVarianta 
            . $whereProPrezentaci 
            . $whereProAdministraci               
            ."
        ORDER BY
            `preklad!1!nazev!idref`,
            `preklad!1!id!idref`,
            `jazykova_varianta!2!jazyk!idref`,
            `jazykova_varianta!2!id!idref`,
            `kategorie!3!id!idref`,
            `kategorie!3!!element` 
        ";
 
        //die(nl2br($dotaz));
         
/*     
        $pracSQL = $xml->createElement("sql", nl2br($dotaz));
        $root->appendChild($pracSQL);
*/

        $spravaPrekladuXML = Sql::get()->xml($dotaz,"preklad_seznam");
        $xml->firstChild->appendChild($xml->importNode($spravaPrekladuXML->firstChild, true));
         
        $xslt_cesta = "admin-sprava-prekladu.xsl";
        $vystupHTML = Func::transformujXML($xml, $xslt_cesta);
        
        echo $vystupHTML;  
/*          */
        /*  
        header("Content-type: text/xml; charset=utf-8");
        echo $xml->saveXML(); 
       */  
    }
}
