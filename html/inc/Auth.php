<?php

require "password.php";

class Auth {

    public $idUzivatel;
    public $nazevUzivatel;
    public $login;
    private $heslo;
    private $auth;
    private $auth_upload;
    private $cookie;
    private $lang;
    public $typUzivatele = 0;
    private $jePrihlasen = false;
    private $jeOpravnen = false;
    private $role = false;

    public function __construct($authRole = false) {
        $data = array();
        foreach ($_POST as $k => $v) {
            if (is_array($v)) {
                
            } else {
                $data[$k] = Sql::get()->escape_string($v);
            }
        }
        foreach ($_GET as $k => $v) {
            if (is_array($v)) {
                
            } else {
                $data[$k] = Sql::get()->escape_string($v);
            }
        }

        if (isset($data["authPrihlasit"])) {
            if (Nastaveni::DEBUG) {
                @Func::Log("Auth.php prihlasit: authLogin:" . $data["authLogin"] . ", authHeslo:" . $data["authHeslo"] . ",authHash:" . $data["authHash"]);
            }
            @$this->prihlasit($data["authLogin"], $data["authHeslo"], $data["authHash"]);
        }
        //elseif(array_key_exists("uzivatel", $_COOKIE))
        elseif (isset($_SESSION) && array_key_exists("uzivatel", $_SESSION)) {
            $this->vratUzivateleCookie();
        }

        if ($this->jePrihlasen == true) {
            $this->aktualizujAuth();
            $this->aktualizujCookie();
        } else {
            $uzivatel = Func::prectiCookie("uzivatel");
            if ($uzivatel!=false && $uzivatel["auth"] != '') {
                //Func::Log("Auth.php POZOR uzivatel z cookie, login:" . $uzivatel["login"] . ", auth:" . $uzivatel["auth"] . ", id_uzivatel:" . $uzivatel["id_uzivatel"] . ", nazev_uzivatel:" . $uzivatel["nazev_uzivatel"] . ", id_typ_uzivatel:" . $uzivatel["id_typ_uzivatel"]);
            }
        }

        if (isset($data["authZmenaHesla"])) {
            if ($data["authZmenaHesla"] == 1) {
                $this->zmenaHesla($data["authHeslo_stare"], $data["authHeslo_nove1"], $data["authHeslo_nove2"]);
            }
        }

        if (Func::overParametr("logout", "yes")) {
            $this->odhlasit();
            $this->aktualizujCookie();
        }

        $this->overOpravneni($authRole);
    }

    public function prihlasit($authLogin = false, $authHeslo = false, $authHash = false) {
        global $prihlaseniProbehlo;
        global $LANG;
        if (Nastaveni::DEBUG) {
            Func::Log("Auth prihlasit() this-login:" . $this->login);
            Func::Log("Auth prihlasit() this-heslo:" . $this->heslo);
        }
        if (!isset($prihlaseniProbehlo) || $prihlaseniProbehlo === false) {
            $prihlaseniProbehlo = true;
            if ($authLogin) {
                $this->login = $authLogin;

                if ($authHeslo) {
                    //$this->heslo = md5($authHeslo);
                    $this->heslo = $authHeslo;
                } elseif ($authHash) {
                    $this->heslo = $authHash;
                } else {

                    throw new Exception(Preklad::get()->translate("php-bad-password-try-again"), 401);
                }
            } else {

                throw new Exception(Preklad::get()->translate("php-bad-password-try-again"), 401);
            }

            if (Nastaveni::DEBUG) {
                Func::Log("Auth prihlasit() ready to check");
                Func::Log("Auth prihlasit() this-login:" . $this->login);
                Func::Log("Auth prihlasit() this-heslo:" . $this->heslo);
            }
            $this->typUzivatele = $this->overPrihlasovaciUdaje($this->login, $this->heslo);
            if ($this->typUzivatele == 1) {
                $this->jePrihlasen = true;
                $this->aktualizujAuth();
                Func::redir($_SERVER["REDIRECT_URL"]);
            } elseif ($this->typUzivatele == 2 && Func::overParametr("rezim", "prezentace")) {
                $this->jePrihlasen = true;
                $this->aktualizujAuth();
                Func::redir($_SERVER["REDIRECT_URL"]);
            } elseif ($this->typUzivatele == 0) {
                throw new Exception(Preklad::get()->translate("php-bad-password-try-again"), 401);
            } else {
                throw new Exception(Preklad::get()->translate("php-invalid-log-in"), 401);
            }


            if ($this->jePrihlasen) {
                if (strlen(Func::prectiParametr("callback")) > 0) {
                    Func::redir(Func::prectiParametr("callback"));
                    Func::zapisParametr('callback', Func::prectiParametr("callback"));
                }
            }
        }
    }

    private function odhlasit() {
        $this->login = null;
        $this->heslo = null;
        $this->auth = null;
        $this->cookie = null;
        $this->idUzivatel = null;

        $this->typUzivatele = 0;
        $this->jePrihlasen = false;
        $this->jeOpravnen = false;
        $this->role = false;
        if (Func::overParametr("rezim", "admin")) {
            Func::redir("/admin/");
        } else {
            $uri = $_SERVER["REDIRECT_URL"];
            $arrUri = preg_split("/\?/", $uri);
            $uri = empty($arrUri[0]) ? "/" : $uri;
            Func::redir($uri);
        }
    }

    private function overPrihlasovaciUdaje($authLogin, $authHeslo) {


        $q = "SELECT heslo_uzivatel FROM sys_tab__uzivatel WHERE login_uzivatel = '%s' AND je_aktivni = 1";
        $q = sprintf($q, $authLogin);
        if (Nastaveni::DEBUG) {
            Func::Log("Auth overPrihlasovaciUdaje query verifikace:" . $q);
        }
        $hash = Sql::get()->hodnota($q);
        $verifikace = password_verify($authHeslo, $hash);
        if (Nastaveni::DEBUG) {
            Func::Log("Auth overPrihlasovaciUdaje verifikace:" . $verifikace . ", hash:" . $hash);
        }
        if ($verifikace == '1') {
            $q = "SELECT SUZ.id_typ_uzivatel, SUZ.id_uzivatel, SUZ.nazev_uzivatel, CJA.kod_jazyk, SUZ.je_overeno_e_mail_uzivatel FROM sys_tab__uzivatel SUZ LEFT OUTER JOIN cis__jazyk CJA ON CJA.id_jazyk = SUZ.id_jazyk WHERE SUZ.login_uzivatel = '%s' AND SUZ.je_aktivni = 1";
            $q = sprintf($q, $authLogin);

            $Vysledek = Sql::get()->pole($q, true);
            if (is_array($Vysledek) && count($Vysledek) > 0) {
                if (intval($Vysledek["je_overeno_e_mail_uzivatel"]) == 0) {
                    $zprava = Preklad::get()->translate("php-non-verify-email");
                    throw new Exception($zprava, 401);
                } else {
                    $idTyp = intval($Vysledek["id_typ_uzivatel"]);
                    $this->idUzivatel = intval($Vysledek["id_uzivatel"]);
                    $this->nazevUzivatel = strval($Vysledek["nazev_uzivatel"]);
                    $this->lang = Preklad::get()->setLang($Vysledek["kod_jazyk"]);
                    $a = $this->vratNovyAuth();
                    $this->auth = $a;
                    $auth_upload = $this->vratNovyAuth();
                    $this->auth_upload = $auth_upload;
                    $q = "UPDATE sys_tab__uzivatel SET datum_posledni_prihlaseni_uzivatel = datum_aktualni_prihlaseni_uzivatel, datum_aktualni_prihlaseni_uzivatel = NOW(),auth_uzivatel='" . $a . "',auth_upload='" . $auth_upload . "',heslo_uzivatel='" . password_hash($authHeslo, PASSWORD_BCRYPT, array("cost" => 10)) . "' WHERE id_uzivatel = " . $this->idUzivatel;
                    Sql::get()->query($q);

                    return $idTyp;
                }
            } else {
                throw new Exception(Preklad::get()->translate("php-bad-password-try-again"), 401);
            }
        } else {
            throw new Exception(Preklad::get()->translate("php-bad-password-try-again"), 401);
        }
    }

    private function vratSkupinuUzivatele($authRole) {
        $role = null;
        if ($this->jePrihlasen) {
            if (preg_match("/[a-z0-9]{3,50}/", $authRole)) {
                $q = "SELECT COUNT(id_role) FROM sys_tab__role WHERE nazev_role = '%s' AND id_role IN (SELECT id_role FROM sys_vaz__uzivatel__role WHERE id_uzivatel IN (%s))";
                $q = sprintf($q, $authRole, $this->idUzivatel);
            } elseif ($authRole == "") {
                $q = "SELECT COUNT(id_role) FROM sys_tab__role WHERE id_role IN (SELECT id_role FROM sys_vaz__uzivatel__role WHERE id_uzivatel IN (%s))";
                $q = sprintf($q, $this->idUzivatel);
            }

            $ret = intval(Sql::get()->hodnota($q));
            return $ret;
        }
    }

    private function vratUzivateleCookie() {
        if (Nastaveni::DEBUG) {
            Func::Log("Auth.php vratUzivateleCookie() auth:" . $this->auth);
        }
        $uzivatel = Func::prectiCookie("uzivatel");
        if (Nastaveni::DEBUG) {
            Func::Log("Auth.php vratUzivateleCookie() uzivatel z cookie, login:" . $uzivatel["login"] . ", auth:" . $uzivatel["auth"] . ", id_uzivatel:" . $uzivatel["id_uzivatel"] . ", nazev_uzivatel:" . $uzivatel["nazev_uzivatel"] . ", id_typ_uzivatel:" . $uzivatel["id_typ_uzivatel"]);
        }
        if ($uzivatel) {
            $this->login = $uzivatel["login"];
            $this->auth = $uzivatel["auth"];
            $this->auth_upload = $uzivatel["auth_upload"];
            $this->idUzivatel = $uzivatel["id_uzivatel"];
            $this->nazevUzivatel = $uzivatel["nazev_uzivatel"];
            $this->typUzivatele = $uzivatel["id_typ_uzivatel"];
            $this->overUzivatele();
            //Func::Log("Auth.php checked auth:".$uzivatel['auth']);
        }
    }

    private function overUzivatele() {
        if (!isset($GLOBALS["AUTH_OVERENI_UZIVATELE"])) {
            $GLOBALS["AUTH_OVERENI_UZIVATELE"] = false;
        }

        if ($GLOBALS["AUTH_OVERENI_UZIVATELE"] === false) {
            $q = "SELECT 1 as je_prihlasen, CJA.kod_jazyk,SUZ.auth_upload FROM sys_tab__uzivatel SUZ LEFT OUTER JOIN cis__jazyk CJA ON CJA.id_jazyk = SUZ.id_jazyk WHERE SUZ.login_uzivatel = '%s' AND SUZ.auth_uzivatel = '%s' AND SUZ.datum_ukonceni_prihlaseni_uzivatel > NOW() AND SUZ.id_uzivatel = %s AND SUZ.id_typ_uzivatel = %s";
            $q = sprintf($q, $this->login, $this->auth, $this->idUzivatel, $this->typUzivatele);

            if (Nastaveni::DEBUG) {
                Func::Log("Auth.php overUzivatel() query:" . $q);
            }
            $vysledek = Sql::get()->pole($q, true);
            @$this->jePrihlasen = (intval($vysledek["je_prihlasen"]) == 1);
            @$this->lang = $vysledek["kod_jazyk"];
            @$this->auth_upload = $vysledek["auth_upload"];
            $GLOBALS["AUTH_OVERENI_UZIVATELE"] = $this->jePrihlasen;
            $this->nastavJazyk();
        } else {
            $this->jePrihlasen = $GLOBALS["AUTH_OVERENI_UZIVATELE"];
        }
    }

    private function vratNovyAuth() {
        return md5(uniqid(rand()));
    }

    private function aktualizujAuth() {
        if (Nastaveni::DEBUG) {
            @Func::Log("Auth.php AktualizujAuth() GLOBALS[AUTH_AKTUALIZOVANO]:" . $GLOBALS["AUTH_AKTUALIZOVANO"] . ", jePrihlasen:" . $this->jePrihlasen);
        }
        if ($this->jePrihlasen) {
            if (!isset($GLOBALS["AUTH_AKTUALIZOVANO"])) {
                $GLOBALS["AUTH_AKTUALIZOVANO"] = false;
            }
            //$this->auth = $this->vratNovyAuth();
            if ($GLOBALS["AUTH_AKTUALIZOVANO"] === false) {
                $this->auth = $this->vratNovyAuth();
                $q = "UPDATE sys_tab__uzivatel SET auth_uzivatel = '%s', datum_ukonceni_prihlaseni_uzivatel = DATE_ADD(NOW(),INTERVAL 1 HOUR) WHERE id_uzivatel = %s LIMIT 1";
                $q = sprintf($q, $this->auth, $this->idUzivatel);
                if (Nastaveni::DEBUG) {
                    Func::Log("Auth.php AktualizujAuth() update query:" . $q);
                }
                $GLOBALS["AUTH_AKTUALIZOVANO"] = true;
                if (Sql::get()->query($q)) {
                    $this->aktualizujCookie();
                    return true;
                } else {
                    $this->odhlasit();
                    throw new Exception(Preklad::get()->translate("php-not-update-authentication-data"), 401);
                }
            }
        }
    }

    private function aktualizujCookie() {
        if (Nastaveni::DEBUG) {
            Func::Log("Auth.php AktualizujCookie() auth:" . $this->auth);
        }
        if ($this->jePrihlasen == true) {
            $uzivatel = array
                (
                "login" => $this->login,
                "auth" => $this->auth,
                "auth_upload" => $this->auth_upload,
                "id_uzivatel" => $this->idUzivatel,
                "id_typ_uzivatel" => $this->typUzivatele,
                "nazev_uzivatel" => $this->nazevUzivatel
            );
        } else {
            $uzivatel = null;
        }

        Func::zapisCookie("uzivatel", $uzivatel, 3600);
        Func::zapisParametr("uzivatel", $uzivatel);
        $test = Func::prectiParametr("uzivatel");
        //Func::promenna($test);
    }

    public function overOpravneni($authRole) {
        // role pro administraci
        if (Func::overParametr("rezim", "admin") && ($this->typUzivatele == 1) && ($this->jePrihlasen == true)) {
            $this->jeOpravnen = ($this->vratSkupinuUzivatele($authRole) > 0);
        }
        // role pro prezentaci
        elseif (Func::overParametr("rezim", "prezentace") || Func::overParametr("rezim", "formular")) {
            $this->jeOpravnen = true;
        }

        if ($this->jeOpravnen == false) {
            throw new Exception(Preklad::get()->translate("php-not-access-log-in"), 401);
        }

        return $this->jeOpravnen;
    }

    public function jePrihlasen() {
        return $this->jePrihlasen;
    }

    private function zmenaHesla($stareHeslo, $noveHeslo1, $noveHeslo2) {
        global $hesloZmeneno;

        if (!isset($hesloZmeneno) || $hesloZmeneno === false) {
            $hesloZmeneno = true;

            $q = "SELECT heslo_uzivatel FROM sys_tab__uzivatel WHERE id_uzivatel = " . $this->idUzivatel . " AND je_aktivni = 1";
            $hash = Sql::get()->hodnota($q);
            $verifikace = password_verify($stareHeslo, $hash);
            if (Nastaveni::DEBUG) {
                Func::Log("Auth zmenaHesla verifikace:" . $verifikace . ", query: " . $q . ", result:" . $hash);
            }
            if ($verifikace == '1') {

                $dotaz = "SELECT COUNT(id_uzivatel) FROM sys_tab__uzivatel WHERE id_uzivatel = " . $this->idUzivatel .
                        " AND login_uzivatel = '" . preg_replace("#'#", "''", $this->login) . "'";
                $shoda = intval(Sql::get()->hodnota($dotaz));
                if (Nastaveni::DEBUG) {
                    Func::Log("Auth zmenaHesla shoda:" . $shoda . ", query: " . $dotaz);
                }
                if ($shoda === 1) {
                    if ($noveHeslo1 === $noveHeslo2) {
                        if (preg_match("/(?=^.{8,}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$/", $noveHeslo1)) {
                            $dotaz = "UPDATE sys_tab__uzivatel SET heslo_uzivatel = '" . password_hash($noveHeslo1, PASSWORD_BCRYPT, array("cost" => 10)) . "'" .
                                    " WHERE id_uzivatel = " . $this->idUzivatel;
                            if (Nastaveni::DEBUG) {
                                Func::Log("Auth zmenaHesla shoda: query: " . $dotaz);
                            }
                            if (Sql::get()->query($dotaz)) {
                                Func::redir($_SERVER["REDIRECT_URL"] . "?zmenaHeslaUspesna=1");
                                return true;
                            }
                            throw new Exception(Preklad::get()->translate("php-error-password-change"));
                        }
                        throw new Exception(Preklad::get()->translate("php-error-password-change-security"));
                    }
                    throw new Exception(Preklad::get()->translate("php-error-change-password-invalid-new-password"));
                }
            } else {
                throw new Exception(Preklad::get()->translate("php-change-password-wrong-entry-original-password"));
            }
            throw new Exception(Preklad::get()->translate("php-change-password-wrong-entry-original-password"));
        }
    }

    public function nastavJazyk() {
        global $LANG;
        if ($this->lang != $LANG) {
            $dotaz = "UPDATE sys_tab__uzivatel SET id_jazyk = (SELECT id_jazyk FROM cis__jazyk WHERE kod_jazyk = '" . $LANG . "' AND je_aktivni = 1) WHERE id_uzivatel = " . $this->idUzivatel;
            if (Sql::get()->query($dotaz)) {
                $this->lang = $LANG;
                $this->aktualizujCookie();
                return true;
            }
            throw new Exception(Preklad::get()->translate("php-invalid-language-code"));
        }
    }

}
