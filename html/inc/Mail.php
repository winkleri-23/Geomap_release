<?php

require 'PHPMailerAutoload.php';

class Mail {

    private $from = "support@egsc.cz";
    private $fromName = "support@egsc.cz";
    private $to = array();
    private $bcc = array();
    private $subject = "";
    private $xml = "";
    private $xslText = "";
    private $xslHtml = "";
    private $bodyHtml = "";
    private $bodyText = "";
    private $PHPMailer;

    public function __construct() {
        $this->PHPMailer = new PHPMailer();
        $this->PHPMailer->Mailer = Nastaveni::GET("Mailer");
        if (Nastaveni::GET("Mailer") == "smtp") {
            $this->PHPMailer->SMTPAuth = false;
            $this->PHPMailer->SMTPDebug = true;
            $this->PHPMailer->PluginDir = "";
            $this->PHPMailer->Host = Nastaveni::GET("SMTPServer");
            $this->PHPMailer->Username = Nastaveni::GET("SMTPUser");
            $this->PHPMailer->Password = Nastaveni::GET("SMTPPassword");
        }
    }

    public function setXml($XMLDom) {
        $this->xml = $XMLDom;
        return $this;
    }

    public function setXsl($path, $typ) {
        if (file_exists("xsl/" . $path)) {
            if ($typ == "html")
                $this->xslHtml = $path;
            else
                $this->xslText = $path;

            try {
                $this->transformXML($typ);
            } catch (Exception $e) {
                throw new Exception($e->getMessage());
            }
        } else {
            throw new Exception(Preklad::get()->translate("php-error-cannot-find-transformation", array($typ)));
        }
        return $this;
    }

    public function setBodyText($text) {
        $this->bodyText = $text;
        return $this;
    }

    public function setBodyHtml($text) {
        $this->bodyHtml = $text;
        return $this;
    }

    public function setFrom($email, $name = false) {
        if (Func::checkEmail($email)) {
            $this->from = $email;
            $this->fromName = $name;
            $this->Sender = $email;
        } else {
            throw new Exception(Preklad::get()->translate("php-error-invalid-email", array($email, "To")));
        }
        return $this;
    }

    public function setTo($email) {
        //Func::Log("setTo:".$email);
        if (Func::checkEmail($email)) {
            $this->to[] = $email;
        } else {
            throw new Exception(Preklad::get()->translate("php-error-invalid-email", array($email, "From")));
        }
        return $this;
    }

    public function setBcc($email) {
        if (Func::checkEmail($email)) {
            $this->bcc[] = $email;
        } else {
            throw new Exception(Preklad::get()->translate("php-error-invalid-email", array($email, "From")));
        }
        return $this;
    }

    public function setSubject($subject) {
        $this->subject = $subject;
        return $this;
    }

    public function addAttachment($file_path) {
        $this->PHPMailer->AddAttachment($file_path);
        return $this;
    }

    public function send() {
        $this->PHPMailer->CharSet = "UTF-8";
        $this->PHPMailer->From = $this->from;
        $this->PHPMailer->Sender = $this->from;
        $this->PHPMailer->FromName = $this->fromName;
        $this->PHPMailer->Subject = $this->subject;

        if (strlen($this->bodyHtml) > 0) {
            $this->PHPMailer->ContentType = "text/html";
            $this->PHPMailer->Body = $this->bodyHtml;
            $this->PHPMailer->AltBody = $this->bodyText;
        } else {
            $this->PHPMailer->ContentType = "text/plain";
            $this->PHPMailer->Body = $this->bodyText;
        }

        foreach ($this->to as $to) {
            $this->PHPMailer->AddAddress($to);
        }
        foreach ($this->bcc as $bcc) {
            $this->PHPMailer->AddBCC($bcc);
        }

        if ($this->PHPMailer->Send()) {
            return true;
        } else {
            //throw new Exception(Preklad::get()->translateSimple("php-error-failed-to-send", array($this->PHPMailer->ErrorInfo)));
            Func::Log("exception while sending email");
            Func::Log($this->PHPMailer->ErrorInfo);
        }
    }

    private function transformXML($typ = "text") {
        if ($typ == "html")
            $xsl = $this->xslHtml;
        else
            $xsl = $this->xslText;

        try {
            $body = Func::transformujXML($this->xml, $xsl);
        } catch (Exception $e) {
            throw new Exception(Preklad::get()->translate("php-error-transformation", array($typ, $e->getMessage())));
        }

        if ($typ == "html")
            $this->setBodyHtml($body);
        else
            $this->setBodyText($body);

        return true;
    }

}
