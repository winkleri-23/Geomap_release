<?php

class SMS {

    public $telefoniCislo = "";
    public $obsahSMSZprava = "";
    public $prijatoSMSZprava = "";
    private $login = "";
    private $password = "";
    private $urlAPI = "";
    private $klicoveSlovoRegexp = "";
    private $dorucenka = 0;

    public function __construct() {
        try {
            $login = Nastaveni::GET("smsLogin");
            $password = Nastaveni::GET("smsHeslo");
            $urlAPI = Nastaveni::GET("smsUrlApi");
            $klicoveSlovoRegexp = Nastaveni::GET("smsKlicoveSlovoPodminka");
            Func::zapisParametr('rezim', 'prezentace');
            $this->Auth = new Auth;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    private function setBaseUrl() {
        $cas = ("Ymd") . 'T' . date("His");
        $this->sul = Func::vygenerujKod();
        $url = $this->urlAPI . '?';
        $url .= 'login=' . urlencode($this->login);
        $url .= '&time=' . urlencode($cas);
        $url .= '&sul=' . $this->sul;
        $url .= '&auth=' . md5($this->password . $cas . $this->sul);
        return $url;
    }

    public function prijmoutSMS() {
        if (!empty($this->telefoniCislo) && !empty($this->obsahSMSZprava) && !empty($this->prijatoSMSZprava)) {
            preg_match("/^([0-9]{4})([0-9]{2})([0-9]{2})T([0-9]{2})([0-9]{2})([0-9]{2})?$/i", $this->prijatoSMSZprava, $matches);
            $casPrijato = $matches[1] . '-' . $matches[2] . '-' . $matches[3] . ' ' . $matches[4] . ':' . $matches[5] . ':' . $matches[6];

            $dotaz = "
            INSERT INTO tab__sms_zprava
            (
                id_typ_sms_zprava,
                kod_sms_zprava,
                telefonni_cislo_sms_zprava,
                obsah_sms_zprava,
                cislo_chyby_sms_zprava,
                datum_odeslani_sms_zprava,
                datum_vlozeno,
                je_aktivni
            )
            VALUES (
                1,
                '" . $smsId . "',
                '" . $this->telefoniCislo . "',
                '" . Sql::get()->escape_string($this->obsahSMSZprava) . "',
                '0',
                '" . $casPrijato . "',
                NOW(),
                1
            )";

            $vysledek = Sql::get()->query($dotaz);
            if ($vysledek) {
                echo 'OK';
            } else {
                throw new Exception("nelze odesla zapsat do db");
            }
        } else {
            throw new Exception("nelze prijmout sms bez cisla uzivatele");
        }
    }

    function odesliSMS() {
        if (empty($this->telefoniCislo) || empty($this->obsahSMSZprav)) {
            $urlOdesilaciSkript = $this->setBaseUrl();
            $urlOdesilaciSkript .= '&action=send_sms';
            $urlOdesilaciSkript .= '&number=' . urlencode($this->telefoniCislo);
            $urlOdesilaciSkript .= '&message=' . urlencode($this->obsahSMSZprava);
            $urlOdesilaciSkript .= '&delivery_report=' . $this->dorucenka;

            if ($xml = @fopen($urlOdesilaciSkript, "rb")) {
                $dostupne = true;
                $this->adresaXML = $urlOdesilaciSkript;
            } else {
                $dostupne = false;
                throw new Exception("nedostupny skript");
            }

            if ($dostupne) {
                $xmlParser = new DOMDocument("1.0", "UTF-8");

                try {
                    $xmlParser->loadXML($xml);
                    $itemList = $xmlParser->getElementsByTagName("result");
                    foreach ($itemList as $item) {
                        $err = Func::getElementValue($item, "err");
                        $smsId = Func::getElementValue($item, "sms_id");
                        $price = Func::getElementValue($item, "price");

                        $dotaz = "
                        INSERT INTO tab__sms_zprava
                        (
                            id_typ_sms_zprava,
                            kod_sms_zprava,
                            telefonni_cislo_sms_zprava,
                            obsah_sms_zprava,
                            cislo_chyby_sms_zprava,
                            id_uzivatel_vlozeno,
                            datum_vlozeno,
                            je_aktivni
                        )
                        VALUES
                        (
                            2,
                            '" . $smsId . "',
                            '" . $this->telefoniCislo . "',
                            '" . $this->obsahSMSZprava . " ',
                            '" . $err . "',
                            '" . $this->Auth->idUzivatel . "',
                            NOW(),
                            1
                        )";

                        if (Sql::get()->query($dotaz)) {
                            echo 'OK';
                        } else {
                            throw new Exception("nelze odesla zapsat do db");
                        }
                    }
                } catch (Exception $e) {
                    throw new Exception("chyba pri parsovani xml");
                }
            }
        } else {
            throw new Exception("nelze odeslat SMS bez cisla nebo obsahu");
        }
    }

}
