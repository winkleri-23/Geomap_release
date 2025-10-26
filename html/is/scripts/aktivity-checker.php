<?php
include '../autoload.php';

$q = "SELECT id_termin_aktivity FROM tab__termin_aktivity WHERE je_aktivni=1 AND je_zaslano_email=0 AND timestamp(datum_uzavreni_rezervace,hodina_uzavreni_rezervace) < NOW()";
$vysledek_seznam = Sql::get()->query($q);
if ($vysledek_seznam) {
    while ($radek_seznam = $vysledek_seznam->fetch_array(MYSQLI_ASSOC)) {

        $id_termin_aktivity = $radek_seznam["id_termin_aktivity"];
        $q_all = "SELECT DATE_FORMAT(TTE.datum_konani,'%e.%c.%Y') as datum_konani, TTE.cas_konani, TTA.kapacita_typ_aktivity, TTA.nazev_typ_aktivity, TTA.email_oznameni_typ_aktivity FROM tab__termin_aktivity TTE, tab__typ_aktivity TTA WHERE TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TTE.id_typ_aktivity=TTA.id_typ_aktivity AND TTE.je_aktivni=1";
        $q = "SELECT jmeno, prijmeni,telefonni_kontakt FROM `tab__ucastnik_aktivity` WHERE id_termin_aktivity =  ".$id_termin_aktivity." AND je_aktivni=1 AND id_stav_ucast=1 ORDER BY id_ucastnik_aktivity ASC";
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
                //$m.="<p><strong>Téma:</strong>&#160;" . $nazev_termin . "</p>";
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
        $predmet = "Uzavřeno přihlašování aktivity: " . $datum_konani . " (" . $cas_konani . ") téma:" . $nazev_termin . " (" . $nazev_typ_aktivity . ")";
        try {
            $mail = new Mail;
            $mail->setFrom($od)
                    ->setTo($komu)
                    ->setSubject($predmet)
                    ->setBodyHtml($m)
                    ->send();
        } catch (Exception $e) {
            
        }
        $query_update = "UPDATE tab__termin_aktivity SET je_zaslano_email=1 WHERE id_termin_aktivity=".$id_termin_aktivity;
        $hodnota_update = Sql::get()->hodnota($query_update);
    }
    
} else {
    echo "No such record";
}
?>
