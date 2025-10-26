<?php
class Modul__objednavka extends ModulAbstract
{
    private $stav;
    private $stavDokonceno = 2;

	public function __construct()
	{
		$this->nactiModul("objednavka");
	}

    private function vratStav()
    {
        $stav = array();
        
        $arr = Sql::get()->pole("
        SELECT
            TOB.id_stav_objednavka as id,
            SUM(pocet_kusu_objednavka_polozka) as pocet,
            TOB.je_aktivni as aktivni
        FROM
            tab__objednavka TOB
            LEFT OUTER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
        WHERE
            TOB.id_objednavka = " . intval($this->IdZaznam) . "
        GROUP BY
            TOB.id_stav_objednavka,
            TOB.je_aktivni
        ", true);
        Func::Log("Vracim stav");
        $stav["id"] = intval($arr["id"]);
        $stav["pocet"] = intval($arr["pocet"]);
        $stav["aktivni"] = intval($arr["aktivni"]);
        $stav["sortiment"] = Sql::get()->pole("
        SELECT
            TOBPO.id_sortiment as id,
            TOBPO.pocet_kusu_objednavka_polozka as pocet
        FROM
            tab__objednavka_polozka TOBPO
        WHERE
            TOBPO.id_objednavka = " . intval($this->IdZaznam) . "
            AND TOBPO.je_aktivni = 1
        ");
        Func::Log(print_r($stav, true));
        return $stav;
    }
    
	public function AkceAktualizovat()
	{
        $this->stav = $this->vratStav();
		$this->jeVystup = false;
		$this->aktualizuj();
	}

	public function AkceSmazat()
	{
        $this->stav = $this->vratStav();
		$this->jeVystup = false;
		$this->smaz();
	}

	public function AkceVlozit()
	{
		$this->jeVystup = false;
		$this->aktualizuj();
        $this->stav = $this->vratStav();
	}

	public function DokoncovaciCinnost()
	{
        if($this->Akce == "aktualizovat" || $this->Akce == "vlozit" || $this->Akce == "smazat") {
            $this->prepocitejObjednavku();
            $this->odectiZbozi();
        }
		return false;
	}
	
	private function prepocitejObjednavku()
	{
        $polozky = Sql::get()->pole("
        SELECT
            TOBPO.id_objednavka_polozka,
            TSO.nazev_sortiment as nazev_objednavka_polozka,
            TSO.cena_bez_dph_sortiment as cena_bez_dph_objednavka_polozka,
            TSO.cena_s_dph_sortiment as cena_s_dph_objednavka_polozka,
            (TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment) as dph_objednavka_polozka,
            TOBPO.pocet_kusu_objednavka_polozka,
            (TSO.cena_bez_dph_sortiment * TOBPO.pocet_kusu_objednavka_polozka) as cena_celkem_bez_dph_objednavka_polozka,
            (TSO.cena_s_dph_sortiment * TOBPO.pocet_kusu_objednavka_polozka) as cena_celkem_s_dph_objednavka_polozka,
            ((TSO.cena_s_dph_sortiment - TSO.cena_bez_dph_sortiment) * TOBPO.pocet_kusu_objednavka_polozka) as celkem_dph_objednavka_polozka
        FROM
            tab__objednavka TOB
            INNER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
            INNER JOIN tab__sortiment TSO ON TSO.id_sortiment = TOBPO.id_sortiment AND TSO.je_aktivni = 1
        WHERE
            TOB.id_objednavka = " . intval($this->IdZaznam) . "
            AND TOBPO.je_aktivni = 1
        ");
        if(!is_array($polozky)) return false;

        foreach($polozky as $polozka) {
            $q = "UPDATE tab__objednavka_polozka SET ";
            foreach($polozka as $nazev => $hodnota) {
                if($nazev != "id_objednavka_polozka") {
                    $q .= "$nazev = '" . Sql::get()->escape_string($hodnota) . "', ";
                }
            }
            $q .= "je_aktivni = 1 WHERE id_objednavka_polozka = " . intval($polozka["id_objednavka_polozka"]);
            Sql::get()->query($q);
        }
        
        if(Sql::get()->multi_query("
        SELECT
            @bezDPH := SUM(TOBPO.cena_celkem_bez_dph_objednavka_polozka),
            @sDPH := SUM(TOBPO.cena_celkem_s_dph_objednavka_polozka),
            @DPH := SUM(TOBPO.celkem_dph_objednavka_polozka)
        FROM
            tab__objednavka TOB
            INNER JOIN tab__objednavka_polozka TOBPO ON TOBPO.id_objednavka = TOB.id_objednavka AND TOBPO.je_aktivni = 1
        WHERE
            TOB.id_objednavka = " . intval($this->IdZaznam) . ";

        UPDATE tab__objednavka SET
            cena_bez_dph_objednavka = @bezDPH,
            cena_s_dph_objednavka = @sDPH,
            dph_objednavka = @DPH
        WHERE id_objednavka = " . intval($this->IdZaznam) . ";
        ")) {
            do {
                if($result = Sql::get()->store_result()) $result->free();
            } while (Sql::get()->next_result());
        }
    }
    
    private function odectiZbozi()
    {
        $stavPred = $this->stav;
        $stavPo   = $this->vratStav();
        
        if($stavPo["aktivni"] == 0 && $stavPred["aktivni"] == 1) {
            // pricist stav pred
            foreach($stavPred["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), intval($sortiment["pocet"]));
            }
        } elseif($stavPred["id"] == $this->stavDokonceno && $stavPo["id"] != $this->stavDokonceno) {
            // pricist stav pred
            foreach($stavPred["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), intval($sortiment["pocet"]));
            }
        } elseif($stavPred["id"] != $this->stavDokonceno && $stavPo["id"] == $this->stavDokonceno) {
            // odecist stav po
            foreach($stavPo["sortiment"] as $sortiment) {
                $this->zmenitPocetSortimentu(intval($sortiment["id"]), (intval($sortiment["pocet"]) * -1));
            }
        } elseif($stavPred["id"] == $this->stavDokonceno && $stavPo["id"] == $this->stavDokonceno && $stavPred["pocet"] != $stavPo["pocet"]) {
            // porovnat pocet sortimentu a rozhodnout
            $arrSortiment = array();
            foreach($stavPred["sortiment"] as $sortiment) {
                $arrSortiment[intval($sortiment["id"])] = array("pred" => $sortiment["pocet"], "po" => 0);
            }
            foreach($stavPo["sortiment"] as $sortiment) {
                if(isset($arrSortiment[intval($sortiment["id"])])) {
                    $arrSortiment[intval($sortiment["id"])]["po"] = intval($sortiment["pocet"]);
                } else {
                    $arrSortiment[intval($sortiment["id"])] = array("pred" => 0, "po" => intval($sortiment["pocet"]));
                }
            }
            
            foreach($arrSortiment as $id => $pocet) {
                $this->zmenitPocetSortimentu($id, ($pocet["pred"] - $pocet["po"]));
            }
        }
    }
    
    private function zmenitPocetSortimentu($idSortiment, $zmena)
    {
        Func::Log("Zmena poctu - ID sortimentu: " . $idSortiment . "; zmena: " . $zmena);
        Sql::get()->query("
        UPDATE tab__sortiment SET
            pocet_kusu_sortiment = (pocet_kusu_sortiment" . (intval($zmena) > 0 ? "+" : "") . intval($zmena) . ")
        WHERE
            id_sortiment = " . $idSortiment . "
        ");
    }
}
