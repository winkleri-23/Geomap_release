<?php

class Modul__clanek extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("clanek");
    }

    public function AkceSeznam() {
        $this->jeVystup = true;
        $this->pridatStrankovani = true;

        if (Func::overParametr("rezim", "prezentace")) {
            Func::zapisParametr("cislo_stranky_clanek", Func::prectiParametr("p"));
        }
        $this->vrat();
    }

    public function DokoncovaciCinnost() {
        if ($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            //$diskuze = new TemaDiskuze();
            //$diskuze->prirad($this->IdZaznam, "clanek");
            //Func::aktualizujCetnostKlicoveSlovo();
        } elseif ($this->Akce == "detail" && Func::overParametr("rezim", "prezentace")) {
            //$this->vratDiskuzi();
        }
    }

    private function vratDiskuzi() {
        $diskuze = new TemaDiskuze();
        $q = "SELECT id_tema_diskuze FROM tab__clanek WHERE id_clanek = " . $this->IdZaznam . " AND je_diskuze_clanek = 1";
        $idTemaDiskuze = intval(Sql::get()->hodnota($q));
        if ($idTemaDiskuze > 0) {
            $XML = $diskuze->vrat($idTemaDiskuze);
            $node = $this->XMLVystup->importNode($XML->firstChild, true);
            $this->XMLVystup->firstChild->firstChild->appendChild($node);
        }
    }

}
