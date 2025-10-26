<?php

class Modul__stranka extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("stranka");
    }

    public function AkceSeznam() {
        $this->jeVystup = true;
        $this->pridatStrankovani = false;
        $this->skupinaSeznam = array("obecne_informace", "systemove_informace");
        $this->vrat();
    }

    public function vratIdTypStranka() {
        return(Sql::get()->hodnota("SELECT id_typ_stranka FROM tab__stranka WHERE id_stranka=" . $this->IdZaznam));
    }

    public function AkceDetail() {
        $this->jeVystup = true;

        $query = "
        SELECT
            COUNT(DISTINCT TST.id_stranka)
        FROM
            tab__stranka TST
            LEFT OUTER JOIN sys_vaz__role__stranka SROST ON (SROST.id_stranka = TST.id_stranka)
            LEFT OUTER JOIN sys_tab__role SRO ON (SRO.id_role = SROST.id_role)
            LEFT OUTER JOIN sys_vaz__uzivatel__role SUZRO ON (SUZRO.id_role = SRO.id_role)
            LEFT OUTER JOIN sys_tab__uzivatel TUZ ON (TUZ.id_uzivatel = SUZRO.id_uzivatel)
        WHERE
            TST.je_aktivni = 1
            AND TST.id_stranka = %s
            AND (
                TUZ.id_uzivatel = %s
                OR TST.je_chranena_stranka = 0
                OR %s IN (SELECT id_uzivatel FROM sys_vaz__uzivatel__role WHERE id_role = 1)
            )
        ";
        $Auth = new Auth;
        $idUzivatel = $Auth->idUzivatel > 0 ? $Auth->idUzivatel : -1;
        $query = sprintf($query, $this->IdZaznam, strval($idUzivatel), strval($idUzivatel));

        $pocet = intval(Sql::get()->hodnota($query));
        if ($pocet == 1 || Func::overParametr("rezim", "admin")) {
            $this->vrat();
        } else {
            throw new Exception(Preklad::get()->translate("php-error-login-page"), 401);
        }
    }

    public function vratUvodniStranku() {
        if (Func::overParametr("rezim", "prezentace") && Func::overParametr("nazev_pro_uri", "")) {
            $this->Akce = "detail";
            $this->Where = "TST.id_stranka_nadrizena IS NULL AND TST.je_uvodni = 1";
            $this->RootElement = "stranka_detail";
            $this->vratJazyk();
            $this->provedAkci();
        }
    }

    public function DokoncovaciCinnost() {
        if ($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            $this->aktualizujCestu();
            $this->aktualizujStrom();
            //$id_watermark = Sql::get()->hodnota('SELECT id_vodoznak FROM tab__stranka WHERE id_stranka=' . $this->IdZaznam);
            //Func::Log("DokoncovaciCinnost() id_vodoznak:" . $id_watermark);
            //$this->aplikujWatermark($this->IdZaznam, $id_watermark);
            //$diskuze = new TemaDiskuze();
            //$diskuze->prirad($this->IdZaznam, "stranka");
            //Func::aktualizujCetnostKlicoveSlovo();
        } elseif ($this->Akce == "detail" && Func::overParametr("rezim", "prezentace")) {
            //$this->vratDiskuzi();
            $this->vratObjednavku();
        }
    }

    

    private function aktualizujCestu() {
        $sql = "
		UPDATE
			tab__stranka,
			(
				SELECT
					TST1.id_stranka,
					CONCAT
					(
						CASE WHEN TST10.id_stranka > 0 THEN CONCAT(LPAD(IFNULL(TST10.poradi_stranka, REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST9.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST9.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST8.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST8.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST7.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST7.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST6.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST6.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST5.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST5.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST4.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST4.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST3.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST3.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST2.id_stranka  > 0 THEN CONCAT(LPAD(IFNULL(TST2.poradi_stranka,  REPEAT('9',8)),8,'0'),'-') ELSE '' END,
						CASE WHEN TST1.id_stranka  > 0 THEN LPAD(IFNULL(TST1.poradi_stranka,         REPEAT('9',8)),8,'0')      ELSE '' END
					) as poradi_stranka,
					REPLACE(CONCAT
					(
                        '/',
						IFNULL(CONCAT(TST10.nazev_pro_uri_stranka,'/'),''),
						IFNULL(CONCAT(TST9.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST8.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST7.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST6.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST5.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST4.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST3.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(CONCAT(TST2.nazev_pro_uri_stranka,'/') ,''),
						IFNULL(TST1.nazev_pro_uri_stranka,''),
						'/'
					),'//','/') as cesta_stranka
				FROM
					tab__stranka TST1
					LEFT OUTER JOIN tab__stranka TST2  ON (TST1.id_stranka_nadrizena = TST2.id_stranka)
					LEFT OUTER JOIN tab__stranka TST3  ON (TST2.id_stranka_nadrizena = TST3.id_stranka)
					LEFT OUTER JOIN tab__stranka TST4  ON (TST3.id_stranka_nadrizena = TST4.id_stranka)
					LEFT OUTER JOIN tab__stranka TST5  ON (TST4.id_stranka_nadrizena = TST5.id_stranka)
					LEFT OUTER JOIN tab__stranka TST6  ON (TST5.id_stranka_nadrizena = TST6.id_stranka)
					LEFT OUTER JOIN tab__stranka TST7  ON (TST6.id_stranka_nadrizena = TST7.id_stranka)
					LEFT OUTER JOIN tab__stranka TST8  ON (TST7.id_stranka_nadrizena = TST8.id_stranka)
					LEFT OUTER JOIN tab__stranka TST9  ON (TST8.id_stranka_nadrizena = TST9.id_stranka)
					LEFT OUTER JOIN tab__stranka TST10 ON (TST9.id_stranka_nadrizena = TST10.id_stranka)
				WHERE
					TST1.je_aktivni = 1
			) as tab__cesta
		SET
			tab__stranka.cesta_stranka = tab__cesta.cesta_stranka,
			tab__stranka.razeni_stranka = tab__cesta.poradi_stranka
		WHERE
			tab__stranka.je_aktivni = 1
			AND tab__stranka.id_stranka = tab__cesta.id_stranka
		";
        Sql::get()->query($sql);
    }

    public function vratNavigaci() {
        if (Func::prectiParametr("rezim") == "prezentace") {
            $query = "
            SELECT DISTINCT
                TST.id_stranka,            CTYST.id_typ_stranka,
                CTYST.nazev_typ_stranka,   TST.id_stranka_nadrizena,
                CJA.kod_jazyk,             CJA.nazev_jazyk,
                TST.poradi_stranka,        TST.nazev_stranka,
                TST.anotace_stranka,        TST.anotace_stranka,
                TST.nazev_pro_uri_stranka, TST.cesta_stranka,
                TST.razeni_stranka,        TST.obsah_stranka,
                TST.je_uvodni_stranka,     CJA.id_jazyk,
                TST.je_chranena_stranka,   IFNULL(MAX(TSTPO.je_chranena_stranka),0) as je_chranena_podrizena,
                TST.je_navigace_stranka,   SFO.nazev_formular, CTYST.nazev_typ_stranka
            FROM
                tab__stranka TST
                INNER JOIN cis__jazyk CJA ON (CJA.id_jazyk = TST.id_jazyk)
                LEFT OUTER JOIN sys_tab__formular SFO ON SFO.id_formular = TST.id_formular
                LEFT OUTER JOIN cis__typ_stranka CTYST ON (CTYST.id_typ_stranka = TST.id_typ_stranka)
                LEFT OUTER JOIN sys_vaz__role__stranka SROST ON (SROST.id_stranka = TST.id_stranka)
                LEFT OUTER JOIN sys_tab__role SRO ON (SRO.id_role = SROST.id_role)
                LEFT OUTER JOIN sys_vaz__uzivatel__role SUZRO ON (SUZRO.id_role = SRO.id_role)
                LEFT OUTER JOIN sys_tab__uzivatel TUZ ON (TUZ.id_uzivatel = SUZRO.id_uzivatel)
                LEFT OUTER JOIN tab__stranka TSTPO ON (
                    TSTPO.id_stranka_nadrizena = TST.id_stranka
                    AND TSTPO.je_aktivni = 1
                    AND TSTPO.id_jazyk = CJA.id_jazyk
                )
            WHERE
                TST.je_aktivni = 1
                AND TST.je_publikovano_stranka = 1
                AND CJA.kod_jazyk = '%s'
                AND (
                    TUZ.id_uzivatel    = %s
                    OR TST.je_chranena_stranka = 0
                    OR %s IN (SELECT id_uzivatel FROM sys_vaz__uzivatel__role WHERE id_role = 1)
                )
            GROUP BY
                TST.id_stranka,            CTYST.id_typ_stranka,
                CTYST.nazev_typ_stranka,   TST.id_stranka_nadrizena,
                CJA.kod_jazyk,             CJA.nazev_jazyk,
                TST.poradi_stranka,        TST.nazev_stranka,
                TST.nazev_pro_uri_stranka, TST.cesta_stranka,
                TST.razeni_stranka,        TST.obsah_stranka,
                TST.je_uvodni_stranka,     CJA.id_jazyk,
                TST.je_chranena_stranka,   TST.je_navigace_stranka,
                SFO.nazev_formular, CTYST.nazev_typ_stranka
            ORDER BY
                TST.razeni_stranka,
                TST.poradi_stranka,
                TST.cesta_stranka,
                TST.nazev_stranka,
                TST.id_stranka
            ";
            $Auth = new Auth;
            $idUzivatel = $Auth->idUzivatel > 0 ? $Auth->idUzivatel : -1;
            $query = sprintf($query, Func::prectiParametr("kod_jazyk"), strval($idUzivatel), strval($idUzivatel));

            $vysledek = Sql::get()->query($query);
            $zaznam = array();
            if ($vysledek) {
                $xml = new DOMDocument("1.0", "UTF-8");
                $eRoot = $xml->createElement("stranka_navigace_seznam");
                $xml->appendChild($eRoot);
                while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
                    $id = $radek["id_stranka"];
                    $idParent = $radek["id_stranka_nadrizena"];

                    if (($idParent > 0 && isset($zaznam[$idParent])) || $idParent == false) {
                        $zaznam[$id] = $xml->createElement("stranka");

                        $zaznam[$id]->appendChild($xml->createElement("razeni_stranka", $radek["razeni_stranka"]));
                        $zaznam[$id]->appendChild($xml->createElement("cesta_stranka", $radek["cesta_stranka"]));
                        $zaznam[$id]->appendChild($xml->createElement("nazev_stranka", $radek["nazev_stranka"]));
                        $zaznam[$id]->appendChild($xml->createElement("id_stranka", $radek["id_stranka"]));

                        $eObecne = $xml->createElement("obecne_informace");
                        $eObecne->appendChild($xml->createElement("poradi_stranka", $radek["poradi_stranka"]));
                        $eObecne->appendChild($xml->createElement("nazev_stranka", $radek["nazev_stranka"]));
                        $eObecne->appendChild($xml->createElement("anotace_stranka", $radek["anotace_stranka"]));

                        $eObecne->appendChild($xml->createElement("nazev_pro_uri_stranka", $radek["nazev_pro_uri_stranka"]));
                        $eObecne->appendChild($xml->createElement("cesta_stranka", $radek["cesta_stranka"]));
                        $eObecne->appendChild($xml->createElement("id_jazyk", $radek["id_jazyk"]));
                        $eObecne->appendChild($xml->createElement("nazev_jazyk", $radek["nazev_jazyk"]));
                        $eObecne->appendChild($xml->createElement("kod_jazyk", $radek["kod_jazyk"]));
                        $eObecne->appendChild($xml->createElement("id_typ_stranka", $radek["id_typ_stranka"]));
                        $eObecne->appendChild($xml->createElement("nazev_typ_stranka", $radek["nazev_typ_stranka"]));
                        $eObecne->appendChild($xml->createElement("je_navigace_stranka", $radek["je_navigace_stranka"]));
                        $eObecne->appendChild($xml->createElement("je_chranena_stranka", $radek["je_chranena_stranka"]));
                        $eObecne->appendChild($xml->createElement("je_chranena_podrizena_stranka", $radek["je_chranena_podrizena"]));
                        $eObecne->appendChild($xml->createElement("nazev_formular", $radek["nazev_formular"]));

                        if ($radek["je_uvodni_stranka"] == 1) {
                            $eObecne->appendChild($xml->createElement("id_je_uvodni", $radek["je_uvodni_stranka"]));
                        }

                        $zaznam[$id]->appendChild($eObecne);

                        $eSeznam = $xml->createElement("stranka_seznam");
                        $zaznam[$id]->appendChild($eSeznam);
                        if ($idParent > 0 && isset($zaznam[$idParent]) && is_object($zaznam[$idParent])) {
                            $zaznam[$idParent]->getElementsByTagName("stranka_seznam")->item(0)->appendChild($zaznam[$id]);
                        } else {
                            $eRoot->appendChild($zaznam[$id]);
                        }
                    }
                }

                if ($xml->getElementsByTagName("stranka_seznam")->length > 0) {
                    $rem = array();
                    for ($i = 0; $i < $xml->getElementsByTagName("stranka_seznam")->length; $i++) {
                        $el = $xml->getElementsByTagName("stranka_seznam")->item($i);
                        if (!$el->hasChildNodes()) {
                            $rem[] = $el;
                        }
                    }

                    foreach ($rem as $remItem) {
                        $remItem->parentNode->removeChild($remItem);
                    }
                }

                $this->XMLVystup = $xml;
            }
        }
    }

    private function vratDiskuzi() {
        $diskuze = new TemaDiskuze();
        $q = "SELECT id_tema_diskuze FROM tab__stranka WHERE id_stranka = " . $this->IdZaznam . " AND je_diskuze_stranka = 1";
        $idTemaDiskuze = intval(Sql::get()->hodnota($q));
        if ($idTemaDiskuze > 0) {
            $XML = $diskuze->vrat($idTemaDiskuze);
            $node = $this->XMLVystup->importNode($XML->firstChild, true);
            if (is_object($node) && $this->XMLVystup->firstChild->firstChild) {
                $this->XMLVystup->firstChild->firstChild->appendChild($node);
            }
        }
    }

    private function vratObjednavku() {
        $zobrazit = intval(Sql::get()->hodnota("SELECT COUNT(id_stranka) FROM tab__stranka WHERE id_stranka = " . $this->IdZaznam . " AND id_typ_stranka = 5"));
        $idObjednavka = intval(Func::prectiParametr("id"));
        if ($zobrazit === 1 && $idObjednavka > 0) {
            if ($modul = Func::vratModul("objednavka")) {
                $modul->Akce = "detail";
                $modul->IdZaznam = $idObjednavka;
                $modul->provedAkci();
                $node = $this->XMLVystup->importNode($modul->XMLVystup->firstChild, true);
                if (is_object($node) && $this->XMLVystup->firstChild->firstChild) {
                    $this->XMLVystup->firstChild->firstChild->appendChild($node);
                }
            }
        }
    }

}
