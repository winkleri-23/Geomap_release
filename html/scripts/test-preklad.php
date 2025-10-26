<?php
include "../autoload.php";

$adresare = array("inc", "inc/Modul", "scripts");
$preklad = array();

foreach($adresare as $adresar)
{
    if($dir = opendir("../" . $adresar))
    {
        while(($soubor = readdir($dir)) !== false)
        {
            if(ereg("([a-zA-Z0-9\_\-]+)\.php", $soubor, $arrNazev))
            {
                $path = "../" . $adresar . "/" . $soubor;
                $fp = fopen($path, "rb");
                $data = fread($fp, filesize($path));
                if(preg_match_all("/Preklad\:\:get\(\)->translate\(\"([a-z0-9\-\_]+)\"/i", $data, $matches))
                {
                    $preklad = array_merge($preklad, $matches[1]);
                }
            }
        }
    }
}
$preklad = array_unique($preklad);
Func::promenna($preklad);
