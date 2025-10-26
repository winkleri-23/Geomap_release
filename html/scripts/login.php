<?php
include '../autoload.php';
Func::zapisParametr('rezim','prezentace');

try {
    new Auth;
} catch(Exception $e) {
    Func::zapisCookie("zprava",$e->getMessage());
}

header("Location: " . (isset($_POST["c"]) && !empty($_POST["c"]) ? $_POST["c"] : "/"));
