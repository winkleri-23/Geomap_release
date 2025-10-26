<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');

$data = array();
$t = '';
foreach ($_POST as $k => $v) {
    @$data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    @$data[$k] = Sql::get()->escape_string($v);
    if ($k == 't') {
        if (is_array($v)) {
            foreach ($v as $v_item) {
                $t.=',' . Sql::get()->escape_string($v_item);
            }
        }
    }
}
if ($t != '') {
    $t = substr($t, 1);
}
$b = Func::zpracujParametr($data, 'b', '', 'string_single');
$e = Func::zpracujParametr($data, 'e', '', 'string_single');
$a = Func::zpracujParametr($data, 'a', '', 'int_single');
$s = Func::zpracujParametr($data, 's', '', 'int_single');
//echo $t;
$zprava = '';
if ($b != '' && $e != '') {
    $sql = "SELECT id_mailing_adresy FROM tab__mailing_adresy WHERE nazev_mailing_adresy='" . $e . "' AND bezpecnostni_kod='" . $b . "' AND je_aktivni=1 LIMIT 1";
    //Func::Log("id:" . $sql);
    $id = Sql::get()->hodnota($sql);
    $s_all = "SELECT 
                    TTM.id_typ_mailing,
                    TTM.nazev_typ_mailing,
                    TTM.je_verejne_publikovany,
                    TMA.id_mailing_adresy,
                    TMA.nazev_mailing_adresy,
                    VMATM.id_mailing_adresy_typ_mailing,
                    TMA.je_povolene_zasilani_mailing_adresy
                FROM
                    tab__typ_mailing TTM
                        INNER  join tab__mailing_adresy TMA ON TMA.nazev_mailing_adresy='" . $e . "' AND TMA.je_aktivni=1 AND TMA.bezpecnostni_kod='" . $b . "'
                        LEFT JOIN vaz__mailing_adresy__typ_mailing VMATM ON VMATM.id_mailing_adresy = TMA.id_mailing_adresy AND VMATM.id_typ_mailing=TTM.id_typ_mailing
                WHERE
                    TTM.je_aktivni = 1;";

    $show_default = true;
    if ($s != 1 && $a == 1) {
        //mazeme souhlas
        $sql = "UPDATE tab__mailing_adresy SET je_povolene_zasilani_mailing_adresy = 0,datum_udeleni_souhlasu_mailing_adresy=NULL WHERE nazev_mailing_adresy='" . $e . "' AND bezpecnostni_kod='" . $b . "' AND je_aktivni=1 LIMIT 1";
        //Func::Log($sql);
        if (Sql::get()->update($sql)) {
            $zprava.='<p style="color:green;font-weight:bold;">Změny provedeny, souhlas se zasíláním informací byl odebrán!</p>';
        }
        //mazeme mailingy
        $sql = "DELETE FROM vaz__mailing_adresy__typ_mailing WHERE id_mailing_adresy IN (" . $id . ")";
        Sql::get()->update($sql);
    } else {
        switch ($a) {
            case 0:
                //default, zobrazíme co má přihlášené

                break;
            case 1:
                //ukladame zmeny
                if ($s == 1) {
                    //mazeme souhlas
                    $sql = "UPDATE tab__mailing_adresy SET je_povolene_zasilani_mailing_adresy = 1,datum_udeleni_souhlasu_mailing_adresy=NOW() WHERE nazev_mailing_adresy='" . $e . "' AND bezpecnostni_kod='" . $b . "' AND je_aktivni=1 LIMIT 1";
                    //Func::Log($sql);
                    if (Sql::get()->update($sql)) {
                        $zprava.='<p style="color:green;font-weight:bold;">Změny provedeny, souhlas se zasíláním informací byl uložen!</p>';
                    }
                }

                if (intval($id) > 0) {
                    //mazeme prirazeni
                    $sql = "DELETE FROM vaz__mailing_adresy__typ_mailing WHERE id_mailing_adresy IN (" . $id . ")";
                    Sql::get()->update($sql);
                    if ($t != '') {
                        //nastavime nova prirazeni
                        $sql = "INSERT INTO vaz__mailing_adresy__typ_mailing (id_mailing_adresy,id_typ_mailing) SELECT '" . $id . "',id_typ_mailing FROM tab__typ_mailing WHERE id_typ_mailing IN (" . $t . ")";
                        if (Sql::get()->update($sql)) {
                            $zprava .= '<p style="color:green;font-weight:bold;">Změny provedeny, seznam přihlášených newsletterů byl aktualizován!</p>';
                        } else {
                            $zprava .= '<p>Bohužel se nepodařilo ověřit Váš požadavek :-(<br/><br/>Je možné, že použitý odkaz je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny. <br/><br/>V případě problémů nás kontaktujte na emailu: <a href="mailto:info@okolotrebone.cz">info@okolotrebone.cz</a>. Děkujeme za pochopení.</p>';
                            $show_default = false;
                        }
                    } else {
                        $zprava .= '<p style="color:green;font-weight:bold;">Změny provedeny, všechny mailingy odhlášeny!</p>';
                    }
                } else {
                    $zprava .= '<p>Bohužel se nepodařilo ověřit Váš požadavek :-(<br/><br/>Je možné, že použitý odkaz je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny. <br/><br/>V případě problémů nás kontaktujte na emailu: <a href="mailto:info@okolotrebone.cz">info@okolotrebone.cz</a>. Děkujeme za pochopení.</p>';
                    $show_default = false;
                }
                break;
        }
    }
} else {
    $zprava = '<p>Bohužel se nepodařilo ověřit Váš požadavek :-(<br/><br/>Je možné, že použitý odkaz je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny. <br/><br/>V případě problémů nás kontaktujte na emailu: <a href="mailto:info@okolotrebone.cz">info@okolotrebone.cz</a>. Děkujeme za pochopení.</p>';
    $show_default = false;
}
if ($show_default) {
    $typy_html = '';

    $pole_typy = Sql::get()->pole($s_all);
    $je_povolene_zasilani_mailing_adresy = 0;
    foreach ($pole_typy as $typ) {
        if ($typ['je_povolene_zasilani_mailing_adresy'] == '1') {
            $je_povolene_zasilani_mailing_adresy = 1;
        }
        if ($typ['je_verejne_publikovany'] == '1' || intval($typ['id_mailing_adresy_typ_mailing']) > 0) {
            $typy_html.='<label for="typ_' . $typ['id_typ_mailing'] . '"><input' . (intval($typ['id_mailing_adresy_typ_mailing']) > 0 ? ' checked="checked"' : '') . ' name="t[]" id="typ_' . $typ['id_typ_mailing'] . '" type="checkbox" value="' . $typ['id_typ_mailing'] . '">' . $typ['nazev_typ_mailing'] . '</label><br/>';
        }
    }
    if ($typy_html == '') {
        $zprava.= '<p>Bohužel se nepodařilo ověřit Váš požadavek :-(<br/><br/>Je možné, že použitý odkaz je již expirovaný nebo již byl ověřen. Žádné změny nebyly provedeny. <br/><br/>V případě problémů nás kontaktujte na emailu: <a href="mailto:info@okolotrebone.cz">info@okolotrebone.cz</a>. Děkujeme za pochopení.</p>';
        $show_default = false;
    } else {
        $zprava.='<form action="/scripts/newsletter.php" method="get">'
                . '<p style="font-size:1.2em;"><strong>Souhlas se zasíláním informací</strong></p>'
                . '<div style="text-align:left;">'
                . '<label for="souhlas"><input' . (intval($je_povolene_zasilani_mailing_adresy) > 0 ? ' checked="checked"' : '') . ' name="s" id="souhlas" type="checkbox" value="1">souhlasím se zasílání informací z webu www.okolotrebone.cz (pouze mimořádné aktuality, cca 1-2x za rok)</label></div>'
                . '<p style="text-align:left;font-size:0.7em;"><em>Bez uděleného souhlasu vám nejsme schopni zasílat žádné aktuality. Odebráním souhlasu - tj. odškrtnutím a klikntím na tlačítko "Uložit změny" dojde zároveň k odhlášení všech přihlášených newsletterů.</em></p>';
        $zprava.='<p style="text-align:left;"><strong>Chcete dostávát informace z webu www.okolotrebone.cz častěji?</strong></p>'
                . '<p style="text-align:left;font-size:0.7em;"><em>Zaškrtněte newslettery, které chcete odebírat resp. odškrtněte ty, které odebírat nechcete, potvrďte tlačítkem "Uložit změny".</em></p>'
                . '<div style="text-align:left;">'
                . '<input type="hidden" name="e" value="' . $e . '"/>'
                . '<input type="hidden" name="b" value="' . $b . '"/>'
                . '<input type="hidden" name="a" value="1"/>'
                . '' . $typy_html . '<br/><input style="padding:4px 8px;background-color:green;color:white;font-size:1.2em;border-radius:5px;" type="submit" value="Uložit změny"/></div></form>';
    }
}
echo '<html><head><meta http-equiv="content-type" content="text/html; charset=utf-8" /><title>Aktualizace přihlášení/odhlášení newsletteru</title></head><body style="background-color:silver;"><div style="background-color:white;padding:30px;width:500px;min-height:300px;border:3px solid black;border-radius:10px;color:black;font-family:Verdana;font-size:20px;font-weight:100;text-align:center;margin:100px auto 0px auto;">' . $zprava . '</div><div style="padding:10px 30px;width:500px;min-height:30px;color:black;font-family:Verdana;font-size:20px;font-weight:100;text-align:right;margin:10px auto 0px auto;">Přejít na <a href="http://www.okolotrebone.cz" style="color:white;">www.okolotrebone.cz</a></div></body></html>';
