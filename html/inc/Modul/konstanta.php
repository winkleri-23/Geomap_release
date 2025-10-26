<?php
class Modul__konstanta extends ModulAbstract
{
	public function __construct()
	{
		$this->nactiModul("konstanta");
	}

	public function DokoncovaciCinnost()
	{
        if($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            $this->zaktualizujTextovouHodnotu();
        }
		return false;
	}
	
	public function zaktualizujTextovouHodnotu()
	{
        $html = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_konstanta = " . intval($this->IdZaznam));
        $text = Sql::get()->escape_string(strip_tags(preg_replace("/(\<br[ ]?\/\>|\<\/p\>)/", "\n", $html)));
        $q = "
        UPDATE tab__konstanta SET
            hodnota_text_konstanta = '" . $text . "'
        WHERE id_konstanta = " . $this->IdZaznam . "
        ";
        Sql::get()->query($q);
    }
}
