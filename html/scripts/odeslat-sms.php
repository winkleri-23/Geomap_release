<?php
header("Content-type: text/html;charset=utf-8");
require_once "../autoload.php";

$SMS = new SMS();
$SMS->telefoniCislo = '+420123456789';
$SMS->obsahSMSZprava = 'test zprava';
$SMS->odesliSMS();
