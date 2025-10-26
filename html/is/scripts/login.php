<?php
include '../autoload.php';
Func::zapisParametr('rezim','prezentace');

try {
    new Auth;
} catch(Exception $e) {
    Func::zapisCookie("zprava",$e->getMessage());
}

header("Location: " . (isset($_POST["callback"]) && !empty($_POST["callback"]) ? $_POST["callback"] : "/"));
