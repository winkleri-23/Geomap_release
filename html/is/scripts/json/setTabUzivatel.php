<?php

header("Content-type: text/html;charset=utf-8");
include "../../autoload.php";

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
/* foreach ($data as $k => $v)
  Func::Log($k.">".$v);
 */



$id_zaznam = 0;
if (isset($data["id"])) {
    if ($data["id"] != "") {
        $id_zaznam = intval($data["id"]);
        if ($id_zaznam < 0) {
            $id_zaznam = 0;
        }
    }
}
$hodnota_zaznam = "";
if (isset($data["value"])) {
    if ($data["value"] != "") {
        $hodnota_zaznam = ($data["value"]);
    }
}

$nazev_uzivatel = "";
if (isset($data["nazev"])) {
    if ($data["nazev"] != "") {
        $nazev_uzivatel = ($data["nazev"]);
    }
}
$jmeno = "";
if (isset($data["jmeno"])) {
    if ($data["jmeno"] != "") {
        $jmeno = ($data["jmeno"]);
    }
}
$prijmeni = "";
if (isset($data["prijmeni"])) {
    if ($data["prijmeni"] != "") {
        $prijmeni = ($data["prijmeni"]);
    }
}
$login = "";
if (isset($data["login"])) {
    if ($data["login"] != "") {
        $login = ($data["login"]);
    }
}
$heslo = "";
if (isset($data["heslo"])) {
    if ($data["heslo"] != "") {
        $heslo = ($data["heslo"]);
    }
}
$email = "";
if (isset($data["email"])) {
    if ($data["email"] != "") {
        $email = ($data["email"]);
    }
}
$inicialy = "";
if (isset($data["inicialy"])) {
    if ($data["inicialy"] != "") {
        $inicialy = ($data["inicialy"]);
    }
}
$zpracovatel = "";
if (isset($data["zpracovatel"])) {
    if ($data["zpracovatel"] != "") {
        $zpracovatel = intval($data["zpracovatel"]);
        if ($zpracovatel < 0) {
            $zpracovatel = 0;
        }
    }
}
$uzivatel = "";
if (isset($data["uzivatel"])) {
    if ($data["uzivatel"] != "") {
        $uzivatel = intval($data["uzivatel"]);
        if ($uzivatel < 0) {
            $uzivatel = 0;
        }
    }
}
$spravce = "";
if (isset($data["spravce"])) {
    if ($data["spravce"] != "") {
        $spravce = intval($data["spravce"]);
        if ($spravce < 0) {
            $spravce = 0;
        }
    }
}

$oper = "";
if (isset($data["oper"])) {
    if ($data["oper"] != "") {
        $oper = ($data["oper"]);
    }
}


$zdrojova_entita_prefix = "STU";
$zdrojova_entita = "sys_tab__uzivatel";
$zdrojova_entita_id = "id_uzivatel";
$zdrojova_entita_nazev = "nazev_uzivatel";
$id_uzivatel = $Auth->idUzivatel;

if ($Auth->idUzivatel > 0 && $Auth->jePrihlasen()) {
    $je_admin = Security::checkSecurityByAdminId($Auth->idUzivatel);
    if ($je_admin == '1') {
        switch ($oper) {
            case "del":
                $q = "UPDATE " . $zdrojova_entita . " SET je_aktivni=0 WHERE " . $zdrojova_entita_id . " = " . $id_zaznam . " LIMIT 1";
                $hodnota = Sql::get()->update($q);
                $json_result['result'] = $hodnota;


                break;
            case "add":
                $q = "INSERT INTO
                         " . $zdrojova_entita . " (" . $zdrojova_entita_nazev . ",jmeno_uzivatel,prijmeni_uzivatel,login_uzivatel,heslo_uzivatel,e_mail_uzivatel,je_zpracovatel_overeni,je_aktivni,je_systemovy,telefon_uzivatel)
                    VALUES ('" . $nazev_uzivatel . "','" . $jmeno . "','" . $prijmeni . "','" . $login . "','" . $heslo . "','" . $email . "','" . $zpracovatel . "',1,0,'".$inicialy."')";

                $hodnota = Sql::get()->update($q);

                $hodnota_id = Sql::get()->insert_id;
                $q = "";
                if (($uzivatel == 1) && ($spravce == 1)) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $hodnota_id . ",1), (" . $hodnota_id . ",2)";
                } else if ($uzivatel == 1) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $hodnota_id . ",2)";
                } else if ($spravce == 1) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $hodnota_id . ",1)";
                }
                if ($q != '') {
                    $hodnotaRole = Sql::get()->update($q);
                }
                //Func::Log("add:" . $q."|hodnota:".$hodnota."|inserted id:".$hodnota_id);
                $json_result['result'] = $hodnota;
                $json_result['id'] = $hodnota_id;
                break;
            default:
                if ($heslo != '') {
                    $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET 
                            " . $zdrojova_entita_nazev . "='" . $nazev_uzivatel . "',
                            jmeno_uzivatel='" . $jmeno . "',
                            prijmeni_uzivatel='" . $prijmeni . "',
                            login_uzivatel='" . $login . "',
                            heslo_uzivatel='" . $heslo . "',
                            e_mail_uzivatel='" . $email . "',
                            telefon_uzivatel='" . $inicialy . "',
                            je_zpracovatel_overeni='" . $zpracovatel . "'
                            
                            
                        WHERE " . $zdrojova_entita_id . "=" . $id_zaznam . " AND je_aktivni=1 AND je_systemovy=0";
                } else {
                    $q = "UPDATE
                         " . $zdrojova_entita . "
                        SET 
                            " . $zdrojova_entita_nazev . "='" . $nazev_uzivatel . "',
                            jmeno_uzivatel='" . $jmeno . "',
                            prijmeni_uzivatel='" . $prijmeni . "',
                            login_uzivatel='" . $login . "',
                            e_mail_uzivatel='" . $email . "',
                            telefon_uzivatel='" . $inicialy . "',
                            je_zpracovatel_overeni='" . $zpracovatel . "'
                            
                            
                        WHERE " . $zdrojova_entita_id . "=" . $id_zaznam . " AND je_aktivni=1 AND je_systemovy=0";
                }
                //Func::Log("edit:" . $q);
                $hodnota = Sql::get()->update($q);

                $q = "DELETE FROM sys_vaz__uzivatel__role WHERE id_uzivatel=" . $id_zaznam;
                $hodnotaDel = Sql::get()->update($q);
                
                $q = "";
                if (($uzivatel == 1) && ($spravce == 1)) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $id_zaznam . ",1), (" . $id_zaznam . ",2)";
                } else if ($uzivatel == 1) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $id_zaznam . ",2)";
                } else if ($spravce == 1) {
                    $q = "INSERT INTO sys_vaz__uzivatel__role (id_uzivatel,id_role) VALUES (" . $id_zaznam . ",1)";
                }
                Func::Log($q);
                if ($q != '') {
                    $hodnotaRole = Sql::get()->update($q);
                }

                $json_result['result'] = $hodnota;
                break;
        }
        echo json_encode($json_result);
    } else {
        $json_result['result'] = "-1";
        echo json_encode($json_result);
    }
} else {
    $json_result['result'] = "-1";
    echo json_encode($json_result);
}
