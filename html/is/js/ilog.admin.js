$(document).ready(function() {


    tinymce.init({
        // General options

        selector: "textarea.tinyMCE",
        content_css : "/css/main-editor.css",
        theme: 'modern',
        language: 'cs',
        relative_urls: false,
        plugins: 'autolink,lists,image,table,link,searchreplace,wordcount,visualblocks,visualchars,code,insertdatetime,nonbreaking',
        link_list: link_list_array,
        image_list: image_list_array,
        image_advtab: true,
        min_height: 400,
        toolbar: "styleselect | undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent |  link unlink anchor | image | print preview code",
        style_formats: [
            
            
            {title: 'Nadpis H1', block: 'h1'},
            {title: 'Nadpis H2', block: 'h2'},
            {title: 'Nadpis H3', block: 'h3'},
            {title: 'Nadpis H4', block: 'h4'},
            {title: 'Odstavec', block: 'p'},
            {title: 'Obrázek Vlevo (obtékání textem zprava)', inline : 'span', classes : 'img-float-left'},
            {title: 'Obrázek Vpravo (obtékání textem zleva)', inline : 'span', classes : 'img-float-right'}
        ]


    });

    $("#obsah table tr:even td").addClass("even");
    $("#obsah table tr:odd td").addClass("odd");
    $("a.button.detail").button({
        icons: {
            primary: 'ui-icon-zoomin'
        }
    });
    $(".button.editace").button({
        icons: {
            primary: 'ui-icon-pencil'
        }
    });
    $(".button.smazat").button({
        icons: {
            primary: 'ui-icon-trash'
        }
    });
    $("a.button._editace").button({
        icons: {
            primary: 'ui-icon-plus'
        }
    });

    $("button.button.ok").button({
        icons: {
            primary: 'ui-icon-check'
        }
    });

    $("button.button.use").button({
        icons: {
            primary: 'ui-icon-disk'
        }
    });
    $("button.button.cancel").button({
        icons: {
            primary: 'ui-icon-cancel'
        }
    });
    $("button.button.back").button({
        icons: {
            primary: 'ui-icon-arrowthick-1-w'
        }
    });
    $("button.button.refresh").button({
        icons: {
            primary: 'ui-icon-refresh'
        }
    });
    $("button.button.show").button({
        icons: {
            primary: 'ui-icon-arrowthickstop-1-s'
        }
    });
    $("button.button.login").button({
        icons: {
            primary: 'ui-icon-key'
        }
    });
    $(".button._export").button({
        icons: {
            primary: 'ui-icon-transfer-e-w'
        }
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
    var novaSkupina = false;
    $('#' + id_polozka).uploadify({
        uploader: '/js/jquery.uploadify/uploadify.swf',
        script: '/js/jquery.uploadify/uploadify.php',
        cancelImg: '/js/jquery.uploadify/cancel.png',
        auto: true,
        multi: multiple,
        buttonText: hlaskaUploadifyProchazet,
        sizeLimit: 41943040,
        method: 'POST',
        folder: typ_soubor == 'obrazek' ? '/upload/obrazek/original' : '/upload/soubor/original',
        fileExt: typ_soubor == 'obrazek' ? '*.jpg;*.gif;*.png' : '*.*',
        fileDesc: typ_soubor == 'obrazek' ? 'Images (*.jpg;*.gif;*.png)' : 'All files (*.*)',
        scriptData: {
            'idSoubor': id_soubor,
            'typSoubor': typ_soubor
        },
        onComplete: function(event, ID, fileObj, response, data) {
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
            //alert(hlaskaUploadifySouborNahran);

            if (!novaSkupina)
                novaSkupina = true;
        }
    });
}

function html_zapis() {
    var id_editor;
    var id_polozka;

    for (i = 0; i < html_zapis_zasobnik.length; i++)
    {
        id_polozka = html_zapis_zasobnik[i];
        id_editor = id_polozka + '_editor';
        document.getElementById(id_polozka).value = tinymce.get(id_editor).getContent();
        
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
    objekt = document.getElementById("tabulka_filtrovani");
    objekt.style.display = (objekt.style.display == "none") ? "block" : "none";

    //document.getElementById("zobrazeni_filtru").innerHTML = (objekt.style.display == "none") ? "Zobraz filtr ( + )" : "Skryj filtr ( - )";
    document.getElementById("zobrazeni_filtru").innerHTML = (objekt.style.display == "none") ? hlaskaZobrazFiltr + " ( + )" : hlaskaSkryjFiltr + " ( - )";
}

function edituj_zaznam() {
    html_zapis();
    return true;
}

// NEFUNKCE

window.onload = function() {
    // automaticke odhlaseni
    //setTimeout("alert(hlaskaOdhlaseni);window.location='/?odhlasit=1';",3600000);
}

var html_zapis_zasobnik = Array();


// EDITACNI ROZHRANI

var polozkaPodformular = Array();
var indexSkupina = Array();
var zasobnikEditor = Array();
var zasobnikKalendar = Array();
var zasobnikSoubor = Array();
var zasobnikObrazek = Array();

function vlozSkupinu(nazev)
{
    if (indexSkupina[nazev])
    {
        indexSkupina[nazev] = indexSkupina[nazev] + 1;
    }
    else
    {
        indexSkupina[nazev] = 1;
    }

    id_skupina = indexSkupina[nazev] * -1;

    var skupinaObal = document.getElementById("skupina__" + nazev);
    var novyPodformular = document.createElement("div");
    var idPodformular = "polozka_skupina_" + nazev + "_index_" + indexSkupina[nazev];
    novyPodformular.setAttribute("id", idPodformular);

    var htmlPolozka = polozkaPodformular[nazev];
    htmlPolozka = htmlPolozka.replace(/%index%/gi, indexSkupina[nazev]);
    htmlPolozka = htmlPolozka.replace(/%id_zaznam_skupina%/gi, id_skupina);

    var html = "";
    html += "<div class=\"spacer\">&nbsp;</div>";
    html += "<div class=\"zarovnani_vpravo\"><a href=\"#\" onclick=\"odeberSkupinu('" + nazev + "','" + idPodformular + "'); return false;\">" + hlaskaOdeberSkupinu + "</a></div>";
    html += "<input type=\"hidden\" name=\"editace[" + nazev + "][" + indexSkupina[nazev] + "][id]\" value=\"" + id_skupina + "\" />";
    html += htmlPolozka;
    html += "<div class=\"oddelovac\">&nbsp;</div>";

    novyPodformular.innerHTML = html;
    skupinaObal.appendChild(novyPodformular);

    for (i = 0; i < zasobnikEditor[nazev].length; i++)
    {
        zaregistruj_editor(nazev + "__" + id_skupina + "__" + zasobnikEditor[nazev][i]);
        tinymce.init({
          // General options
  
          selector: "textarea#"+nazev + "__" + id_skupina + "__" + zasobnikEditor[nazev][i]+"_editor",
          theme: 'modern',
          language: 'cs',
          relative_urls: false,
          plugins: "autolink,lists,image,table,link,searchreplace,wordcount,visualblocks,visualchars,code,insertdatetime,nonbreaking",
          min_height: 400,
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
}

function odeberSkupinu(nazev, id)
{
    var skupinaObal = document.getElementById("skupina__" + nazev);
    var skupina = document.getElementById(id);
    skupinaObal.removeChild(skupina);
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
                document.getElementById("authHeslo_stare").value = MD5(stareHeslo);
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
