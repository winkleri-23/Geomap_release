<?php

class Objednavka {

    private $Auth = false;
    public $pocetPolozek = 0;
    public $pocetKusu = 0;
    public $celkovaCenaBezDPH = 0;
    public $celkovaCenaSDPH = 0;
    public $kod = false;
    public $idUzivatel = 0;
    public $login = "";

    public function __construct() {
        $this->Auth = new Auth;

        if (intval($this->Auth->idUzivatel) == 0)
            throw new Exception();

        $this->idUzivatel = $this->Auth->idUzivatel;
        $this->login = $this->Auth->login;
    }

    public function overDataObjednavky($data) {
        $chyba = array();

        if (!preg_match("/.+/", $data["jmeno_uzivatel"]))
            $chyba[] = "jmeno_uzivatel";

        if (!preg_match("/.+/", $data["prijmeni_uzivatel"]))
            $chyba[] = "prijmeni_uzivatel";

        if (!preg_match("/([0-9]{8})?/", $data["ic_firma_uzivatel"]))
            $chyba[] = "ic_firma_uzivatel";

        if (!preg_match("/(CZ[0-9]{8})?/", $data["dic_firma_uzivatel"]))
            $chyba[] = "dic_firma_uzivatel";

        if (!preg_match("/.+/", $data["telefon_uzivatel"]))
            $chyba[] = "telefon_uzivatel";

        if (!preg_match("/.+/", $data["ulice_adresa_uzivatel"]))
            $chyba[] = "ulice_adresa_uzivatel";

        if (!preg_match("/.+/", $data["cislo_adresa_uzivatel"]))
            $chyba[] = "cislo_adresa_uzivatel";

        if (!preg_match("/[0-9]{3}[ ]?[0-9]{2}/", $data["psc_adresa_uzivatel"]))
            $chyba[] = "psc_adresa_uzivatel";

        if (!preg_match("/([0-9]{3}[ ]?[0-9]{2})?/", $data["psc_dodaci_adresa_objednavka"]))
            $chyba[] = "psc_dodaci_adresa_objednavka";

        if (intval($data["souhlas"]) == 0)
            $chyba[] = "souhlas";

        return $chyba;
    }

    public function vlozitObjednavku($data) {
        if (count($this->overDataObjednavky($data)) > 0)
            return false;

        $idJazyk = intval(Sql::get()->hodnota("
        SELECT
            id_jazyk
        FROM
            cis__jazyk
        WHERE
            kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'
        "));

        $datum = date("Y-m-d H:i:s");

        $q = "
        INSERT INTO tab__objednavka (
            id_jazyk, nazev_objednavka, datum_objednavka, id_uzivatel, id_stav_objednavka, nazev_firma_objednavka, ic_firma_objednavka,
            dic_firma_objednavka, jmeno_objednavka, prijmeni_objednavka, e_mail_objednavka, telefon_objednavka, ulice_adresa_objednavka,
            cislo_adresa_objednavka, psc_adresa_objednavka, obec_adresa_objednavka, cast_obce_adresa_objednavka, ulice_dodaci_adresa_objednavka,
            cislo_dodaci_adresa_objednavka, obec_dodaci_adresa_objednavka, cast_obce_dodaci_adresa_objednavka, psc_dodaci_adresa_objednavka,
            cena_bez_dph_objednavka, cena_s_dph_objednavka, dph_objednavka, uzivatelska_poznamka_objednavka, id_uzivatel_vlozeno, datum_vlozeno,
            je_aktivni, je_systemovy
        )
        SELECT
            $idJazyk,
            '$datum - " . Sql::get()->escape_string($data["prijmeni_uzivatel"] . ", " . $data["jmeno_uzivatel"] . " (" . $this->login . ")") . "',
            NOW(),
            " . intval($this->idUzivatel) . ",
            1,
            '" . Sql::get()->escape_string($data["nazev_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ic_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["dic_firma_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["jmeno_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["prijmeni_uzivatel"]) . "',
            '" . $this->login . "',
            '" . Sql::get()->escape_string($data["telefon_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ulice_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["cislo_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["psc_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["obec_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["cast_obce_adresa_uzivatel"]) . "',
            '" . Sql::get()->escape_string($data["ulice_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["cislo_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["psc_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["obec_dodaci_adresa_objednavka"]) . "',
            '" . Sql::get()->escape_string($data["cast_obce_dodaci_adresa_objednavka"]) . "',
            SUM(TSO.cena_bez_dph_sortiment*TKO.pocet_kusu_kosik),
            SUM(TSO.cena_s_dph_sortiment*TKO.pocet_kusu_kosik),
            SUM(TSO.cena_s_dph_sortiment*TKO.pocet_kusu_kosik)-SUM(TSO.cena_bez_dph_sortiment*TKO.pocet_kusu_kosik),
            '" . Sql::get()->escape_string($data["poznamka_objednavka"]) . "',
            " . $this->idUzivatel . ",
            NOW(),
            1,
            0
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
        WHERE
            TKO.id_uzivatel = " . $this->idUzivatel . "
        ";

        if (!Sql::get()->query($q))
            return false;

        $idObjednavka = intval(Sql::get()->insert_id);

        $q = "
        INSERT INTO tab__objednavka_polozka (
            id_objednavka,
            id_sortiment,
            nazev_objednavka_polozka,
            cena_bez_dph_objednavka_polozka,
            cena_s_dph_objednavka_polozka,
            dph_objednavka_polozka,
            cena_celkem_bez_dph_objednavka_polozka,
            cena_celkem_s_dph_objednavka_polozka,
            celkem_dph_objednavka_polozka,
            pocet_kusu_objednavka_polozka,
            id_uzivatel_vlozeno,
            datum_vlozeno,
            je_aktivni,
            je_systemovy
        )
        SELECT
            " . $idObjednavka . ",
            TSO.id_sortiment,
            TSO.nazev_sortiment,
            TSO.cena_bez_dph_sortiment,
            TSO.cena_s_dph_sortiment,
            TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment,
            TSO.cena_bez_dph_sortiment * TKO.pocet_kusu_kosik,
            TSO.cena_s_dph_sortiment * TKO.pocet_kusu_kosik,
            (TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment) * TKO.pocet_kusu_kosik,
            TKO.pocet_kusu_kosik,
            " . intval($this->idUzivatel) . ",
            NOW(),
            1,
            0
        FROM tab__sortiment TSO
        INNER JOIN tab__kosik TKO ON
            TKO.id_uzivatel = " . intval($this->idUzivatel) . "
            AND TKO.id_sortiment = TSO.id_sortiment
        WHERE
            TSO.je_aktivni = 1
            AND TKO.je_aktivni = 1
        ";

        if (!Sql::get()->query($q)) {
            Sql::get()->query("DELETE FROM tab__objednavka WHERE id_objednavka = $idObjednavka");
            return false;
        }
        return true;
    }

    public function odeslatPotvrzeni($data) {
        $idJazyk = intval(Sql::get()->hodnota("SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . Sql::get()->escape_string($data["kod_jazyk"]) . "'"));
        $predmet = strip_tags(Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'potvrzeni_objednavky_predmet'"));
        $telo = Sql::get()->hodnota("SELECT hodnota_konstanta FROM tab__konstanta WHERE id_jazyk = $idJazyk AND nazev_konstanta = 'potvrzeni_objednavky_text_mailu'");

        $souhrn = Sql::get()->pole("
        SELECT
            SUM(TKO.pocet_kusu_kosik) as pocet_kusu,
            SUM(TSO.cena_bez_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_bez_dph,
            SUM(TSO.cena_s_dph_sortiment*TKO.pocet_kusu_kosik) as celkova_cena_s_dph
        FROM
            tab__kosik TKO
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TKO.id_sortiment
        WHERE
            TKO.id_uzivatel = " . $this->idUzivatel, true);

        $polozky = Sql::get()->pole("
        SELECT
            TSO.id_sortiment as id,
            TSO.nazev_sortiment as nazev,
            TSO.cena_bez_dph_sortiment as cena_bez_dph,
            TSO.cena_s_dph_sortiment as cena_s_dph,
            TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment as dph,
            TSO.cena_bez_dph_sortiment * TKO.pocet_kusu_kosik as cena_celkem_bez_dph,
            TSO.cena_s_dph_sortiment * TKO.pocet_kusu_kosik as dena_celkem_s_dph,
            (TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment) * TKO.pocet_kusu_kosik as celkem_dph,
            TKO.pocet_kusu_kosik as pocet_kusu
        FROM tab__sortiment TSO
        INNER JOIN tab__kosik TKO ON
            TKO.id_uzivatel = " . intval($this->idUzivatel) . "
            AND TKO.id_sortiment = TSO.id_sortiment
        WHERE
            TSO.je_aktivni = 1
            AND TKO.je_aktivni = 1
        ");

        if (!is_array($polozky) || count($polozky) == 0)
            return false;

        $telo .= "<br /><br />";
        $telo .= "<table border=\"1\">";
        $telo .= "<tr>";
        $telo .= "<th>Sortiment</th>";
        $telo .= "<th>Cena bez DPH</th>";
        $telo .= "<th>Cena s DPH</th>";
        $telo .= "<th>DPH</th>";
        $telo .= "<th>Počet</th>";
        $telo .= "<th>Cena celkem bez DPH</th>";
        $telo .= "<th>Cena celkem s DPH</th>";
        $telo .= "<th>DPH celkem</th>";
        $telo .= "</tr>";
        foreach ($polozky as $polozka) {
            $telo .= "<tr>";
            $telo .= "<td>" . $polozka["nazev"] . "</th>";
            $telo .= "<td>" . $polozka["cena_bez_dph"] . "</th>";
            $telo .= "<td>" . $polozka["cena_s_dph"] . "</th>";
            $telo .= "<td>" . $polozka["dph"] . "</th>";
            $telo .= "<td>" . $polozka["pocet_kusu"] . "</th>";
            $telo .= "<td>" . $polozka["cena_celkem_bez_dph"] . "</th>";
            $telo .= "<td>" . $polozka["cena_celkem_s_dph"] . "</th>";
            $telo .= "<td>" . $polozka["celkem_dph"] . "</th>";
            $telo .= "</tr>";
        }
        $telo .= "<tr>";
        $telo .= "<th colspan='4'>Celkem: </th>";
        $telo .= "<th>" . $souhrn["pocet_kusu"] . "</th>";
        $telo .= "<th>" . $souhrn["celkova_cena_bez_dph"] . "</th>";
        $telo .= "<th>" . $souhrn["celkova_cena_s_dph"] . "</th>";
        $telo .= "<th>" . strval(intval($souhrn["celkova_cena_s_dph"]) - intval($souhrn["celkova_cena_bez_dph"])) . "</th>";
        $telo .= "</tr>";
        $telo .= "</table>";
        $telo .= "<br /><br />";
        $telo .= "<h3>Informace o objednateli: </h3>";
        $telo .= "<p><strong>Jméno:</strong> " . $data["jmeno_uzivatel"] . " " . $data["prijmeni_uzivatel"] . "</p>";
        $telo .= "<p><strong>Firma:</strong> " . $data["nazev_firma_uzivatel"] . "</p>";
        $telo .= "<p>IČ: " . $data["ic_firma_uzivatel"] . "</p>";
        $telo .= "<p>DIČ: " . $data["dic_firma_uzivatel"] . "</p>";
        $telo .= "<p><strong>Telefon:</strong> " . $data["telefon_uzivatel"] . "</p>";
        $telo .= "<p><strong>Fakturační adresa:</strong> " . $data["ulice_adresa_uzivatel"] . " " . $data["cislo_adresa_uzivatel"] . ", " . $data["psc_adresa_uzivatel"] . " " . $data["obec_adresa_uzivatel"] . " " . $data["cast_obce_adresa_uzivatel"] . "</p>";
        $telo .= "<p><strong>Dodací adresa:</strong> " . $data["ulice_dodaci_adresa_uzivatel"] . " " . $data["cislo_dodaci_adresa_uzivatel"] . ", " . $data["psc_dodaci_adresa_uzivatel"] . " " . $data["obec_dodaci_adresa_uzivatel"] . " " . $data["cast_obce_dodaci_adresa_uzivatel"] . "</p>";
        $html = $telo;
        $text = preg_replace("/<br[ ]\/>/", "\n", $telo);
        $text = preg_replace("/<\/p>/", "\n", $text);
        $text = strip_tags($text);

        $mail = new Mail();
        $result = $mail->setBodyText($text)
                ->setBodyHtml($html)
                ->setFrom(Nastaveni::GET("EmailObjednavky"))
                ->setTo($this->login)
                ->setSubject($predmet)
                ->send();
        return $result;
    }

    /*
      public function vratHTMLObjednavky($idObjednavka)
      {

      }
     */
}
