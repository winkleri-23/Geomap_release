<?php

class Cache {

    public $useCache = true;
    public $isContent = false;
    private $Ident;
    private $Auth;
    private $content;

    public function __construct() {
        try {
            $this->Auth = new Auth;

            if (count($_POST) > 0
                    || Func::prectiParametr("debug_xml_mode") === 1
                    || Func::prectiParametr("rezim") === "admin"
                    || strlen(Func::prectiParametr("w")) > 0
                    || Func::prectiParametr("rezim") === "formular"
                    || $this->Auth->idUzivatel > 0
                    || Func::prectiCookie("useCache") === "false"
                    || Func::prectiCookie("navrat") != false
                    || strlen(Func::prectiCookie("kodKosiku")) > 0
                    || Func::prectiParametr("useCache") === "false"
                    || strlen(Func::prectiCookie("zprava")) > 0) {
                $this->useCache = false;
            } else {
                $this->checkChange();
            }
        } catch (Exception $e) {
            $this->useCache = false;
        }
        $this->Ident = $_SERVER["REQUEST_URI"];
        
    }

    public function get() {
        if ($this->useCache === true) {
            $q = "SELECT obsah_cache FROM sys_tab__cache WHERE param_cache = '{$this->Ident}' LIMIT 1";
            $content = trim(Sql::get()->hodnota($q));
            if ($content && !empty($content)) {
                $this->content = $content;
                $this->isContent = true;
                return true;
            }
        }
        $this->isContent = false;
        return false;
    }

    public function set() {
        if ($this->useCache === true) {
            
            $this->content = trim(ob_get_contents());

            if (!empty($this->content)) {
                $content = preg_replace("#'#", "''", $this->content);
                $q = "DELETE FROM sys_tab__cache WHERE param_cache = '{$this->Ident}';";
                $qq = "INSERT INTO sys_tab__cache (datum_cache, param_cache, obsah_cache) VALUES (NOW(), '{$this->Ident}', '$content');";
                if (Sql::get()->query($q)) {
                    if (Sql::get()->query($qq)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public function clear() {
        $q = "TRUNCATE TABLE sys_tab__cache";
        if (Sql::get()->query($q)) {
            return true;
        }
        return false;
    }

    public function output() {
        if ($this->useCache === true && $this->isContent === true) {
            echo $this->content;
            return true;
        }
        return false;
    }

    private function checkChange() {
        $intDateFile = 0;
        $dirs = array("xsl", "xml-modul"); //,"xml-formular");
        foreach ($dirs as $dir) {
            $tmpIntDateFile = $this->checkChangeDir($dir);
            if ($intDateFile < $tmpIntDateFile) {
                $intDateFile = $tmpIntDateFile;
            }
        }
        $dateFile = date("Y-m-d H:i:s", $intDateFile);
        $pocet = intval(Sql::get()->hodnota("SELECT COUNT(id_cache) FROM sys_tab__cache WHERE datum_cache <= '" . $dateFile . "'"));
        if ($pocet > 0) {
            $this->clear();
        }
    }

    private function checkChangeDir($dir) {
        $intDateFile = 0;
        if ($dh = opendir($dir)) {
            while (($file = readdir($dh)) !== false) {
                if (is_file($dir . "/" . $file)) {
                    $tmpIntDateFile = filemtime($dir . "/" . $file);
                    if ($intDateFile < $tmpIntDateFile) {
                        $intDateFile = $tmpIntDateFile;
                    }
                }
            }
        }
        return $intDateFile;
    }

}
