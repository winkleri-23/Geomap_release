<?php
include '../autoload.php';

// otazky a odpovedi
$as = Nastaveni::GET("antispam"); 

if (!empty($_POST['email']) && !empty($_POST['text']) 
    // spravny e-mail
    && preg_match('/^[-a-zA-Z0-9_.+]+@[-a-zA-Z0-9_.+]+\.[a-zA-Z0-9]{2,6}$/', $_POST['email'])
    // vyplneny antispam
    && !empty($_POST['as_otazka']) && !empty($as[$_POST['as_otazka']])
    && !empty($_POST['as']) && strtolower($_POST['as']) == $as[$_POST['as_otazka']]) {

    // sestaveni textu
    $email_body = $_POST['text'];
    $from       = $_POST['email'];
    $to         = Nastaveni::GET("emailKontakt"); //'mbp@mbpconsulting.cz'; //'vojtech.sir@adineo.cz';
    $subject    = 'Napište nám';

    try
    {
        $mail = new Mail;
        $mail->setFrom($from)
             ->setTo($to)
             ->setSubject($subject)
             ->setBodyText($email_body)
             ->send();
        header('Location: http://' . $_SERVER['SERVER_NAME'] . '/cs/about-us/?kontakt=ok');
        exit();
    }
    catch(Exception $e)
    {
        echo $e->getMessage();
    }
}
?>