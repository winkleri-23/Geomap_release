<?php

class Modul__obrazek extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("obrazek");
    }

    public function vratHTML() {
        $Sql = '
		SELECT
			1 as Tag,
			null as Parent,
			SSO.nazev_soubor                     as "obrazek!1!nazev_soubor!element",
			SSO.filename_soubor                  as "obrazek!1!filename_soubor!element",
			SSO1.filename_soubor                 as "obrazek!1!filename_full_soubor!element",
			SSO.nazev_velikost_soubor            as "obrazek!1!nazev_velikost_soubor!element",
			SSO.sirka_nahled_soubor              as "obrazek!1!sirka_nahled_soubor!element",
			SSO.sirka_zvetsena_soubor            as "obrazek!1!sirka_zvetsena_soubor!element",
			SSO.sirka_original_soubor            as "obrazek!1!sirka_original_soubor!element",
			SSO.sirka_max_nahled_soubor          as "obrazek!1!sirka_max_nahled_soubor!element",
			SSO.sirka_max_zvetsena_soubor        as "obrazek!1!sirka_max_zvetsena_soubor!element",
			SSO.vyska_nahled_soubor              as "obrazek!1!vyska_nahled_soubor!element",
			SSO.vyska_zvetsena_soubor            as "obrazek!1!vyska_zvetsena_soubor!element",
			SSO.vyska_original_soubor            as "obrazek!1!vyska_original_soubor!element",
			SSO.vyska_max_nahled_soubor          as "obrazek!1!vyska_max_nahled_soubor!element",
			SSO.vyska_max_zvetsena_soubor        as "obrazek!1!vyska_max_zvetsena_soubor!element",
			SSO.velikost_nahled_soubor           as "obrazek!1!velikost_nahled_soubor!element",
			SSO.velikost_zvetsena_soubor         as "obrazek!1!velikost_zvetsena_soubor!element",
			SSO.velikost_original_soubor         as "obrazek!1!velikost_original_soubor!element",
			SSO.velikost_vystup_nahled_soubor    as "obrazek!1!velikost_vystup_nahled_soubor!element",
			SSO.velikost_vystup_zvetsena_soubor  as "obrazek!1!velikost_vystup_zvetsena_soubor!element",
			SSO.velikost_vystup_original_soubor  as "obrazek!1!velikost_vystup_original_soubor!element",
			TOB.nazev_obrazek                    as "obrazek!1!nazev_obrazek!element"
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__obrazek TOB ON (TOB.id_soubor_obrazek = SSO.id_soubor AND TOB.je_aktivni = 1)
			INNER JOIN sys_tab__soubor SSO1 ON (TOB.id_soubor_obrazek_full = SSO1.id_soubor AND TOB.je_aktivni = 1)
		WHERE
			TOB.id_obrazek = ' . $this->IdZaznam . '
			AND
			TOB.je_aktivni = 1
			
			
		';
        $Sql_alone = '
		SELECT
			1 as Tag,
			null as Parent,
			SSO.nazev_soubor                     as "obrazek_samostatny!1!nazev_soubor!element",
			SSO.filename_soubor                  as "obrazek_samostatny!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "obrazek_samostatny!1!nazev_velikost_soubor!element",
			SSO.sirka_nahled_soubor              as "obrazek_samostatny!1!sirka_nahled_soubor!element",
			SSO.sirka_zvetsena_soubor            as "obrazek_samostatny!1!sirka_zvetsena_soubor!element",
			SSO.sirka_original_soubor            as "obrazek_samostatny!1!sirka_original_soubor!element",
			SSO.sirka_max_nahled_soubor          as "obrazek_samostatny!1!sirka_max_nahled_soubor!element",
			SSO.sirka_max_zvetsena_soubor        as "obrazek_samostatny!1!sirka_max_zvetsena_soubor!element",
			SSO.vyska_nahled_soubor              as "obrazek_samostatny!1!vyska_nahled_soubor!element",
			SSO.vyska_zvetsena_soubor            as "obrazek_samostatny!1!vyska_zvetsena_soubor!element",
			SSO.vyska_original_soubor            as "obrazek_samostatny!1!vyska_original_soubor!element",
			SSO.vyska_max_nahled_soubor          as "obrazek_samostatny!1!vyska_max_nahled_soubor!element",
			SSO.vyska_max_zvetsena_soubor        as "obrazek_samostatny!1!vyska_max_zvetsena_soubor!element",
			SSO.velikost_nahled_soubor           as "obrazek_samostatny!1!velikost_nahled_soubor!element",
			SSO.velikost_zvetsena_soubor         as "obrazek_samostatny!1!velikost_zvetsena_soubor!element",
			SSO.velikost_original_soubor         as "obrazek_samostatny!1!velikost_original_soubor!element",
			SSO.velikost_vystup_nahled_soubor    as "obrazek_samostatny!1!velikost_vystup_nahled_soubor!element",
			SSO.velikost_vystup_zvetsena_soubor  as "obrazek_samostatny!1!velikost_vystup_zvetsena_soubor!element",
			SSO.velikost_vystup_original_soubor  as "obrazek_samostatny!1!velikost_vystup_original_soubor!element",
			TOB.nazev_obrazek                    as "obrazek_samostatny!1!nazev_obrazek!element",
                        TOP.anotace_obrazek_preklad          as "obrazek_samostatny!1!anotace_obrazek!element",
                        TOP.id_jazyk                          as "obrazek_samostatny!1!jazyk_obrazek!element"
                        
                FROM
			sys_tab__soubor SSO
                            INNER JOIN tab__obrazek TOB ON (TOB.id_soubor_obrazek = SSO.id_soubor AND TOB.je_aktivni = 1)
                            LEFT OUTER JOIN tab__obrazek_preklad TOP ON (TOP.id_obrazek = TOB.id_obrazek AND TOP.je_aktivni = 1 AND TOP.id_jazyk='.$this->idJazyk.')
		WHERE
			TOB.id_obrazek = ' . $this->IdZaznam . '
			AND
			TOB.je_aktivni = 1
			
			
		';
        
        //Func::Log("coze:".$this->idJazyk);
        $this->XMLVystup = Sql::get()->xml($Sql, $this->RootElement);
        

        //$this->XMLVystup->appendChild(Sql::get()->xml($Sql_alone, $this->RootElement));
        //$xmldom->appendChild($element[0]);
        //return Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");
        $vysledek = Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");

        $this->XMLVystup = Sql::get()->xml($Sql_alone, $this->RootElement);
        $vysledek_alone = Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");
        //return ($this->XMLVystup);
        return $vysledek . $vysledek_alone;
    }

}
