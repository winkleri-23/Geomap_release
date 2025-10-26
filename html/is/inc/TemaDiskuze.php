<?php
class TemaDiskuze {
    public  $XML;

    private $sql;
    private $Auth;

    public function __construct()
    {
        $this->Auth = new Auth;
        $this->Auth->idUzivatel = intval($this->Auth->idUzivatel); 
        $this->Auth->typUzivatele = intval($this->Auth->typUzivatele); 
    }
    
    public function vrat($idTemaDiskuze)
    {
        $q = "  SELECT  1 as Tag,
                        null as Parent,
                        TTEDI.id_tema_diskuze
                            as `diskuze!1!id!idref`,
                        TTEDI.nazev_tema_diskuze
                            as `diskuze!1!nazev!idref`,
                        SUZ.id_uzivatel
                            as `diskuze!1!id_uzivatel_vlozeno!idref`,
                        SUZ.nazev_uzivatel
                            as `diskuze!1!nazev_uzivatel_vlozeno!idref`,
                        CONCAT(SUZ.jmeno_uzivatel,' ',SUZ.prijmeni_uzivatel)
                            as `diskuze!1!ceje_jmeno_uzivatel_vlozeno!idref`,
                        SUZ.login_uzivatel
                            as `diskuze!1!login_uzivatel_vlozeno!idref`,
                        DATE_FORMAT(TTEDI.datum_vlozeno,'%e. %c. %Y %H:%i')
                            as `tema_diskuze!1!datum_vlozeno!idref`,
                        COUNT(DISTINCT TPRDI.id_prispevek_diskuze)
                            as `tema_diskuze!1!pocet_prispevku!idref`
                FROM    tab__tema_diskuze TTEDI
                        LEFT OUTER JOIN sys_tab__uzivatel SUZ ON
                            SUZ.id_uzivatel = TTEDI.id_uzivatel_vlozeno
                        LEFT OUTER JOIN tab__prispevek_diskuze TPRDI ON
                            TPRDI.id_tema_diskuze = TTEDI.id_tema_diskuze
                            AND TPRDI.je_aktivni = 1
                WHERE   TTEDI.je_aktivni = 1
                        AND TTEDI.id_tema_diskuze IN ($idTemaDiskuze)
                GROUP BY
                        TTEDI.id_tema_diskuze,
                        TTEDI.nazev_tema_diskuze,
                        TTEDI.popis_tema_diskuze,
                        SUZ.id_uzivatel,
                        SUZ.nazev_uzivatel,
                        SUZ.login_uzivatel,
                        TTEDI.datum_vlozeno
                ORDER BY
                        TTEDI.datum_vlozeno DESC
        ";

        $this->XML = Sql::get()->xml($q, "diskuze_detail");

        if(!$this->XML) {
            $this->XML = new DOMDocument;
            $this->XML->appendChild($this->XML->createElement("diskuze_detail"));
        } else {
            $prispevek = new PrispevekDiskuze($idTemaDiskuze);
            $idPrispevek = intval(Func::prectiParametr("id"));
            if(Func::overParametr("mode","discussion") && (Func::overParametr("action","edit") || Func::overParametr("action","response") || Func::overParametr("action","delete"))) {
                $XMLPrispevek = $prispevek->vratZaznam($idPrispevek);
            } elseif(Func::overParametr("mode","discussion")) {
                $XMLPrispevek = $prispevek->vratStrom(($idPrispevek > 0 ? $idPrispevek : null));
            } else {
                $XMLPrispevek = $prispevek->vratKorenove();
            }
            
            if(is_object($XMLPrispevek)) {
                $node = $this->XML->importNode($XMLPrispevek->firstChild, true);
                $this->XML->firstChild->firstChild->appendChild($node);
            }
        }
        
        return $this->XML;
    }

    private function _prispevekStrom($tema)
    {

        $prispevek = new PrispevekDiskuze($tema);
        $DOM = $prispevek->vratStrom();
        return $DOM;
    }
    
    public function vloz($nazevTemaDiskuze, $idZaznam, $modul)
    {
        $q = "  INSERT INTO tab__tema_diskuze (
                            nazev_tema_diskuze,
                            id_uzivatel_vlozeno,
                            datum_vlozeno
                ) VALUE (   '" . Sql::get()->escape_string($nazevTemaDiskuze) . "',
                            '" . $this->Auth->idUzivatel . "',
                            NOW()
                )
        ";

        if(Sql::get()->query($q)) {
            $idTemaDiskuze = Sql::get()->insert_id;
            $q = "UPDATE tab__$modul SET id_tema_diskuze = $idTemaDiskuze WHERE id_zaznam = $idZaznam AND je_diskuze_$modul = 1";
            if(Sql::get()->query($q)) {
                return $idTemaDiskuze;
            } else {
                Sql::get()->query("DELETE FROM tab__tema_diskuze WHERE id_tema_diskuze = $idTemaDiskuze");
            }
        }
        return false;
    }
    
    public function aktualizuj($idTemaDiskuze, $nazevTemaDiskuze, $popisTemaDiskuze)
    {
        $q = "  UPDATE  tab__tema_diskuze SET
                        nazev_tema_diskuze = '" . $this->sql->escape_string($nazevTemaDiskuze) . "',
                        id_uzivatel_zmena = " . $this->Auth->idUzivatel . ",
                        datum_zmena = NOW()
                WHERE   id_tema_diskuze = $idTemaDiskuze
                        AND je_aktivni = 1
                        AND (
                            id_uzivatel_vlozeno = " . $this->Auth->idUzivatel . "
                            OR 1 = " . $this->Auth->typUzivatele . "
                        )
        ";

        if(Sql::get()->query($q)) {
            // TODO: Vymazani cache
            return $idTemaDiskuze;
        }
        
        return false;
    }
    
    public function smaz($idTemaDiskuze)
    {
        $q = "  UPDATE  tab__tema_diskuze SET
                        je_aktivni = 0,
                        id_uzivatel_zmena = " . $this->Auth->idUzivatel . ",
                        datum_zmena = NOW()
                WHERE   id_tema_diskuze = $idTemaDiskuze
                        AND je_aktivni = 1
                        AND (
                            id_uzivatel_vlozeno = " . $this->Auth->idUzivatel . "
                            OR 1 = " . $this->Auth->typUzivatele . "
                        )
        ";

        if(Sql::get()->query($q)) {
            // TODO: Vymazani cache
            return $idTemaDiskuze;
        }

        return false;
    }
    
    public function prirad($idZaznam, $modul)
    {
        $Auth = new Auth;
        $q = "SELECT id_tema_diskuze, je_diskuze_$modul FROM tab__$modul WHERE id_$modul = " . $idZaznam;
        $arr = Sql::get()->pole($q, true);
        if(!is_array($arr)) { throw new Exception(); }

        $idTemaDiskuze = intval($arr["id_tema_diskuze"]);
        $jeDiskuze = intval($arr["je_diskuze_$modul"]);

        if($jeDiskuze == 1 && $idTemaDiskuze == 0) {
            $q = "
            INSERT INTO tab__tema_diskuze (
                nazev_tema_diskuze,
                id_uzivatel_vlozeno,
                datum_vlozeno
            )
            SELECT  nazev_$modul,
                    '" . $Auth->idUzivatel . "',
                    NOW()
            FROM    tab__$modul
            WHERE   id_$modul = " . $idZaznam . ";
            ";
            Sql::get()->query($q);
            $idTemaDiskuze = Sql::get()->insert_id;

            $q = "UPDATE tab__$modul SET id_tema_diskuze = " . $idTemaDiskuze . " WHERE id_$modul = " . $idZaznam;
            Sql::get()->query($q);
        } elseif($jeDiskuze == 1 && $idTemaDiskuze > 0) {
            $q = "
            UPDATE  tab__tema_diskuze SET
                nazev_tema_diskuze = (SELECT nazev_$modul FROM tab__$modul WHERE id_$modul = " . $idZaznam . "),
                id_uzivatel_zmena = " . $Auth->idUzivatel . ",
                datum_zmena = NOW(),
                je_aktivni = 1
            WHERE   id_tema_diskuze = " . $idTemaDiskuze . "
            ";
            Sql::get()->query($q);
        } elseif($jeDiskuze == 0 && $idTemaDiskuze > 0) {
            $q = "
            UPDATE tab__tema_diskuze SET
                id_uzivatel_zmena = " . $Auth->idUzivatel . ",
                datum_zmena = NOW(),
                je_aktivni = 0
            WHERE id_tema_diskuze = " . $idTemaDiskuze . " AND je_aktivni = 1
            ";
            Sql::get()->query($q);
        }
    }
}
