<?php
include '../autoload.php';

$chyba = array();
$idUzivatel = -1;

Func::zapisParametr("rezim", "prezentace");
$Auth = new Auth();

/*
 * OVĚŘENÍ PARAMETRŮ
 */

$data = $_POST;

// Ověření správného formátu
if(!preg_match("/(?=^.{6,}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Za-z]).*$/", $data["heslo_uzivatel"]))
    $chyba[] = "heslo_uzivatel";
if($data["heslo_uzivatel"] != $data["heslo2_uzivatel"])
    $chyba[] = "heslo2_uzivatel";
if(!preg_match("/[A-Za-z \.\-]{2,50}/i", $data["jmeno_uzivatel"]))
    $chyba[] = "jmeno_uzivatel";
if(!preg_match("/[A-Za-z \.\-]{2,50}/i", $data["prijmeni_uzivatel"]))
    $chyba[] = "prijmeni_uzivatel";
if(!preg_match("/[A-Za-z \.\-]{2,50}/i", $data["nazev_uzivatel"]))
    $chyba[] = "nazev_uzivatel";

// Nahrazení dat za bezpečné hodnoty pro SQL
foreach($data as $k => $v) $data[$k] = Sql::get()->escape_string($v);

// Ověření unikátnosti e-mailu
$hodnota = Sql::get()->hodnota("
SELECT  COUNT(id_uzivatel)
FROM    sys_tab__uzivatel
WHERE   je_aktivni = 1
        AND e_mail_uzivatel='" . Sql::get()->escape_string($data["e_mail_uzivatel"]) . "'
        AND id_uzivatel <> " . intval($Auth->idUzivatel) . "
");

/*
 * EDITACE UŽIVATELE
 */

if(count($chyba) == 0) {
    $q = "
    UPDATE sys_tab__uzivatel SET
        nazev_uzivatel = '" . $data["nazev_uzivatel"] . "',
        jmeno_uzivatel = '" . $data["jmeno_uzivatel"] . "',
        prijmeni_uzivatel = '" . $data["prijmeni_uzivatel"] . "',
        heslo_uzivatel = '" . md5($data["heslo_uzivatel"]) . "',
        telefon_uzivatel = '" . $data["telefon_uzivatel"] . "',
        je_overeno_telefon_uzivatel = 0,
        ulice_adresa_uzivatel = '" . $data["ulice_adresa_uzivatel"] . "',
        cislo_adresa_uzivatel = '" . $data["cislo_adresa_uzivatel"] . "',
        obec_adresa_uzivatel = '" . $data["obec_adresa_uzivatel"] . "',
        cast_obce_adresa_uzivatel = '" . $data["cast_obce_adresa_uzivatel"] . "',
        psc_adresa_uzivatel = '" . $data["psc_adresa_uzivatel"] . "',
        id_zeme_adresa_uzivatel = '" . $data["id_zeme_adresa_uzivatel"] . "',
        id_uzivatel_zmena = " . intval($Auth->idUzivatel) . ",
        datum_zmena = NOW()
    WHERE
        id_uzivatel = " . intval($Auth->idUzivatel) . "
    ";
    if(Sql::get()->query($q)) {
        if($data["e_mail_uzivatel"] != $aktualniEmail) {
            $verifikace = new VerifikaceEmailu();
            $verifikace->verifikuj($idUzivatel, $data["e_mail_uzivatel"]);
        }
    }
}

$navrat = array(
    "chyba" => $chyba,
    "id_uzivatel" => $Auth->idUzivatel
);

$navrat["data"] = $data;
Func::zapisCookie("navrat", $navrat);
header("Location: " . $data["callback"]);
