<?php
class UrlRewrite {
    private $redirectUrl;

    public function __construct()
    {
      if (isset($_SERVER["REDIRECT_URL"])){
          $this->redirectUrl = $_SERVER["REDIRECT_URL"];
        } else {
          $this->redirectUrl= "";
        }
        //Func::Log("this->redirectUrl:".$this->redirectUrl);

        if(preg_match("#^/admin/(.*)([/]?)#", $this->redirectUrl, $regs))
        {
            Func::zapisParametr("rezim","admin");
            
            if(preg_match("#^/admin/odhlaseni/$#", $this->redirectUrl, $regs))
            {
                Func::zapisParametr("logout","yes");
            }
            elseif(preg_match("#^/admin/zmena-hesla/$#", $this->redirectUrl, $regs))
            {
                Func::zapisParametr("zmenaHesla","1");
            }
            elseif(preg_match("#^/admin/([a-zA-Z0-9_\-]+)/$#", $this->redirectUrl, $regs))
            {
                Func::zapisParametr("modul",$regs[1]);
                Func::zapisParametr("akce","seznam");
            }
            elseif(preg_match("#^/admin/([a-zA-Z0-9_\-]+)/([a-z\_\-]+)/$#", $this->redirectUrl, $regs))
            {
                Func::zapisParametr("modul",$regs[1]);
                Func::zapisParametr("predfiltr",$regs[2]);
                Func::zapisParametr("akce","seznam");
            }
            elseif(preg_match("#^/admin/([a-zA-Z0-9_\-]+)/([\-]{0,1}[0-9]{1,10})/([a-zA-Z0-9_\-]+)/$#", $this->redirectUrl, $regs))
            {
                Func::zapisParametr("modul",$regs[1]);
                Func::zapisParametr("id_zaznam",$regs[2]);
                Func::zapisParametr("akce",$regs[3]);
            }
        }
        elseif(preg_match("#^/_exec/([a-z0-9\-\_]+)/([a-z0-9\-\_]+)/#",$this->redirectUrl, $regs))
        {
            Func::zapisParametr("rezim","formular");
            Func::zapisParametr("nazev",$regs[1]);
            Func::zapisParametr("akce",$regs[2]);
        }
        else
        {
            Func::zapisParametr("rezim","prezentace");
            
         
            if(strlen($this->redirectUrl)==0) {
                //Func::redir($this->redirectUrl . "/cs/");
                Func::zapisParametr("kod_jazyk","cs");
                Func::zapisParametr("nazev_pro_uri", "");
            }  elseif(preg_match('/^\/([a-z]{2})\/(.*\/)?$/',$this->redirectUrl, $matches)) {
                Func::zapisParametr("kod_jazyk",$matches[1]);
                @Func::zapisParametr("nazev_pro_uri", ($matches[2] == "" ? "" : "/" . $matches[2]));
                //Func::zapisParametr("nazev_pro_uri", "/");
            } elseif(preg_match('/^\/(.*\/)?$/',$this->redirectUrl, $matches)) {
                Func::zapisParametr("kod_jazyk","cs");
                Func::zapisParametr("nazev_pro_uri", ($matches[1] == "" ? "" : "/" . $matches[1]));
                
            } elseif(preg_match('/^.+\/$/',$this->redirectUrl)) {
                Func::redir("/cs" . $this->redirectUrl);
            } elseif(strlen($this->redirectUrl) > 0) {
                Func::redir($this->redirectUrl . "/");
            } else {
                Func::zapisParametr("nazev_pro_uri","");
            }
        }
    }
}
