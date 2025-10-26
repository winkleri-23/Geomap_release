<?php
header("Content-type: text/html;charset=utf-8");

include '../../autoload.php';

$chyba = array();

$data = $_POST;

$json_response = array();
// Nahrazení dat za bezpečné hodnoty pro SQL
foreach ($data as $k => $v)
    $data[$k] = Sql::get()->escape_string($v);

 $captcha = $data['token']; 
 
 $secret   = '6Ldk1_UkAAAAAJzFHvZ3mRwUf-uWC8Oqx9IF_4LC';
 $url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR'];
 if ($captcha!="") {
     $response = file_get_contents(
        $url
    );
    // use json_decode to extract json response
    $response = json_decode($response);
    $sluzba = $data['sluzba'];
    $email = $data['email'];
    $name = $data['name'];
    $phone = $data['phone'];
    $message = $data['message']; 
    $data_line = date("Y-m-d H:i:s"). " = služba: ".$sluzba.", jméno: ".$name.", email: ".$email.", telefon: ".$phone.", zpráva: ".$message.", IP:".$_SERVER['REMOTE_ADDR']."\n";
    $mail_line = date("d.m.Y H:i:s"). " = služba: ".$sluzba."\njméno: ".$name."\nemail: ".$email."\ntelefon: ".$phone."\nzpráva: ".str_replace('\n', '<br/>', $message)."\nIP:".$_SERVER['REMOTE_ADDR']."\n";
    if ($response->success === false) {
        $json_response['result']=0;
        $data_line="FALSE ".$data_line;
    } else {
        $json_response['result']=1;
        $data_line="OK ".$data_line;
        $json_response['email']=$email;
        $json_response['phone']=$phone;
         try {
            $mail = new Mail;
            $mail->setFrom("info@geomap.cz", "Geomap WEB poptávka")
                ->setTo("skvrna@geomap.cz")
                ->setSubject("Poptávka služby: ".$sluzba)
                ->setBodyHtml(nl2br($mail_line))
                ->send();
        } catch (Exception $e) {
            $json_response['result']=-1;
        }

    }
    $file = 'backup-requests-true-false-results.txt';
    file_put_contents($file, $data_line,FILE_APPEND);
    
} else {
    $json_response['result']=-1;
}
echo json_encode($json_response);
?>

