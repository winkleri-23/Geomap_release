<?php

abstract class ModulAbstract extends Modul {

    public function __construct($nazevModulu) {
        $this->nactiModul($nazevModulu);
    }

    public function provedAkci() {
        switch ($this->Akce) {
            case "seznam":
                $this->AkceSeznam();
                break;
            case "detail":
                $this->AkceDetail();
                break;
            case "editace":
                $this->AkceEditace();
                break;
            case "smazat":
                $this->AkceSmazat();
                break;
            case "aktualizovat":
                $this->AkceAktualizovat();
                break;
            case "vlozit":
                $this->AkceVlozit();
                break;
            case "export":
                $this->AkceExport();
                break;
        }
        $this->DokoncovaciCinnost();
    }

    public function AkceSeznam() {
        $this->jeVystup = true;
        $this->pridatStrankovani = true;
        //Func::promenna($this->pridatStrankovani);
        if (count($this->skupinaSeznam) == 0) {
            $this->skupinaSeznam = array("obecne_informace", "systemove_informace");
        }
        $this->vrat();
    }

    public function AkceExport() {
        $GLOBALS["XSL"] = "admin-export.xsl";
        $this->jeVystup = true;
        $this->pridatStrankovani = false;
        $this->zaznamuNaStranku = 1000;
        $this->vrat();
    }

    public function AkceDetail() {
        $this->jeVystup = true;
        $this->vrat();
    }

    public function AkceEditace() {
        $this->jeVystup = true;
        $this->vrat();
    }

    public function AkceAktualizovat() {
        $this->jeVystup = false;
        $this->aktualizuj();
    }

    public function AkceSmazat() {
        $this->jeVystup = false;
        $this->smaz();
    }

    public function AkceVlozit() {
        $this->jeVystup = false;
        $this->aktualizuj();
    }

    public function DokoncovaciCinnost() {
        return false;
    }

}
