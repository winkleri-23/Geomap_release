<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();

include "../inc/Classes/PHPExcel.php";
include "../inc/Classes/PHPExcel/Writer/Excel2007.php";

$data = array();
foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}

//foreach ($data as $k => $v)
//    Func::Log($k . ">" . $v);  


$intIds = '';
if (isset($data["id"])) {
    if ($data["id"] != "") {
        $intIds = ($data["id"]);
    }
}
$intIds_stav = '';
if (isset($data["id_stav"])) {
    if ($data["id_stav"] != "") {
        $intIds_stav = ($data["id_stav"]);
    }
}
$intIds_doprava = '';
if (isset($data["id_doprava"])) {
    if ($data["id_doprava"] != "") {
        $intIds_doprava = ($data["id_doprava"]);
    }
}
$pocet_dni = 0;
if (isset($data["pocet_dni"])) {
    if ($data["pocet_dni"] != "") {
        $pocet_dni = intval($data["pocet_dni"]);
    }
}

if ($Auth->idUzivatel > 0) {
//$json_result['result'] = "1";
//Func::Log("type:" . $type);
//Func::Log("page:" . $page);

    $je_admin = '1';
    if ($je_admin == '1') {
        $q_where = '';
        $q_where_sortiment = '';
        if ($intIds != '') {
            $q_where = " AND TOBP.id_sortiment IN (" . $intIds . ")";
            $q_where_sortiment = " AND TAK.id_sortiment_akreditace IN (" . $intIds . ")";
        }
        if ($intIds_stav != '') {
            $q_where .= " AND TOB.id_stav_objednavka IN (" . $intIds_stav . ")";
        }
        if ($intIds_doprava != '') {
            $q_where .= " AND TOB.id_sortiment_platba_dodavka IN (" . $intIds_doprava . ")";
        }
        if ($pocet_dni != 0) {
            $q_where .= " AND (DATEDIFF(NOW(),TOB.datum_vlozeno)>" . $pocet_dni . ")";
        }

        $q = "SELECT
                TOB.id_objednavka as id,
                DATE_FORMAT(TOB.datum_objednavka,'%d.%m.%Y') as datum,
                TOB.id_uzivatel,
                TOB.id_stav_objednavka,
                --STJV.hodnota_preklad_jazykova_varianta as stav,
                CASE TOB.id_stav_objednavka
                    WHEN '1' THEN
                        (SELECT 'vložená')
                    WHEN '2' THEN
                        (SELECT 'uhrazená')
                    WHEN '3' THEN
                        (SELECT 'storno')
                    WHEN '4' THEN
                        (SELECT 'uhraz./vyžád.')
                    WHEN '5' THEN
                        (SELECT 'uhraz./zasl.')
                    WHEN '6' THEN
                        (SELECT 'uhraz./vyzv.')    
                END as stav,
                TOB.vs_objednavka,
                TOB.id_sortiment_platba_dodavka,
                --TSOPD.nazev_sortiment_platba_dodavka as platba_dodavka,
                 CASE TOB.id_sortiment_platba_dodavka
                    WHEN '1' THEN
                      (SELECT 'převod/osob.')
                    WHEN '2' THEN
                      ( SELECT 'převod/pošt.' )
                    ELSE
                      ( SELECT 'dobírka' )
                  END as platba_dodavka,
                TOB.cena_kc_bez_dph_sortiment_platba_dodavka,
                TOB.cena_kc_s_dph_sortiment_platba_dodavka,
                TOB.sazba_dph_sortiment_platba_dodavka,
                TOB.cena_kc_bez_dph_sortiment_platba_dodavka_sleva,
                TOB.cena_kc_s_dph_sortiment_platba_dodavka_sleva,
                TOB.id_sortiment_slevovy_kod,
                TSL.nazev_sortiment_slevovy_kod,
                TOB.nazev_firma_objednavka,
                TOB.ic_firma_objednavka,
                TOB.dic_firma_objednavka,
                CONCAT(TOB.prijmeni_objednavka,' ',TOB.jmeno_objednavka) as jmeno_prijmeni,
                TOB.jmeno_objednavka,
                TOB.prijmeni_objednavka,
                TOB.e_mail_objednavka,
                TOB.telefon_objednavka,
                TOB.ulice_adresa_objednavka,
                TOB.cislo_adresa_objednavka,
                TOB.psc_adresa_objednavka,
                TOB.obec_adresa_objednavka,
                TOB.cast_obce_adresa_objednavka,
                TOB.ulice_dodaci_adresa_objednavka,
                TOB.cislo_dodaci_adresa_objednavka,
                TOB.obec_dodaci_adresa_objednavka,
                TOB.cast_obce_dodaci_adresa_objednavka,
                TOB.psc_dodaci_adresa_objednavka,
                TOB.cena_bez_dph_objednavka,
                TOB.cena_s_dph_objednavka,
                TOB.dph_objednavka,
                TOB.cena_s_dph_objednavka_sleva,
                TOB.poznamka_objednavka,
                TOB.uzivatelska_poznamka_objednavka,
                DATEDIFF(NOW(),TOB.datum_vlozeno)>3 as late,
                GROUP_CONCAT(CONCAT(TOBP.pocet_kusu_objednavka_polozka,' ks ',TOBP.nazev_objednavka_polozka,'BREAK')) as polozky

              FROM tab__objednavka TOB
                      LEFT JOIN cis__stav_objednavka CSO ON CSO.id_stav_objednavka=TOB.id_stav_objednavka
                      LEFT JOIN tab__sortiment_platba_dodavka TSOPD ON TSOPD.id_sortiment_platba_dodavka = TOB.id_sortiment_platba_dodavka
                      LEFT JOIN sys_tab__preklad STP ON STP.nazev_preklad=CSO.nazev_stav_objednavka AND STP.je_aktivni=1
                      LEFT JOIN sys_tab__preklad_jazykova_varianta STJV ON STJV.id_jazyk=1 AND STJV.id_preklad = STP.id_preklad AND STJV.je_aktivni=1
                      LEFT JOIN tab__sortiment_slevovy_kod TSL ON TSL.id_sortiment_slevovy_kod=TOB.id_sortiment_slevovy_kod
                      LEFT JOIN tab__objednavka_polozka TOBP ON TOBP.id_objednavka = TOB.id_objednavka AND TOBP.je_aktivni=1
                      WHERE TOB.je_aktivni=1 " . $q_where . "
              group by TOB.id_objednavka
              ORDER BY TOB.vs_objednavka ASC";

        //Func::Log($q);
        $excel = new PHPExcel;
        $excel->getProperties()->setCreator("http://www.okolotrebone.cz");
        $excel->getProperties()->setLastModifiedBy("");
        $excel->getProperties()->setTitle("Export objednávek");
        $excel->removeSheetByIndex(0);
        $columns = array("datum" => "R", "vs_objednavka" => "A", "stav" => "B", "platba_dodavka" => "S", "cena_s_dph_objednavka" => "F", "jmeno_prijmeni" => "C", "polozky" => "D", "e_mail_objednavka" => "I", "telefon_objednavka" => "J", "ulice_adresa_objednavka" => "K", "cislo_adresa_objednavka" => "L", "psc_adresa_objednavka" => "M", "obec_adresa_objednavka" => "N", "cast_obce_adresa_objednavka" => "O", "uzivatelska_poznamka_objednavka" => "G", "poznamka_objednavka" => "Q");
        $sheet = $excel->createSheet();
        $sheet->setTitle("Objednávky přehled");
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(13);
        $sheet->getColumnDimension('C')->setWidth(17);
        $sheet->getColumnDimension('D')->setWidth(45);

        $sheet->getColumnDimension('E')->setWidth(0);

        $sheet->getColumnDimension('G')->setWidth(40);

        $sheet->getColumnDimension('H')->setWidth(0);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(15);
        $sheet->getColumnDimension('K')->setWidth(25);
        $sheet->getColumnDimension('L')->setWidth(5);
        $sheet->getColumnDimension('N')->setWidth(25);
        $sheet->getColumnDimension('O')->setWidth(25);
        $sheet->getColumnDimension('P')->setWidth(30);
        $sheet->getColumnDimension('Q')->setWidth(30);
        $sheet->getColumnDimension('R')->setWidth(10);
        $sheet->getColumnDimension('S')->setWidth(15);
//$sheet->setCellValue("A1", "ID");

        $sheet->setCellValue("A1", "VS");
        $sheet->setCellValue("B1", "Stav");
        $sheet->setCellValue("S1", "Platba/dodávka");
        $sheet->setCellValue("F1", "Cena");

        $sheet->setCellValue("C1", "Jméno");
        $sheet->setCellValue("D1", "Položky");
        $sheet->setCellValue("I1", "E-mail");
        $sheet->setCellValue("J1", "Telefon");

        $sheet->setCellValue("K1", "Ulice");
        $sheet->setCellValue("L1", "Číslo");
        $sheet->setCellValue("M1", "PSČ");
        $sheet->setCellValue("N1", "Obec");
        $sheet->setCellValue("O1", "Část obce");
        $sheet->setCellValue("G1", "Poznámka uživatele");
        $sheet->setCellValue("Q1", "Poznámka interní");
        $sheet->setCellValue("R1", "Datum");

        $rows = Sql::get()->query($q);
        $i = 0;
        if ($rows) {

            while ($radek = $rows->fetch_array(MYSQLI_ASSOC)) {
                $i++;

                foreach ($columns as $key => $sl) {
                    //#dce6f1
                    if ($i % 2 == 0) {
                        $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                array(
                                    'fill' => array(
                                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                        'color' => array('rgb' => 'e8eff6')
                                    )
                                )
                        );
                    }
                    if ($key == 'polozky') {
                        $v = $radek['polozky'];
                        $objRichText = new PHPExcel_RichText();
                        $myArray = explode("BREAK,", $v);
                        $v = '';
                        $lineCount = 0;
                        foreach ($myArray as $arrItem) {
                            if ($lineCount > 0) {
                                $objRichText->createText("\n");
                            }
                            $myArrayIn = explode(" ks ", $arrItem);
                            $first = true;
                            foreach ($myArrayIn as $arrItemIn) {
                                if ($first) {
                                    $first = false;
                                    $objBold = $objRichText->createTextRun($arrItemIn . " ks ");
                                    $objBold->getFont()->setBold(true);
                                } else {
                                    $arrItemIn = str_replace("BREAK", "", $arrItemIn);
                                    $objRichText->createText($arrItemIn);
                                    $lineCount++;
                                }
                            }
                        }
                        //$v = str_replace("BREAK,", "\n", $v);
                        //$v = str_replace("BREAK", "", $v);

                        /*
                          $objRichText = new PHPExcel_RichText();
                          $objRichText->createText('This text is ');

                          $objBold = $objRichText->createTextRun('bold');
                          $objBold->getFont()->setBold(true);

                          $objRichText->createText(' within the cell.');

                          $objPHPExcel->getActiveSheet()->getCell('A18')->setValue($objRichText); */


                        $sheet->setCellValue($sl . ($i + 2), $objRichText);
                    } else {
                        $sheet->setCellValue($sl . ($i + 2), $radek[$key]);
                    }
                    $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    if ($key == 'uzivatelska_poznamka_objednavka' || $key == 'poznamka_objednavka' || $key == 'polozky') {
                        $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                        $sheet->getStyle($sl . ($i + 2))->getAlignment()->setWrapText(true);
                    } else if ($key == 'stav') {
                        switch ($radek['id_stav_objednavka']) {
//
                            case '1':
                                if ($radek['late'] == '1') {
                                    $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                            array(
                                                'fill' => array(
                                                    'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                    'color' => array('rgb' => 'FF0000')
                                                ),
                                                'font' => array(
                                                    'bold' => true,
                                                    'color' => array('rgb' => 'FFFFFF'),
                                                )
                                            )
                                    );
                                } else {
                                    $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                            array(
                                                'fill' => array(
                                                    'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                    'color' => array('rgb' => '104cbb')
                                                ),
                                                'font' => array(
                                                    'bold' => true,
                                                    'color' => array('rgb' => 'FFFFFF'),
                                                )
                                            )
                                    );
                                }
                                break;
                            case '2':
                                if ($radek['id_sortiment_platba_dodavka'] == '1') {
                                    $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                            array(
                                                'fill' => array(
                                                    'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                    'color' => array('rgb' => '008000')
                                                ),
                                                'font' => array(
                                                    'bold' => true,
                                                    'color' => array('rgb' => 'FFFFFF'),
                                                )
                                            )
                                    );
                                } else if ($radek['id_sortiment_platba_dodavka'] == '2') {
                                    $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                            array(
                                                'fill' => array(
                                                    'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                    'color' => array('rgb' => 'EB8500')
                                                ),
                                                'font' => array(
                                                    'bold' => true,
                                                    'color' => array('rgb' => 'FFFFFF'),
                                                )
                                            )
                                    );
                                }

                                break;
                            case '3':
                                $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                        array(
                                            'fill' => array(
                                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                'color' => array('rgb' => '909090')
                                            ),
                                            'font' => array(
                                                'bold' => true,
                                                'color' => array('rgb' => 'FFFFFF'),
                                            )
                                        )
                                );
                                break;
                            case '4':
                                $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                        array(
                                            'fill' => array(
                                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                'color' => array('rgb' => '8824E6')
                                            ),
                                            'font' => array(
                                                'bold' => true,
                                                'color' => array('rgb' => 'FFFFFF'),
                                            )
                                        )
                                );
                                break;
                            case '5':
                            case '6':
                                $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                        array(
                                            'fill' => array(
                                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                                'color' => array('rgb' => '195E01')
                                            ),
                                            'font' => array(
                                                'bold' => true,
                                                'color' => array('rgb' => 'FFFFFF'),
                                            )
                                        )
                                );
                                break;
                        }
                    } else if ($key == 'vs_objednavka') {
                        $sheet->getStyle($sl . ($i + 2))->applyFromArray(
                                array(
                                    'font' => array(
                                        'bold' => true,
                                        'size' => 14
                                    )
                                )
                        );
                    }
                }
            }
        }
        /*
          $sheet->setCellValue("D" . ($i + 4), "Součet");
          $sheet->setCellValue("E" . ($i + 4), "=SUM(E3:E" . (intval($i) + 2) . ")");

          $sheet->setCellValue("D" . ($i + 5), "Celkem záznamů");
          $sheet->setCellValue("E" . ($i + 5), "=COUNT(E3:E" . (intval($i) + 2) . ")");
         */
        foreach ($columns as $sl) {

            $sheet->getStyle($sl . 1)->getFont()->setBold(true);
            $sheet->getStyle($sl . 1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 4))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 5))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        }

        //sumace
        $q_cena = "SELECT
                TOB.id_stav_objednavka,
                TOB.id_sortiment_platba_dodavka,
		round(sum(TOBP.cena_celkem_s_dph_objednavka_polozka)-IFNULL(SUM(TOBP.sleva_s_dph_objednavka_polozka),0),2) as cena_s_dph_objednavka,
                 CASE TOB.id_sortiment_platba_dodavka
                    WHEN '1' THEN
                      (SELECT 'převod/osob.')
                    WHEN '2' THEN
                      ( SELECT 'převod/pošt.' )
                    ELSE
                      ( SELECT 'dobírka' )
                  END as platba_dodavka,
                STJV.hodnota_preklad_jazykova_varianta as stav,  
               COUNT(DISTINCT(TOB.id_objednavka)) as pocet

              FROM tab__objednavka_polozka TOBP
                      LEFT JOIN tab__objednavka TOB ON  TOB.id_objednavka =TOBP.id_objednavka AND TOB.je_aktivni=1
                      LEFT JOIN cis__stav_objednavka CSO ON CSO.id_stav_objednavka=TOB.id_stav_objednavka
                      LEFT JOIN tab__sortiment_platba_dodavka TSOPD ON TSOPD.id_sortiment_platba_dodavka = TOB.id_sortiment_platba_dodavka
                      LEFT JOIN sys_tab__preklad STP ON STP.nazev_preklad=CSO.nazev_stav_objednavka AND STP.je_aktivni=1
                      LEFT JOIN sys_tab__preklad_jazykova_varianta STJV ON STJV.id_jazyk=1 AND STJV.id_preklad = STP.id_preklad AND STJV.je_aktivni=1
                      LEFT JOIN tab__sortiment_slevovy_kod TSL ON TSL.id_sortiment_slevovy_kod=TOB.id_sortiment_slevovy_kod
                      
                      WHERE TOBP.je_aktivni=1 " . $q_where . "
              GROUP BY TOB.id_stav_objednavka
              ORDER BY TOB.id_stav_objednavka ASC";
        $columns = array("stav" => "A", "platba_dodavka" => "B", "cena_s_dph_objednavka" => "C", "pocet" => "D");
        $columns_1 = array("nazev_sortiment" => "F", "cena_s_dph_sortiment" => "G", "pocet" => "H");
        $sheet = $excel->createSheet();
        $sheet->setTitle("Sumarizace");
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('F')->setWidth(55);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(10);
        $sheet->setCellValue("A1", "Stav");
        $sheet->setCellValue("B1", "Platba/doprava");
        $sheet->setCellValue("C1", "Cena s DPH");
        $sheet->setCellValue("D1", "Počet obj.");
        $sheet->setCellValue("F1", "Sortiment");
        $sheet->setCellValue("G1", "Cena s DPH");
        $sheet->setCellValue("H1", "Počet sort.");

        $rows = Sql::get()->query($q_cena);
        $i = 0;
        if ($rows) {

            while ($radek = $rows->fetch_array(MYSQLI_ASSOC)) {
                $i++;
                foreach ($columns as $key => $sl) {
                    //Func::Log("column OK, sl:" . $sl . ",i:" . $i . ",key:" . $key . ",value:" . $radek[$key]);
                    $sheet->setCellValue($sl . ($i + 2), $radek[$key]);
                    $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }
            }
        }
        $sheet->setCellValue("B" . ($i + 4), "Součet");
        $sheet->setCellValue("C" . ($i + 4), "=SUM(C3:C" . (intval($i) + 2) . ")");
        $sheet->setCellValue("D" . ($i + 4), "=SUM(D3:D" . (intval($i) + 2) . ")");

        foreach ($columns as $sl) {

            $sheet->getStyle($sl . 1)->getFont()->setBold(true);
            $sheet->getStyle($sl . 1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 4))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 5))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        }

        $q_cena_sortiment = "SELECT
              	TOBP.id_sortiment,
                TSO.nazev_sortiment,
                round(sum(TOBP.cena_celkem_s_dph_objednavka_polozka)-IFNULL(SUM(TOBP.sleva_s_dph_objednavka_polozka),0),2) as cena_s_dph_sortiment,
                SUM(TOBP.pocet_kusu_objednavka_polozka) as pocet
              FROM tab__objednavka_polozka TOBP
                      LEFT JOIN tab__objednavka TOB ON  TOB.id_objednavka =TOBP.id_objednavka AND TOB.je_aktivni=1
                      LEFT JOIN cis__stav_objednavka CSO ON CSO.id_stav_objednavka=TOB.id_stav_objednavka
                      LEFT JOIN tab__sortiment_platba_dodavka TSOPD ON TSOPD.id_sortiment_platba_dodavka = TOB.id_sortiment_platba_dodavka
                      LEFT JOIN sys_tab__preklad STP ON STP.nazev_preklad=CSO.nazev_stav_objednavka AND STP.je_aktivni=1
                      LEFT JOIN sys_tab__preklad_jazykova_varianta STJV ON STJV.id_jazyk=1 AND STJV.id_preklad = STP.id_preklad AND STJV.je_aktivni=1
                      LEFT JOIN tab__sortiment_slevovy_kod TSL ON TSL.id_sortiment_slevovy_kod=TOB.id_sortiment_slevovy_kod
                      LEFT JOIN tab__sortiment TSO ON TSO.id_sortiment = TOBP.id_sortiment AND TSO.je_aktivni=1
                      
                      WHERE TOBP.je_aktivni=1 " . $q_where . "
              GROUP BY TOBP.id_sortiment
              ORDER BY TSO.nazev_sortiment ASC";
        $rows = Sql::get()->query($q_cena_sortiment);
        $i = 0;
        if ($rows) {

            while ($radek = $rows->fetch_array(MYSQLI_ASSOC)) {
                $i++;
                foreach ($columns_1 as $key => $sl) {
                    //Func::Log("column OK, sl:" . $sl . ",i:" . $i . ",key:" . $key . ",value:" . $radek[$key]);
                    $sheet->setCellValue($sl . ($i + 2), $radek[$key]);
                    if ($sl == "F") {
                        $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                    } else {
                        $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    }
                }
            }
        }
        $sheet->setCellValue("F" . ($i + 4), "Součet");
        $sheet->setCellValue("G" . ($i + 4), "=SUM(G3:G" . (intval($i) + 2) . ")");

        $sheet->setCellValue("H" . ($i + 4), "=SUM(H3:H" . (intval($i) + 2) . ")");

        foreach ($columns_1 as $sl) {

            $sheet->getStyle($sl . 1)->getFont()->setBold(true);
            $sheet->getStyle($sl . 1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 4))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 5))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        }

        //akreditace
        $q_cena = "SELECT 
                        STPJ.hodnota_preklad_jazykova_varianta as stav,
                        CONCAT(TAK.jmeno_akreditace,' ',TAK.prijmeni_akreditace) as jmeno_akreditace,
                        TAK.id_stav_akreditace,
                        TAK.e_mail_akreditace,
                        TAK.telefon_akreditace,
                        TAK.pocet_osob_akreditace,
                        TAK.nazev_medium_akreditace,
                        TAK.typ_media_jine_akreditace,
                         CASE TAK.je_spoluprace_v_minulosti
                            WHEN '1' THEN
                              (SELECT 'Ano')
                            ELSE
                              ( SELECT 'Ne' )
                          END as je_spoluprace_v_minulosti,
                        CASE TAK.je_dodani_clanku
                            WHEN '1' THEN
                              (SELECT 'Ano')
                            ELSE 
                              ( SELECT 'Ne' )
                          END as je_dodani_clanku,
                        TAK.datum_dodani_clanku,
                        TAK.uzivatelska_poznamka_akreditace,
                        TAK.id_sortiment_akreditace,
                        TSO.nazev_sortiment,
                        DATE_FORMAT(TSO.datum_udalosti, '%d.%m.%Y %T') as datum,
                        DATE_FORMAT(TAK.datum_vlozeno, '%d.%m.%Y %T') as datum_vlozeni,
                        group_CONCAT(CTM.nazev_typ_media) as typ_media,
                        TAK.poznamka_akreditace
                    FROM
                        tab__akreditace TAK
                            LEFT JOIN
                        tab__sortiment TSO ON TSO.id_sortiment = TAK.id_sortiment_akreditace
                            AND TSO.je_aktivni = 1
                            LEFT JOIN
                        tab__sortiment_preklad TSP ON TSP.id_sortiment = TSO.id_sortiment
                            AND TSP.id_jazyk = 1
                            AND TSP.je_aktivni = 1
                            LEFT JOIN 
                        vaz__akreditace__typ_media VATM ON VATM.id_akreditace=TAK.id_akreditace
                            LEFT JOIN 
                        cis__typ_media CTM ON CTM.id_typ_media=VATM.id_typ_media AND CTM.je_aktivni=1
                        LEFT JOIN cis__stav_akreditace CSA ON CSA.id_stav_akreditace=TAK.id_stav_akreditace
                        LEFT JOIN sys_tab__preklad STP ON STP.nazev_preklad=CSA.nazev_stav_akreditace
                        LEFT JOIN sys_tab__preklad_jazykova_varianta STPJ ON STPJ.id_preklad=STP.id_preklad AND STPJ.id_jazyk=1

                    WHERE TAK.je_aktivni=1" . $q_where_sortiment. " GROUP BY TAK.id_akreditace" ;
        Func::Log($q_cena);
        $columns = array("stav"=>"A","datum_vlozeni" => "O", "nazev_sortiment" => "B", "nazev_medium_akreditace" => "C", "jmeno_akreditace" => "D", "telefon_akreditace" => "E", "e_mail_akreditace" => "F", "pocet_osob_akreditace" => "G", "je_spoluprace_v_minulosti" => "H", "je_dodani_clanku" => "I", "datum_dodani_clanku" => "J", "uzivatelska_poznamka_akreditace" => "K", "typ_media" => "L", "typ_media_jine_akreditace" => "M");

        $sheet = $excel->createSheet();
        $sheet->setTitle("Akreditace");
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(15);
        $sheet->getColumnDimension('J')->setWidth(15);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(25);
        $sheet->getColumnDimension('M')->setWidth(15);
        $sheet->getColumnDimension('N')->setWidth(25);
        $sheet->getColumnDimension('O')->setWidth(25);
        $sheet->setCellValue("A1", "Stav");
        $sheet->setCellValue("O1", "Datum akr.");
        $sheet->setCellValue("B1", "Akce");
        $sheet->setCellValue("C1", "Médium");
        $sheet->setCellValue("D1", "Jméno");
        $sheet->setCellValue("E1", "Telefon");
        $sheet->setCellValue("F1", "E-mail");
        $sheet->setCellValue("G1", "Počet osob");
        $sheet->setCellValue("H1", "Spolupráce v min.?");
        $sheet->setCellValue("I1", "Dodání článku?");
        $sheet->setCellValue("J1", "Datum dodání");
        $sheet->setCellValue("K1", "Uživ. pozn.");
        $sheet->setCellValue("L1", "Typ média");
        $sheet->setCellValue("M1", "jiný typ");
        $sheet->setCellValue("N1", "Interní pozn.");

        $rows = Sql::get()->query($q_cena);
        $i = 0;
        if ($rows) {

            while ($radek = $rows->fetch_array(MYSQLI_ASSOC)) {
                $i++;
                foreach ($columns as $key => $sl) {
                    //Func::Log("column OK, sl:" . $sl . ",i:" . $i . ",key:" . $key . ",value:" . $radek[$key]);
                    $sheet->setCellValue($sl . ($i + 2), $radek[$key]);
                    $sheet->getStyle($sl . ($i + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }
            }
        }
        

        foreach ($columns as $sl) {

            $sheet->getStyle($sl . 1)->getFont()->setBold(true);
            $sheet->getStyle($sl . 1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 4))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($sl . ($i + 5))->getFont()->setBold(true);
            $sheet->getStyle($sl . ($i + 5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        }


        $excel->setActiveSheetIndex(0);

        $writer = new PHPExcel_Writer_Excel2007($excel);
        $name = Func::vygenerujKod();
        $writer->save("../exports/" . $name . ".xlsx");
        $json_result['result'] = "1";
        $json_result['file'] = "/exports/" . $name . ".xlsx";



//echo json_encode(Sql::get()->poleFullAllRows($q, $page, $total_pages, $count));
    }
} else {
    $json_result['result'] = "-1";
}
echo json_encode($json_result);
?>
