<?php
class Modul__sortiment extends ModulAbstract
{
	public function __construct()
	{
		$this->nactiModul("sortiment");
	}

	public function DokoncovaciCinnost()
	{
        if($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            $diskuze = new TemaDiskuze();
            $diskuze->prirad($this->IdZaznam, "sortiment");
        } elseif($this->Akce == "detail" && Func::overParametr("rezim", "prezentace")) {
            $this->vratDiskuzi();
        }
	}

	private function vratDiskuzi()
	{
        $diskuze = new TemaDiskuze();
        $q = "SELECT id_tema_diskuze FROM tab__sortiment WHERE id_sortiment = " . $this->IdZaznam . " AND je_diskuze_sortiment = 1";
        $idTemaDiskuze = intval(Sql::get()->hodnota($q));
        if($idTemaDiskuze > 0) {
            $XML = $diskuze->vrat($idTemaDiskuze);
            $node = $this->XMLVystup->importNode($XML->firstChild, true);
            $this->XMLVystup->firstChild->firstChild->appendChild($node);
        }
    }
}
