<?php
include '../autoload.php';

$chyba = array();
$idUzivatel = -1;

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
if(!preg_match("/[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}/i", $data["e_mail_uzivatel"]))
    $chyba[] = "e_mail_uzivatel";

// Nahrazení dat za bezpečné hodnoty pro SQL
foreach($data as $k => $v) $data[$k] = Sql::get()->escape_string($v);

// Ověření unikátnosti e-mailu
$hodnota = Sql::get()->hodnota("SELECT COUNT(id_uzivatel) FROM sys_tab__uzivatel WHERE je_aktivni = 1 AND e_mail_uzivatel='".Sql::get()->escape_string($data["e_mail_uzivatel"])."'");
if(intval($hodnota) > 0) {
    $chyba[] = "e_mail_uzivatel";
    $chyba[] = "existujici_e_mail";
}

/*
 * REGISTRACE UŽIVATELE
 */

if(count($chyba) == 0) {
    $q = "
    INSERT INTO sys_tab__uzivatel (
        id_typ_uzivatel,
        nazev_uzivatel,
        jmeno_uzivatel,
        prijmeni_uzivatel,
        login_uzivatel,
        heslo_uzivatel,
        e_mail_uzivatel,
        je_overeno_e_mail_uzivatel,
        telefon_uzivatel,
        je_overeno_telefon_uzivatel,
        ulice_adresa_uzivatel,
        cislo_adresa_uzivatel,
        obec_adresa_uzivatel,
        cast_obce_adresa_uzivatel,
        psc_adresa_uzivatel,
        id_zeme_adresa_uzivatel,
        id_uzivatel_vlozeno,
        datum_vlozeno
    ) VALUES (
        2,
        '" . $data["nazev_uzivatel"] . "',
        '" . $data["jmeno_uzivatel"] . "',
        '" . $data["prijmeni_uzivatel"] . "',
        '" . $data["e_mail_uzivatel"] . "',
        '" . md5($data["heslo_uzivatel"]) . "',
        '" . $data["e_mail_uzivatel"] . "',
        '" . $data["je_overeno_e_mail_uzivatel"] . "',
        '" . $data["telefon_uzivatel"] . "',
        0,
        '" . $data["ulice_adresa_uzivatel"] . "',
        '" . $data["cislo_adresa_uzivatel"] . "',
        '" . $data["obec_adresa_uzivatel"] . "',
        '" . $data["cast_obce_adresa_uzivatel"] . "',
        '" . $data["psc_adresa_uzivatel"] . "',
        '" . $data["id_zeme_adresa_uzivatel"] . "'
        1,
        NOW()
    )
    ";
    if(Sql::get()->query($q)) {
        $idUzivatel = Sql::get()->insert_id;
        
        $verifikace = new VerifikaceEmailu();
        $verifikace->verifikuj($idUzivatel, $data["e_mail_uzivatel"]);
    }
}

$navrat = array(
    "chyba" => $chyba,
    "id_uzivatel" => $idUzivatel
);

$navrat["data"] = $data;
Func::zapisCookie("navrat", $navrat);
header("Location: " . $data["callback"]);
