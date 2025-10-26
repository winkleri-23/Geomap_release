<?php

class Modul__dokument extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("dokument");
    }

    public function vratHTML() {
        $Sql = '
		SELECT
			1 as Tag,
			null as Parent,
			TDO.nazev_dokument                   as "dokument!1!nazev_dokument!element",
			TDO.anotace_dokument                 as "dokument!1!anotace_dokument!element",
			SSO.filename_soubor                  as "dokument!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "dokument!1!nazev_velikost_soubor!element",
			SSO.sirka_nahled_soubor              as "dokument!1!sirka_nahled_soubor!element",
			SSO.sirka_zvetsena_soubor            as "dokument!1!sirka_zvetsena_soubor!element",
			SSO.sirka_original_soubor            as "dokument!1!sirka_original_soubor!element",
			SSO.sirka_max_nahled_soubor          as "dokument!1!sirka_max_nahled_soubor!element",
			SSO.sirka_max_zvetsena_soubor        as "dokument!1!sirka_max_zvetsena_soubor!element",
			SSO.vyska_nahled_soubor              as "dokument!1!vyska_nahled_soubor!element",
			SSO.vyska_zvetsena_soubor            as "dokument!1!vyska_zvetsena_soubor!element",
			SSO.vyska_original_soubor            as "dokument!1!vyska_original_soubor!element",
			SSO.vyska_max_nahled_soubor          as "dokument!1!vyska_max_nahled_soubor!element",
			SSO.vyska_max_zvetsena_soubor        as "dokument!1!vyska_max_zvetsena_soubor!element",
			SSO.velikost_nahled_soubor           as "dokument!1!velikost_nahled_soubor!element",
			SSO.velikost_zvetsena_soubor         as "dokument!1!velikost_zvetsena_soubor!element",
			SSO.velikost_original_soubor         as "dokument!1!velikost_original_soubor!element",
			SSO.velikost_vystup_nahled_soubor    as "dokument!1!velikost_vystup_nahled_soubor!element",
			SSO.velikost_vystup_zvetsena_soubor  as "dokument!1!velikost_vystup_zvetsena_soubor!element",
			SSO.velikost_vystup_original_soubor  as "dokument!1!velikost_vystup_original_soubor!element"
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__dokument TDO ON (TDO.id_soubor_dokument = SSO.id_soubor AND TDO.je_aktivni = 1)
		WHERE
			TDO.id_dokument = ' . $this->IdZaznam . '
			AND
			TDO.je_aktivni = 1
		';
        $this->XMLVystup = Sql::get()->xml($Sql, $this->RootElement);
        return Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");
    }

    public function vratHTMLLink() {
        $Sql = '
		SELECT SSO.filename_soubor
                
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__dokument TDO ON (TDO.id_soubor_dokument = SSO.id_soubor AND TDO.je_aktivni = 1)
		WHERE
			TDO.id_dokument = ' . $this->IdZaznam . '
			AND
			TDO.je_aktivni = 1
		';
        return "/upload/soubor/original/".Sql::get()->hodnota($Sql);
    }

}
