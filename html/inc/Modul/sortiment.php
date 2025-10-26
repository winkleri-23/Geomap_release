<?php

class Modul__sortiment extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("sortiment");
    }

    public function AkceSeznam() {
        if (Nastaveni::DEBUG) {
            Func::Log("sortiment.php, AkceSeznam(): " . $this->Where);
        }
        $this->jeVystup = true;
        $this->pridatStrankovani = true;
        //$this->skupinaSeznam = array("obecne_informace","sortiment_preklad","udalosti");
         if (Func::overParametr("rezim", "prezentace")) {
            Func::zapisParametr("cislo_stranky_sortiment", Func::prectiParametr("p"));
        }
        $this->vrat();
    }

    public function DokoncovaciCinnost() {
        if ($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            //$diskuze = new TemaDiskuze();
            //$diskuze->prirad($this->IdZaznam, "sortiment");
        } elseif ($this->Akce == "detail" && Func::overParametr("rezim", "prezentace")) {
            //$this->vratDiskuzi();
            $this->vratSortimentSouvisejici();
            $this->vratSortimentSouvisejiciHak();
            $this->vratSortimentSouvisejiciHakAdd();
            
        }
    }

    private function vratDiskuzi() {
        $diskuze = new TemaDiskuze();
        $q = "SELECT id_tema_diskuze FROM tab__sortiment WHERE id_sortiment = " . $this->IdZaznam . " AND je_diskuze_sortiment = 1";
        $idTemaDiskuze = intval(Sql::get()->hodnota($q));
        if ($idTemaDiskuze > 0) {
            $XML = $diskuze->vrat($idTemaDiskuze);
            $node = $this->XMLVystup->importNode($XML->firstChild, true);
            $this->XMLVystup->firstChild->firstChild->appendChild($node);
        }
    }

    public function vratSortimentSouvisejici() {
        //$id = 3;//$this->IdZaznam;
        $id = $this->IdZaznam;
        if ($m = Func::vratModul("sortiment")) {
            $m->Akce = "seznam";
            $m->RootElement = "sortiment_souvisejici_seznam";
            $m->skupinaSeznam = array("obecne_informace","sortiment_preklad", "udalosti","systemove_informace");
            $m->Where = "TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment FROM vaz__sortiment__souvisejici_sortiment WHERE id_sortiment=".$id.")";
            $m->zaznamuNaStranku = 40;
            $m->provedAkci();
            $node = $this->XMLVystup->importNode($m->XMLVystup->firstChild, true);
            if (is_object($node) && $this->XMLVystup->firstChild->firstChild) {
                $this->XMLVystup->firstChild->firstChild->appendChild($node);
            }
        }
    }
    public function vratSortimentSouvisejiciHak() {
        //$id = 3;//$this->IdZaznam;
        $id = $this->IdZaznam;
        if ($m = Func::vratModul("sortiment")) {
            $m->Akce = "seznam";
            $m->RootElement = "sortiment_souvisejici_hak_seznam";
            $m->skupinaSeznam = array("obecne_informace","sortiment_preklad", "udalosti","systemove_informace");
            $m->Where = "TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_sortiment FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_souvisejici_sortiment_hak=".$id.")";
            $m->zaznamuNaStranku = 40;
            $m->provedAkci();
            $node = $this->XMLVystup->importNode($m->XMLVystup->firstChild, true);
            if (is_object($node) && $this->XMLVystup->firstChild->firstChild) {
                $this->XMLVystup->firstChild->firstChild->appendChild($node);
            }
        }
    }
    public function vratSortimentSouvisejiciHakAdd() {
        //$id = 3;//$this->IdZaznam;
        $id = $this->IdZaznam;
        if ($m = Func::vratModul("sortiment")) {
            $m->Akce = "seznam";
            $m->RootElement = "sortiment_souvisejici_hak_add_seznam";
            $m->skupinaSeznam = array("obecne_informace","sortiment_preklad", "udalosti","systemove_informace");
            $m->Where = "TSO.je_aktivni = 1 AND TSO.pocet_kusu_sortiment > 0 AND (TSO.id_dostupnost=1 OR TSO.id_dostupnost=2) AND TSO.id_sortiment IN (SELECT id_souvisejici_sortiment_hak FROM vaz__sortiment__souvisejici_sortiment_hak WHERE id_sortiment=".$id.")";
            $m->zaznamuNaStranku = 40;
            $m->provedAkci();
            $node = $this->XMLVystup->importNode($m->XMLVystup->firstChild, true);
            if (is_object($node) && $this->XMLVystup->firstChild->firstChild) {
                $this->XMLVystup->firstChild->firstChild->appendChild($node);
            }
        }
    }
/*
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
  */
    
    
    
    /*
      if ($modul = Func::vratModul("sortiment")) {
      $modul->RootElement = "sortiment_souvisejici_seznam";
      $modul->Akce = "seznam";
      $modul->Where = "(TSO.je_aktivni = 1) AND (TSO.je_publikovano_sortiment = 1) AND (TSO.datum_udalosti > NOW()) AND (TSO.id_sortiment IN (SELECT id_sortiment FROM vaz__sortiment__souvisejici_sortiment WHERE id_sortiment=" . $this->id_stranka . "))";
      $modul->OrderBy = "poradi_sortiment";
      $modul->OrderBySmer = "ASC";
      $modul->skupinaSeznam = array("obecne_informace", "sortiment_preklad");
      $modul->zaznamuNaStranku = 10;
      $modul->provedAkci();
      $this->pridejVystup($modul->XMLVystup);
      }
     *  */
}
