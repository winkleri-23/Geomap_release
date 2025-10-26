<?php
header("Content-type: text/html;charset=utf-8");
require_once "../autoload.php";

$SMS = new SMS();
$SMS->telefoniCislo = $_GET['odesilatel'];
$SMS->obsahSMSZprava = $_GET['text'];
$SMS->prijatoSMSZprava = $_GET['cas'];    
$SMS->prijmoutSMS();
