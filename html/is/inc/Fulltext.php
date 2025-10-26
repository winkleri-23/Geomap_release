<?php

class Fulltext {

    // vlastnosti - zakladni
    private $klicove_slovo = false;
    private $modul = false;
    private $kod_jazyk = false;
    // vlastnosti - strankovani
    private $cislo_stranky = 1;
    private $pocet_zaznamu = 10;
    // nastaveni vahy jednotlivych dilcich ranku
    private $r_n_nl = "2.2"; // nazev - natural language
    private $r_o_nl = "2.0"; // obsah - natural language

    ////////////////////
    // METODY PRO VYSTUP
    ////////////////////
    // vrati vysledek

    public function hledej() {
        // nastaveni promennych
        $this->klicove_slovo = Func::prectiParametr("w");
        $this->modul = Func::prectiParametr("m");
        $this->kod_jazyk = Func::prectiParametr("kod_jazyk");
        if (Func::prectiParametr("nazev_pro_uri") == "/vyhledavani/") {
            $this->modul = "stranka";
        }

        if (Func::prectiParametr("s"))
            $this->cislo_stranky = Func::prectiParametr("s");

        // nastaveni minimalni delky slova
        $dotaz_set_min_lng = "SET ft_min_word_len = 1";
        $sql = Sql::get()->query($dotaz_set_min_lng);

        // cast dotazu - from klauzule
        $dotaz_from = "sys_tab__fulltext F";

        // cast dotazu - where klauzule
        $dotaz_where = "(F.kod_jazyk = '{$this->kod_jazyk}') AND";

        if ($this->modul)
            $dotaz_where .= "(F.modul = '{$this->modul}') AND ";

        $dotaz_where .= "(";
        $dotaz_where .= "MATCH(F.nazev_fulltext) AGAINST ('{$this->klicove_slovo}') OR ";
        $dotaz_where .= "MATCH(F.obsah_fulltext) AGAINST ('{$this->klicove_slovo}')    ";
        $dotaz_where .= ")";

        // cast dotazu - select agregace
        $dotaz_select_ag = "COUNT(DISTINCT CONCAT(F.id_zaznam,'/',F.modul)) as pocet_zaznamu,";
        $dotaz_select_ag .= "IFNULL(NULLIF(MAX(MATCH(F.nazev_fulltext) AGAINST ('{$this->klicove_slovo}')),0),1) as max_rank_nazev,";
        $dotaz_select_ag .= "IFNULL(NULLIF(MAX(MATCH(F.obsah_fulltext) AGAINST ('{$this->klicove_slovo}')),0),1) as max_rank_obsah";

        // cast dotazu - join URL
        $dotaz_join = "";


        // sestaveni dotazu - agregace
        $dotaz_vystup_ag = "SELECT {$dotaz_select_ag} FROM {$dotaz_from} {$dotaz_join} WHERE {$dotaz_where}";
        //Func::Log($dotaz_vystup_ag);
        //promenna($dotaz_vystup_ag);
        // ziskani vysledku agregace
        //Func::promenna($dotaz_vystup_ag);
        $agregace = Sql::get()->pole($dotaz_vystup_ag, true);

        if ($agregace) {
            // cast dotazu - select vystupu
            $dotaz_select_vy = "F.id_zaznam, F.kod_jazyk, ";
            $dotaz_select_vy .= "ROUND((";
            $dotaz_select_vy .= "(MATCH(F.nazev_fulltext) AGAINST ('{$this->klicove_slovo}') / {$agregace["max_rank_nazev"]} * {$this->r_n_nl}) + ";
            $dotaz_select_vy .= "(MATCH(F.obsah_fulltext) AGAINST ('{$this->klicove_slovo}') / {$agregace["max_rank_obsah"]} * {$this->r_o_nl})";
            $dotaz_select_vy .= " ) / ({$this->r_n_nl} + {$this->r_o_nl}) * 100)";
            $dotaz_select_vy .= " as ranking, ";
            $dotaz_select_vy .= "F.modul as modul, ";
            $dotaz_select_vy .= "F.nazev_fulltext as nazev_fulltext, ";
            $dotaz_select_vy .= "CONCAT(LEFT(F.obsah_fulltext,300),'...') as obsah_fulltext";

            // cast dotazu - order by
            $dotaz_order_vy = "\"vysledek!1!ranking!element\" DESC, \"vysledek!1!nazev_fulltext!element\", Tag, Parent";

            // zjisteni pocatecniho poctu zaznamu
            $pocet_start = $this->pocet_zaznamu * $this->cislo_stranky - $this->pocet_zaznamu;
            if ($pocet_start > $agregace["pocet_zaznamu"])
                $pocet_start = 0;

            // sestaveni dotazu - vystup
            $dotaz_vystup = "
				SELECT
					1 as Tag,
					null as Parent,
					MAX(ranking) as \"vysledek!1!ranking!element\",
					modul as \"vysledek!1!modul!element\",
					id_zaznam as \"vysledek!1!id_zaznam!element\",  
					nazev_fulltext as \"vysledek!1!nazev_fulltext!element\",
					obsah_fulltext as \"vysledek!1!obsah_fulltext!element\",
					CONCAT(IFNULL(CONCAT('/',kod_jazyk),''),(
                    SELECT
                        CONCAT('/'
                            ,IFNULL(CONCAT(NULLIF(STST10.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST09.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST08.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST07.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST06.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST05.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST04.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST03.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST02.nazev_pro_uri_zaznam,''),'/'),'')
                            ,IFNULL(CONCAT(NULLIF(STST01.nazev_pro_uri_zaznam,''),'/'),'')
                        ) as cesta
                    FROM sys_tab__strom STST01
                        LEFT OUTER JOIN sys_tab__strom STST02 ON STST02.id_zaznam = STST01.id_zaznam_nadrizeny AND STST02.modul = STST01.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST03 ON STST03.id_zaznam = STST02.id_zaznam_nadrizeny AND STST03.modul = STST02.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST04 ON STST04.id_zaznam = STST03.id_zaznam_nadrizeny AND STST04.modul = STST03.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST05 ON STST05.id_zaznam = STST04.id_zaznam_nadrizeny AND STST05.modul = STST04.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST06 ON STST06.id_zaznam = STST05.id_zaznam_nadrizeny AND STST06.modul = STST05.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST07 ON STST07.id_zaznam = STST06.id_zaznam_nadrizeny AND STST07.modul = STST06.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST08 ON STST08.id_zaznam = STST07.id_zaznam_nadrizeny AND STST08.modul = STST07.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST09 ON STST09.id_zaznam = STST08.id_zaznam_nadrizeny AND STST09.modul = STST08.modul_nadrizeny
                        LEFT OUTER JOIN sys_tab__strom STST10 ON STST10.id_zaznam = STST09.id_zaznam_nadrizeny AND STST10.modul = STST09.modul_nadrizeny
                    WHERE
                        STST01.id_zaznam = vysledek.id_zaznam
                        AND STST01.modul = vysledek.modul
                )) as \"vysledek!1!cesta!element\"
				FROM (SELECT {$dotaz_select_vy} FROM {$dotaz_from} {$dotaz_join} WHERE {$dotaz_where}) as vysledek
				GROUP BY \"vysledek!1!modul!element\", \"vysledek!1!id_zaznam!element\", kod_jazyk, \"vysledek!1!nazev_fulltext!element\", \"vysledek!1!obsah_fulltext!element\", \"vysledek!1!cesta!element\"
				ORDER BY {$dotaz_order_vy}
				LIMIT {$pocet_start}, {$this->pocet_zaznamu}";

            // provedeni dotazu
            //Func::promenna($dotaz_vystup);
            $xml = Sql::get()->xml($dotaz_vystup, "vysledek_seznam");
            //promenna($dotaz_vystup);

            if ($xml) {
                $pocet_stranek["celkem"] = ceil($agregace["pocet_zaznamu"] / $this->pocet_zaznamu);
                $pocet_stranek["aktualni"] = $this->cislo_stranky;

                $pocet_zaznamu["celkem"] = $agregace["pocet_zaznamu"];
                $pocet_zaznamu["zacatek"] = ($this->cislo_stranky - 1) * $this->pocet_zaznamu + 1;
                $pocet_zaznamu["konec"] = $this->cislo_stranky * $this->pocet_zaznamu;

                if ($pocet_zaznamu["konec"] > $agregace["pocet_zaznamu"])
                    $pocet_zaznamu["konec"] = $agregace["pocet_zaznamu"];

                $vysledek = $xml;

                $e_strankovani = $vysledek->firstChild->appendChild($vysledek->createElement("strankovani"));
                $e_strankovani->appendChild($vysledek->createElement("pocet_stranek_celkem", $pocet_stranek["celkem"]));
                $e_strankovani->appendChild($vysledek->createElement("aktualni_stranka", $pocet_stranek["aktualni"]));
                $e_strankovani->appendChild($vysledek->createElement("pocet_zaznamu_celkem", $pocet_zaznamu["celkem"]));
                $e_strankovani->appendChild($vysledek->createElement("pocet_zaznamu_zacatek", $pocet_zaznamu["zacatek"]));
                $e_strankovani->appendChild($vysledek->createElement("pocet_zaznamu_konec", $pocet_zaznamu["konec"]));

                $e_informace = $vysledek->firstChild->appendChild($vysledek->createElement("informace"));
                $e_informace->appendChild($vysledek->createElement("klicove_slovo", $this->klicove_slovo));
                $e_informace->appendChild($vysledek->createElement("modul", $this->modul));

                return $vysledek;
            }
            else {
                return false;
            }
        } else {
            return false;
        }
    }

    //////////////////////
    // METODY PRO INDEXACI
    //////////////////////
    /*
      public function indexace_hromadna() {
      $dir = "modul";
      $dh  = opendir($dir);
      while (($file = readdir($dh)) !== false)
      {
      $cesta = $dir."/".$file."/xml/definice-".$file.".xml";
      if(file_exists($cesta))
      {
      $DOM = new DOMDocument();
      $DOM->load($cesta);

      $DOMXPath = new DOMXPath($DOM);

      $obecne_informace = $DOMXPath->query("/definice_modul/obecne_informace")->item(0);
      $hlavni           = array();
      $hlavni["tab"]    = getElementValue($obecne_informace, "nazev_tabulka_modul");
      $hlavni["as"]     = getElementValue($obecne_informace, "alias_tabulka_modul");
      $hlavni["id"]     = getElementValue($obecne_informace, "nazev_sloupec_id_tabulka_modul");
      $hlavni["nazev"]  = getElementValue($obecne_informace, "nazev_sloupec_nazev_tabulka_modul");

      $q_delete  = "DELETE FROM sys_tab__fulltext WHERE modul = '{$file}'";
      $q_insert  = "INSERT INTO sys_tab__fulltext (id_zaznam, modul, kod_jazyk, nazev_fulltext, obsah_fulltext)\n";

      $q_select  = "SELECT ";
      $q_select .= "{$hlavni["as"]}.{$hlavni["id"]} as id_zaznam";
      $q_select .= ", '{$file}' as modul";
      $q_select .= ", JA.kod_jazyk as kod_jazyk";
      $q_select .= ", {$hlavni["as"]}.{$hlavni["nazev"]} as nazev_fulltext";

      $q_select_concat = array();

      $q_from    = "FROM {$hlavni["tab"]} as {$hlavni["as"]} ";
      $q_from   .= "LEFT OUTER JOIN jazyk JA ON (JA.id_jazyk = {$hlavni["as"]}.id_jazyk) ";

      $q_where   = "WHERE ({$hlavni["as"]}.je_aktivni = 1) ";

      $skupina_seznam = $DOMXPath->query("/definice_modul/skupina_polozka_seznam/skupina_polozka[polozka_seznam/polozka/@fulltext='true']");
      if($skupina_seznam->length > 0)
      {
      foreach($skupina_seznam as $skupina)
      {
      $tab  = getElementValue($skupina, "nazev_tabulka_skupina_polozka"    );
      $id   = getElementValue($skupina, "nazev_sloupec_id_skupina_polozka" );
      $as   = getElementValue($skupina, "alias_tabulka_skupina_polozka"    );
      $je_n = $skupina->getAttribute("seznam");

      if($tab != $hlavni["tab"])
      $q_from .= "LEFT OUTER JOIN {$tab} as {$as} ON ({$as}.{$hlavni["id"]} = {$hlavni["tab"]}.{$hlavni["id"]})";

      $polozka_seznam = $DOMXPath->query("polozka_seznam/polozka[@fulltext='true']", $skupina);
      foreach($polozka_seznam as $polozka)
      {
      $typ   = getElementValue($polozka, "datovy_typ_polozka" );
      $nazev = getElementValue($polozka, "nazev_polozka"      );
      $sql   = getElementValue($polozka, "sql_maska_polozka"  );

      if(!$sql) $sql = $as.".".$nazev;

      if($typ == "varchar" || $typ == "text" || $typ == "html" || $typ == "nazev_pro_uri" || $typ == "cislo")
      {
      $q_select_concat[] = "IFNULL($sql,'')";
      }
      }
      }

      $q_select .= ", CONCAT(";
      $q_select .= implode(", ' ', ", $q_select_concat);
      $q_select .= ") as obsah_fulltext ";

      $q_insert .= $q_select.$q_from.$q_where;

      new mysql($q_delete);
      new mysql($q_insert);
      }
      }
      }

      $sql = new mysql("SELECT id_fulltext, nazev_fulltext,  obsah_fulltext FROM sys_tab__fulltext");
      if($vysledek = $sql->dotaz2array())
      {
      foreach($vysledek as $polozka)
      {
      // upravi string pro fulltext
      $polozka["nazev_fulltext"] = $this->indexace_uprav_str($polozka["nazev_fulltext"]);
      $polozka["obsah_fulltext"] = $this->indexace_uprav_str($polozka["obsah_fulltext"]);

      // provede update
      $q = "UPDATE sys_tab__fulltext SET nazev_fulltext = '{$polozka["nazev_fulltext"]}', obsah_fulltext = '{$polozka["obsah_fulltext"]}' WHERE id_fulltext = {$polozka["id_fulltext"]}";
      new mysql($q);
      }
      }

      $this->indexace_optimalizace();
      }
     */

    // vlozi do indexovane tabulky zaznam
    public function indexace_vloz($id_zaznam, $modul, $kod_jazyk, $nazev_fulltext, $obsah_fulltext) {
        $nazev_fulltext = $this->indexace_uprav_str($nazev_fulltext);
        $obsah_fulltext = $this->indexace_uprav_str($obsah_fulltext);

        if ($this->indexace_smaz($id_zaznam, $modul, $kod_jazyk)) {
            if ($modul == "stranka") {
                $publikovano = Sql::get()->hodnota("SELECT je_publikovano_stranka FROM tab__stranka WHERE id_stranka=" . $id_zaznam);
                if ($publikovano == "1") {
                    $dotaz = "INSERT INTO sys_tab__fulltext (id_zaznam, modul, kod_jazyk, nazev_fulltext, obsah_fulltext) VALUES ({$id_zaznam}, '{$modul}', '{$kod_jazyk}', '{$nazev_fulltext}', '{$obsah_fulltext}')";
                    $vysledek = Sql::get()->query($dotaz);
                    $this->indexace_optimalizace();
                }
            } else {
                $dotaz = "INSERT INTO sys_tab__fulltext (id_zaznam, modul, kod_jazyk, nazev_fulltext, obsah_fulltext) VALUES ({$id_zaznam}, '{$modul}', '{$kod_jazyk}', '{$nazev_fulltext}', '{$obsah_fulltext}')";
                $vysledek = Sql::get()->query($dotaz);
                $this->indexace_optimalizace();
            }
            return $vysledek;
        } else {
            return false;
        }
    }

    // smaze z indexovane tabulky zaznam
    public function indexace_smaz($id_zaznam, $modul, $kod_jazyk) {
        $dotaz = "DELETE FROM sys_tab__fulltext WHERE id_zaznam = {$id_zaznam} AND modul = '{$modul}' AND kod_jazyk = '{$kod_jazyk}'";
        return Sql::get()->query($dotaz);
    }

    // predany string pripravi pro indexaci
    private function indexace_uprav_str($str) {
        // nahradi za mezeru kody pro vlozeni obsahu
        $str = preg_replace("#\{[[:graph:]]+\}#", " ", $str);

        // odstrani tagy a nahradi je za mezeru
        $str = preg_replace("#<#", " <", $str);
        $str = strip_tags($str);

        // odstrani vice prazdnych mezer
        $str = preg_replace("#[[:space:]]+#", " ", $str);

        // nahradi HTML entity znakem
        $str = html_entity_decode($str, ENT_QUOTES, "UTF-8");

        // vyescapuje apostrofy pro SQL
        $str = preg_replace("#'#", "''", $str);

        // navrat
        return $str;
    }

    private function indexace_optimalizace() {
        $q_optimize = "OPTIMIZE TABLE sys_tab__fulltext";
        Sql::get()->query($q_optimize);

        $q_check = "CHECK TABLE sys_tab__fulltext";
        Sql::get()->query($q_check);
    }

}
