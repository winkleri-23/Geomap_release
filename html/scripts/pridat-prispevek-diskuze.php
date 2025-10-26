<?php
include "../autoload.php";
Func::zapisParametr("rezim", "prezentace");

if(isset($_POST["id_tema_diskuze"], $_POST["nazev_prispevek_diskuze"], $_POST["obsah_prispevek_diskuze"])) {
    $diskuze = new PrispevekDiskuze($_POST["id_tema_diskuze"]);
    $id = intval($diskuze->vloz(intval($_POST["id_prispevek_diskuze_nadrizeny"]), $_POST["nazev_prispevek_diskuze"], $_POST["obsah_prispevek_diskuze"]));
    if($id > 0) {
        $navrat = "OK";
    } else {
        $navrat = "ERROR";
    }
} else {
    $navrat = "ERROR";
}

header("Location: " . $_POST["callback"] . "?mode=discussion&id="
       . (intval($_POST["root"]) > 0 ? $_POST["root"] : intval($_POST["id_prispevek_diskuze_nadrizeny"]))
       . "&return=" . $navrat . "#discussion" . $_POST["id_tema_diskuze"]);
