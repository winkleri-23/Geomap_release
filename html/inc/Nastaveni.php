<?php
class Nastaveni {

	// označení, zda jde o debug verzi webu
	const DEBUG = false;
	const DEBUG_SQL = false;
	

	// nastavení specifická pro konkrétní web
	private static $Nastaveni = array
	(
	   
    array
		(
			"Server"                     => "geomap-web.egsc.cz",
			"DBUzivatel"                 => "c2_geomap_web",
			"DBHost"            	     =>	"localhost",
			"DBHeslo"                    => "tdejuufxfhWDRPTCQG_U7",
			"DBNazev"                    => "d2_geomap_web",
			"smsHeslo"                   => "heslo pro prihlaseni do sms systemu",
			"smsLogin"                   => "login pro prihlaseni do sms systemu",
			"smsUrlApi"                  => "http://api.smsbrana.cz/smsconnect/http.php",
			"smsKlicoveSlovoPodminka"    => "/^(DREAM )([0-9]{1,5})?$/i",
      "emailKontakt"               => "support@egsc.cz"
		),
        array (
			"Server"                     => "geomap.cz",
			"DBUzivatel"                 => "c2_geomap_web",
			"DBHost"            	     =>	"sql18.web4u.cz",
			"DBHeslo"                    => "tdejuufxfhWDRP",
			"DBNazev"                    => "d2_geomap_web",
			"smsHeslo"                   => "heslo pro prihlaseni do sms systemu",
			"smsLogin"                   => "login pro prihlaseni do sms systemu",
			"smsUrlApi"                  => "http://api.smsbrana.cz/smsconnect/http.php",
			"smsKlicoveSlovoPodminka"    => "/^(DREAM )([0-9]{1,5})?$/i",
      "emailKontakt"               => "support@egsc.cz"
		),
        
	);
	
	
	// obecná nastavení pro všechny weby (lze přenastavit pro konkrétní web)
	private static $ObecneNastaveni = array
	(
		"DBHost"            => "localhost",
		"CestaModul"        => "xml-modul",
		"CestaTransformace" => "xsl",
		"EmailObjednavky"   => "support@egsc.cz",
    "SMTPServer"        => "egsc-s01.egsc.cz",
		"EmailNewsletter" => "newsletter@obec-dvory.cz",
        "EmailNewsletterName" => "ČAKO",
        "Mailer"            => "mail", // smtp, mail
        "MailFrom"          => "no-reply@egsc.cz",
		"lang"              => "cs",
		"recaptcha_private" => "",
		"recaptcha_public"  => "",

	    // otazky a odpovedi pro antispam ochranu formulare - radsi odpovedi jen bez diakritiky   
        "antispam"          => array('Napište číslem kolik je 9+7?'      => '16', 
                                     'Napište slovem číslo 10:'          => 'deset', 
                                     'Napište slovem číslo 7:'           => 'sedm',
                                     'Napište číslem kolik je 8+5?'      => '13',
                                     'Napište co teče v řece?'           => 'voda',
                                     'Napište jaké je hlavní město ČR?'  => 'praha',
                                     'Napište číslem kolik je 7+7?'      => '14')            

	);
	
	
	static function GET($name)
	{
		$Server   = self::vratServer();
		$navrat   = false;
		$nalezeno = false;
		foreach(self::$Nastaveni as $n)
		{
			if($n["Server"] == $Server)
			{
				$nalezeno = true;
				if(array_key_exists($name, $n))
				{
					$navrat = $n[$name];
				}
				elseif(array_key_exists($name, self::$ObecneNastaveni))
				{
					$navrat = self::$ObecneNastaveni[$name];
				}
				else
				{
					$navrat = false;
				}
				break;
			}
		}
		
		if($nalezeno)
		{
			return $navrat;
		}
		else
		{
			throw new Exception("The page is not known! Check configuration file.");
		}
	}
	
	private static function vratServer()
	{
		$Server = $_SERVER["SERVER_NAME"];
		$Server = preg_replace("/([w]{3}\.)(.*)/","\\2",$Server);
		return $Server;
	}
}
