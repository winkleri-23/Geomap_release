<?php
class Modul__video extends ModulAbstract {

	public function __construct()
	{
		$this->nactiModul("video");
	}



	public function vratHTML() {
		$Sql = '
		SELECT
			1 as Tag,
			null as Parent,
			TVI.nazev_video                      as "video!1!video_dokument!element",
			SSO.filename_soubor                  as "video!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "video!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "video!1!velikost_vystup_original_soubor!element",
                        SSO1.filename_soubor                 as "video!1!filename_soubor_obrazek!element",
                        SSO1.sirka_nahled_soubor             as "video!1!sirka_nahled_soubor_obrazek!element",
                        SSO1.vyska_nahled_soubor             as "video!1!vyska_nahled_soubor_obrazek!element",
                        TVP.anotace_video_preklad            as "video!1!anotace_video!element"
			--null                                 as "klicove_slovo_seznam!2!razeni!hide",
			--null                                 as "klicove_slovo!3!id_klicove_slovo!idref",
			--null                                 as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
                            INNER JOIN tab__video TVI ON (TVI.id_soubor_video = SSO.id_soubor AND TVI.je_aktivni = 1)
                            LEFT OUTER JOIN tab__video_preklad TVP ON (TVP.id_video = TVI.id_video AND TVP.je_aktivni = 1 AND TVP.id_jazyk='.$this->idJazyk.')
                            LEFT OUTER JOIN sys_tab__soubor SSO1 ON (SSO1.id_soubor = TVI.id_soubor_obrazek AND TVI.je_aktivni = 1)
                            
                        
    
		WHERE
			TVI.id_video = ' . $this->IdZaznam . '
			AND
			TVI.je_aktivni = 1

        UNION
        
		SELECT
			2 as Tag,
			1 as Parent,
			TVI.nazev_video                      as "video!1!video_dokument!element",
			SSO.filename_soubor                  as "video!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "video!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "video!1!velikost_vystup_original_soubor!element",
                        SSO1.filename_soubor                 as "video!1!filename_soubor_obrazek!element",
                        SSO1.sirka_nahled_soubor             as "video!1!sirka_nahled_soubor_obrazek!element",
                        SSO1.vyska_nahled_soubor             as "video!1!vyska_nahled_soubor_obrazek!element",
                        TVP.anotace_video_preklad            as "video!1!anotace_video!element"
			--1                                    as "klicove_slovo_seznam!2!razeni!hide",
			--null                                 as "klicove_slovo!3!id_klicove_slovo!idref",
			--null                                 as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
                            INNER JOIN tab__video TVI ON (TVI.id_soubor_video = SSO.id_soubor AND TVI.je_aktivni = 1)
                            LEFT OUTER JOIN tab__video_preklad TVP ON (TVP.id_video = TVI.id_video AND TVP.je_aktivni = 1 AND TVP.id_jazyk='.$this->idJazyk.')
                            LEFT OUTER JOIN sys_tab__soubor SSO1 ON (SSO1.id_soubor = TVI.id_soubor_obrazek AND TVI.je_aktivni = 1)
		WHERE
			TVI.id_video = ' . $this->IdZaznam . '
			AND
			TVI.je_aktivni = 1

        UNION
        
		SELECT
			3 as Tag,
			2 as Parent,
			TVI.nazev_video                      as "video!1!video_dokument!element",
			SSO.filename_soubor                  as "video!1!filename_soubor!element",
			SSO.nazev_velikost_soubor            as "video!1!nazev_velikost_soubor!element",
			SSO.velikost_vystup_original_soubor  as "video!1!velikost_vystup_original_soubor!element",
                        SSO1.filename_soubor                  as "video!1!filename_soubor_obrazek!element",
                        SSO1.sirka_nahled_soubor             as "video!1!sirka_nahled_soubor_obrazek!element",
                        SSO1.vyska_nahled_soubor             as "video!1!vyska_nahled_soubor_obrazek!element",
                        TVP.anotace_video_preklad            as "video!1!anotace_video!element"
			--1                                    as "klicove_slovo_seznam!2!razeni!hide",
			--TKLSL.id_klicove_slovo               as "klicove_slovo!3!id_klicove_slovo!idref",
			--TKLSL.nazev_klicove_slovo            as "klicove_slovo!3!nazev_klicove_slovo!idref"
		FROM
			sys_tab__soubor SSO
                            INNER JOIN tab__video TVI ON (TVI.id_soubor_video = SSO.id_soubor AND TVI.je_aktivni = 1)
                            --INNER JOIN vaz__video__klicove_slovo VVIKLSL ON (VVIKLSL.id_video = TVI.id_video)
                            --INNER JOIN tab__klicove_slovo TKLSL ON (TKLSL.id_klicove_slovo = VVIKLSL.id_klicove_slovo)
                            LEFT OUTER JOIN tab__video_preklad TVP ON (TVP.id_video = TVI.id_video AND TVP.je_aktivni = 1 AND TVP.id_jazyk='.$this->idJazyk.')
                            LEFT OUTER JOIN sys_tab__soubor SSO1 ON (SSO1.id_soubor = TVI.id_soubor_obrazek AND TVI.je_aktivni = 1)
		WHERE
			TVI.id_video = ' . $this->IdZaznam . '
			AND
			TVI.je_aktivni = 1
		';

                //Func::Log($Sql);
 		$this->XMLVystup = Sql::get()->xml($Sql, $this->RootElement);
        return Func::transformujXML($this->XMLVystup, "prezentace-vlozeni-do-obsahu.xsl");

       
	}
}
