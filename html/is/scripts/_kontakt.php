<?php
include '../autoload.php';

if (!empty($_POST['email']) && !empty($_POST['text']) && preg_match('/^[-a-zA-Z0-9_.+]+@[-a-zA-Z0-9_.+]+\.[a-zA-Z0-9]{2,6}$/', $_POST['email'])) {

    // sestaveni textu
    $email_body = $_POST['text'];
    $from       = $_POST['email'];
    $to         = 'mbp@mbpconsulting.cz';
    $subject    = 'Napište nám';

    try
    {
        $mail = new Mail;
        $mail->setFrom($from)
             ->setTo($to)
             ->setSubject($subject)
             ->setBodyText($email_body)
             ->send();
        header('Location: http://www.mbpconsulting.cz/cs/about-us/?kontakt=ok');
        exit();
    }
    catch(Exception $e)
    {
        echo $e->getMessage();
    }
}
?>