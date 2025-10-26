<?php
class PrispevekDiskuze extends Tree
{
    private $Auth;
    private $idTema;

    public function __construct($tema = 0)
    {
        $this->Auth = new Auth;

        parent::__construct(
            'tab__prispevek_diskuze',
            'id_prispevek_diskuze',
            'id_prispevek_diskuze_nadrizeny',
            'level_prispevek_diskuze',
            'ltr_prispevek_diskuze',
            'rtr_prispevek_diskuze',
            'je_aktivni',
            'nazev_prispevek_diskuze');
            
        if($tema > 0) {
            $this->idTema = $tema;
            $this->where('id_tema_diskuze = ' . $this->idTema);
        }
    }

    public function vratStrom($idParent = false)
    {
        $DOM = $this->export("prispevek_diskuze_seznam", "prispevek_diskuze", array(
            "nazev_prispevek_diskuze",
            "obsah_prispevek_diskuze",
            "je_zamitnuto_prispevek_diskuze",
            "DATE_FORMAT(datum_vlozeno, '%e. %c. %Y %T') as datum_vlozeno",
            "id_uzivatel_vlozeno",
            "(SELECT nazev_uzivatel FROM sys_tab__uzivatel WHERE id_uzivatel = tab__prispevek_diskuze.id_uzivatel_vlozeno) as nazev_uzivatel_vlozeno",
            "(SELECT CONCAT(jmeno_uzivatel,' ',prijmeni_uzivatel) FROM sys_tab__uzivatel WHERE id_uzivatel = tab__prispevek_diskuze.id_uzivatel_vlozeno) as cele_jmeno_uzivatel_vlozeno",
            "(SELECT login_uzivatel FROM sys_tab__uzivatel WHERE id_uzivatel = tab__prispevek_diskuze.id_uzivatel_vlozeno) as login_uzivatel_vlozeno"
        ), $idParent);
        return $DOM;
    }

    public function vratKorenove()
    {
        $q = "
        SELECT  1 as Tag,
                null as Parent,
                TPRDI.id_prispevek_diskuze as `prispevek_diskuze!1!id_prispevek_diskuze!idref`,
                TPRDI.level_prispevek_diskuze as `prispevek_diskuze!1!level_prispevek_diskuze!idref`,
                TPRDI.nazev_prispevek_diskuze as `prispevek_diskuze!1!nazev_prispevek_diskuze!element`,
                TPRDI.obsah_prispevek_diskuze as `prispevek_diskuze!1!obsah_prispevek_diskuze!element`,
                TPRDI.je_zamitnuto_prispevek_diskuze as `prispevek_diskuze!1!je_zamitnuto_prispevek_diskuze!element`,
                DATE_FORMAT(TPRDI.datum_vlozeno, '%e. %c. %Y %T') as `prispevek_diskuze!1!datum_vlozeno!element`,
                TPRDI.id_uzivatel_vlozeno as `prispevek_diskuze!1!id_uzivatel_vlozeno!element`,
                SUZVL.nazev_uzivatel as `prispevek_diskuze!1!nazev_uzivatel_vlozeno!element`,
                SUZVL.login_uzivatel as `prispevek_diskuze!1!login_uzivatel_vlozeno!element`,
                CONCAT(SUZVL.jmeno_uzivatel,' ',SUZVL.prijmeni_uzivatel) as `prispevek_diskuze!1!cele_jmeno_uzivatel_vlozeno!element`
        FROM    tab__prispevek_diskuze TPRDI
        LEFT OUTER JOIN sys_tab__uzivatel SUZVL ON SUZVL.id_uzivatel = TPRDI.id_uzivatel_vlozeno
        WHERE   TPRDI.je_aktivni = 1
                AND TPRDI.id_prispevek_diskuze_nadrizeny IS NULL
                AND TPRDI.id_tema_diskuze = " . $this->idTema . "
        ORDER BY
                TPRDI.datum_vlozeno DESC
        ";
        return Sql::get()->xml($q, "prispevek_diskuze_seznam");
    }

    public function vratZaznam($idPrispevekDiskuze)
    {
        $q = "
        SELECT  1 as Tag,
                null as Parent,
                TPRDI.id_prispevek_diskuze as `prispevek_diskuze!1!id_prispevek_diskuze!idref`,
                TPRDI.level_prispevek_diskuze as `prispevek_diskuze!1!level_prispevek_diskuze!idref`,
                TPRDI.nazev_prispevek_diskuze as `prispevek_diskuze!1!nazev_prispevek_diskuze!element`,
                TPRDI.obsah_prispevek_diskuze as `prispevek_diskuze!1!obsah_prispevek_diskuze!element`,
                TPRDI.je_zamitnuto_prispevek_diskuze as `prispevek_diskuze!1!je_zamitnuto_prispevek_diskuze!element`,
                DATE_FORMAT(TPRDI.datum_vlozeno, '%e. %c. %Y %T') as `prispevek_diskuze!1!datum_vlozeno!element`,
                TPRDI.id_uzivatel_vlozeno as `prispevek_diskuze!1!id_uzivatel_vlozeno!element`,
                SUZVL.nazev_uzivatel as `prispevek_diskuze!1!nazev_uzivatel_vlozeno!element`,
                SUZVL.login_uzivatel as `prispevek_diskuze!1!login_uzivatel_vlozeno!element`,
                CONCAT(SUZVL.jmeno_uzivatel,' ',SUZVL.prijmeni_uzivatel) as `prispevek_diskuze!1!cele_jmeno_uzivatel_vlozeno!element`
        FROM    tab__prispevek_diskuze TPRDI
        LEFT OUTER JOIN sys_tab__uzivatel SUZVL ON SUZVL.id_uzivatel = TPRDI.id_uzivatel_vlozeno
        WHERE   TPRDI.je_aktivni = 1
                AND TPRDI.id_prispevek_diskuze = $idPrispevekDiskuze
        ";
        return Sql::get()->xml($q, "prispevek_diskuze_seznam");
    }

    public function vloz($parent, $nazev, $obsah)
    {
        $data = array(
            'id_tema_diskuze' => $this->idTema,
            'nazev_prispevek_diskuze' => $nazev,
            'obsah_prispevek_diskuze' => $obsah,
            'id_uzivatel_vlozeno' => $this->Auth->idUzivatel,
            'datum_vlozeno' => 'TIMESTAMP'
        );
        $id = $this->insert($parent, $data);
        return $id;
    }

    public function aktualizuj($id, $nazev, $obsah)
    {
        $q = "  SELECT  id_prispevek_diskuze, id_tema_diskuze
                FROM    tab__prispevek_diskuze
                WHERE   id_prispevek_diskuze = " . Sql::get()->escape_string($id) . "
                        AND (
                            id_uzivatel_vlozeno = " . $this->Auth->idUzivatel . "
                            OR 1 = " . $this->Auth->typUzivatele . "
                        )
                        AND je_aktivni = 1
        ";
        try {
            $arrPrispevek = Sql::get()->pole($q, true);
            if($arrPrispevek['id_prispevek_diskuze'] == $id) {
                $this->idTema = $arrPrispevek['id_tema_diskuze'];
                $this->where('id_tema_diskuze = ' . $this->idTema);

                $data = array(
                    'nazev_prispevek_diskuze' => $nazev,
                    'obsah_prispevek_diskuze' => $obsah,
                    'id_uzivatel_zmena' => $this->Auth->idUzivatel,
                    'datum_zmena' => 'TIMESTAMP'
                );
                
                $this->update($id, $data);
                
                return $id;
            }
        } catch(Exception $e) {}
    }
    
    public function smaz($id)
    {
        $id = Sql::get()->escape_string($id);
        $q  = " SELECT  id_prispevek_diskuze, id_tema_diskuze
                FROM    tab__prispevek_diskuze
                WHERE   id_prispevek_diskuze = '$id'
                        AND (
                            id_uzivatel_vlozeno = " . $this->Auth->idUzivatel . "
                            OR 1 = " . $this->Auth->typUzivatele . "
                        )
        ";

        $arrPrispevek = Sql::get()->pole($q, true);
        if($arrPrispevek['id_prispevek_diskuze'] == $id) {
            $this->idTema = $arrPrispevek['id_tema_diskuze'];
            $this->where('id_tema_diskuze = ' . $this->idTema);

            $this->delete($id);
            return true;
        }
        
        return false;
    }
    
    public function zamitni($id, $duvod)
    {
        $q = "
        UPDATE tab__prispevek_diskuze SET
            je_zamitnuto_prispevek_diskuze = 1,
            duvod_zamitnuti_prispevek_diskuze = '" . Sql::get()->escape_string($duvod) . "',
            datum_zmena = NOW(),
            id_uzivatel_zmena = " . intval($this->Auth->idUzivatel) . "
        WHERE
            id_prispevek_diskuze = '" . Sql::get()->escape_string($id) . "'
            AND je_aktivni = 1
            AND je_zamitnuto_prispevek_diskuze = 0
        ";
        return Sql::get()->query($q);
    }
}
