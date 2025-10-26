<?php
class Modul__audio extends ModulAbstract {

	public function __construct()
	{
		$this->nactiModul("audio");
	}



	public function vratHTML() {
		$Sql = '
		SELECT
			1 as Tag,
			null as Parent,
			TAU.nazev_audio                      as "audio!1!audio_dokument!element",
			SSO.filename_soubor                  as "audio!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "audio!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "audio!1!velikost_vystup_original_soubor!element"
			--null                                 as "klicove_slovo_seznam!2!razeni!hide",
			--null                                 as "klicove_slovo!3!id_klicove_slovo!idref",
			--null                                 as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__audio TAU ON (TAU.id_soubor_audio = SSO.id_soubor AND TAU.je_aktivni = 1)
		WHERE
			TAU.id_audio = ' . $this->IdZaznam . '
			AND
			TAU.je_aktivni = 1

        UNION
        
		SELECT
			2 as Tag,
			1 as Parent,
			TAU.nazev_audio                      as "audio!1!audio_dokument!element",
			SSO.filename_soubor                  as "audio!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "audio!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "audio!1!velikost_vystup_original_soubor!element"
			--1                                    as "klicove_slovo_seznam!2!razeni!hide",
			--null                                 as "klicove_slovo!3!id_klicove_slovo!idref",
			--null                                 as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__audio TAU ON (TAU.id_soubor_audio = SSO.id_soubor AND TAU.je_aktivni = 1)
		WHERE
			TAU.id_audio = ' . $this->IdZaznam . '
			AND
			TAU.je_aktivni = 1

        UNION
        
		SELECT
			3 as Tag,
			2 as Parent,
			TAU.nazev_audio                      as "audio!1!audio_dokument!element",
			SSO.filename_soubor                  as "audio!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "audio!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "audio!1!velikost_vystup_original_soubor!element"
			--1                                    as "klicove_slovo_seznam!2!razeni!hide",
			--TKLSL.id_klicove_slovo               as "klicove_slovo!3!id_klicove_slovo!idref",
			--TKLSL.nazev_klicove_slovo            as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
			INNER JOIN tab__audio TAU ON (TAU.id_soubor_audio = SSO.id_soubor AND TAU.je_aktivni = 1)
            --INNER JOIN vaz__audio__klicove_slovo VVIKLSL ON (VVIKLSL.id_audio = TAU.id_audio)
            --INNER JOIN tab__klicove_slovo TKLSL ON (TKLSL.id_klicove_slovo = VVIKLSL.id_klicove_slovo)            
		WHERE
			TAU.id_audio = ' . $this->IdZaznam . '
			AND
			TAU.je_aktivni = 1
		';


 		$this->XMLVystup = Sql::get()->xml($Sql, $this->RootElement);
        return Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");

       
	}
}
