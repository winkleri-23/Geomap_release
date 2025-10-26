<?php
include '../autoload.php';
Func::zapisParametr('rezim','prezentace');

$Auth = new Auth;

if(isset($_POST['od'], $_POST['komu'], $_POST['predmet'], $_POST['telo']) && intval($Auth->idUzivatel) > 0)
{
    $od      = $_POST['od'];
    $komu    = $_POST['komu'];
    $predmet = $_POST['predmet'];
    $telo  = $_POST['telo'];
    
    try
    {
        $mail = new Mail;
        $mail->setFrom($od)
             ->setTo($komu)
             ->setSubject($predmet)
             ->setBodyText($telo)
             ->send();
        echo 'OK';
    }
    catch(Exception $e)
    {
        echo $e->getMessage();
    }
}
else
{
    echo 'CHYBNE_PARAMETRY';
}
