Dropzone.autoDiscover = false;
//Validates a date input -- http://jquerybyexample.blogspot.com/2011/12/validate-date-    using-jquery.html
function isDate(txtDate) {
    var currVal = txtDate;
    if (currVal == '')
        return false;

    //Declare Regex  
    var rxDatePattern = /^(\d{1,2})(\.)(\d{1,2})(\.)(\d{4})$/;
    var dtArray = currVal.match(rxDatePattern); // is format OK?

    if (dtArray == null)
        return false;

    //Checks for dd/mm/yyyy format.
    var dtDay = dtArray[1];
    var dtMonth = dtArray[3];
    var dtYear = dtArray[5];

    if (dtMonth < 1 || dtMonth > 12)
        return false;
    else if (dtDay < 1 || dtDay > 31)
        return false;
    else if ((dtMonth == 4 || dtMonth == 6 || dtMonth == 9 || dtMonth == 11) && dtDay == 31)
        return false;
    else if (dtMonth == 2) {
        var isleap = (dtYear % 4 == 0 && (dtYear % 100 != 0 || dtYear % 400 == 0));
        if (dtDay > 29 || (dtDay == 29 && !isleap))
            return false;
    }

    return true;
}

$(document).ready(function () {
    $('.i-checks').iCheck({
        checkboxClass: 'icheckbox_square-green',
        radioClass: 'iradio_square-green',
    });
    $('.date').datepicker({
        language: 'cs',
        format: 'dd.mm.yyyy',
        todayBtn: true,
        todayHighlight: true,
        weekStart: 1
    });
    $('.datetime').datetimepicker({
        format: 'DD.MM.YYYY HH:mm:ss',
        locale: 'cs'
    });
    $.validator.addMethod(
            "date",
            function (value, element) {
                //Return            NB: isRequired is not checked at this stage
                return (value == "") ? true : isDate(value);
            },
            "Prosím, zadejte platné datum."
            );
    if ($('form#editacni_formular').length > 0) {
        $('form#editacni_formular').valid();
    }

    tinymce.init({
        // General options

        selector: "textarea.tinyMCE",
        elements : 'nourlconvert',
        content_css: "/css/main-editor.css?v1",
        theme: 'modern',
        language: 'cs',
        min_height: 200,
        relative_urls: false,
        convert_urls : false,
        plugins: 'autolink,lists,image,table,link,searchreplace,wordcount,visualblocks,visualchars,code,insertdatetime,nonbreaking',
        link_list: link_list_array,
        image_list: image_list_array,
        image_advtab: true,
        toolbar: "styleselect | undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent |  link unlink anchor | image | print preview code",
        style_formats: [
            {title: 'Nadpis H1', block: 'h1'},
            {title: 'Nadpis H2', block: 'h2'},
            {title: 'Nadpis H3', block: 'h3'},
            {title: 'Nadpis H4', block: 'h4'},
            {title: 'Odstavec', block: 'p'},
            {title: 'Libovolný text - zvýrazněný', inline: 'span', classes: 'hilite'},
            {title: 'Obrázek Vlevo (obtékání textem zprava)', inline: 'span', classes: 'img-float-left'},
            {title: 'Obrázek Vpravo (obtékání textem zleva)', inline: 'span', classes: 'img-float-right'}
        ]

    });

    $("#obsah table tr:even td").addClass("even");
    $("#obsah table tr:odd td").addClass("odd");
    $('.fancybox').fancybox({
        openEffect: 'none',
        closeEffect: 'none'
    });
    //DPH CZ EUR
    $('select#obecne_informace__id_dph').change(function () {
        var $sazba_item = $('select#obecne_informace__id_dph').val();
        var $sazba = $("select#obecne_informace__id_dph option[value=" + $sazba_item + "]").text();
        $sazba = "1." + $sazba.substring(0, 2);
        $('input#obecne_informace__cena_kc_s_dph_sortiment').val(Math.round($('input#obecne_informace__cena_kc_bez_dph_sortiment').val() * ($sazba) * 10) / 10);
        $('input#obecne_informace__cena_kc_s_dph_sortiment_platba_dodavka').val(Math.round($('input#obecne_informace__cena_kc_bez_dph_sortiment_platba_dodavka').val() * $sazba * 10) / 10);
    });

    $('input#obecne_informace__cena_kc_bez_dph_sortiment').change(function () {
        var $sazba_item = $('select#obecne_informace__id_dph').val();
        var $sazba = $("select#obecne_informace__id_dph option[value=" + $sazba_item + "]").text();
        $sazba = "1." + $sazba.substring(0, 2);
        $('input#obecne_informace__cena_kc_s_dph_sortiment').val(Math.round($('input#obecne_informace__cena_kc_bez_dph_sortiment').val() * ($sazba) * 10) / 10);
    });
    $('input#obecne_informace__cena_kc_s_dph_sortiment').change(function () {
        var $sazba_item = $('select#obecne_informace__id_dph').val();
        var $sazba = $("select#obecne_informace__id_dph option[value=" + $sazba_item + "]").text();
        $sazba = "1." + $sazba.substring(0, 2);
        $('input#obecne_informace__cena_kc_bez_dph_sortiment').val(Math.round($('input#obecne_informace__cena_kc_s_dph_sortiment').val() / $sazba * 10) / 10);
    });

    $('input#obecne_informace__cena_kc_bez_dph_sortiment_platba_dodavka').change(function () {
        var $sazba_item = $('select#obecne_informace__id_dph').val();
        var $sazba = $("select#obecne_informace__id_dph option[value=" + $sazba_item + "]").text();
        $sazba = "1." + $sazba.substring(0, 2);
        $('input#obecne_informace__cena_kc_s_dph_sortiment_platba_dodavka').val(Math.round($('input#obecne_informace__cena_kc_bez_dph_sortiment_platba_dodavka').val() * $sazba * 10) / 10);
    });
    $('input#obecne_informace__cena_kc_s_dph_sortiment_platba_dodavka').change(function () {
        var $sazba_item = $('select#obecne_informace__id_dph').val();
        var $sazba = $("select#obecne_informace__id_dph option[value=" + $sazba_item + "]").text();
        $sazba = "1." + $sazba.substring(0, 2);
        $('input#obecne_informace__cena_kc_bez_dph_sortiment_platba_dodavka').val(Math.round($('input#obecne_informace__cena_kc_s_dph_sortiment_platba_dodavka').val() / $sazba * 10) / 10);
    });
    /*$('input#obecne_informace__cena_eur_bez_dph_sortiment').change(function () {
     $('input#obecne_informace__cena_eur_s_dph_sortiment').val(Math.round($('input#obecne_informace__cena_eur_bez_dph_sortiment').val() * 1.21 * 10) / 10);
     });
     $('input#obecne_informace__cena_eur_s_dph_sortiment').change(function () {
     $('input#obecne_informace__cena_eur_bez_dph_sortiment').val(Math.round($('input#obecne_informace__cena_eur_s_dph_sortiment').val() * 1.21 * 10) / 10);
     });*/
    $('select#dodavka__id_sortiment_platba_dodavka').change(function () {
        var $v = $(this).val();
        $.ajax({
            url: '/jscripts/getPlatba.php',
            async: false,
            cache: true,
            dataType: 'json',
            success: function (data) {


                $.each(data['data'], function (key, val) {
                    key = String(key);
                    $id = 0;
                    $cenaBez = 0;
                    $cenaS = 0;
                    $sazba = 0;
                    $.each(data['data'][key], function (key1, val1) {
                        if (key1 == 'id_sortiment_platba_dodavka') {
                            $id = val1;
                        }
                        if (key1 == 'cena_kc_bez_dph_sortiment_platba_dodavka') {
                            $cenaBez = val1;
                        }
                        if (key1 == 'cena_kc_s_dph_sortiment_platba_dodavka') {
                            $cenaS = val1;
                        }
                        if (key1 == 'sazba_dph') {
                            $sazba = val1;
                        }
                    });
                    if ($id == $v) {
                        $('input#dodavka__sazba_dph_sortiment_platba_dodavka').val($sazba);
                        $('input#dodavka__cena_kc_bez_dph_sortiment_platba_dodavka').val($cenaBez);
                        $('input#dodavka__cena_kc_s_dph_sortiment_platba_dodavka').val($cenaS);
                    }
                });
            }
        });
    });
    $('body').tooltip({
        selector: "[data-toggle=tooltip]",
        container: "body"
    });

});
function filebrowser(field_name, url, type, win) {

    fileBrowserURL = "/jscripts/pdw_file_browser/index.php?editor=tinymce&filter=" + type;

    tinyMCE.activeEditor.windowManager.open({
        title: "PDW File Browser",
        url: fileBrowserURL,
        width: 950,
        height: 650,
        inline: 0,
        maximizable: 1,
        close_previous: 0
    }, {
        window: win,
        input: field_name
    });
}


// FUNKCE

function zaregistruj_editor(id_polozka) {
    html_zapis_zasobnik[html_zapis_zasobnik.length] = id_polozka;
}

function zaregistrujUploadify(id_soubor, id_polozka, typ_soubor, multiple) {

    ///alert( $('body').data('a'));
    var novaSkupina = false;

    if ($('#' + id_polozka).length > 0) {
        //alert(id_soubor + "|" + id_polozka + "|" + typ_soubor + "|" + multiple);
        //alert($('#' + id_polozka).length);
        /*$('#' + id_polozka).dropzone({url: "/js/dropzone/dropzone.php"});*/
        maxFiles = 1;
        if (multiple) {
            maxFiles = 10;
        }
        var myDropzone = new Dropzone('div#' + id_polozka, {
            url: "/js/dropzone/dropzone.php",
            maxFiles: maxFiles,
            accept: function (file, done) {
                done();
            },
            init: function () {
                this.on("maxfilesexceeded", function (file) {
                    
                });
            }
        });
        myDropzone.on('sending', function (file, xhr, formData) {
            formData.append('folder', typ_soubor == 'obrazek' ? '/upload/obrazek/original' + $('body').data('a') : '/upload/soubor/original' + $('body').data('a'));
        });
        myDropzone.on('success', function (file, response) {
            var arrIdPolozka = id_polozka.split("__");
            var skupina = arrIdPolozka[0];
            var idZaznam = arrIdPolozka[1];
            var polozka = arrIdPolozka[2];

            if (novaSkupina) {
                vlozSkupinu(skupina);
                idZaznam = indexSkupina[skupina];
                id_polozka = skupina + "__" + (idZaznam * -1) + "__" + polozka;
            }

            eval('var test = ' + response);
            $('#' + id_polozka + '_obal .soubor_odkaz').text(test['basename']).attr('href', test['docrootFolder'] + '/' + test['basename']);
            $('#' + id_polozka + '_obal .soubor_velikost').text(filesizeVystup(test['filesize']));
            $('#' + id_polozka + '__filename').attr('value', test['basename']);
            $('#' + id_polozka + '__odkaz_na_soubor').attr('style', 'display: block');
            $('#' + id_polozka + '_obal img').detach();

            if (typ_soubor == 'obrazek') {
                var image = $('<a class="fancybox" href="/upload/obrazek/original/' + test['basename'] + '"><img src="/upload/obrazek/original/' + test['basename'] + '" height="100"></a>');
                //image.colorbox({});
                $('#' + id_polozka + '_obal .soubor_velikost').parent().after(image);
            } else {
            }


            if (id_soubor > 0) {
                if ($('#' + id_polozka).parent().children('input[type=hidden][value=' + id_soubor + ']').length > 0) {
                    $('#' + id_polozka).parent().children('input[type=hidden][value=' + id_soubor + ']').val("");
                }
            }

            if (!novaSkupina && multiple)
                novaSkupina = true;

            myDropzone.removeFile(file);

        });
    }

}

function html_zapis() {
    var id_editor;
    var id_polozka;

    for (i = 0; i < html_zapis_zasobnik.length; i++)
    {
        id_polozka = html_zapis_zasobnik[i];
        id_editor = id_polozka + '_editor';
        document.getElementById(id_polozka).value = tinymce.get(id_editor).getContent();

        $('textarea#' + id_polozka + '_editor').html(tinymce.get(id_editor).getContent());

        //document.getElementById(id_editor).EscapeUnicode = true;
        //document.getElementById(id_polozka).value = document.getElementById(id_editor).value;
    }
}

function smazat_zaznam(nazev_modul, id_zaznam, nazev_zaznam) {
    //if(confirm("Opravdu chcete smazat záznam '"+nazev_zaznam+"' (ID "+id_zaznam+")? Pokud ano, potvrďte.")) {
    if (confirm(hlaskaOpravduSmazat + "'" + nazev_zaznam + "' (ID " + id_zaznam + ")? " + hlaskaPotvrdte)) {
        location.href = "/admin/" + nazev_modul + "/" + id_zaznam + "/smazat/";
        return true;
    } else {
        return false;
    }
}


function proved_md5() {
    try
    {
        objektHeslo = document.getElementById('authHeslo');
        objektHash = document.getElementById('authHash');
        objektHash.value = MD5(objektHeslo.value);
        objektHeslo.value = "";
        return true;
    }
    catch (e)
    {
        //	alert("Nelze se přihlásit. Prosím kontaktujte uživatelskou podporu.");
        alert(hlaskaUzivatelskaPodpora);
        return false;
    }
}

function zobraz_filtrovani() {
    var visibility = $('div#tabulka_filtrovani').css("display");

    if (visibility == 'block') {
        $('div#tabulka_filtrovani').css("display", "none");
        $('#zobrazeni_filtru').html(hlaskaZobrazFiltr);
    } else {
        $('div#tabulka_filtrovani').css("display", "block");
        $('#zobrazeni_filtru').html(hlaskaSkryjFiltr);
    }
}

function edituj_zaznam(what) {

    html_zapis();
    return $('form#editacni_formular').valid();
}
function check(what) {
    alert("check");
    //($(this).validate());
}

// NEFUNKCE

/*window.onload = function() {
 // automaticke odhlaseni
 //setTimeout("alert(hlaskaOdhlaseni);window.location='/?odhlasit=1';",3600000);
 }*/

var html_zapis_zasobnik = Array();


// EDITACNI ROZHRANI

var polozkaPodformular = Array();
var indexSkupina = Array();
var zasobnikEditor = Array();
var zasobnikKalendar = Array();
var zasobnikSoubor = Array();
var zasobnikObrazek = Array();

function vlozSkupinu(nazev, originalId)
{
    //alert(nazev);
    if (indexSkupina[nazev])
    {
        indexSkupina[nazev] = indexSkupina[nazev] + 1;
    }
    else
    {
        indexSkupina[nazev] = 1;
    }

    id_skupina = indexSkupina[nazev] * -1;

    //var skupinaObal = document.getElementById("skupina__" + nazev);
    var skupinaObal = $("div#skupina__" + nazev + " div.ibox-content");
    var novyPodformular = document.createElement("div");
    var idPodformular = "polozka_skupina_" + nazev + "_index_" + indexSkupina[nazev];
    novyPodformular.setAttribute("id", idPodformular);

    var htmlPolozka = polozkaPodformular[nazev];
    htmlPolozka = htmlPolozka.replace(/%index%/gi, indexSkupina[nazev]);
    htmlPolozka = htmlPolozka.replace(/%id_zaznam_skupina%/gi, id_skupina);

    var html = "<div class=\"well\">";

    html += "<div class=\"pull-right\"><a class=\"btn btn-danger btn-xs\" href=\"#\" onclick=\"odeberSkupinu('" + nazev + "','" + idPodformular + "'); return false;\"><i class=\"fa fa-minus\"></i>&#160;" + hlaskaOdeberSkupinu + "</a>&#160;<a class=\"btn btn-info btn-xs\" href=\"#\" onclick=\"duplikujSkupinu('" + nazev + "','" + idPodformular + "'); return false;\"><i class=\"fa fa-copy\"></i>&#160;" + hlaskaDuplikujSkupinu + "</a>&#160;</div>";
    html += "<input type=\"hidden\" name=\"editace[" + nazev + "][" + indexSkupina[nazev] + "][id]\" value=\"" + id_skupina + "\" />";
    html += htmlPolozka;
    html += "</div>";

    novyPodformular.innerHTML = html;
    skupinaObal.append(novyPodformular);
    if (originalId) {

        var newId = 'polozka_skupina_' + nazev + '_index_' + (-1 * id_skupina);
        //alert(originalId+"|"+newId);
        html_zapis();
        $('div#' + originalId + ' div.form-group div input:text').each(function (index) {
            var v = $(this).val();

            $('div#' + newId + ' div.form-group div input:text:eq(' + index + ')').val(v);
        });
        $('div#' + originalId + ' div.form-group div select').each(function (index) {
            var v = $(this).val();
            $('div#' + newId + ' div.form-group div select:eq(' + index + ') option[value=' + v + ']').attr('selected', 'selected');
        });
        $('div#' + originalId + ' div.form-group div textarea').each(function (index) {
            var v = $(this).val();
            $('div#' + newId + ' div.form-group div textarea:eq(' + index + ')').val(v);
        });
    }
    for (i = 0; i < zasobnikEditor[nazev].length; i++)
    {
        //alert(zasobnikEditor[nazev][i]);
        zaregistruj_editor(nazev + "__" + id_skupina + "__" + zasobnikEditor[nazev][i]);
        tinymce.init({
            // General options

            selector: "textarea#" + nazev + "__" + id_skupina + "__" + zasobnikEditor[nazev][i] + "_editor",
            theme: 'modern',
            language: 'cs',
            convert_urls : false,
            elements : 'nourlconvert',
            relative_urls: false,
            plugins: "autolink,lists,image,table,link,searchreplace,wordcount,visualblocks,visualchars,code,insertdatetime,nonbreaking",
            min_height: 200,
            link_list: link_list_array,
            image_list: image_list_array,
            image_advtab: true,
            toolbar: "styleselect | undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent |  link unlink anchor | image | print preview code",
            style_formats: [
                {title: 'Nadpis H1', block: 'h1'},
                {title: 'Nadpis H2', block: 'h2'},
                {title: 'Nadpis H3', block: 'h3'},
                {title: 'Nadpis H4', block: 'h4'},
                {title: 'Odstavec', block: 'p'}
            ]


        });
    }

    for (i = 0; i < zasobnikSoubor[nazev].length; i++)
    {
        zaregistrujUploadify(-1 * i, nazev + "__" + id_skupina + "__" + zasobnikSoubor[nazev][i], 'soubor', true);
    }

    for (i = 0; i < zasobnikObrazek[nazev].length; i++)
    {
        zaregistrujUploadify(-1 * i, nazev + "__" + id_skupina + "__" + zasobnikObrazek[nazev][i], 'obrazek', true);
    }
    return -1 * id_skupina;
}

function odeberSkupinu(nazev, id)
{
    //var skupinaObal = document.getElementById("skupina__" + nazev);
    //var skupinaObal = $("div#skupina__" + nazev+" div.ibox-content");
    //var skupina = document.getElementById(id);
    //skupinaObal.removeChild(skupina);
    $('#' + id).remove();
}
function duplikujSkupinu(nazev, originalId)
{
    var newId = 'polozka_skupina_' + nazev + '_index_' + vlozSkupinu(nazev, originalId);
    //alert("original ID:" + id + ", new ID:" + newId);
    duplicateValues(originalId, newId, nazev);
}
function duplicateValues(originalId, newId, nazev) {
    //alert(originalId+"|"+newId);
    //alert('div#'+originalId+' div.form-group div');

}

function zaregistrujPolozku(datovy_typ, nazev, popisek)
{
    html = "<div>";

    html = "<div>";
    html = "<div>";
    html = "<div>";

    html += "</div>";
}

function zobrazitSkrytElement(id)
{
    obj = document.getElementById(id);
    akt = obj.style.display;
    nov = (akt == 'none') ? 'block' : 'none';
    obj.style.display = nov;
    return true;
}

function provedZmenuHesla()
{
    try
    {
        try
        {
            stareHeslo = document.getElementById("authHeslo_stare").value;
            noveHeslo1 = document.getElementById("authHeslo_nove1").value;
            noveHeslo2 = document.getElementById("authHeslo_nove2").value;
        }
        catch (e)
        {
            throw "NeniFormular";
        }

        if (noveHeslo1 == noveHeslo2) {
            if (noveHeslo1.match(/(?=^.{8,}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$/)) {
                //document.getElementById("authHeslo_stare").value = MD5(stareHeslo);
                return true;
            }
            throw "NeniBezpecne";
        }
        throw "NeshodujeSe";
    }
    catch (e)
    {
        if (e == "NeniFormular")
            alert("Nelze změnit heslo. Přejděte na formulář pro změnu hesla, prosím.");
        else if (e == "NeniBezpecne")
            alert("Nové heslo neodpovídá požadavkům na bezpečnost. Musí obsahovat alespoň jedno číslo nebo speciální znak, alespoň jedno velké písmeno, alespoň jedno malé písmeno, musí být alespoň 8 znaků dlouhé.");
        else if (e == "NeshodujeSe")
            alert("Položky pro nové heslo se neshodují. Zopakujte prosím zadání.");
        else
            alert("Omlouváme se, při ověřování hesla nastala blíže nespecifikovaná chyba. Kontaktujte prosím uživatelskou podpodu.");

        return false;
    }
}

function filesizeVystup(size) {
    var i = 0;
    var iec = Array("B", "kB", "MB", "GB", "TB", "PB", "EB", "ZB", "YB");

    while ((size / 1024.0000) > 1) {
        size = size / 1024.0000;
        i++;
    }

    return Math.round(size * 100, 2) / 100 + iec[i];
}
