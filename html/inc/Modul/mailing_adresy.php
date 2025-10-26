<?php

class Modul__mailing_adresy extends ModulAbstract {

    public function __construct() {
        $this->nactiModul("mailing_adresy");
    }

    public function DokoncovaciCinnost() {
        if ($this->Akce == "vlozit") {
            $b = Func::vygenerujKod() . Func::vygenerujKod();
            $s = "UPDATE tab__mailing_adresy SET bezpecnostni_kod='" . $b . "' WHERE id_mailing_adresy=" . $this->IdZaznam . " LIMIT 1";
            Sql::get()->update($s);
        }
    }

}
