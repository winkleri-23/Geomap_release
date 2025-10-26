<?

include '../autoload.php';
Func::zapisParametr('rezim', 'prezentace');

if (isset($_GET['id'])) {
    $Auth = new Auth;

    if ($Auth->idUzivatel > 0) {
        $id = intval($_GET['id']);
        try {
            $q = "SELECT id_stav_ucast FROM tab__ucastnik_aktivity WHERE id_ucastnik_aktivity = " . $id;
            $id_stav = intval(Sql::get()->hodnota($q));
            if ($id_stav == 1)
                $q = "UPDATE tab__ucastnik_aktivity SET id_stav_ucast=2, id_uzivatel_zmena = " . $Auth->idUzivatel . ", datum_zmena = NOW() WHERE id_ucastnik_aktivity = " . $id;
            else
                $q = "UPDATE tab__ucastnik_aktivity SET id_stav_ucast=1, id_uzivatel_zmena = " . $Auth->idUzivatel . ", datum_zmena = NOW() WHERE id_ucastnik_aktivity = " . $id;

            if (Sql::get()->query($q)) {

                $id_ucastnik_aktivity = $id;
                $hodnota = Sql::get()->hodnota("SELECT id_termin_aktivity FROM tab__ucastnik_aktivity WHERE id_ucastnik_aktivity=" . $id_ucastnik_aktivity);
                $id_termin_aktivity = intval($hodnota);

                $hodnota = Sql::get()->hodnota("SELECT TTA.kapacita_typ_aktivity > count(id_ucastnik_aktivity) AS volna_kapacita FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE, tab__ucastnik_aktivity TUA WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TUA.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_stav_ucast=1");
                //$coze="SELECT TTA.kapacita_typ_aktivity > count(id_ucastnik_aktivity) AS volna_kapacita FROM tab__typ_aktivity TTA, tab__termin_aktivity TTE, tab__ucastnik_aktivity TUA WHERE TTA.id_typ_aktivity=TTE.id_typ_aktivity AND TTE.je_aktivni=1 AND TTA.je_aktivni=1 AND TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_termin_aktivity=" . $id_termin_aktivity . " AND TUA.id_stav_ucast=1";
                if (intval($hodnota) == 1) {
                    
                } else {
                    $q_all = "SELECT DATE_FORMAT(TTE.datum_konani,'%e.%c.%Y') as datum_konani, TTE.cas_konani,TTE.nazev_termin,TTA.kapacita_typ_aktivity, TTA.nazev_typ_aktivity, TTA.email_oznameni_typ_aktivity FROM tab__termin_aktivity TTE, tab__typ_aktivity TTA WHERE TTE.id_termin_aktivity=" . $id_termin_aktivity . " AND TTE.id_typ_aktivity=TTA.id_typ_aktivity";
                    $q = "SELECT jmeno, prijmeni,telefonni_kontakt FROM `tab__ucastnik_aktivity` WHERE id_termin_aktivity IN  (SELECT `id_termin_aktivity` FROM tab__ucastnik_aktivity WHERE id_ucastnik_aktivity = " . $id_ucastnik_aktivity . ") AND je_aktivni=1 AND id_stav_ucast=1 ORDER BY id_ucastnik_aktivity ASC";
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
                //echo json_encode($coze);
                echo json_encode('OK');
            } else
                echo json_encode('Chyba_Vkladani');
        } catch (Exception $e) {
            echo json_encode($e->getMessage());
        }
    }
}