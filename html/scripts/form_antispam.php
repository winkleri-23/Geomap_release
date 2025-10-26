<?php
include '../autoload.php';

$as = Nastaveni::GET("antispam");

if (!empty($_GET['otazka']) && !empty($as[$_GET['otazka']])) {
    echo $as[$_GET['otazka']];
}
?>