<?php
include "../autoload.php";
Func::zapisParametr("rezim", "prezentace");

if(isset($_POST["id"])) {
    $diskuze = new PrispevekDiskuze();
    $id = intval(Sql::get()->hodnota("SELECT id_prispevek_diskuze FROM tab__prispevek_diskuze WHERE je_aktivni = 1 AND je_zamitnuto_prispevek_diskuze = 0 AND id_prispevek_diskuze = " . intval($_POST["id"])));
    $rozdil = intval(Sql::get()->hodnota("SELECT rtr_prispevek_diskuze - ltr_prispevek_diskuze as rozdil FROM tab__prispevek_diskuze WHERE id_prispevek_diskuze = $id"));
    if($rozdil > 1) {
        if($diskuze->zamitni(intval($_POST["id"]), "")) {
            $navrat = "OK";
        } else {
            $navrat = "ERROR";
        }
    } else {
        if($diskuze->smaz($id, "") && $id > 0) {
            $navrat = "OK";
        } else {
            $navrat = "ERROR";
        }
    }
} else {
    $navrat = "ERROR";
}

header("Location: " . $_POST["callback"] . "?mode=discussion&id="
       . (intval($_POST["root"]) > 0 ? $_POST["root"] : $_POST["id"])
       . "&return=" . $navrat . "#discussion" . $_POST["id_tema_diskuze"]);
