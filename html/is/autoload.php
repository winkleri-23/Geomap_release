<?php
session_start();
$_STORE = array();
function __autoload($c) {
    $c = preg_replace("/__/", "/", $c);
    $file = $_SERVER['DOCUMENT_ROOT']."/inc/" . $c . ".php";
    if(file_exists($file)) {
        require_once $file;
    }
}
