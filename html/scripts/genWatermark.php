<?php

header("Content-type: text/html;charset=utf-8");
include "../autoload.php";

Func::zapisParametr('rezim', 'prezentace');
$Auth = new Auth();
$json_result = array();


$data = array();
foreach ($_POST as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}
foreach ($_GET as $k => $v) {
    $data[$k] = Sql::get()->escape_string($v);
}


$id_zaznam = '';
if (isset($data["id"])) {
    if ($data["id"] != "") {
        $id_zaznam = ($data["id"]);
    }
}
$id_watermark = '';
if (isset($data["ids"])) {
    if ($data["ids"] != "") {
        $id_watermark = intval($data["ids"]);
    }
}

if (($Auth->idUzivatel > 0) && $id_zaznam > 0) {
    $je_admin = '1';
    if ($je_admin == '1') {

        if ($id_watermark >= 0) {
            //set priznak zaznam
            $q = "";

            if ($id_watermark > 0) {
                $q = "UPDATE tab__stranka SET id_vodoznak = '" . $id_watermark . "' WHERE id_stranka='" . $id_zaznam . "'";
            } else if ($id_watermark == 0) {
                $q = "UPDATE tab__stranka SET id_vodoznak = NULL WHERE id_stranka='" . $id_zaznam . "'";
            }
             //Func::Log("aplikujWatermark: query update:" . $q);
            Sql::get()->update($q);


            $q = "SELECT id_soubor_obrazek FROM vaz__stranka__soubor_obrazek WHERE id_stranka=" . $id_zaznam;
            $pole_souboru = Sql::get()->pole($q);
            if (Nastaveni::DEBUG) {
                Func::Log("aplikujWatermark: query:" . $q);
            }

            $nazevSouboruWatermark = Sql::get()->hodnota("SELECT filename_soubor FROM sys_tab__soubor WHERE id_soubor IN (SELECT id_soubor_vodoznak FROM tab__vodoznak WHERE id_vodoznak=" . $id_watermark . ")");
            $overlay_path = $_SERVER['DOCUMENT_ROOT'] . "/upload/soubor/original/" . $nazevSouboruWatermark;
            if (Nastaveni::DEBUG) {
                Func::Log("overlay_path:" . $overlay_path . ", file_exist:" . file_exists($overlay_path));
            }

            foreach ($pole_souboru as $soubor) {
                $id_soubor = $soubor['id_soubor_obrazek'];
                if (Nastaveni::DEBUG) {
                    Func::Log("aplikujWatermark: id_soubor:" . $id_soubor);
                }
                $nazevSouboru = Sql::get()->hodnota("SELECT filename_soubor FROM sys_tab__soubor WHERE id_soubor=" . $id_soubor);
                if ($id_watermark > 0) {
                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru)) {
                        //mame backup file
                        if (Nastaveni::DEBUG) {
                            Func::Log("backup file found: " . $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru);
                        }
                    } else {
                        if (Nastaveni::DEBUG) {
                            Func::Log("copy " . $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/original/" . $nazevSouboru . " na " . $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru);
                        }
                        copy($_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/original/" . $nazevSouboru, $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru);
                    }
                } else if ($id_watermark == 0) {
                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru)) {
                        //mame backup file
                        if (Nastaveni::DEBUG) {
                            Func::Log("backup file for recovery found: " . $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru);
                        }
                        copy($_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru, $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/original/" . $nazevSouboru);
                    }
                }
                //vzhuru na aplikaci

                if ($id_watermark > 0) {
                    $image_path = $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/_original/" . $nazevSouboru;
                    if (Nastaveni::DEBUG) {
                        Func::Log("image_path:" . $image_path . ", file_exist:" . file_exists($image_path));
                    }

                    $image_final_path = $_SERVER['DOCUMENT_ROOT'] . "/upload/obrazek/original/" . $nazevSouboru;
                    if (Nastaveni::DEBUG) {
                        Func::Log("image_path:" . $image_final_path . ", file_exist:" . file_exists($image_final_path));
                    }

                    $overlay = new Imagick($overlay_path);
                    $image = new Imagick($image_path);

                    $image->setImageColorspace($overlay->getImageColorspace());
                    $image->compositeImage($overlay, Imagick::COMPOSITE_DEFAULT, $image->getimagewidth() - $overlay->getimagewidth(), $image->getimageheight() - $overlay->getimageheight());
                    $image->writeImage($image_final_path); //replace original background

                    $overlay->destroy();
                    $image->destroy();
                }
                //recalculate nahled, zvetsena

                $soubor = new ModulSoubor('', '', $id_soubor, '', true);
                $soubor->aktualizujVodoznak();
            }
            $json_result['result'] = "1";
        }
    }
} else {
    $json_result['result'] = "-1";
}
echo json_encode($json_result);
?>
