<?php

include '../autoload.php';

$chyba = array();

$data = $_POST;

// Ověření správného formátu
//if(!preg_match("/[A-Za-z \.\-]{1,50}/i", $data["jmeno"]))
if ($data["jmeno"] == "")
    $chyba[] = "jmeno";
//if(!preg_match("/[A-Za-z \.\-]{1,50}/i", $data["prijmeni"]))
if ($data["prijemni"] == "")
    $chyba[] = "prijmeni";
//if(!preg_match("/[A-Za-z \.\-]{1,50}/i", $data["telefonni_cislo"]))
if ($data["telefonni_cislo"] == "")
    $chyba[] = "telefonni_cislo";

// Nahrazení dat za bezpečné hodnoty pro SQL
foreach ($data as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
//0=malo dat,1=vlozeno,2=existuje, 3==registrace uzavrena, 4==kapacita prekrocena
if (count($chyba) == 0) {
    echo "<root error=\"0\" chyba=\"" . $chyba . "\"></root>";
} else {
    $hodnota = Sql::get()->hodnota("SELECT timestamp(date_sub(TTE.datum_konani, INTERVAL TTA.povoleni_rezervace_n_dni_predem_typ_aktivity DAY), TTA.hodina_zahajeni_rezervace) < NOW() as povoleni_registrace FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $data["id_termin_aktivity"]);
    $hodnota1 = Sql::get()->hodnota("SELECT timestamp(TTE.datum_uzavreni_rezervace,TTE.hodina_uzavreni_rezervace) < NOW() as ukonceni_registrace FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $data["id_termin_aktivity"]);

    if (intval($hodnota) == 1 && intval($hodnota1) == 0) {
        //je povolena registrace
        $hodnota = Sql::get()->hodnota("SELECT TTA.kapacita_typ_aktivity > count(id_ucastnik_aktivity) AS volna_kapacita FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE, tab__ucastnik_aktivity TUA WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $data["id_termin_aktivity"] . " AND TUA.id_termin_aktivity=" . $data["id_termin_aktivity"] . " AND TUA.je_aktivni=1 AND TUA.id_stav_ucast=1");

        if (intval($hodnota) == 1) {
            //kapacita dobra
            // data jsou v poradku, ověření unikátnosti dat
            $hodnota = Sql::get()->hodnota("SELECT COUNT(id_ucastnik_aktivity) FROM tab__ucastnik_aktivity WHERE id_stav_ucast= 1 AND je_aktivni = 1 AND id_termin_aktivity='" . $data["id_termin_aktivity"] . "' AND jmeno = '" . $data["jmeno"] . "' AND prijmeni='" . $data["prijmeni"] . "' AND telefonni_kontakt='" . $data["telefonni_cislo"] . "'");
            //echo intval($hodnota);
            //echo "SELECT COUNT(id_ucastnik_aktivity) FROM tab__ucastnik_aktivity WHERE id_stav_ucast= 1 AND je_aktivni = 1 AND id_termin_aktivity='".$data["id_termin_aktivity"]."' AND jmeno = '".$data["jmeno"]."' AND prijmeni='".$data["prijmeni"]."' AND telefonni_kontakt='".$data["telefonni_cislo"]."'";

            if (intval($hodnota) > 0) {
                echo "<root error=\"2\"></root>";
            } else {
                $q = "
        INSERT INTO tab__ucastnik_aktivity (
            id_termin_aktivity,
            jmeno,
            prijmeni,
            telefonni_kontakt,
            id_stav_ucast,
            datum_vlozeno
        ) VALUES (
            '" . $data["id_termin_aktivity"] . "',
            '" . $data["jmeno"] . "',
            '" . $data["prijmeni"] . "',
            '" . $data["telefonni_cislo"] . "',
            '1',
            NOW()
        )
        ";
                if (Sql::get()->query($q)) {
                    $id_ucastnik_aktivity = Sql::get()->insert_id;
                    //echo $id_ucastnik_aktivity;
                    echo "<root error=\"1\"></root>";
                }
            }
        } else {
            //kapacita prekrocena
            echo "<root error=\"4\"></root>";
        }
    } else {
        //registrace uzavrena
        echo "<root error=\"3\"></root>";
    }
}
//check


$id_termin_aktivity = $data["id_termin_aktivity"];

$hodnota = Sql::get()->hodnota("SELECT TTA.kapacita_typ_aktivity > count(id_ucastnik_aktivity) AS volna_kapacita FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE, tab__ucastnik_aktivity TUA WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TUA.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_stav_ucast=1");

if (intval($hodnota) == 1) {
    
} else {
    $q_all = "SELECT DATE_FORMAT(TTE.datum_konani,'%e.%c.%Y') as datum_konani, TTE.cas_konani,TTE.nazev_termin,TTA.kapacita_typ_aktivity, TTA.nazev_typ_aktivity, TTA.email_oznameni_typ_aktivity FROM tab__termin_aktivity TTE, tab__typ_aktivity TTA WHERE TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TTE.id_typ_aktivity=TTA.id_typ_aktivity";
    $q = "SELECT jmeno, prijmeni,telefonni_kontakt FROM `tab__ucastnik_aktivity` WHERE id_termin_aktivity =".$id_termin_aktivity." AND je_aktivni=1 AND id_stav_ucast=1 ORDER BY id_ucastnik_aktivity ASC";
    $vysledek = Sql::get()->query($q);
    $vysledek_all = Sql::get()->query($q_all);
    $zaznam = array();
    if ($vysledek_all) {
        while ($radek = $vysledek_all->fetch_array(MYSQLI_ASSOC)) {

            $datum_konani = $radek["datum_konani"];
            $cas_konani = $radek["cas_konani"];
            $nazev_termin = $radek["nazev_termin"];
            $nazev_typ_aktivity = $radek["nazev_typ_aktivity"];
            $kapacita_typ_aktivity = $radek["kapacita_typ_aktivity"];
            $email_oznameni_typ_aktivity = $radek["email_oznameni_typ_aktivity"];

            $m.="<p><strong>Typ:</strong>&#160;" . $nazev_typ_aktivity . "</p>";
            $m.="<p><strong>Téma:</strong>&#160;" . $nazev_termin . "</p>";
            $m.="<p><strong>Datum:</strong>&#160;" . $datum_konani . " (" . $cas_konani . ")</p>";
            $m.="<p><strong>Kapacita:</strong>&#160;" . $kapacita_typ_aktivity . "</p>";
        }
    }
    $m .= "<table border=\"1\" cellspacing=\"1\" cellpadding=\"5\"><caption>Přihlášení účastníci</caption><thead><tr><th>#</th><th>Jméno a Příjmení</th><th>Telefonní kontakt</th></tr></thead><tbody>";
    $it = 0;
    if ($vysledek) {
        while ($radek = $vysledek->fetch_array(MYSQLI_ASSOC)) {
            $it++;
            $jmeno = $radek["jmeno"];
            $prijmeni = $radek["prijmeni"];
            $telefonni_kontakt = $radek["telefonni_kontakt"];
            $m.= "<tr><td>" . $it . ".</td><td>" . $jmeno . " " . $prijmeni . "</td><td>" . $telefonni_kontakt . "</td></tr>";
        }
    }
    $m.="</tbody></table>";
    $od = Nastaveni::GET("MailFrom");
    $komu = $email_oznameni_typ_aktivity;
    $predmet = "Naplněna kapacita aktivity: " . $datum_konani . " (" . $cas_konani . ") téma:" . $nazev_termin . " (" . $nazev_typ_aktivity . ")";
    try {
        $mail = new Mail;
        $mail->setFrom($od)
                ->setTo($komu)
                ->setSubject($predmet)
                ->setBodyHtml($m)
                ->send();
    } catch (Exception $e) {
        
    }
}


