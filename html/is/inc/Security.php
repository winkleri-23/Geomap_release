<?php

/**
 * Description of Security
 *
 * @author jiri.chlumecky
 */
class Security {

    static function checkSecurityByClientId($id_uzivatel) {
        $q = "SELECT count(id_role) FROM `sys_vaz__uzivatel__role` WHERE id_uzivatel=" . $id_uzivatel . " AND id_role=2";

        if (intval(Sql::get()->hodnota($q)) == 1) {
            return true;
        } else {
            return false;
        }
    }

    static function checkSecurityByAdminId($id_uzivatel) {
        $q = "SELECT count(id_role) FROM `sys_vaz__uzivatel__role` WHERE id_uzivatel=" . $id_uzivatel . " AND id_role=1";

        if (intval(Sql::get()->hodnota($q)) == 1) {
            return true;
        } else {
            return false;
        }
    }

}
