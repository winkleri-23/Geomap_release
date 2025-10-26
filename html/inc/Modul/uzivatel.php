<?php
class Modul__uzivatel extends ModulAbstract
{
	public function __construct()
	{
		$this->nactiModul("uzivatel");
	}

	public function AkceAktualizovat()
	{
		$this->jeVystup = false;
		$this->aktualizuj();
		$this->AktualizujLogin();
	}

	public function AkceVlozit()
	{
		$this->jeVystup = false;
		$this->aktualizuj();
		$this->AktualizujLogin();
	}

	private function AktualizujLogin()
	{
        Sql::get()->query("UPDATE sys_tab__uzivatel SET login_uzivatel = e_mail_uzivatel WHERE id_uzivatel = " . $this->IdZaznam);
		return false;
	}
}
