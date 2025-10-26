<?php

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');

$data = array();

foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}

$Auth = new Auth;
$result = '';
if (intval($Auth->idUzivatel) > 0) {

    $id_objednavka = Func::zpracujParametr($data, 'id_objednavka', '', 'int_single');
    $co = Func::zpracujParametr($data, 'co', '', 'int_single');
    $stav = 2;
    if ($co == 1) {
        $stav = 2;
    } else if ($co == 2) {
        $stav = 3;
    } else if ($co == 3) {
        $stav = 0;
    }
    $zakaznik_dialogKomu = Func::zpracujParametr($data, 'zakaznik_dialogKomu', '', 'string_single');
    $zakaznik_dialogPredmet = Func::zpracujParametr($data, 'zakaznik_dialogPredmet', '', 'string_single');
    $zakaznik_dialogTelo = Func::zpracujParametr($data, 'zakaznik_dialogTelo', '', 'string_single');

    $distribuce_dialogKomu = Func::zpracujParametr($data, 'distribuce_dialogKomu', '', 'string_single');
    $distribuce_dialogPredmet = Func::zpracujParametr($data, 'distribuce_dialogPredmet', '', 'string_single');
    $distribuce_dialogTelo = Func::zpracujParametr($data, 'distribuce_dialogTelo', '', 'string_single');
    if (Nastaveni::DEBUG) {
        Func::Log("odeslat-mail.php, zakaznik_dialogKomu=" . $zakaznik_dialogKomu);
        $zakaznik_dialogKomu = "support@egsc.cz";

        Func::Log("odeslat-mail.php, distribuce_dialogKomu=" . $distribuce_dialogKomu);
        $distribuce_dialogKomu = "support@egsc.cz";
    }

    if ($zakaznik_dialogKomu != '' && $zakaznik_dialogPredmet != '' && $zakaznik_dialogTelo != '') {
        //mailujeme zakaznikovis
        //Func::Log("zakaznik_dialogTelo:" . $zakaznik_dialogTelo);
        try {
            $mail = new Mail;
            $mail->setFrom(Nastaveni::GET("EmailObjednavky"),  Nastaveni::GET("EmailObjednavkyName"))
                    ->setTo($zakaznik_dialogKomu)
                    ->setSubject($zakaznik_dialogPredmet)
                    ->setBodyHtml('<p>' . $zakaznik_dialogTelo . '</p>')
                    ->send();
            $result.='Zasláno bez problémů zákazníkovi na adresu: ' . $zakaznik_dialogKomu . ' ';
        } catch (Exception $e) {
            $result.='Problém při zasílání zákazníkovi na adresu: ' . $zakaznik_dialogKomu . ', chyba:' . $e->getMessage() . ' ';
        }
    }
    if ($distribuce_dialogKomu != '' && $distribuce_dialogPredmet != '' && $distribuce_dialogTelo != '') {
        //mailujeme zakaznikovi
        $stav = 4;

        $verifikace = new VerifikaceZaslaniSortimentu();
        $kod = $verifikace->odesli($distribuce_dialogKomu, $id_objednavka);
        $link = '<a href="http://' . $_SERVER["SERVER_NAME"] . '/scripts/potvrdit-sortiment.php?kod=' . $kod . '&id=' . $id_objednavka . '">http://' . $_SERVER["SERVER_NAME"] . '/scripts/potvrdit-sortiment.php?kod=' . $kod . '&id=' . $id_objednavka . '</a>';

        if ($kod != '') {
            $distribuce_dialogTelo = preg_replace("/%link%/", $link, $distribuce_dialogTelo);
        } else {
            $result.= "Bohužel nastal problém při generování odkazu pro ověření zaslání:-( ";
        }
        //Func::Log("distribuce_dialogTelo:" . $distribuce_dialogTelo);
        try {
            $mail = new Mail;
            $mail->setFrom(Nastaveni::GET("EmailObjednavky"), Nastaveni::GET("EmailObjednavkyName"))
                    ->setTo($distribuce_dialogKomu)
                    ->setSubject($distribuce_dialogPredmet)
                    ->setBodyHtml('<p>' . $distribuce_dialogTelo . '</p>')
                    ->send();
            $result.='Zasláno bez problémů distribuci na adresu: ' . $distribuce_dialogKomu . ' ';
        } catch (Exception $e) {
            $result.='Problém při zasílání distribuci na adresu: ' . $distribuce_dialogKomu . ', chyba:' . $e->getMessage() . ' ';
        }
    }
    if ($stav > 0) {
        try {
            Sql::get()->update("UPDATE tab__objednavka SET id_stav_objednavka=" . $stav . " WHERE id_objednavka=" . $id_objednavka);
            $result.='Nastavení stavu objednávky proběhlo bez problémů. ';
            if ($stav == 3) {
                $q = "SELECT 
                        id_sortiment,
                        pocet_kusu_objednavka_polozka 
                      FROM tab__objednavka_polozka WHERE id_objednavka=" . $id_objednavka;
                $pole_kosik = Sql::get()->pole($q);
                foreach ($pole_kosik as $kosik) {
                    Modul__objednavka::zmenitPocetSortimentu($kosik['id_sortiment'], $kosik['pocet_kusu_objednavka_polozka']);
                }
            }
        } catch (Exception $e) {
            $result.='Problém při nastavení stavu objednávky, zkontrolujte ho prosím, chyba:' . $e->getMessage();
        }
    }
    if ($co == 3 && $zakaznik_dialogKomu != '') {
        try {
            Objednavka::odeslatPotvrzeni($id_objednavka, $zakaznik_dialogKomu);
            $result.='Zasláno bez problémů zákazníkovi na adresu: ' . $zakaznik_dialogKomu . ' ';
        } catch (Exception $e) {
            $result.='Problém při zasílání zákazníkovi na adresu: ' . $zakaznik_dialogKomu . ', chyba:' . $e->getMessage() . ' ';
        }
    }
} else {
    $result.='CHYBNE_PARAMETRY';
}
echo $result;
