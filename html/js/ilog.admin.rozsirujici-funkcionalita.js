function generujWatermark(id_zaznam, modul, obj) {
    $.ajax({
        url: '/scripts/vrat-stranka-watermark.php?id=' + id_zaznam + '&rand=' + Math.random() + '&modul=' + modul,
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {
            $polozkyL = '';
            $polozkyR = '';
            $countS = 1;
            $checkedFound = false;
            $.each(data['vodoznak'], function (key, val) {
                key = String(key);
                $id_vodoznak = "";
                $nazev_vodoznak = "";
                $id_stranka_vodoznak = "";
                $checked = '';
                $.each(data['vodoznak'][key], function (key1, val1) {
                    if (key1 == 'id_vodoznak') {
                        $id_vodoznak = val1;
                    }
                    if (key1 == 'nazev_vodoznak') {
                        $nazev_vodoznak = val1;
                    }
                    if (key1 == 'id_stranka_vodoznak') {
                        $id_stranka_vodoznak = val1;
                    }
                });
                //alert($id_vodoznak + "|" + $id_stranka_vodoznak)
                //alert($id_vodoznak == $id_stranka_vodoznak);
                if ($id_vodoznak == $id_stranka_vodoznak) {
                    $checked = ' checked="checked"';
                    $checkedFound = true;
                    // alert("checkedFound".$checkedFound);
                }
                if ($countS % 2 == 0) {
                    $polozkyR += '<label for="s_' + $id_vodoznak + '" style="display:block;clear:both;"><input style="float:left;margin-right:9px;" type="radio" value="' + $id_vodoznak + '" name="id_vodoznak" id="s_' + $id_vodoznak + '"' + $checked + '/> <span style="display:block;float:left;width:85%;">' + $nazev_vodoznak + '</span></label><br/>';
                } else if ($countS % 2 == 1) {
                    $polozkyL += '<label for="s_' + $id_vodoznak + '" style="display:block;clear:both;"><input style="float:left;margin-right:9px;" type="radio" value="' + $id_vodoznak + '" name="id_vodoznak" id="s_' + $id_vodoznak + '"' + $checked + '/> <span style="display:block;float:left;width:85%;">' + $nazev_vodoznak + '</span></label><br/>';
                }
                $countS++;
            });
            $checked = '';
            $id_vodoznak = 0;
            $nazev_vodoznak = '- bez vodoznaku -';
            if (!$checkedFound) {
                $checked = ' checked="checked"';
            }
            $polozkyR += '<label for="s_' + $id_vodoznak + '" style="display:block;clear:both;"><input style="float:left;margin-right:9px;" type="radio" value="' + $id_vodoznak + '" name="id_vodoznak" id="s_' + $id_vodoznak + '"' + $checked + '/> <span style="display:block;float:left;width:85%;">' + $nazev_vodoznak + '</span></label><br/>';
            if ($polozkyL != '' || $polozkyR != '') {
                var $dialog = $('<div id="dialogWatermark" class="row" style="min-width:450px;height:100%;margin:0px;"></div>');

                $dialog.append('<div class="row" style="margin:0px;"><div class="col-sm-12"><h1>Výběr vodoznaku</h1></div>');
                var $dialog_leftright = $('<div class="row" style="max-height:80%;overflow:auto;margin:0px;"></div>');
                var $dialog_left = $('<div class="col-sm-6"><p>' + $polozkyL + '</p></div>');
                var $dialog_right = $('<div class="col-sm-6"><p>' + $polozkyR + '</p></div>');
                $dialog_leftright.append($dialog_left);
                $dialog_leftright.append($dialog_right);
                $dialog.append($dialog_leftright);
                $dialog.append('<div class="row" style="clear:both;margin:0px;"><div class="col-sm-12">' +
                        '<a class="btn btn-primary btn-sm" style="float:right;margin-right:10px;"><i class="fa fa-certificate"></i>&#160;Nastav vodoznak</a>' +
                        '</div></div>');
                $.fancybox({
                    width: '80%',
                    height: '80%',
                    content: $dialog,
                    afterShow: function () {
                        $('a.btn', 'div#dialogWatermark').click(function () {
                            //finitio

                            /*$ids_typ = $("input[name=id_vodoznak]", 'div#dialogWatermark');
                             $ids_typ_checked = $ids_typ.filter(":checked");
                             $ids_typ = "";
                             $ids_typ_checked.map(function () {
                             $ids_typ += this.value + ",";
                             });
                             $ids_typ = $ids_typ.substring(0, $ids_typ.length - 1);*/
                            $ids_typ = $("input[name='id_vodoznak']:checked", 'div#dialogWatermark').val();
                            $m = '<p><strong>Probíhá zpracování požadavku .... prosím čekejte, operace může trvat i vyšší desítky sekund ...</strong></p>';
                            $('div#dialogWatermark').html($m);
                            dataPost = 'id=' + id_zaznam + '&ids=' + $ids_typ,
                                    $.ajax({
                                        url: '/scripts/genWatermark.php',
                                        async: false,
                                        cache: false,
                                        dataType: 'json',
                                        type: 'POST',
                                        data: dataPost,
                                        success: function (data) {

                                            if (data['result'] == '1') {
                                                $m = '<p><strong>Hotovo :-)</strong></p>';
                                                $('div#dialogWatermark').html($m);
                                                $.fancybox.toggle();
                                            } else {
                                                $m = '<p><strong>Bohužel:</strong> při nastavování vodoznaku došlo k problému. Zkuste to znovu.</p>';
                                                $('div#dialogWatermark').html($m);
                                                $.fancybox.toggle();
                                            }
                                        }
                                    });
                        });
                    },
                });
            }
        }
    });
}
function generujExport(id_zaznam, nazev_zaznam, modul, obj) {
    $.ajax({
        url: '/scripts/vrat-sortiment-objednavka.php?id=' + id_zaznam + '&rand=' + Math.random() + '&modul=' + modul,
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {
            $stavy = '';
            $.each(data["stav"], function (key, val) {
                key = String(key);
                $color = '';
                $.each(data['stav'][key], function (key1, val1) {
                    if (key1 == 'id_stav_objednavka') {
                        $id_stav_objednavka = val1;
                    }
                    if (key1 == 'hodnota_preklad_jazykova_varianta') {
                        $hodnota_preklad_jazykova_varianta = val1;
                    }
                });
                switch ($id_stav_objednavka) {
                    case '1':
                        $color = "color:white;background-color:#104cbb;padding:3px;";
                        break;
                    case '2':
                        $color = "background-color:green;color:white;padding:3px;";
                        break;
                    case '3':
                        $color = "background-color:#909090;color:white;padding:3px;";
                        break;
                    case '4':
                        $color = "background-color:#8824e6;color:white;padding:3px;";
                        break;
                    case '5':
                        $color = "background-color:#195e01;color:white;padding:3px;";
                        break;
                    case '6':
                        $color = "background-color:#195e01;color:white;padding:3px;";
                        break;
                }
                $stavy += '<label for="stav_' + $id_stav_objednavka + '" style=""><input style="" type="checkbox" value="' + $id_stav_objednavka + '" name="id_stav_objednavka" id="stav_' + $id_stav_objednavka + '"/> <span style="' + $color + '">' + $hodnota_preklad_jazykova_varianta + '</span></label>&#160;';
            });
            $doprava = '';
            $.each(data["doprava"], function (key, val) {
                key = String(key);
                $color = '';
                $.each(data['doprava'][key], function (key1, val1) {
                    if (key1 == 'id_sortiment_platba_dodavka') {
                        $id_stav_objednavka = val1;
                    }
                    if (key1 == 'nazev_sortiment_platba_dodavka') {
                        $hodnota_preklad_jazykova_varianta = val1;
                    }
                });
                $doprava += '<label for="doprava_' + $id_stav_objednavka + '" style=""><input style="" type="checkbox" value="' + $id_stav_objednavka + '" name="id_sortiment_platba_dodavka" id="doprava_' + $id_stav_objednavka + '"/> <span>' + $hodnota_preklad_jazykova_varianta + '</span></label>&#160;';
            });

            $polozkyL = '';
            $polozkyR = '';
            $countS = 1;
            $.each(data['sortiment'], function (key, val) {
                key = String(key);
                $id_sortiment = "";
                $nazev_sortiment_preklad = "";
                $datum_udalosti = "";
                $future = "0";
                $checked = '';
                $color = '';
                $.each(data['sortiment'][key], function (key1, val1) {
                    if (key1 == 'id_sortiment') {
                        $id_sortiment = val1;
                    }
                    if (key1 == 'nazev_sortiment') {
                        $nazev_sortiment_preklad = val1;
                    }
                    if (key1 == 'datum_udalosti') {
                        $datum_udalosti = val1;
                    }
                    if (key1 == 'future') {
                        $future = val1;
                    }
                });
                if ($future == "1") {
                    $color = 'color:blue;';
                }
                if ($id_sortiment == id_zaznam) {
                    $checked = ' checked="checked"';
                    $color = 'color:red;';
                }
                if ($countS % 2 == 0) {
                    $polozkyR += '<label for="s_' + $id_sortiment + '" style="display:block;clear:both;"><input style="float:left;margin-right:9px;" type="checkbox" value="' + $id_sortiment + '" name="id_sortiment" id="s_' + $id_sortiment + '"' + $checked + '/> <span style="display:block;float:left;width:85%;' + $color + '">' + $nazev_sortiment_preklad + ($datum_udalosti != '00.00.0000' ? ' (' + $datum_udalosti + ')' : '') + '</span></label><br/>';
                } else if ($countS % 2 == 1) {
                    $polozkyL += '<label for="s_' + $id_sortiment + '" style="display:block;clear:both;"><input style="float:left;margin-right:9px;" type="checkbox" value="' + $id_sortiment + '" name="id_sortiment" id="s_' + $id_sortiment + '"' + $checked + '/> <span style="display:block;float:left;width:85%;' + $color + '">' + $nazev_sortiment_preklad + ($datum_udalosti != '00.00.0000' ? ' (' + $datum_udalosti + ')' : '') + '</span></label><br/>';
                }
                $countS++;
            });
            if ($polozkyL != '' || $polozkyR != '') {
                var $dialog = $('<div id="dialogExportovat" class="row" style="width:95%;margin:0px;height:100%;"></div>');

                $dialog.append('<div class="row"><div class="col-sm-12"><h1>Výběr sortimentu</h1></div>');
                var $dialog_leftright = $('<div class="row" style="max-height:60%;overflow:auto;"></div>');
                var $dialog_full = $('<div class="row"><div class="col-sm-12"><p><strong>Stav:</stron> ' + $stavy + '</p></div></div>');
                var $dialog_full_doprava = $('<div class="row"><div class="col-sm-12"><p><strong>Doprava:</stron> ' + $doprava + '</p></div></div>');
                var $dialog_full_dalsi = $('<div class="row"><div class="col-sm-12"><p><strong>Objednávky starší více jak:</stron> <input type="text" name="pocet_dni" style="width:30px;"/> dny/dní.</p></div></div>');
                var $dialog_left = $('<div class="col-sm-6"><p>' + $polozkyL + '</p></div>');
                var $dialog_right = $('<div class="col-sm-6"><p>' + $polozkyR + '</p></div>');
                $dialog_leftright.append($dialog_left);
                $dialog_leftright.append($dialog_right);
                $dialog.append($dialog_full);
                $dialog.append($dialog_full_doprava);
                $dialog.append($dialog_full_dalsi);
                $dialog.append($dialog_leftright);
                $dialog.append('<div class="row" style="clear:both;"><div class="col-sm-12"><a class="btn btn-primary btn-sm" style="float:right;"><i class="fa fa-file-excel-o"></i>&#160;Provést export</a></div></div>');
                $.fancybox({
                    width: '80%',
                    height: '80%',
                    content: $dialog,
                    afterShow: function () {
                        $('a.btn', 'div#dialogExportovat').click(function () {
                            //finitio
                            $ids_typ = $("input[name=id_sortiment]", 'div#dialogExportovat');
                            $ids_typ_checked = $ids_typ.filter(":checked");
                            $ids_typ = "";
                            $ids_typ_checked.map(function () {
                                $ids_typ += this.value + ",";
                            });
                            $ids_typ = $ids_typ.substring(0, $ids_typ.length - 1);
                            //id_sortiment_platba_dodavka
                            //id_stav_objednavka
                            $ids_typ_stav = $("input[name=id_stav_objednavka]", 'div#dialogExportovat');
                            $ids_typ_stav_checked = $ids_typ_stav.filter(":checked");
                            $ids_typ_stav = "";
                            $ids_typ_stav_checked.map(function () {
                                $ids_typ_stav += this.value + ",";
                            });
                            $ids_typ_stav = $ids_typ_stav.substring(0, $ids_typ_stav.length - 1);

                            $ids_typ_doprava = $("input[name=id_sortiment_platba_dodavka]", 'div#dialogExportovat');
                            $ids_typ_doprava_checked = $ids_typ_doprava.filter(":checked");
                            $ids_typ_doprava = "";
                            $ids_typ_doprava_checked.map(function () {
                                $ids_typ_doprava += this.value + ",";
                            });
                            $ids_typ_doprava = $ids_typ_doprava.substring(0, $ids_typ_doprava.length - 1);
                            dataPost = 'id=' + $ids_typ + '&id_stav=' + $ids_typ_stav + '&id_doprava=' + $ids_typ_doprava + '&pocet_dni=' + $('input[name=pocet_dni]', 'div#dialogExportovat').val(),
                                    $.ajax({
                                        url: '/scripts/genExport.php',
                                        async: false,
                                        cache: false,
                                        dataType: 'json',
                                        type: 'POST',
                                        data: dataPost,
                                        success: function (data) {

                                            if (data['result'] == '1') {
                                                $m = '<p><strong>Hotovo:</strong> <a href="' + data['file'] + '">stáhněte si export ve formátu Excel.</a></p>';
                                                $('div#dialogExportovat').html($m);
                                                $.fancybox.toggle();
                                            } else {
                                                $m = '<p><strong>Bohužel:</strong> při exportu došlo k problému. Zkuste to znovu.</p>';
                                                $('div#dialogExportovat').html($m);
                                                $.fancybox.toggle();
                                            }
                                        }
                                    });
                        });
                    },
                });
            }
        }
    });
}

function odesliTestMail(id_zaznam, obj) {

    $.ajax({
        url: '/scripts/vrat-mailing-email.php?&rand=' + Math.random(),
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {




            var $dialog = $('<div id="dialogOdesliTestMail" class="row" style="width:95%;margin:0px;"></div>');

            $dialog.append('<div class="row"><div class="col-sm-12"><h1>Zkušební mailing</h1></div>');

            var $dialog_leftright = $('<div class="row"></div>');
            var $dialog_left = $('<div class="col-sm-12"></div>');
            $dialog_left.append('<p><label for="dialogKomu">Komu:</label><br /><input id="dialogKomu" value="' + data['data'] + '" size="80" style="width:100%;" /></p>');
            $dialog_leftright.append($dialog_left);
            $dialog.append($dialog_leftright);
            $dialog.append('<div class="row" style="clear:both;"><div class="col-sm-12"><a class="btn btn-primary btn-sm" style="float:right;"><i class="fa fa-envelope"></i>&#160;Zaslat zkušební vzorek</a></div></div>')
            $.fancybox({
                width: 750,
                height: 500,
                content: $dialog,
                afterShow: function () {

                    $('a.btn', 'div#dialogOdesliTestMail').click(function () {
                        //finitio
                        var dataPost = '&id_mailing=' + id_zaznam + '&dialogKomu=' + $('#dialogKomu', 'div#dialogOdesliTestMail').val();


                        $.ajax({
                            url: '/scripts/rozeslat-mail.php',
                            async: false,
                            cache: false,
                            dataType: 'text',
                            type: 'POST',
                            data: dataPost,
                            success: function (data) {
                                $.fancybox.close(true);
                                var old = window.location;
                                alert(data);
                                window.location = old;
                            }
                        });
                    });
                }
            });
        }
    });

}
function vratMailPocet(id_zaznam, obj)
{
    $.ajax({
        url: '/scripts/vrat-mailing-pocet.php?i=' + id_zaznam + '&rand=' + Math.random(),
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {

            var $dialog = $('<div class="row" style="width:95%;margin:0px;"></div>');
            $dialog_left = $('<div class="col-sm-12"></div>');
            $dialog_left.append('<p>Počet emailů který odpovídá omezujícím podmínkám: <strong>' + data['data'] + '</strong>.</p>');
            $dialog.append($dialog_left);

            $.fancybox({
                width: 750,
                height: 500,
                content: $dialog
            });
        }
    });
}
function odesliObjednavku(id_zaznam, nazev_zaznam, co, obj)
{
    $.ajax({
        url: '/scripts/vrat-email-objednavka.php?id=' + id_zaznam + '&rand=' + Math.random() + '&co=' + co,
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {
            var adresa_fakturacni = '\nFakturační adresa:\n' + data.jmeno_objednavka + ' ' + data.prijmeni_objednavka + '\n' + data.ulice_adresa_objednavka + ' ' + data.cislo_adresa_objednavka + '\n' + data.psc_adresa_objednavka + ' ' + data.obec_adresa_objednavka + ' ' + data.cast_obce_adresa_objednavka;
            var adresa_dodaci = '\n\nDodací adresa:\n' + data.jmeno_objednavka + ' ' + data.prijmeni_objednavka + '\n' + data.ulice_dodaci_adresa_objednavka + ' ' + data.cislo_dodaci_adresa_objednavka + '\n' + data.psc_dodaci_adresa_objednavka + ' ' + data.obec_dodaci_adresa_objednavka + ' ' + data.cast_obce_dodaci_adresa_objednavka;
            if (data.ulice_dodaci_adresa_objednavka == '' && data.cislo_dodaci_adresa_objednavka == '' && data.obec_dodaci_adresa_objednavka == '' && data.cast_obce_dodaci_adresa_objednavka == '' && data.psc_dodaci_adresa_objednavka == '') {
                adresa_dodaci = '';
            }
            uzivatelska_poznamka_objednavka = '';
            if ((data.uzivatelska_poznamka_objednavka != '') || (data.uzivatelska_poznamka_objednavka != 'null')) {
                uzivatelska_poznamka_objednavka = '\n\nUživatelská poznámka: ' + data.uzivatelska_poznamka_objednavka + '\n\n';
            }
            kontakty = 'Kontaktní údaje na objednatele:\nE-mail: ' + data.e_mail_objednavka + '\nTelefon: ' + data.telefon_objednavka;
            polozky = 'Položky objednávky:\n';
            if (co == 2) {
                polozky = '\nStornované položky objednávky:\n'
            }
            $.each(data['polozky'], function (key, val) {
                key = String(key);
                $pocet_kusu_objednavka_polozka = "";
                $nazev_sortiment_preklad = "";
                $.each(data['polozky'][key], function (key1, val1) {
                    if (key1 == 'pocet_kusu_objednavka_polozka') {
                        $pocet_kusu_objednavka_polozka = val1;
                    }
                    if (key1 == 'nazev_sortiment_preklad') {
                        $nazev_sortiment_preklad = val1;
                    }
                });
                polozky += $pocet_kusu_objednavka_polozka + ' ks ' + $nazev_sortiment_preklad + '\n';
            });
            polozky += '\n';
            var $dialog = $('<div id="dialogOdeslatMail" class="row" style="width:95%;margin:0px;"></div>');
            if (co == 1) {
                $dialog.append('<div class="row"><div class="col-sm-12"><h1>Potvrzení platby</h1></div>');
            } else if (co == 2) {
                $dialog.append('<div class="row"><div class="col-sm-12"><h1>Storno objednávky</h1></div>');
            } else if (co == 3) {
                $dialog.append('<div class="row"><div class="col-sm-12"><h1>Potvrzení objednávky - údaje k platbě</h1></div>');
            }
            var $dialog_leftright = $('<div class="row"></div>');
            var $dialog_left;
            if (data.id_sortiment_platba_dodavka == 1 || co == 2) {
                $dialog_left = $('<div class="col-sm-12"></div>');
            } else {
                $dialog_left = $('<div class="col-sm-6"></div>');
            }
            var $dialog_right = $('<div class="col-sm-6"></div>');
            $dialog_left.append('<p><strong><label for="zakaznik_send"><input type="checkbox" id="zakaznik_send" name="zakaznik_send" value="1"/>&#160;zaslat zprávu pro zákazníka</label></strong></p>');
            $dialog_right.append('<p><strong><label for="distribuce_send"><input type="checkbox" id="distribuce_send" name="distribuce_send" value="1"/>&#160;zaslat zprávu pro distribuci</label></strong></p>');

            $dialog_right.append('<p><label for="distribuce_dialogKomu">Komu:</label><br /><input id="distribuce_dialogKomu" value="' + data.email_vyskladneni + '" size="80" style="width:100%;" /></p>');
            $dialog_right.append('<p><label for="distribuce_dialogPredmet">Předmět:</label><br /><textarea cols="80" rows="2" id="distribuce_dialogPredmet" style="width:100%;">' + data.predmet_vyskladneni + '</textarea></p>');
            $dialog_right.append('<p><label for="distribuce_dialogTelo">Zpráva:</label><br /><textarea id="distribuce_dialogTelo" cols="80" rows="10" style="width:100%;">' + data.telo_vyskladneni + adresa_fakturacni + adresa_dodaci + uzivatelska_poznamka_objednavka + polozky + kontakty + '</textarea></p>');
            $dialog_left.append('<p><label for="zakaznik_dialogKomu">Komu:</label><br /><input id="zakaznik_dialogKomu" value="' + data.e_mail_objednavka + '" size="80" style="width:100%;" /></p>');
            $dialog_left.append('<p><label for="zakaznik_dialogPredmet">Předmět:</label><br /><textarea cols="80" rows="2" id="zakaznik_dialogPredmet" style="width:100%;">' + data.predmet + '</textarea></p>');
            $dialog_left.append('<p><label for="zakaznik_dialogTelo">Zpráva:</label><br /><textarea id="zakaznik_dialogTelo" cols="80" rows="10" style="width:100%;">' + (co == 1 ? data.telo + polozky + data.popis_uhrazeno_sortiment_platba_dodavka + data.potvrzeni_objednavky_paticka_mailu : data.telo + polozky) + '</textarea></p>');

            if ((data.id_sortiment_platba_dodavka == 1 || co == 2) && co != 3) {
                $dialog_leftright.append($dialog_left);
            } else if (co == 3) {
                var $dialog_left = $('<div class="col-sm-12"></div>');
                $dialog_left.append('<p><label for="zakaznik_dialogKomu">Komu:</label><br /><input id="zakaznik_dialogKomu" value="' + data.e_mail_objednavka + '" size="80" style="width:100%;" /></p>');
                $dialog_leftright.append($dialog_left);
            } else {
                $dialog_leftright.append($dialog_left);
                $dialog_leftright.append($dialog_right);
            }
            $dialog.append($dialog_leftright);
            if (co == 1) {
                $dialog.append('<div class="row" style="clear:both;"><div class="col-sm-12"><a class="btn btn-primary btn-sm" style="float:right;"><i class="fa fa-envelope"></i>&#160;Potvrdit úhradu</a></div></div>');
            } else if (co == 2) {
                $dialog.append('<div class="row" style="clear:both;"><div class="col-sm-12"><a class="btn btn-primary btn-sm" style="float:right;"><i class="fa fa-envelope"></i>&#160;Stornovat objednávku</a></div></div>')
            } else if (co == 3) {
                $dialog.append('<div class="row" style="clear:both;"><div class="col-sm-12"><a class="btn btn-primary btn-sm" style="float:right;"><i class="fa fa-envelope"></i>&#160;Zaslat potvrzení o přijetí objednávky údaje k platbě</a></div></div>')
            }
            $.fancybox({
                width: 750,
                height: 500,
                content: $dialog,
                afterShow: function () {
                    if (co == 1) {
                        $('input#zakaznik_send', 'div#dialogOdeslatMail').click(function () {
                            var stav_zakaznik = $('input#zakaznik_send', 'div#dialogOdeslatMail').is(":checked");
                            var stav_distribuce = $('input#distribuce_send', 'div#dialogOdeslatMail').is(":checked");
                            if (stav_zakaznik && stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zákazníkovi a zprávu pro distribuci');
                            } else if (stav_zakaznik && !stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zákazníkovi');
                            } else if (!stav_zakaznik && stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zprávu pro distribuci');
                            } else if (!stav_zakaznik && !stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu');
                            }

                        });
                        $('input#distribuce_send', 'div#dialogOdeslatMail').click(function () {
                            var stav_zakaznik = $('input#zakaznik_send', 'div#dialogOdeslatMail').is(":checked");
                            var stav_distribuce = $('input#distribuce_send', 'div#dialogOdeslatMail').is(":checked");
                            if (stav_zakaznik && stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zákazníkovi a zprávu pro distribuci');
                            } else if (stav_zakaznik && !stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zákazníkovi');
                            } else if (!stav_zakaznik && stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu a zaslat zprávu pro distribuci');
                            } else if (!stav_zakaznik && !stav_distribuce) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Potvrdit úhradu');
                            }

                        });
                    } else if (co == 2) {
                        $('input#zakaznik_send', 'div#dialogOdeslatMail').click(function () {
                            var stav_zakaznik = $('input#zakaznik_send', 'div#dialogOdeslatMail').is(":checked");

                            if (stav_zakaznik) {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Stornovat objednávku a zaslat zákazníkovi');
                            } else {
                                $('a.btn', 'div#dialogOdeslatMail').html('<i class="fa fa-envelope"></i>&#160;Stornovat objednávku');
                            }

                        });
                    }
                    $('a.btn', 'div#dialogOdeslatMail').click(function () {
                        //finitio
                        var stav_zakaznik = $('input#zakaznik_send', 'div#dialogOdeslatMail').is(":checked");
                        var stav_distribuce = $('input#distribuce_send', 'div#dialogOdeslatMail').is(":checked");
                        var dataPost = '&id_objednavka=' + data.id_objednavka + '&co=' + co;
                        if (stav_zakaznik) {
                            dataPost += '&zakaznik_dialogKomu=' + $('#zakaznik_dialogKomu', 'div#dialogOdeslatMail').val();
                            dataPost += '&zakaznik_dialogPredmet=' + $('#zakaznik_dialogPredmet', 'div#dialogOdeslatMail').val().replace(/\n\r?/g, '');
                            //dataPost += '&zakaznik_dialogTelo=' + $('#zakaznik_dialogTelo', 'div#dialogOdeslatMail').val();
                            dataPost += '&zakaznik_dialogTelo=' + $('#zakaznik_dialogTelo', 'div#dialogOdeslatMail').val().replace(/\n\r?/g, '<br/>');
                        }
                        if (stav_distribuce) {
                            dataPost += '&distribuce_dialogKomu=' + $('#distribuce_dialogKomu', 'div#dialogOdeslatMail').val();
                            dataPost += '&distribuce_dialogPredmet=' + $('#distribuce_dialogPredmet', 'div#dialogOdeslatMail').val().replace(/\n\r?/g, '');
                            dataPost += '&distribuce_dialogTelo=' + $('#distribuce_dialogTelo', 'div#dialogOdeslatMail').val().replace(/\n\r?/g, '<br/>');
                        }
                        if (co == 3) {
                            dataPost += '&zakaznik_dialogKomu=' + $('#zakaznik_dialogKomu', 'div#dialogOdeslatMail').val();
                        }

                        $.ajax({
                            url: '/scripts/odeslat-mail.php',
                            async: false,
                            cache: false,
                            dataType: 'text',
                            type: 'POST',
                            data: dataPost,
                            success: function (data) {
                                $.fancybox.close(true);
                                var old = window.location;
                                alert(data);
                                window.location = old;
                            }
                        });
                    });
                }
            });
        }
    });
}

function zobrazTemaDiskuze(id_zaznam, nazev_zaznam, obj) {
    $.ajax({
        url: '/scripts/vrat-url-tema-diskuze.php?id=' + id_zaznam + '&rand=' + Math.random(),
        async: false,
        cache: false,
        dataType: 'text',
        success: function (data) {
            if (data.length > 0) {
                window.open(data);
            } else {
                alert('Nelze získat URL.');
            }
        }
    });
}
function odhlasit(id_zaznam) {
    $.ajax({
        url: '/scripts/aktulizovat-ucast.php?id=' + id_zaznam,
        async: false,
        cache: false,
        dataType: 'json',
        success: function (data) {
            alert(data);
            if (data == 'OK') {
                window.location.href = window.location.href;
            } else {
                alert("Nastala chyba při aktualizace stavu rezervace: " + data);
            }
        }
    });
}

function rozkopirovat(id_termin_aktivity) {
    if ($('#diagZkopirujRezervaciObjektu').length == 0)
        $('body').append('<div id="diagZkopirujRezervaciObjektu" title="Kopírovat termín">');

    var diag = $('#diagZkopirujRezervaciObjektu');


    diag.dialog({
        modal: true,
        width: 400,
        close: function () {
            $(this).remove()
        },
        buttons: {
            'Storno': function () {
                $(this).dialog('close');
            },
            'Ok': function () {


                var interval = $('#diagZkopirujRezervaciObjektu #interval').val();
                var datumOd = $('#diagZkopirujRezervaciObjektu #zacatekOpakovani').val();
                var datumDo = $('#diagZkopirujRezervaciObjektu #konecOpakovani').val();

                var url = '/scripts/kopiruj-termin.php?id_termin_aktivity=' + id_termin_aktivity + '&interval=' + interval + '&od=' + datumOd + '&do=' + datumDo;
                $.get(url, function (data, textStatus, XMLHttpRequest) {
                    if (data == 'OK') {
                        diag.html('<p>Rezervace byla úspěšně zkopírována dle zadaných kritérií.</p>');
                        diag.dialog('option', 'buttons', {
                            'Ok': function () {
                                $(this).dialog('close');
                                window.location.reload();
                            }
                        });
                    } else {
                        diag.html('<p><strong>Nastala chyba při kopírování termínu: ' + data + '</strong></p>');
                        diag.dialog('option', 'buttons', {
                            'Zavřít': function () {
                                $(this).dialog('close');
                            }
                        });
                    }
                }, 'json');
            }
        }
    });




    diag.append('<p>');

    $('p:last', diag).append('<strong>Interval, začátek a konec opakování:</strong><br/>');
    $('p:last', diag).append('<select id="interval">');
    $('select:last', diag).append('<option value="neopakovat">Neopakovat</option>');
    $('select:last', diag).append('<option value="tyden">Po týdnu</option>');
    $('select:last', diag).append('<option value="mesic">Po měsici</option>');
    $('p:last', diag).append('<input id="zacatekOpakovani" type="text" size="10" value=""/>');
    $('p:last', diag).append('<input id="konecOpakovani" type="text" size="10" value="" />');
    var dates = $('#zacatekOpakovani, #konecOpakovani').datepicker({
        dateFormat: 'dd.mm.yy',
        changeMonth: true,
        changeYear: true,
        showOtherMonths: true,
        selectOtherMonths: true,
        onSelect: function (selectedDate) {
            var option = this.id == "zacatekOpakovani" ? "minDate" : "maxDate";
            var instance = $(this).data("datepicker");
            var date = $.datepicker.parseDate(instance.settings.dateFormat || $.datepicker._defaults.dateFormat, selectedDate, instance.settings);
            dates.not(this).datepicker("option", option, date);
        }
    });
}     