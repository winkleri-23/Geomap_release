<?php

header("Content-type: text/xml;charset=utf-8");

$data = array();
foreach ($_POST as $k => $v)
    $data[$k] = ($v);
foreach ($_GET as $k => $v)
    $data[$k] = ($v);


$searchString = 0;
if (isset($data["ic"])) {
    if ($data["ic"] != "") {
        $searchString = intval($data["ic"]);
        if ($searchString < 0) {
            $searchString = 0;
        }
    }
}
$url = "http://wwwinfo.mfcr.cz/cgi-bin/ares/darv_std.cgi?ico=" . $searchString;
//echo $url;
if ($searchString > 0) {
    $handle = fopen($url, "r");
    if ($handle) {
        while (!feof($handle)) {
            $buffer = fgets($handle, 4096);
            echo $buffer;
        }
        fclose($handle);
    }
}
?>
