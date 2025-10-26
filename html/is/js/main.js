var globalTabKlientSelectItems = "";
var globalCisStavZakazkaSelectItems = "";
var globalCisPopisZakazkaSelectItems = "";
var globalRefreshZakazky = false;
var globalRefreshOvereni = false;
var globalRefreshOvereniKopie = false;
var globalJeAdmin = false;
var globalIdUzivatel = 0;
var idDataButton = 0;
var globalServerHome = "http://geomap-is.local/"
var globalKatastralniUzemiBH = new Bloodhound({
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace("value"),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
    remote: "/scripts/json/getTabKatastralniUzemi.php?suggest=true&searchString=%QUERY",
    limit: 15
});
var globalKlientKOBH = new Bloodhound({
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace("value"),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
    remote: "/scripts/json/getTabKlient.php?suggest=true&searchString=%QUERY",
    limit: 15
});
var globalZakazkaBH = new Bloodhound({
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace("value"),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
    remote: "/scripts/json/getTabZakazka.php?suggest=true&searchString=%QUERY",
    limit: 15
});
var globalOvereniBH = new Bloodhound({
    datumTokenizer: Bloodhound.tokenizers.obj.whitespace("value"),
    queryTokenizer: Bloodhound.tokenizers.whitespace,
    remote: "/scripts/json/getTabOvereni.php?suggest=true&searchString=%QUERY",
    limit: 15
});

function proved_md5() {
    try {
        objektHeslo = $("input[name=authHeslo]").val();
        $("input[name=authHash]").val(MD5(objektHeslo));
        $("input[name=authHeslo]").val("")
    } catch (a) {
        return false
    }
}

function isEmail(textToCheck) {
    var pattern = new RegExp(/^[+a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i);
    var result = pattern.test(textToCheck);
    return result;
}

function startManage() {
    $.getJSON("/scripts/json/getUserInfo.php", function (data) {
        switch (data.result) {
            case "1":
                var items = [];
                $.each(data.roles, function (key, val) {
                    key = String(key);
                    $.each(data.roles[key], function (key1, val1) {
                        if (key1 == "popisek_role") {
                            items.push(val1)
                        }
                        if (key1 == "id_role") {
                            if (val1 == "1") {
                                globalJeAdmin = 1
                            }
                        }
                    })
                });
                globalIdUzivatel = data.data["id_uzivatel"];
                $("a.menu").click(function () {
                    $("ul.nav li.active").removeClass("active");
                    $(this).parent().addClass("active");
                    id = $(this).attr("id");
                    switch (id) {
                        case "klienti":
                            klienti();
                            break;
                        case "zakazky":
                            zakazky();
                            break;
                        case "overeni":
                            overeni();
                            break;
                        case "overeniKopie":
                            overeniKopie();
                            break;
                        case "uzivatele":
                            uzivatele();
                            break;
                        case "ciselniky":
                            ciselniky();
                            break;
                        case "vzkaznik":
                            vzkaznik();
                            break;
                        case "dashboard":
                            dashboard();
                            break;
                        default:
                            home();
                            break;
                    }
                    return false
                });
                globalKatastralniUzemiBH.initialize();
                globalKlientKOBH.initialize();
                globalZakazkaBH.initialize();
                globalOvereniBH.initialize();
                home();
                buttonManagement();
                selectManagement();
                inputManagement();
        }
    })
}

function home() {
    $(".content").hide();
    if ($(".home").length > 0) {
        $(".home").show()
    } else {
        $("#page-wrapper").append($('<div class="content home"></div>'));
        $(".home").html('<h1>Přehled zakázek<small>Statistický přehled</small><a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="home"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("home");
        $c_start = $('<div class="row" id="pocty_zakazek"></div>');
        $c_start_1 = $('<div class="row" id="pocty_zakazek_1"></div>');
        $c = $('<div class="row"></div>');
        $c_1 = $('<div class="row"></div>');
        $s1 = $('<div class="col-lg-6"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> Zakázky založené</h3></div> <div class="panel-body"><div class="table-responsive" id="c11"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
        $s3 = $('<div class="col-lg-6"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-spinner"></i> Zakázky na katastru</h3></div> <div class="panel-body"><div class="table-responsive" id="c13"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
        $s4 = $('<div class="col-lg-6"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-bell-o"></i> Zakázky čekající na klienta</h3></div> <div class="panel-body"><div class="table-responsive" id="c14"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
        $c.append($s1);
        $c.append($s3);
        $c_1.append($s4);
        $.getJSON("/scripts/json/getUserInfo.php?full=1", function (data) {
            switch (data.result) {
                case "1":
                    /*
                    var n = 0;
                    $c_vzkaznik = $('<div class="row" id="c_vzkaznik"></div>');

                    $.each(data.vzkaznikIds, function (vzkaznikKey, vzkaznikValue) {
                        $c_vzkaznikUser = $('<div class="col-lg-3 col-sm-4 col-xs-6"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-bullhorn"></i> '+data.vzkaznikIds[vzkaznikKey]['nazev_uzivatel']+'</h3></div> <div class="panel-body"><div id="c_vzkaznik_'+data.vzkaznikIds[vzkaznikKey]['id_autor_vzkaznik']+'"></div></div></div></div>');
                        $c_vzkaznik.append($c_vzkaznikUser);
                    });
                    $(".home").append($c_vzkaznik);

                    $.each(data.vzkaznik, function (o, t) {
                        o = String(o);
                        var id_autor_vzkaznik = "";
                        var popis_vzkaznik = "";
                        var datum_vzkaznik_od = "";
                        var datum_vzkaznik_do = "";
                        var nazev_uzivatel = "";
                        var je_dovolena = "0";
                        $.each(data.vzkaznik[o], function (key, value) {
                            if (key == "popis_vzkaznik") {
                                popis_vzkaznik = value;
                            }if (key == "id_autor_vzkaznik") {
                                id_autor_vzkaznik = value;
                            }
                            if (key == "datum_vzkaznik_od") {
                                datum_vzkaznik_od = value;
                            }
                            if (key == "datum_vzkaznik_do") {
                                datum_vzkaznik_do = value;
                            }
                            if (key == "nazev_uzivatel") {
                                nazev_uzivatel = value;
                            }
                            if (key == "je_dovolena") {
                                je_dovolena = value;
                            }
                            n++
                        });
                        if (parseInt(je_dovolena)==0) {
                            infoMessage("info", "div#c_vzkaznik_" + id_autor_vzkaznik, '<strong> ' + datum_vzkaznik_od + " - " + datum_vzkaznik_do + "</strong><br/>" + popis_vzkaznik);
                        } else {
                            infoMessage("warningLite", "div#c_vzkaznik_" + id_autor_vzkaznik, '<strong> ' + datum_vzkaznik_od + " - " + datum_vzkaznik_do + "</strong><br/>" + popis_vzkaznik);
                        }
                    });
                    if (n > 0) {
                    }
                     */
                    $(".home").append($c_start);
                    $(".home").append($c);
                    $(".home").append($c_start_1);
                    $(".home").append($c_1);
                    var z1 = "0";
                    var z2 = "0";
                    var z4 = "0";
                    var z7 = "0";
                    $.each(data.pocty_zakazek, function (key, val) {
                        key = String(key);
                        id = "";
                        pocet = "";
                        $.each(data.pocty_zakazek[key], function (key1, val1) {
                            if (key1 == "id_stav_zakazka") {
                                id = val1
                            }
                            if (key1 == "pocet") {
                                pocet = val1
                            }
                        });
                        switch (id) {
                            case "1":
                                z1 = pocet;
                                break;
                            case "2":
                                z2 = pocet;
                                break;
                            case "4":
                                z4 = pocet;
                                break;
                            case "7":
                                z7 = pocet;
                                break
                        }
                    });
                    var s1Start = $('<div class="col-lg-6"><div class="panel panel-info"><div class="panel-heading"><div class="row"><div class="col-xs-6"><i class="fa fa-desktop fa-5x"></i></div><div class="col-xs-6 text-right"><p class="announcement-heading">' + z1 + '</p><p class="announcement-text">založeno</p></div></div></div><a href="#"><div class="panel-footer announcement-bottom"><div class="row"><div class="col-xs-6">všechny založené</div><div class="col-xs-6 text-right"><i class="fa fa-arrow-circle-right"></i></div></div></div></a></div></div>');
                    var s2Start = $('<div class="col-lg-6"><div class="panel panel-success"><div class="panel-heading"><div class="row"><div class="col-xs-6"><i class="fa fa-spinner fa-5x"></i></div><div class="col-xs-6 text-right"><p class="announcement-heading">' + z4 + '</p><p class="announcement-text">na katastru</p></div></div></div><a href="#"><div class="panel-footer announcement-bottom"><div class="row"><div class="col-xs-6">všechny na katastru</div><div class="col-xs-6 text-right"><i class="fa fa-arrow-circle-right"></i></div></div></div></a></div></div>');
                    var s3Start = $('<div class="col-lg-6"><div class="panel panel-danger"><div class="panel-heading"><div class="row"><div class="col-xs-6"><i class="fa fa-bell-o fa-5x"></i></div><div class="col-xs-6 text-right"><p class="announcement-heading">' + z7 + '</p><p class="announcement-text">čeká na klienta</p></div></div></div><a href="#"><div class="panel-footer announcement-bottom"><div class="row"><div class="col-xs-6">všechny čekající</div><div class="col-xs-6 text-right"><i class="fa fa-arrow-circle-right"></i></div></div></div></a></div></div>');
                    $("div#pocty_zakazek").append(s1Start);
                    $("div#pocty_zakazek").append(s2Start);
                    $("div#pocty_zakazek_1").append(s3Start);
                    var tableZalozeni = $('<table class="table table-bordered table-hover table-striped tablesorter"></table>');
                    var thead = $("<thead><tr><th>Č. zak</th><th>Klient</th><th>Zakázka</th><th>KÚ</th><TH>Zprac.</TH></tr></thead>");
                    var tbody = $("<tbody></tbody>");
                    var uzivatel = "";
                    var inicialy = "";
                    $.each(data.zalozene, function (key, value) {
                        key = String(key);
                        var cislo_zakazka = "";
                        var rok_zakazka = "";
                        var popis_zakazka = "";
                        var nazev_klient = "";
                        var ku_nazev = "";

                        $.each(data.zalozene[key], function (key1, value1) {
                            if (key1 == "cislo_zakazka") {
                                cislo_zakazka = value1
                            }
                            if (key1 == "rok_zakazka") {
                                rok_zakazka = value1
                            }
                            if (key1 == "popis_zakazka") {
                                popis_zakazka = value1
                            }
                            if (key1 == "nazev_klient") {
                                nazev_klient = value1
                            }
                            if (key1 == "ku_nazev") {
                                ku_nazev = value1
                            }
                            if (key1 == "uzivatel") {
                                uzivatel = value1
                            }
                            if (key1 == "inicialy") {
                                inicialy = value1
                            }
                        });
                        $tbody_tr = $("<tr><td><a href='#' class='linkDetail alertButton' id='klientFilterDetail' title='Vyfiltrovat zakázku v knize zakázek' data-cisloZakazka='" + cislo_zakazka + "' data-rokZakazka='" + rok_zakazka + "'>" + cislo_zakazka + "/" + rok_zakazka + "</a></td><td>" + nazev_klient + "</td><td>" + popis_zakazka + "</td><td>" + ku_nazev + "</td><td style='text-align: center'><span title='" + uzivatel + "'>" + inicialy + "</span></td></tr>");
                        tbody.append($tbody_tr)
                    });
                    tableZalozeni.append(thead);
                    tableZalozeni.append(tbody);
                    var j = $('<table class="table table-bordered table-hover table-striped tablesorter"></table>');
                    thead = $("<thead><tr><th>Č. zak</th><th>Klient</th><th>Zakázka</th><th>KÚ</th><TH>Zprac.</TH></tr></thead>");
                    tbody = $("<tbody></tbody>");
                    $.each(data.na_katastru, function (key, val) {
                        key = String(key);
                        var cislo_zakazka = "";
                        var rok_zakazka = "";
                        var popis_zakazka = "";
                        var nazev_klient = "";
                        var ku_nazev = "";
                        $.each(data.na_katastru[key], function (key1, value1) {
                            if (key1 == "cislo_zakazka") {
                                cislo_zakazka = value1
                            }
                            if (key1 == "rok_zakazka") {
                                rok_zakazka = value1
                            }
                            if (key1 == "popis_zakazka") {
                                popis_zakazka = value1
                            }
                            if (key1 == "nazev_klient") {
                                nazev_klient = value1
                            }
                            if (key1 == "ku_nazev") {
                                ku_nazev = value1
                            }
                            if (key1 == "uzivatel") {
                                uzivatel = value1
                            }
                            if (key1 == "inicialy") {
                                inicialy = value1
                            }
                        });
                        $tbody_tr = $("<tr><td><a href='#' class='linkDetail alertButton' id='klientFilterDetail' title='Vyfiltrovat zakázku v knize zakázek' data-cisloZakazka='" + cislo_zakazka + "' data-rokZakazka='" + rok_zakazka + "'>" + cislo_zakazka + "/" + rok_zakazka + "</a></td><td>" + nazev_klient + "</td><td>" + popis_zakazka + "</td><td>" + ku_nazev + "</td><td style='text-align: center'><span title='" + uzivatel + "'>" + inicialy + "</span></td></tr>");
                        tbody.append($tbody_tr)
                    });
                    j.append(thead);
                    j.append(tbody);
                    j = $('<table class="table table-bordered table-hover table-striped tablesorter"></table>');
                    thead = $("<thead><tr><th>Č. zak</th><th>Klient</th><th>Zakázka</th><th>KÚ</th><TH>Zprac.</TH></tr></thead>");
                    tbody = $("<tbody></tbody>");
                    $.each(data.na_katastru, function (key, val) {
                        key = String(key);
                        var cislo_zakazka = "";
                        var rok_zakazka = "";
                        var popis_zakazka = "";
                        var nazev_klient = "";
                        var ku_nazev = "";
                        $.each(data.na_katastru[key], function (key1, value1) {
                            if (key1 == "cislo_zakazka") {
                                cislo_zakazka = value1
                            }
                            if (key1 == "rok_zakazka") {
                                rok_zakazka = value1
                            }
                            if (key1 == "popis_zakazka") {
                                popis_zakazka = value1
                            }
                            if (key1 == "nazev_klient") {
                                nazev_klient = value1
                            }
                            if (key1 == "ku_nazev") {
                                ku_nazev = value1
                            }
                            if (key1 == "uzivatel") {
                                uzivatel = value1
                            }
                            if (key1 == "inicialy") {
                                inicialy = value1
                            }
                        });
                        $tbody_tr = $("<tr><td><a href='#' class='linkDetail alertButton' id='klientFilterDetail' title='Vyfiltrovat zakázku v knize zakázek' data-cisloZakazka='" + cislo_zakazka + "' data-rokZakazka='" + rok_zakazka + "'>" + cislo_zakazka + "/" + rok_zakazka + "</a></td><td>" + nazev_klient + "</td><td>" + popis_zakazka + "</td><td>" + ku_nazev + "</td><td style='text-align: center'><span title='" + uzivatel + "'>" + inicialy + "</span></td></tr>");
                        tbody.append($tbody_tr)
                    });
                    j.append(thead);
                    j.append(tbody);
                    var i = $('<table class="table table-bordered table-hover table-striped tablesorter"></table>');
                    thead = $("<thead><tr><th>Č. zak</th><th>Klient</th><th>Zakázka</th><th>KÚ</th><TH>Zprac.</TH></tr></thead>");
                    tbody = $("<tbody></tbody>");
                    $.each(data.cekajici, function (key, val) {
                        key = String(key);
                        var cislo_zakazka = "";
                        var rok_zakazka = "";
                        var popis_zakazka = "";
                        var nazev_klient = "";
                        var ku_nazev = "";

                        $.each(data.cekajici[key], function (key1, value1) {
                            if (key1 == "cislo_zakazka") {
                                cislo_zakazka = value1
                            }
                            if (key1 == "rok_zakazka") {
                                rok_zakazka = value1
                            }
                            if (key1 == "popis_zakazka") {
                                popis_zakazka = value1
                            }
                            if (key1 == "nazev_klient") {
                                nazev_klient = value1
                            }
                            if (key1 == "ku_nazev") {
                                ku_nazev = value1
                            }
                            if (key1 == "uzivatel") {
                                uzivatel = value1
                            }
                            if (key1 == "inicialy") {
                                inicialy = value1
                            }
                        });
                        $tbody_tr = $("<tr><td><a href='#' class='linkDetail alertButton' id='klientFilterDetail' title='Vyfiltrovat zakázku v knize zakázek' data-cisloZakazka='" + cislo_zakazka + "' data-rokZakazka='" + rok_zakazka + "'>" + cislo_zakazka + "/" + rok_zakazka + "</a></td><td>" + nazev_klient + "</td><td>" + popis_zakazka + "</td><td>" + ku_nazev + "</td><td style='text-align: center'><span title='" + uzivatel + "'>" + inicialy + "</span></td></tr>");
                        tbody.append($tbody_tr)
                    });
                    i.append(thead);
                    i.append(tbody);
                    $("#c11").html(tableZalozeni);
                    $("#c13").html(j);
                    $("#c14").html(i);
                    break
            }
        })
    }
}

function selectManagement() {
    $(document).on("change", ".alertSelect", function (g) {
        var idSelect = $(this).attr("id");
        var type = idSelect.substr(7, 1000);
        var pages = $("ul#" + type).bootstrapPaginator("getPages");
        var curPage = pages.current;
        var perPage = $("select#select_" + type + " option:selected").val();
        var f = getFilter($("div#row_" + type).next(), type);
        genTable(type, $("div#row_" + type).next().attr("id"), curPage, perPage, true, f)
    })
}

function getFilter(kde, table) {
    var c = "";
    $(".filtr", kde).each(function () {
        var e = $(this).data("filtr-field");
        var g = $(this).val();
        var h = $(this).attr("id");
        var f = $(this).data("filtr-value");
        if ($(this).hasClass("typeahead")) {
            if (h) {
                if (h.length > 1) {
                    if (g) {
                        g = f
                    } else {
                        g = ""
                    }
                }
            } else {
                g = ""
            }
        }
        if (g != "") {
            if (($(this).is("select")) || ($(this).hasClass("typeahead"))) {
                b = '{"field":"' + e + '","op":"eq","data":"' + g + '"}'
            } else {
                b = '{"field":"' + e + '","op":"cn","data":"' + g + '"}'
            }
            if (c == "") {
                c = b
            } else {
                c = c + "," + b
            }
        }
    });
    switch (table) {
        case "tab__overeni":
            var b = '{"field":"TOV.id_typ_overeni","op":"eq","data":"1"}';
            if (c == "") {
                c = b
            } else {
                c = c + "," + b
            }
            break;
        case "tab__overeni_kopie":
            var b = '{"field":"TOV.id_typ_overeni","op":"eq","data":"2"}';
            if (c == "") {
                c = b
            } else {
                c = c + "," + b
            }
            break
    }
    if (c == "") {
    } else {
        c = '_search=true&filters={"groupOp":"AND","rules":[' + c + "]}"
    }
    return c
}

function clearFilter(kde) {
    $(".filtr", kde).each(function () {
        $(this).val("")
    })
}

function inputManagement() {
    $(document).on("change", ".filtr", function (f) {
        if ($(this).hasClass("typeahead")) {
        } else {
            var idInput = $(this).attr("id");
            var valueInput = $(this).val();
            var table = $(this).parent().parent().parent().parent().data("table");
            var resultCode = getFilter($(this).parent().parent(), table);
            var loc = $(this).parent().parent().parent().parent().parent().attr("id");
            var pages = 1;
            var curPage = 1;
            var perPage = 10;
            if ($("ul#" + table).length > 0) {
                pages = $("ul#" + table).bootstrapPaginator("getPages");
                curPage = pages.current;
                perPage = $("select#select_" + table + " option:selected").val()
            } else {
                curPage = 1;
                perPage = 10
            }
            genTable(table, loc, curPage, perPage, true, resultCode)
        }
    });
}

function newKlient() {
    $m = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__klient">' +
        '<div class="form-group"><label for="nazev" class="col-sm-4 control-label">Název</label><div class="col-sm-8"><input type="text" class="form-control" name="nazev" id="nazev" placeholder="Název klienta" required/></div></div>' +
        '<div class="form-group"><label for="ic" class="col-sm-4 control-label">IČ</label><div class="col-sm-8"><input type="text" class="form-control" name="ic" id="ic" placeholder="Identifikační číslo klienta"/><a href="#" class="alertButton btn btn-success" id="buttonNewItemAres"><i class="fa fa-search"></i> Načíst z ARESu</a></div></div>' +
        '<div class="form-group"><label for="dic" class="col-sm-4 control-label">DIČ</label><div class="col-sm-8"><input type="text" class="form-control" name="dic" id="dic" placeholder="Daňové identifikační číslo klienta"/></div></div>' +
        '<div class="form-group"><label for="ulice" class="col-sm-4 control-label">Ulice, číslo</label><div class="col-sm-8"><input type="text" class="form-control" name="ulice" id="ulice" placeholder="Ulice a číslo poštovního spojení klienta"/></div></div>' +
        '<div class="form-group"><label for="mesto" class="col-sm-4 control-label">Město</label><div class="col-sm-8"><input type="text" class="form-control" name="mesto" id="mesto" placeholder="Město poštovního spojení klienta"/></div></div>' +
        '<div class="form-group"><label for="psc" class="col-sm-4 control-label">PSČ</label><div class="col-sm-8"><input type="text" class="form-control" name="psc" id="psc" placeholder="PSČ poštovního spojení klienta"/></div></div>' +
        '<div class="form-group"><label class="col-sm-4 control-label">Kontaktní osoba</label></div>' +
        '<div class="form-group"><label for="jmeno_klient_kontaktni_osoba" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno_klient_kontaktni_osoba" id="jmeno_klient_kontaktni_osoba" placeholder="Křestní jméno kontaktní osoby klienta"/></div></div>' +
        '<div class="form-group"><label for="prijmeni_klient_kontaktni_osoba" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni_klient_kontaktni_osoba" id="prijmeni_klient_kontaktni_osoba" placeholder="Příjmení kontaktní osoby klienta"/></div></div>' +
        '<div class="form-group"><label for="telefon_klient_kontaktni_osoba" class="col-sm-4 control-label">Telefon</label><div class="col-sm-8"><input type="text" class="form-control" name="telefon_klient_kontaktni_osoba" id="telefon_klient_kontaktni_osoba" placeholder="Telefonní spojení kontaktní osoby klienta"/></div></div>' +
        '<div class="form-group"><label for="email_klient_kontaktni_osoba" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input type="text" class="form-control" name="email_klient_kontaktni_osoba" id="email_klient_kontaktni_osoba" placeholder="E-mailové spojení kontaktní osoby klienta"/></div></div></form>');
    bootbox.dialog({
        message: $m, title: "Vložení nového klienta", buttons: {
            success: {
                label: "Vložit", className: "btn-success", callback: function () {
                    if ($("form#buttonNewItem_tab__klient").valid()) {
                        var nazev = $("input#nazev", "form#buttonNewItem_tab__klient").val();
                        var ic = $("input#ic", "form#buttonNewItem_tab__klient").val();
                        var dic = $("input#dic", "form#buttonNewItem_tab__klient").val();
                        var ulice = $("input#ulice", "form#buttonNewItem_tab__klient").val();
                        var mesto = $("input#mesto", "form#buttonNewItem_tab__klient").val();
                        var psc = $("input#psc", "form#buttonNewItem_tab__klient").val();
                        var jmeno_klient_kontaktni_osoba = $("input#jmeno_klient_kontaktni_osoba", "form#buttonNewItem_tab__klient").val();
                        var prijmeni_klient_kontaktni_osoba = $("input#prijmeni_klient_kontaktni_osoba", "form#buttonNewItem_tab__klient").val();
                        var telefon_klient_kontaktni_osoba = $("input#telefon_klient_kontaktni_osoba", "form#buttonNewItem_tab__klient").val();
                        var email_klient_kontaktni_osoba = $("input#email_klient_kontaktni_osoba", "form#buttonNewItem_tab__klient").val();
                        var h = itemSetRemove("add", null, null, "tab__klient", "nazev=" + nazev + "&ic=" + ic + "&dic=" + dic + "&ulice=" + ulice + "&mesto=" + mesto + "&psc=" + psc + "&jmeno_klient_kontaktni_osoba=" + jmeno_klient_kontaktni_osoba + "&prijmeni_klient_kontaktni_osoba=" + prijmeni_klient_kontaktni_osoba + "&telefon_klient_kontaktni_osoba=" + telefon_klient_kontaktni_osoba + "&email_klient_kontaktni_osoba=" + email_klient_kontaktni_osoba);
                        if (h > 0) {
                            if ($("form#buttonNewItem_tab__zakazka").length > 0) {
                                $("form#buttonNewItem_tab__zakazka input#id_klient").typeahead("val", nazev);
                                $("form#buttonNewItem_tab__zakazka input#id_klient").data("value", h)
                            } else if ($("form#buttonNewItem_tab__overeni").length > 0) {
                                $("form#buttonNewItem_tab__overeni input#id_klient").typeahead("val", nazev);
                                $("form#buttonNewItem_tab__overeni input#id_klient").data("value", h)
                            } else {
                                infoMessage("success", "div#c5", "Nová položka databáze klientů byla vložena.");
                                genTable("tab__klient", "c5", 1, ($("select#select_tab__klient option:selected").length > 0) ? $("select#select_tab__klient option:selected").val() : 20, true, getFilter($("div#c5"), "tab__klient"))
                            }
                            globalTabKlientSelectItems = "";
                            globalRefreshZakazky = true;
                            return true
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__klient", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("form#buttonNewItem_tab__klient").validate({})
}

function editKlient() {
    var data = getItemDetail(idDataButton, "tab__klient");
    var dataKO = getItemDetail(idDataButton, "tab__klient_kontaktni_osoba");
    if (data.id != "") {
        var a = "";
        if (dataKO.kontaktni_osoby.length < 1) {
            a = '<div class="form-group" style="border-top:1px dotted silver;"><label class="col-sm-4 control-label">Nová kontaktní osoba</label></div>' +
                '<div class="form-group"><label for="jmeno_klient_kontaktni_osoba" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno_klient_kontaktni_osoba" id="jmeno_klient_kontaktni_osoba" placeholder="Křestní jméno kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="prijmeni_klient_kontaktni_osoba" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni_klient_kontaktni_osoba" id="prijmeni_klient_kontaktni_osoba" placeholder="Příjmení kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="telefon_klient_kontaktni_osoba" class="col-sm-4 control-label">Telefon</label><div class="col-sm-8"><input type="text" class="form-control" name="telefon_klient_kontaktni_osoba" id="telefon_klient_kontaktni_osoba" placeholder="Telefonní spojení kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="email_klient_kontaktni_osoba" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input type="text" class="form-control" name="email_klient_kontaktni_osoba" id="email_klient_kontaktni_osoba" placeholder="E-mailové spojení kontaktní osoby klienta" data-id="-1"/></div></div>'
        } else {
            $.each(dataKO.kontaktni_osoby, function (g, j) {
                g = String(g);
                var id_klient_kontaktni_osoba = "";
                var jmeno_klient_kontaktni_osoba = "";
                var prijmeni_klient_kontaktni_osoba = "";
                var telefon_klient_kontaktni_osoba = "";
                var email_klient_kontaktni_osoba = "";
                $.each(dataKO.kontaktni_osoby[g], function (k, l) {
                    if (k == "jmeno_klient_kontaktni_osoba") {
                        jmeno_klient_kontaktni_osoba = l;
                    }
                    if (k == "id_klient_kontaktni_osoba") {
                        id_klient_kontaktni_osoba = l;
                    }
                    if (k == "prijmeni_klient_kontaktni_osoba") {
                        prijmeni_klient_kontaktni_osoba = l;
                    }
                    if (k == "telefon_klient_kontaktni_osoba") {
                        telefon_klient_kontaktni_osoba = l;
                    }
                    if (k == "email_klient_kontaktni_osoba") {
                        email_klient_kontaktni_osoba = l;
                    }
                });
                a = a + '<div class="form-group" style="border-top:1px dotted silver;"><label class="col-sm-4 control-label">Kontaktní osoba</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + jmeno_klient_kontaktni_osoba + " " + prijmeni_klient_kontaktni_osoba + '<span class="pull-right">smazat?&#160;<input type="checkbox" name="smazat" data-id="' + id_klient_kontaktni_osoba + '"/></span></p></div></div>' +
                    '<div class="form-group"><label for="jmeno_klient_kontaktni_osoba" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno_klient_kontaktni_osoba" id="jmeno_klient_kontaktni_osoba" placeholder="Křestní jméno kontaktní osoby klienta" value="' + jmeno_klient_kontaktni_osoba + '" data-id="' + id_klient_kontaktni_osoba + '"/></div></div>' +
                    '<div class="form-group"><label for="prijmeni_klient_kontaktni_osoba" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni_klient_kontaktni_osoba" id="prijmeni_klient_kontaktni_osoba" placeholder="Příjmení kontaktní osoby klienta" value="' + prijmeni_klient_kontaktni_osoba + '" data-id="' + id_klient_kontaktni_osoba + '"/></div></div>' +
                    '<div class="form-group"><label for="telefon_klient_kontaktni_osoba" class="col-sm-4 control-label">Telefon</label><div class="col-sm-8"><input type="text" class="form-control" name="telefon_klient_kontaktni_osoba" id="telefon_klient_kontaktni_osoba" placeholder="Telefonní spojení kontaktní osoby klienta" value="' + telefon_klient_kontaktni_osoba + '" data-id="' + id_klient_kontaktni_osoba + '"/></div></div>' +
                    '<div class="form-group"><label for="email_klient_kontaktni_osoba" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input type="text" class="form-control" name="email_klient_kontaktni_osoba" id="email_klient_kontaktni_osoba" placeholder="E-mailové spojení kontaktní osoby klienta" value="' + email_klient_kontaktni_osoba + '" data-id="' + id_klient_kontaktni_osoba + '"/></div></div>'
            });
            a = a + '<div class="form-group" style="border-top:1px dotted silver;"><label class="col-sm-4 control-label">Nová kontaktní osoba</label></div>' +
                '<div class="form-group"><label for="jmeno_klient_kontaktni_osoba" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno_klient_kontaktni_osoba" id="jmeno_klient_kontaktni_osoba" placeholder="Křestní jméno kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="prijmeni_klient_kontaktni_osoba" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni_klient_kontaktni_osoba" id="prijmeni_klient_kontaktni_osoba" placeholder="Příjmení kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="telefon_klient_kontaktni_osoba" class="col-sm-4 control-label">Telefon</label><div class="col-sm-8"><input type="text" class="form-control" name="telefon_klient_kontaktni_osoba" id="telefon_klient_kontaktni_osoba" placeholder="Telefonní spojení kontaktní osoby klienta" data-id="-1"/></div></div>' +
                '<div class="form-group"><label for="email_klient_kontaktni_osoba" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input type="text" class="form-control" name="email_klient_kontaktni_osoba" id="email_klient_kontaktni_osoba" placeholder="E-mailové spojení kontaktní osoby klienta" data-id="-1"/></div></div>'
        }
        $m = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__klient">' +
            '<div class="form-group"><label for="nazev" class="col-sm-4 control-label">Název</label><div class="col-sm-8"><input type="text" class="form-control" name="nazev" id="nazev" placeholder="Název klienta" value="' + data.nazev_klient + '" required/></div></div>' +
            '<div class="form-group"><label for="ic" class="col-sm-4 control-label">IČ</label><div class="col-sm-8"><input type="text" class="form-control" name="ic" id="ic" placeholder="Identifikační číslo klienta" value="' + data.ic_klient + '"/></div></div>' +
            '<div class="form-group"><label for="dic" class="col-sm-4 control-label">DIČ</label><div class="col-sm-8"><input type="text" class="form-control" name="dic" id="dic" placeholder="Daňové identifikační číslo klienta" value="' + data.dic_klient + '"/></div></div>' +
            '<div class="form-group"><label for="ulice" class="col-sm-4 control-label">Ulice, číslo</label><div class="col-sm-8"><input type="text" class="form-control" name="ulice" id="ulice" placeholder="Ulice a číslo poštovního spojení klienta" value="' + data.ulice_cislo_klient + '"/></div></div>' +
            '<div class="form-group"><label for="mesto" class="col-sm-4 control-label">Město</label><div class="col-sm-8"><input type="text" class="form-control" name="mesto" id="mesto" placeholder="Město poštovního spojení klienta" value="' + data.mesto_klient + '"/></div></div>' +
            '<div class="form-group"><label for="psc" class="col-sm-4 control-label">PSČ</label><div class="col-sm-8"><input type="text" class="form-control" name="psc" id="psc" placeholder="PSČ poštovního spojení klienta" value="' + data.psc_klient + '"/></div></div>' + a + "</form>")
    } else {
        $m = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__klient"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__klient", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: $m, title: "Editace položky klienta, ID:" + data.id, buttons: {
            success: {
                label: "Uložit", className: "btn-success", callback: function () {
                    if ($("form#buttonEditItem_tab__klient").valid()) {
                        var nazev = $("input#nazev", "form#buttonEditItem_tab__klient").val();
                        var ic = $("input#ic", "form#buttonEditItem_tab__klient").val();
                        var dic = $("input#dic", "form#buttonEditItem_tab__klient").val();
                        var ulice = $("input#ulice", "form#buttonEditItem_tab__klient").val();
                        var mesto = $("input#mesto", "form#buttonEditItem_tab__klient").val();
                        var psc = $("input#psc", "form#buttonEditItem_tab__klient").val();
                        var jmeno_klient_kontaktni_osoba = $('input#jmeno_klient_kontaktni_osoba[data-id="-1"]', "form#buttonEditItem_tab__klient").val();
                        var prijmeni_klient_kontaktni_osoba = $('input#prijmeni_klient_kontaktni_osoba[data-id="-1"]', "form#buttonEditItem_tab__klient").val();
                        var telefon_klient_kontaktni_osoba = $('input#telefon_klient_kontaktni_osoba[data-id="-1"]', "form#buttonEditItem_tab__klient").val();
                        var email_klient_kontaktni_osoba = $('input#email_klient_kontaktni_osoba[data-id="-1"]', "form#buttonEditItem_tab__klient").val();
                        var e = "";
                        $('input#jmeno_klient_kontaktni_osoba[data-id!="-1"]', "form#buttonEditItem_tab__klient").each(function () {
                            e += "&jmeno_klient_kontaktni_osoba_" + $(this).data("id") + "=" + $(this).val()
                        });
                        $('input#prijmeni_klient_kontaktni_osoba[data-id!="-1"]', "form#buttonEditItem_tab__klient").each(function () {
                            e += "&prijmeni_klient_kontaktni_osoba_" + $(this).data("id") + "=" + $(this).val()
                        });
                        $('input#telefon_klient_kontaktni_osoba[data-id!="-1"]', "form#buttonEditItem_tab__klient").each(function () {
                            e += "&telefon_klient_kontaktni_osoba_" + $(this).data("id") + "=" + $(this).val()
                        });
                        $('input#email_klient_kontaktni_osoba[data-id!="-1"]', "form#buttonEditItem_tab__klient").each(function () {
                            e += "&email_klient_kontaktni_osoba_" + $(this).data("id") + "=" + $(this).val()
                        });
                        $("input[name=smazat]:checked", "form#buttonEditItem_tab__klient").each(function () {
                            e += "&smazat_kontaktni_osoba_" + $(this).data("id") + "=1"
                        });
                        var l = itemSetRemove("save", idDataButton, null, "tab__klient", "nazev=" + nazev + "&ic=" + ic + "&dic=" + dic + "&ulice=" + ulice + "&mesto=" + mesto + "&psc=" + psc + "&jmeno_klient_kontaktni_osoba=" + jmeno_klient_kontaktni_osoba + "&prijmeni_klient_kontaktni_osoba=" + prijmeni_klient_kontaktni_osoba + "&telefon_klient_kontaktni_osoba=" + telefon_klient_kontaktni_osoba + "&email_klient_kontaktni_osoba=" + email_klient_kontaktni_osoba + e);
                        if (l) {
                            infoMessage("success", "div#c5", "Položka databáze klientů byla uložena.");
                            genTable("tab__klient", "c5", 1, ($("select#select_tab__klient option:selected").length > 0) ? $("select#select_tab__klient option:selected").val() : 20, true, getFilter($("div#c5"), "tab__klient"));
                            globalTabKlientSelectItems = "";
                            globalRefreshZakazky = true;
                            globalKlientKOBH.clear();
                            globalKlientKOBH.clearRemoteCache();
                            globalKlientKOBH.initialize(true);
                            return true
                        } else {
                            infoMessage("warning", "form#buttonEditItem_tab__klient", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("form#buttonEditItem_tab__klient").validate({})
}

function newZakazka() {
    var c = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__zakazka">' +
        '<div class="form-group"><label for="rok_zakazka" class="col-sm-4 control-label">Rok (číselná řada)</label><div class="col-sm-8"><select id="rok_zakazka" name="rok_zakazka" class="form-control">' + getSelectItems("tab__ciselna_rada_rok", null, 'sord=DESC&filters={"groupOp":"AND","rules":[{"field":"TCR.id_typ_ciselna_rada","op":"eq","data":"1"},{"field":"TCR.je_uzavrena_ciselna_rada","op":"eq","data":"0"}]}') + '</select></div></div>' +
        '<div class="form-group"><label for="id_stav_zakazka" class="col-sm-4 control-label">Stav</label><div class="col-sm-8"><select id="id_stav_zakazka" name="id_stav_zakazka" class="form-control">' + getSelectItems("cis__stav_zakazka__plain", 1, null) + '</select></div></div>' +
        '<div class="form-group"><label for="id_uzivatel" class="col-sm-4 control-label">Zpracovatel</label><div class="col-sm-8"><select id="id_uzivatel" name="id_uzivatel" class="form-control">' + getSelectItems("sys_tab__uzivatel", null, null) + '</select></div></div>' +
        '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-4"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" required/></div><div class="col-sm-4"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__klient"><i class="fa fa-plus-square"></i> nový klient</a></div></div>' +
        '<div class="form-group"><label for="id_katastralni_uzemi_zakazka" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" id="id_katastralni_uzemi_zakazka" required/></div></div>' +
        '<div class="form-group"><label for="datum_prijeti_zakazka" class="col-sm-4 control-label">Datum přijetí zakázky</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_prijeti_zakazka" required /></div></div>' +
        '<div class="form-group"><label for="pozadovany_termin_zakazka" class="col-sm-4 control-label">Požadované datum dokončení zakázky</label><div class="col-sm-8"><input class="date form-control" type="text" id="pozadovany_termin_zakazka"/></div></div>' +
        //'<div class="form-group"><label for="zpmz_zakazka" class="col-sm-4 control-label">ZPMZ</label><div class="col-sm-8"><input class="form-control" type="text" id="zpmz_zakazka"/></div></div>' +
        '<div class="form-group"><label for="evidencni_cislo_katastr_zakazka" class="col-sm-4 control-label">Evidenční číslo (PGP)</label><div class="col-sm-8"><input class="form-control" type="text" id="evidencni_cislo_katastr_zakazka"/></div></div>' +
        '<div class="form-group"><label for="popis_zakazka_default" class="col-sm-4 control-label">Popis (číselník)</label><div class="col-sm-8"><select id="popis_zakazka_default" name="popis_zakazka_default" class="form-control">' + getSelectItems("cis__popis_zakazka", null, null) + '</select></div></div>' +
        '<div class="form-group"><label for="popis_zakazka" class="col-sm-4 control-label">Popis zakázky</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_zakazka"></textarea></div></div>' +
        '<div class="form-group"><label for="interni_poznamka_zakazka" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><textarea class="form-control" type="text" id="interni_poznamka_zakazka"></textarea></div></div>' +
        '<div class="form-group"><label for="cena_bez_dph_zakazka" class="col-sm-4 control-label">Cena zakázky bez DPH</label><div class="col-sm-8"><input class="form-control" type="text" id="cena_bez_dph_zakazka"/></div></div></form>');
    bootbox.dialog({
        message: c, title: "Vložení nové zakázky", buttons: {
            success: {
                label: "Vložit", className: "btn-success", callback: function () {
                    if ($("form#buttonNewItem_tab__zakazka").valid()) {
                        var rok_zakazka = $("select#rok_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var id_stav_zakazka = $("select#id_stav_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var id_uzivatel = $("select#id_uzivatel", "form#buttonNewItem_tab__zakazka").val();
                        var id_klient = $("input#id_klient", "form#buttonNewItem_tab__zakazka").data("value");
                        var id_klient_osoba = $("input#id_klient", "form#buttonNewItem_tab__zakazka").data("value_ko");
                        var id_katastralni_uzemi_zakazka = $("input#id_katastralni_uzemi_zakazka", "form#buttonNewItem_tab__zakazka").data("value");
                        var datum_prijeti_zakazka = $("input#datum_prijeti_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var pozadovany_termin_zakazka = $("input#pozadovany_termin_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        //var zpmz_zakazka = $("input#zpmz_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var evidencni_cislo_katastr_zakazka = $("input#evidencni_cislo_katastr_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var cena_bez_dph_zakazka = $("input#cena_bez_dph_zakazka", "form#buttonNewItem_tab__zakazka").val();
                        var popis_zakazka = $("textarea#popis_zakazka", "form#buttonNewItem_tab__zakazka").val().replace(/\n\r?/g, "%0D%0A");
                        var interni_poznamka_zakazka = $("textarea#interni_poznamka_zakazka", "form#buttonNewItem_tab__zakazka").val().replace(/\n\r?/g, "%0D%0A");
                        var q = itemSetRemove("add", null, null, "tab__zakazka", "id_ciselna_rada=" + rok_zakazka + "&id_stav_zakazka=" + id_stav_zakazka + "&id_klient=" + id_klient + "&id_katastralni_uzemi_zakazka=" + id_katastralni_uzemi_zakazka + "&datum_prijeti_zakazka=" + datum_prijeti_zakazka + "&pozadovany_termin_zakazka=" + pozadovany_termin_zakazka + "&evidencni_cislo_katastr_zakazka=" + evidencni_cislo_katastr_zakazka + "&cena_bez_dph_zakazka=" + cena_bez_dph_zakazka + "&popis_zakazka=" + popis_zakazka + "&interni_poznamka_zakazka=" + interni_poznamka_zakazka + "&id_klient_kontaktni_osoba=" + id_klient_osoba + '&id_uzivatel=' + id_uzivatel); //+ "&zpmz_zakazka=" + zpmz_zakazka
                        if (q) {
                            infoMessage("success", "div#c8", "Nová položka databáze zakázek byla vložena.");
                            genTable("tab__zakazka", "c8", 1, ($("select#select_tab__zakazka option:selected").length > 0) ? $("select#select_tab__zakazka option:selected").val() : 50, true, getFilter($("div#c8"), "tab__zakazka"));
                            $(".home").remove();
                            return true
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__zakazka", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("input.typeaheadKU", "form#buttonNewItem_tab__zakazka").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKU",
            displayKey: "value",
            source: globalKatastralniUzemiBH.ttAdapter()
        }).on("typeahead:selected", function (object, item) {
            $(this).data("value", item.id)
        })
    });
    $("input.typeaheadKLKO", "form#buttonNewItem_tab__zakazka").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKLKO",
            displayKey: "value",
            source: globalKlientKOBH.ttAdapter()
        }).on("typeahead:selected", function (object, item) {
            if (item.id.indexOf("_") > 0) {
                $v = item.id.substr(0, item.id.indexOf("_"));
                $vk = item.id.substr(item.id.indexOf("_") + 1, 100);
                $(this).data("value", $v);
                $(this).data("value_ko", $vk)
            } else {
                $(this).data("value", item.id);
                $(this).data("value_ko", "")
            }
        })
    });
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    if (dd < 10) {
        dd = "0" + dd
    }
    if (mm < 10) {
        mm = "0" + mm
    }
    today = yyyy + "-" + mm + "-" + dd;
    $("input#datum_prijeti_zakazka", "form#buttonNewItem_tab__zakazka").val(today);
    $("input.date", "form#buttonNewItem_tab__zakazka").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    });
    $("form#buttonNewItem_tab__zakazka").validate({
        rules: {

            cena_bez_dph_zakazka: {required: false, range: [0, 100000000]}
        }
    });
    //zpmz_zakazka: {required: false, range: [0, 100000000]},

    $("select#popis_zakazka_default", "form#buttonNewItem_tab__zakazka").change(function (g) {
        var f = $("select#popis_zakazka_default option:selected", "form#buttonNewItem_tab__zakazka").text();
        $("textarea#popis_zakazka", "form#buttonNewItem_tab__zakazka").val(f)
    })
}

function editZakazka() {
    var itemData = getItemDetail(idDataButton, "tab__zakazka");
    var mess = "";
    if (itemData.id != "") {
        mess = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__zakazka">' +
            '<div class="form-group"><label for="rok_zakazka" class="col-sm-4 control-label">Číslo / Rok zakázky</label><div class="col-sm-8">' + itemData.cislo_zakazka + "/" + itemData.rok_zakazka + '</div></div>' +
            '<div class="form-group"><label for="id_stav_zakazka" class="col-sm-4 control-label">Stav</label><div class="col-sm-8"><select id="id_stav_zakazka" name="id_stav_zakazka" class="form-control">' + getSelectItems("cis__stav_zakazka__plain", itemData.id_stav_zakazka, null) + '</select></div></div>' +
            '<div class="form-group"><label for="id_uzivatel" class="col-sm-4 control-label">Zpracovatel</label><div class="col-sm-8"><select id="id_uzivatel" name="id_uzivatel" class="form-control">' + getSelectItems("sys_tab__uzivatel", itemData.id_uzivatel, null) + '</select></div></div>' +
            '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" name="id_klient" required data-value="' + itemData.id_klient + '" data-value_ko="' + itemData.id_klient_kontaktni_osoba + '" value="' + itemData.klient_ko + '"/></div></div>' +
            '<div class="form-group"><label for="id_katastralni_uzemi_zakazka" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" name="id_katastralni_uzemi_zakazka" id="id_katastralni_uzemi_zakazka" required data-value="' + itemData.id_katastralni_uzemi_zakazka + '" value="' + itemData.KU_NAZEV + '"/></div></div>' +
            '<div class="form-group"><label for="datum_prijeti_zakazka" class="col-sm-4 control-label">Datum přijetí zakázky</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_prijeti_zakazka" required value="' + itemData.datum_prijeti_zakazka + '" /></div></div>' +
            '<div class="form-group"><label for="pozadovany_termin_zakazka" class="col-sm-4 control-label">Požadované datum dokončení zakázky</label><div class="col-sm-8"><input class="date form-control" type="text" id="pozadovany_termin_zakazka" value="' + itemData.pozadovany_termin_zakazka + '"/></div></div>' +
            //'<div class="form-group"><label for="zpmz_zakazka" class="col-sm-4 control-label">ZPMZ</label><div class="col-sm-8"><input class="form-control" type="text" id="zpmz_zakazka" value="' + itemData.zpmz_zakazka + '"/></div></div>' +
            '<div class="form-group"><label for="evidencni_cislo_katastr_zakazka" class="col-sm-4 control-label">Evidenční číslo (PGP)</label><div class="col-sm-8"><input class="form-control" type="text" id="evidencni_cislo_katastr_zakazka" value="' + itemData.evidencni_cislo_katastr_zakazka + '"/></div></div>' +
            '<div class="form-group"><label for="popis_zakazka_default" class="col-sm-4 control-label">Popis (číselník)</label><div class="col-sm-8"><select id="popis_zakazka_default" name="popis_zakazka_default" class="form-control">' + getSelectItems("cis__popis_zakazka", null, null) + '</select></div></div>' +
            '<div class="form-group"><label for="popis_zakazka" class="col-sm-4 control-label">Popis zakázky</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_zakazka">' + itemData.popis_zakazka + '</textarea></div></div>' +
            '<div class="form-group"><label for="interni_poznamka_zakazka" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><textarea class="form-control" type="text" id="interni_poznamka_zakazka">' + itemData.interni_poznamka_zakazka + '</textarea></div></div>' +
            '<div class="form-group"><label for="cena_bez_dph_zakazka" class="col-sm-4 control-label">Cena zakázky bez DPH</label><div class="col-sm-8"><input class="form-control" type="text" id="cena_bez_dph_zakazka" value="' + itemData.cena_bez_dph_zakazka + '"/></div></div></form>');

    } else {
        mess = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__zakazka"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__zakazka", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: mess,
        title: "Editace položky zakázky, ID:" + itemData.id + " (číslo zakázky: " + itemData.cislo_zakazka + "/" + itemData.rok_zakazka + ")",
        buttons: {
            success: {
                label: "Uložit", className: "btn-success", callback: function () {
                    if ($("form#buttonEditItem_tab__zakazka").valid()) {
                        var id_stav_zakazka = $("select#id_stav_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        var id_uzivatel = $("select#id_uzivatel", "form#buttonEditItem_tab__zakazka").val();
                        var id_klient = $("input#id_klient", "form#buttonEditItem_tab__zakazka").data("value");
                        var id_klientKontakt = $("input#id_klient", "form#buttonEditItem_tab__zakazka").data("value_ko");
                        var id_katastralni_uzemi_zakazka = $("input#id_katastralni_uzemi_zakazka", "form#buttonEditItem_tab__zakazka").data("value");
                        var datum_prijeti_zakazka = $("input#datum_prijeti_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        var pozadovany_termin_zakazka = $("input#pozadovany_termin_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        //var zpmz_zakazka = $("input#zpmz_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        var evidencni_cislo_katastr_zakazka = $("input#evidencni_cislo_katastr_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        var cena_bez_dph_zakazka = $("input#cena_bez_dph_zakazka", "form#buttonEditItem_tab__zakazka").val();
                        var popis_zakazka = $("textarea#popis_zakazka", "form#buttonEditItem_tab__zakazka").val().replace(/\n\r?/g, "%0D%0A");
                        var interni_poznamka_zakazka = $("textarea#interni_poznamka_zakazka", "form#buttonEditItem_tab__zakazka").val().replace(/\n\r?/g, "%0D%0A");
                        var resultCode = itemSetRemove("save", idDataButton, null, "tab__zakazka", "&id_uzivatel=" + id_uzivatel + "&id_stav_zakazka=" + id_stav_zakazka + "&id_klient=" + id_klient + "&id_katastralni_uzemi_zakazka=" + id_katastralni_uzemi_zakazka + "&datum_prijeti_zakazka=" + datum_prijeti_zakazka + "&pozadovany_termin_zakazka=" + pozadovany_termin_zakazka + "&evidencni_cislo_katastr_zakazka=" + evidencni_cislo_katastr_zakazka + "&cena_bez_dph_zakazka=" + cena_bez_dph_zakazka + "&popis_zakazka=" + popis_zakazka + "&interni_poznamka_zakazka=" + interni_poznamka_zakazka + "&id_klient_kontaktni_osoba=" + id_klientKontakt); //+ "&zpmz_zakazka=" + zpmz_zakazka
                        if (resultCode) {
                            infoMessage("success", "div#c8", "Položka databáze zakázek byla uložena.");
                            genTable("tab__zakazka", "c8", 1, ($("select#select_tab__zakazka option:selected").length > 0) ? $("select#select_tab__zakazka option:selected").val() : 50, true, getFilter($("div#c8"), "tab__zakazka"));
                            $(".home").remove();
                            return true
                        } else {
                            infoMessage("warning", "form#buttonEditItem_tab__zakazka", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("textarea#popis_zakazka", "form#buttonEditItem_tab__zakazka").each(function () {
        var d = $(this).html();
        if (d.length > 0) {
            var c = /&lt;br\ \/&gt;/gi;
            $(this).html(d.replace(c, ""))
        }
    });
    $("textarea#interni_poznamka_zakazka", "form#buttonEditItem_tab__zakazka").each(function () {
        var d = $(this).html();
        if (d.length > 0) {
            var c = /&lt;br\ \/&gt;/gi;
            $(this).html(d.replace(c, ""))
        }
    });
    $("input.typeaheadKU", "form#buttonEditItem_tab__zakazka").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKU",
            displayKey: "value",
            source: globalKatastralniUzemiBH.ttAdapter()
        }).on("typeahead:selected", function (c, d) {
            $(this).data("value", d.id)
        })
    });
    $("input.typeaheadKLKO", "form#buttonEditItem_tab__zakazka").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKLKO",
            displayKey: "value",
            source: globalKlientKOBH.ttAdapter()
        }).on("typeahead:selected", function (c, d) {
            if (d.id.indexOf("_") > 0) {
                $v = d.id.substr(0, d.id.indexOf("_"));
                $vk = d.id.substr(d.id.indexOf("_") + 1, 100);
                $(this).data("value", $v);
                $(this).data("value_ko", $vk)
            } else {
                $(this).data("value", d.id);
                $(this).data("value_ko", "")
            }
        })
    });
    $("input.date", "form#buttonEditItem_tab__zakazka").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    });
    $("form#buttonEditItem_tab__zakazka").validate({
        rules: {

            cena_bez_dph_zakazka: {required: false, range: [0, 100000000]}
        }
    });
    //zpmz_zakazka: {required: false, range: [0, 100000000]},

    $("select#popis_zakazka_default", "form#buttonEditItem_tab__zakazka").change(function (c) {
        v = $("select#popis_zakazka_default option:selected", "form#buttonEditItem_tab__zakazka").text();
        $("textarea#popis_zakazka", "form#buttonEditItem_tab__zakazka").val(v)
    })
}

function showZakazka() {
    data = getItemDetail(idDataButton, "tab__zakazka");
    if (data.id != "") {
        $m = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__zakazka">' +
            '<div class="form-group"><label for="rok_zakazka" class="col-sm-4 control-label">Číslo / Rok zakázky</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.cislo_zakazka + "/" + data.rok_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="id_stav_zakazka" class="col-sm-4 control-label">Stav</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.nazev_stav_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="id_uzivatel" class="col-sm-4 control-label">Zpracovatel</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.uzivatel + '</p></div></div>' +
            '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.klient_ko + '</p></div></div>' +
            '<div class="form-group"><label for="id_katastralni_uzemi_zakazka" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.KU_NAZEV + '</p></div></div>' +
            '<div class="form-group"><label for="datum_prijeti_zakazka" class="col-sm-4 control-label">Datum přijetí zakázky</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.datum_prijeti_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="pozadovany_termin_zakazka" class="col-sm-4 control-label">Požadované datum dokončení zakázky</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.pozadovany_termin_zakazka + '</p></div></div>' +
            //'<div class="form-group"><label for="zpmz_zakazka" class="col-sm-4 control-label">ZPMZ</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.zpmz_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="evidencni_cislo_katastr_zakazka" class="col-sm-4 control-label">Evidenční číslo (PGP)</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.evidencni_cislo_katastr_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="popis_zakazka" class="col-sm-4 control-label">Popis zakázky</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.popis_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="interni_poznamka_zakazka" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.interni_poznamka_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="cena_bez_dph_zakazka" class="col-sm-4 control-label">Cena zakázky bez DPH</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.cena_bez_dph_zakazka + '</p></div></div>' +
            '<div class="form-group"><label for="overeni" class="col-sm-4 control-label">Ověření</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.overeni + "</p></div></div></form>")
    } else {
        $m = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__zakazka"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__zakazka", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: $m,
        title: "Detail položky zakázky, ID:" + data.id + " (číslo zakázky: " + data.cislo_zakazka + "/" + data.rok_zakazka + ")",
        buttons: {
            main: {
                label: "Zavřít", className: "btn-primary", callback: function () {
                }
            }
        }
    })
}

function newVzkaznik() {
    var d = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__vzkaznik">' +
        '<div class="form-group"><label for="datum_vzkaznik_od" class="col-sm-4 control-label">Datum platnost OD</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_vzkaznik_od" required /></div></div>' +
        '<div class="form-group"><label for="datum_vzkaznik_do" class="col-sm-4 control-label">Datum platnost DO</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_vzkaznik_do" required /></div></div>' +
        '<div class="form-group"><label for="popis_vzkaznik" class="col-sm-4 control-label">Popis vzkazu</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_vzkaznik" rows="10"></textarea></div></div>' +
        '<div class="form-group"><label for="je_dovolena" class="col-sm-4 control-label">Jde o dovolenou?</label><div class="col-sm-8"><select id="je_dovolena" name="je_dovolena" class="form-control">' + getSelectItems("ano_ne", '', null) + '</select></div></div></form>');
    bootbox.dialog({
        message: d, title: "Vložení nového příspěvku na nástěnku", buttons: {
            success: {
                label: "Vložit", className: "btn-success", callback: function () {
                    if ($("form#buttonNewItem_tab__vzkaznik").valid()) {
                        var datum_vzkaznik_od = $("input#datum_vzkaznik_od", "form#buttonNewItem_tab__vzkaznik").val();
                        var datum_vzkaznik_do = $("input#datum_vzkaznik_do", "form#buttonNewItem_tab__vzkaznik").val();
                        var popis_vzkaznik = $("textarea#popis_vzkaznik", "form#buttonNewItem_tab__vzkaznik").val().replace(/\n\r?/g, "%0D%0A");
                        var je_dovolena = $("select#je_dovolena option:selected", "form#buttonNewItem_tab__vzkaznik").val();
                        var result_value = itemSetRemove("add", null, null, "tab__vzkaznik", "je_dovolena=" + je_dovolena + "&datum_vzkaznik_od=" + datum_vzkaznik_od + "&datum_vzkaznik_do=" + datum_vzkaznik_do + "&popis_vzkaznik=" + popis_vzkaznik);
                        if (result_value) {
                            infoMessage("success", "div#c10", "Nová položka databáze nástěnky byla vložena.");
                            genTable("tab__vzkaznik", "c10", 1, ($("select#select_tab__vzkaznik option:selected").length > 0) ? $("select#select_tab__vzkaznik option:selected").val() : 50, true, getFilter($("div#c10"), "tab__vzkaznik"));
                            genTable("tab__vzkaznik", "c101", 1, ($("select#select_tab__vzkaznik option:selected").length > 0) ? $("select#select_tab__vzkaznik option:selected").val() : 50, true, getFilter($("div#c10"), "tab__vzkaznik"));
                            $(".home").remove();
                            return true
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__vzkaznik", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    var today = new Date();
    var todayPlusFive = new Date();
    todayPlusFive.setDate(today.getDate() + 5);
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    if (dd < 10) {
        dd = "0" + dd
    }
    if (mm < 10) {
        mm = "0" + mm
    }
    today = yyyy + "-" + mm + "-" + dd;
    dd = todayPlusFive.getDate();
    mm = todayPlusFive.getMonth() + 1;
    yyyy = todayPlusFive.getFullYear();
    if (dd < 10) {
        dd = "0" + dd
    }
    if (mm < 10) {
        mm = "0" + mm
    }
    todayPlusFive = yyyy + "-" + mm + "-" + dd;
    $("input#datum_vzkaznik_od", "form#buttonNewItem_tab__vzkaznik").val(today);
    $("input#datum_vzkaznik_do", "form#buttonNewItem_tab__vzkaznik").val(todayPlusFive);
    $("input.date", "form#buttonNewItem_tab__vzkaznik").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    })
}

function editVzkaznik() {
    var e = getItemDetail(idDataButton, "tab__vzkaznik");
    var d = "";
    if (e.id != "") {
        d = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__vzkaznik">' +
            '<div class="form-group"><label for="datum_vzkaznik_od" class="col-sm-4 control-label">Datum platnost OD</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_vzkaznik_od" value="' + e.datum_vzkaznik_od + '" required /></div></div>' +
            '<div class="form-group"><label for="datum_vzkaznik_do" class="col-sm-4 control-label">Datum platnost DO</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_vzkaznik_do" value="' + e.datum_vzkaznik_do + '" required /></div></div>' +
            '<div class="form-group"><label for="popis_vzkaznik" class="col-sm-4 control-label">Popis vzkazu</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_vzkaznik" rows="10">' + e.popis_vzkaznik + '</textarea></div></div>' +
            '<div class="form-group"><label for="je_dovolena" class="col-sm-4 control-label">Jde o dovolenou?</label><div class="col-sm-8"><select id="je_dovolena" name="je_dovolena" class="form-control">' + getSelectItems("ano_ne", e.je_dovolena, null) + '</select></div></div></form>');
    } else {
        d = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__vzkaznik"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__vzkaznik", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: d, title: "Editace položky nástěnky, ID:" + e.id, buttons: {
            success: {
                label: "Uložit", className: "btn-success", callback: function () {
                    if ($("form#buttonEditItem_tab__vzkaznik").valid()) {
                        var datum_vzkaznik_od = $("input#datum_vzkaznik_od", "form#buttonEditItem_tab__vzkaznik").val();
                        var datum_vzkaznik_do = $("input#datum_vzkaznik_do", "form#buttonEditItem_tab__vzkaznik").val();
                        var popis_vzkaznik = $("textarea#popis_vzkaznik", "form#buttonEditItem_tab__vzkaznik").val().replace(/\n\r?/g, "%0D%0A");
                        var je_dovolena = $("select#je_dovolena option:selected", "form#buttonEditItem_tab__vzkaznik").val();
                        var resultCode = itemSetRemove("save", idDataButton, null, "tab__vzkaznik", "je_dovolena=" + je_dovolena + "&datum_vzkaznik_od=" + datum_vzkaznik_od + "&datum_vzkaznik_do=" + datum_vzkaznik_do + "&popis_vzkaznik=" + popis_vzkaznik);
                        if (resultCode) {
                            infoMessage("success", "div#c10", "Položka databáze nástěnky byla uložena.");
                            genTable("tab__vzkaznik", "c10", 1, ($("select#select_tab__vzkaznik option:selected").length > 0) ? $("select#select_tab__vzkaznik option:selected").val() : 50, true, getFilter($("div#c10"), "tab__vzkaznik"));
                            $(".home").remove();
                            return true
                        } else {
                            infoMessage("warning", "form#buttonEditItem_tab__vzkaznik", "Pozor, nepodařilo se uložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("textarea#popis_vzkaznik", "form#buttonEditItem_tab__vzkaznik").each(function () {
        var i = $(this).html();
        if (i.length > 0) {
            var h = /&lt;br\ \/&gt;/gi;
            $(this).html(i.replace(h, ""))
        }
    });
    var c = new Date();
    var b = new Date();
    b.setDate(c.getDate() + 5);
    var a = c.getDate();
    var f = c.getMonth() + 1;
    var g = c.getFullYear();
    if (a < 10) {
        a = "0" + a
    }
    if (f < 10) {
        f = "0" + f
    }
    c = g + "-" + f + "-" + a;
    a = b.getDate();
    f = b.getMonth() + 1;
    g = b.getFullYear();
    if (a < 10) {
        a = "0" + a
    }
    if (f < 10) {
        f = "0" + f
    }
    b = g + "-" + f + "-" + a;
    $("input#datum_vzkaznik_od", "form#buttonNewItem_tab__vzkaznik").val(c);
    $("input#datum_vzkaznik_do", "form#buttonNewItem_tab__vzkaznik").val(b);
    $("input.date", "form#buttonEditItem_tab__vzkaznik").each(function () {
        $(this).datepicker({
            format: "yyyy-mm-dd",
            language: "cs",
            todayBtn: "linked",
            autoclose: true,
            todayHighlight: true,
            orientation: "100px 100px",
        })
    });
    $("form#buttonEditItem_tab__vzkaznik").validate({})
}

function editOvereni() {
    var data = getItemDetail(idDataButton, "tab__overeni");
    var b = "";
    if (data.id != "") {
        var zpracovano = "";
        if (globalJeAdmin == 1) {
            zpracovano = '<div class="form-group"><label for="id_uzivatel_zpracovatel" class="col-sm-4 control-label">Zpracovatel</label><div class="col-sm-8"><select id="id_uzivatel_zpracovatel" name="id_uzivatel_zpracovatel" class="form-control">' + getSelectItems("sys_tab__uzivatel", data.id_uzivatel_zpracovatel, null) + "</select></div></div>"
        }
        var pocet = "";
        if (data.id_typ_overeni == 2) {
            pocet = '<div class="form-group"><label for="pocet_vytisku" class="col-sm-4 control-label">Počet výtisků</label><div class="col-sm-8"><input class="form-control" type="text" id="pocet_vytisku" value="' + data.pocet_vytisku + '"/></div></div>'
        }
        b = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__overeni">' +
            '<div class="form-group"><label for="rok_overeni" class="col-sm-4 control-label">Ověřovatel / rok (číselná řada)</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + data.cislo_overeni + "/" + data.rok_overeni + '</p></div></div>' +
            '<div class="form-group"><label for="datum_overeni" class="col-sm-4 control-label">Datum ověření</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_overeni" required value="' + data.datum_overeni + '"/></div></div>' +
            '<div class="form-group"><label for="popis_overeni" class="col-sm-4 control-label">Popis ověření</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_overeni">' + data.popis_overeni + "</textarea></div></div>" + zpracovano + '' +
            '<div class="form-group"><label for="id_katastralni_uzemi_overeni" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" id="id_katastralni_uzemi_overeni" value="' + data.KU_NAZEV + '" required data-value="' + data.id_katastralni_uzemi_overeni + '"/></div></div>' +
            '<div class="form-group"><label for="interni_poznamka_overeni" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><textarea class="form-control" type="text" id="interni_poznamka_overeni">' + data.interni_poznamka_overeni + '</textarea></div></div>' +
            '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" name="id_klient" required data-value="' + data.id_klient + '" data-value_ko="' + data.id_klient_kontaktni_osoba + '" value="' + data.klient_ko + '"/></div></div>' + pocet + "</form>")
    } else {
        b = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__overeni"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__overeni", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: b,
        title: "Editace položky zakázky, ID:" + data.id + " (číslo ověření: " + data.cislo_overeni + "/" + data.rok_overeni + ")",
        buttons: {
            success: {
                label: "Uložit", className: "btn-success", callback: function () {
                    if ($("form#buttonEditItem_tab__overeni").valid()) {
                        var datum_overeni = $("input#datum_overeni", "form#buttonEditItem_tab__overeni").val();
                        var popis_overeni = $("textarea#popis_overeni", "form#buttonEditItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var id_katastralni_uzemi_overeni = $("input#id_katastralni_uzemi_overeni", "form#buttonEditItem_tab__overeni").data("value");
                        var interni_poznamka_overeni = $("textarea#interni_poznamka_overeni", "form#buttonEditItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var id_klient = $("input#id_klient", "form#buttonEditItem_tab__overeni").data("value");
                        var id_klientKontakt = $("input#id_klient", "form#buttonEditItem_tab__overeni").data("value_ko");
                        var id_uzivatel_zpracovatel = $("select#id_uzivatel_zpracovatel", "form#buttonEditItem_tab__overeni").val();
                        var pocet_vytisku = $("input#pocet_vytisku", "form#buttonEditItem_tab__overeni").val();
                        var resultCode = itemSetRemove("save", idDataButton, null, "tab__overeni", "&datum_overeni=" + datum_overeni + "&popis_overeni=" + popis_overeni + "&id_katastralni_uzemi_overeni=" + id_katastralni_uzemi_overeni + "&interni_poznamka_overeni=" + interni_poznamka_overeni + "&id_klient=" + id_klient + "&id_klient_kontaktni_osoba=" + id_klientKontakt + "&pocet_vytisku=" + pocet_vytisku + "&id_uzivatel_zpracovatel=" + id_uzivatel_zpracovatel);
                        if (resultCode) {
                            if (data.id_typ_overeni == 2) {
                                //alert(data.id_typ_overeni);
                                infoMessage("success", "div#c9_kopie", "Položka knihy ověření kopií byla uložena.");
                                genTable("tab__overeni_kopie", "c9_kopie", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 10, true, getFilter($("div#c9_kopie"), "tab__overeni_kopie"))
                            } else {
                                //alert("else:"+data.id_typ_overeni);
                                infoMessage("success", "div#c9", "Položka knihy ověření byla uložena.");
                                genTable("tab__overeni", "c9", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 10, true, getFilter($("div#c9"), "tab__overeni"))
                            }
                            return true
                        } else {
                            infoMessage("warning", "form#buttonEditItem_tab__overeni", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("textarea#popis_overeni", "form#buttonEditItem_tab__overeni").each(function () {
        var f = $(this).html();
        if (f.length > 0) {
            var e = /&lt;br\ \/&gt;/gi;
            $(this).html(f.replace(e, ""))
        }
    });
    $("textarea#interni_poznamka_overeni", "form#buttonEditItem_tab__overeni").each(function () {
        var f = $(this).html();
        if (f.length > 0) {
            var e = /&lt;br\ \/&gt;/gi;
            $(this).html(f.replace(e, ""))
        }
    });
    $("input.typeaheadKU", "form#buttonEditItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKU",
            displayKey: "value",
            source: globalKatastralniUzemiBH.ttAdapter()
        }).on("typeahead:selected", function (e, f) {
            $(this).data("value", f.id)
        })
    });
    $("input.typeaheadKLKO", "form#buttonEditItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKLKO",
            displayKey: "value",
            source: globalKlientKOBH.ttAdapter()
        }).on("typeahead:selected", function (e, f) {
            if (f.id.indexOf("_") > 0) {
                $v = f.id.substr(0, f.id.indexOf("_"));
                $vk = f.id.substr(f.id.indexOf("_") + 1, 100);
                $(this).data("value", $v);
                $(this).data("value_ko", $vk)
            } else {
                $(this).data("value", f.id);
                $(this).data("value_ko", "")
            }
        })
    });
    $("input.date", "form#buttonEditItem_tab__overeni").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    });
    $("form#buttonEditItem_tab__overeni").validate({
        rules: {

            cena_bez_dph_zakazka: {required: false, range: [0, 100000000]}
        }
    });
    //zpmz_zakazka: {required: false, range: [0, 100000000]},
}

function showOvereni() {
    var data = getItemDetail(idDataButton, "tab__overeni");
    var mess = "";
    if (data.id != "") {
        var v = "";
        var f = " (standardní ověření]";
        if (data.id_typ_overeni == "2") {
            v = '<div class="form-group"><label for="pocet_vytisku" class="col-sm-6 control-label">Počet výtisků</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.pocet_vytisku + "</p></div></div>";
            f = " (ověření kopie)"
        }
        var zakazka = "";
        if (data.id_zakazka_zdroj != "") {
            zakazka = '<div class="form-group"><label for="zdroj" class="col-sm-6 control-label">Zdrojová zakázka</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.cislo_zakazka + "/" + data.rok_zakazka + '<a href="#" class="alertButton btn btn-info btn-xs ml-5" id="buttonShowItem_tab__zakazka" data-id="' + data.id_zakazka_zdroj + '"><i class="fa fa-search-plus"></i></a></p></div></div>'
        }
        var overeni = "";
        if (data.id_overeni_zdroj != "") {
            overeni = '<div class="form-group"><label for="zdroj" class="col-sm-6 control-label">Zdrojové ověření</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.cislo_overeni_zdroj + "/" + data.rok_overeni_zdroj + " (" + data.datum_overeni_zdroj + ')<a href="#" class="alertButton btn btn-info btn-xs ml-5" id="buttonShowItem_tab__overeni" data-id="' + data.id_overeni_zdroj + '"><i class="fa fa-search-plus"></i></a></p></div></div>'
        }
        mess = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__overeni">' +
            '<div class="form-group"><label for="rok_overeni" class="col-sm-6 control-label">Číslo / rok (číselná řada)</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.cislo_overeni + "/" + data.rok_overeni + f + '</p></div></div>' +
            '<div class="form-group"><label for="datum_overeni" class="col-sm-6 control-label">Datum ověření</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.datum_overeni + '</p></div></div>' +
            '<div class="form-group"><label for="zpracovatel" class="col-sm-6 control-label">Ověřovatel</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.nazev_uzivatel + '</p></div></div>' +
            '<div class="form-group"><label for="popis_overeni" class="col-sm-6 control-label">Popis ověření</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.popis_overeni + '</p></div></div>' +
            '<div class="form-group"><label for="zpracovatel" class="col-sm-6 control-label">Zpracovatel</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.nazev_uzivatel_zpracovatel + '</p></div></div>' +
            '<div class="form-group"><label for="id_katastralni_uzemi_overeni" class="col-sm-6 control-label">Katastrální území</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.KU_NAZEV + '</p></div></div>' +
            '<div class="form-group"><label for="interni_poznamka_overeni" class="col-sm-6 control-label">Interní poznámka</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.interni_poznamka_overeni + '</p></div></div>' +
            '<div class="form-group"><label for="id_klient" class="col-sm-6 control-label">Klient</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.klient_ko + "</p></div></div>" + v + zakazka + overeni + "</form>")
    } else {
        mess = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__overeni"></form>');
        infoMessage("warning", "form#buttonEditItem_tab__overeni", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: mess,
        title: "Zobrazení položky ověření, ID:" + data.id + " (číslo ověření: " + data.cislo_overeni + "/" + data.rok_overeni + ")",
        buttons: {
            main: {
                label: "Zavřít", className: "btn-primary", callback: function () {
                }
            }
        }
    })
}

function newOvereni() {
    var mess = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__overeni">' +
        '<div class="form-group"><label for="rok_overeni" class="col-sm-4 control-label">Ověřovatel / rok (číselná řada)</label><div class="col-sm-8"><select id="rok_overeni" name="rok_overeni" class="form-control">' + getSelectItems("tab__ciselna_rada_zpracovatel_rok", null, 'sord=DESC&filters={"groupOp":"AND","rules":[{"field":"TCR.id_typ_ciselna_rada","op":"eq","data":"2"},{"field":"TCR.je_uzavrena_ciselna_rada","op":"eq","data":"0"}]}') + '</select></div></div>' +
        '<div class="form-group"><label for="datum_overeni" class="col-sm-4 control-label">Datum ověření</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_overeni" required /></div></div>' +
        '<div class="form-group"><label for="popis_overeni" class="col-sm-4 control-label">Popis ověření</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_overeni"></textarea></div></div>' +
        '<div class="form-group"><label for="id_katastralni_uzemi_overeni" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" id="id_katastralni_uzemi_overeni" name="id_katastralni_uzemi_overeni" required/></div></div>' +
        '<div class="form-group"><label for="interni_poznamka_overeni" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><textarea class="form-control" type="text" id="interni_poznamka_overeni"></textarea></div></div>' +
        /* '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" name="id_klient" required/></div><div class="col-sm-4"></div></div>' +*/
        '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-4"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" required/></div><div class="col-sm-4"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__klient"><i class="fa fa-plus-square"></i> nový klient</a></div></div>' +
        '<div class="form-group"><label for="id_zakazka" class="col-sm-4 control-label">Zakázka</label><div class="col-sm-8"><input class="form-control typeahead typeaheadZA" type="text" data-provide="typeahead" autocomplete="on" id="id_zakazka" name="id_zakazka"/></div><div class="col-sm-4"></div></div></form>');
    bootbox.dialog({
        message: mess, title: "Vložení nového ověření", buttons: {
            success: {
                label: "Vložit", className: "btn-success", callback: function () {
                    if ($("form#buttonNewItem_tab__overeni").valid()) {
                        var rok_overeni = $("select#rok_overeni", "form#buttonNewItem_tab__overeni").val();
                        var datum_overeni = $("input#datum_overeni", "form#buttonNewItem_tab__overeni").val();
                        var popis_overeni = $("textarea#popis_overeni", "form#buttonNewItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var id_katastralni_uzemi_overeni = $("input#id_katastralni_uzemi_overeni", "form#buttonNewItem_tab__overeni").data("value");
                        var interni_poznamka_overeni = $("textarea#interni_poznamka_overeni", "form#buttonNewItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var id_klient = $("input#id_klient", "form#buttonNewItem_tab__overeni").data("value");
                        var id_klientKontakt = $("input#id_klient", "form#buttonNewItem_tab__overeni").data("value_ko");
                        var id_zakazka = $("input#id_zakazka", "form#buttonNewItem_tab__overeni").data("value");
                        var resultCode = itemSetRemove("add", null, null, "tab__overeni", "id_ciselna_rada=" + rok_overeni + "&datum_overeni=" + datum_overeni + "&popis_overeni=" + popis_overeni + "&id_katastralni_uzemi_overeni=" + id_katastralni_uzemi_overeni + "&interni_poznamka_overeni=" + interni_poznamka_overeni + "&id_klient=" + id_klient + "&id_typ_overeni=1&id_klient_kontaktni_osoba=" + id_klientKontakt + "&id_zakazka=" + id_zakazka);
                        if (resultCode) {
                            infoMessage("success", "div#c9", "Nová položka databáze ověření byla vložena.");
                            genTable("tab__overeni", "c9", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 50, true, getFilter($("div#c9"), "tab__overeni"));
                            return true
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__overeni", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("input.typeaheadKU", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKU",
            displayKey: "value",
            source: globalKatastralniUzemiBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            $(this).data("value", g.id)
        })
    });
    $("input.typeaheadZA", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadZA",
            displayKey: "value",
            source: globalZakazkaBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            $(this).data("value", g.id)
        })
    });
    $("input.typeaheadKLKO", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKLKO",
            displayKey: "value",
            source: globalKlientKOBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            if (g.id.indexOf("_") > 0) {
                $v = g.id.substr(0, g.id.indexOf("_"));
                $vk = g.id.substr(g.id.indexOf("_") + 1, 100);
                $(this).data("value", $v);
                $(this).data("value_ko", $vk)
            } else {
                $(this).data("value", g.id);
                $(this).data("value_ko", "")
            }
        })
    });
    var today = new Date();
    var a = today.getDate();
    var d = today.getMonth() + 1;
    var e = today.getFullYear();
    if (a < 10) {
        a = "0" + a
    }
    if (d < 10) {
        d = "0" + d
    }
    today = e + "-" + d + "-" + a;
    $("input#datum_overeni", "form#buttonNewItem_tab__overeni").val(today);
    $("input.date", "form#buttonNewItem_tab__overeni").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    })
}

function newOvereniKopie() {
    var mess = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__overeni">' +
        '<div class="form-group"><label for="rok_overeni" class="col-sm-4 control-label">Ověřovatel / rok (číselná řada)</label><div class="col-sm-8"><select id="rok_overeni" name="rok_overeni" class="form-control">' + getSelectItems("tab__ciselna_rada_zpracovatel_rok", null, 'sord=DESC&filters={"groupOp":"AND","rules":[{"field":"TCR.id_typ_ciselna_rada","op":"eq","data":"3"},{"field":"TCR.je_uzavrena_ciselna_rada","op":"eq","data":"0"}]}') + '</select></div></div>' +
        '<div class="form-group"><label for="datum_overeni" class="col-sm-4 control-label">Datum ověření</label><div class="col-sm-8"><input class="date form-control" type="text" id="datum_overeni" required /></div></div>' +
        '<div class="form-group"><label for="popis_overeni" class="col-sm-4 control-label">Popis ověření</label><div class="col-sm-8"><textarea class="form-control" type="text" id="popis_overeni"></textarea></div></div>' +
        '<div class="form-group"><label for="id_katastralni_uzemi_overeni" class="col-sm-4 control-label">Katastrální území</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" id="id_katastralni_uzemi_overeni" name="id_katastralni_uzemi_overeni" required/></div></div>' +
        '<div class="form-group"><label for="interni_poznamka_overeni" class="col-sm-4 control-label">Interní poznámka</label><div class="col-sm-8"><textarea class="form-control" type="text" id="interni_poznamka_overeni"></textarea></div></div>' +
        '<div class="form-group"><label for="id_klient" class="col-sm-4 control-label">Klient</label><div class="col-sm-8"><input class="form-control typeahead typeaheadKLKO" type="text" data-provide="typeahead" autocomplete="on" id="id_klient" name="id_klient" required/></div><div class="col-sm-4"></div></div>' +
        '<div class="form-group"><label for="id_overeni_zdroj" class="col-sm-4 control-label">Ověření</label><div class="col-sm-8"><input class="form-control typeahead typeaheadOV" type="text" data-provide="typeahead" autocomplete="on" id="id_overeni_zdroj" name="id_overeni_zdroj"/></div><div class="col-sm-4"></div></div>' +
        '<div class="form-group"><label for="pocet_vytisku" class="col-sm-4 control-label">Počet výtisků</label><div class="col-sm-8"><input class="form-control" type="text" id="pocet_vytisku" value="1"/></div></div></form>');
    bootbox.dialog({
        message: mess, title: "Vložení nového ověření kopie", buttons: {
            success: {
                label: "Vložit", className: "btn-success", callback: function () {
                    if ($("form#buttonNewItem_tab__overeni").valid()) {
                        var rok_overeni = $("select#rok_overeni", "form#buttonNewItem_tab__overeni").val();
                        var f = $("input#datum_overeni", "form#buttonNewItem_tab__overeni").val();
                        var i = $("textarea#popis_overeni", "form#buttonNewItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var l = $("input#id_katastralni_uzemi_overeni", "form#buttonNewItem_tab__overeni").data("value");
                        var g = $("textarea#interni_poznamka_overeni", "form#buttonNewItem_tab__overeni").val().replace(/\n\r?/g, "%0D%0A");
                        var k = $("input#id_klient", "form#buttonNewItem_tab__overeni").data("value");
                        var j = $("input#id_klient", "form#buttonNewItem_tab__overeni").data("value_ko");
                        var h = $("input#id_overeni_zdroj", "form#buttonNewItem_tab__overeni").data("value");
                        var o = $("input#pocet_vytisku", "form#buttonNewItem_tab__overeni").val();
                        var m = itemSetRemove("add", null, null, "tab__overeni", "id_ciselna_rada=" + rok_overeni + "&datum_overeni=" + f + "&popis_overeni=" + i + "&id_katastralni_uzemi_overeni=" + l + "&interni_poznamka_overeni=" + g + "&id_klient=" + k + "&pocet_vytisku=" + o + "&id_overeni_zdroj=" + h + "&id_typ_overeni=" + 2 + "&id_klient_kontaktni_osoba=" + j);
                        if (m) {
                            infoMessage("success", "div#c9_kopie", "Nová položka databáze ověření byla vložena.");
                            genTable("tab__overeni_kopie", "c9_kopie", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 50, true, getFilter($("div#c9_kopie"), "tab__overeni_kopie"));
                            return true
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__overeni", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("input.typeaheadKU", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKU",
            displayKey: "value",
            source: globalKatastralniUzemiBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            $(this).data("value", g.id)
        })
    });
    $("input.typeaheadOV", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadOV",
            displayKey: "value",
            source: globalOvereniBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            $(this).data("value", g.id)
        })
    });
    $("input.typeaheadKLKO", "form#buttonNewItem_tab__overeni").each(function () {
        $this = $(this);
        $this.typeahead({highlight: true, items: 10, minLength: 2, hint: false}, {
            name: "typeaheadKLKO",
            displayKey: "value",
            source: globalKlientKOBH.ttAdapter()
        }).on("typeahead:selected", function (f, g) {
            if (g.id.indexOf("_") > 0) {
                $v = g.id.substr(0, g.id.indexOf("_"));
                $vk = g.id.substr(g.id.indexOf("_") + 1, 100);
                $(this).data("value", $v);
                $(this).data("value_ko", $vk)
            } else {
                $(this).data("value", g.id);
                $(this).data("value_ko", "")
            }
        })
    });
    var b = new Date();
    var a = b.getDate();
    var d = b.getMonth() + 1;
    var e = b.getFullYear();
    if (a < 10) {
        a = "0" + a
    }
    if (d < 10) {
        d = "0" + d
    }
    b = e + "-" + d + "-" + a;
    $("input#datum_overeni", "form#buttonNewItem_tab__overeni").val(b);
    $("input.date", "form#buttonNewItem_tab__overeni").datepicker({
        format: "yyyy-mm-dd",
        language: "cs",
        todayBtn: "linked",
        autoclose: true,
        todayHighlight: true,
        orientation: "100px 100px",
    });
    $("form#buttonNewItem_tab__overeni").validate({rules: {pocet_vytisku: {required: true, range: [1, 100000000]}}})
}

function newOvereniZOvereni() {
    var data = getItemDetail(idDataButton, "tab__overeni");
    var a = "";
    if (data.id != "") {
        a = $('<form class="form-horizontal" role="form" id="buttonVerifyItem_tab__overeni">' +
            '<div class="form-group"><label for="rok_zakazka" class="col-sm-6 control-label">Číslo / Rok ověření (ověřovatel)</label><div class="col-sm-6"><p style="text-align:left;" class="control-label">' + data.cislo_overeni + "/" + data.rok_overeni + " (" + data.nazev_uzivatel + ') </p></div ></div>' +
            '<div class="form-group"><label for="ciselna_rada" class="col-sm-6 control-label">Ověřovatel</label><div class="col-sm-6"><select id="ciselna_rada" name="ciselna_rada" class="form-control">' + getSelectItems("tab__ciselna_rada_zpracovatel_rok", null, 'sord=DESC&filters={"groupOp":"AND","rules":[{"field":"TCR.id_typ_ciselna_rada","op":"eq","data":"3"},{"field":"TCR.je_uzavrena_ciselna_rada","op":"eq","data":"0"}]}') + '</select></div></div>' +
            '<div class="form-group"><label for="pocet_vytisku" class="col-sm-6 control-label">Počet výtisků</label><div class="col-sm-6"><input class="form-control" type="text" id="pocet_vytisku" name="pocet_vytisku" value="1" required/></div></div></form>')
    } else {
        a = $('<form class="form-horizontal" role="form" id="buttonVerifyItem_tab__overeni"></form>');
        infoMessage("warning", "form#buttonVerifyItem_tab__overeni", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
    }
    bootbox.dialog({
        message: a,
        title: "Vytvoření kopie ověření pro ověření, ID:" + data.id + " (číslo ověření: " + data.cislo_overeni + "/" + data.rok_overeni + ")",
        buttons: {
            success: {
                label: "Přiděl číslo kopie ověření", className: "btn-success", callback: function () {
                    if ($("form#buttonVerifyItem_tab__overeni").valid()) {
                        var ciselna_rada = $("select#ciselna_rada", "form#buttonVerifyItem_tab__overeni").val();
                        var pocet_vytisku = $("input#pocet_vytisku", "form#buttonVerifyItem_tab__overeni").val();
                        var resultData = itemSetRemove("verify_copy", idDataButton, null, "tab__overeni", "&id_ciselna_rada=" + ciselna_rada + "&pocet_vytisku=" + pocet_vytisku);
                        if (resultData) {
                            infoMessage("success", "div#c9", "Položce databáze ověření bylo přiděleno číslo kopie ověření.");
                            genTable("tab__overeni", "c9", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 10, true, getFilter($("div#c9"), "tab__overeni"));
                            globalRefreshZakazka = true;
                            return true
                        } else {
                            infoMessage("warning", "form#buttonVerifyItem_tab__overeni", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                            return false
                        }
                    } else {
                        return false
                    }
                }
            }, main: {
                label: "Zrušit", className: "btn-primary", callback: function () {
                }
            }
        }
    });
    $("form#buttonVerifyItem_tab__overeni").validate({rules: {pocet_vytisku: {required: true, range: [1, 100000000]}}})
}

function buttonManagement() {
    $(document).on("click", ".alertButton", function (f) {
        var idButton = $(this).attr("id");
        idDataButton = $(this).data("id");
        switch (idButton) {
            case "klientFilterDetail":
                var cisloZakazka = $(this).data("cislozakazka");
                var rokZakazka = $(this).data("rokzakazka");
                globalRefreshZakazky = true;

                var loc = $("div.table-responsive", $(this).parent().parent().parent()).attr("id");
                var tab = $("div.table-responsive table", $(this).parent().parent().parent()).data("table");
                var f = 'filters={"groupOp":"AND","rules":[{"field":"TZ.cislo_zakazka","op":"cn","data":"' + cisloZakazka + '"},{"field":"TZ.rok_zakazka","op":"cn","data":"' + rokZakazka + '"}]}';
                zakazky(f);
                infoMessage("success", "div#c8", "Filtrováno dle čísla zakázky: " + cisloZakazka + " a roku: " + rokZakazka + ". Pro zrušení filtru použijte tlačítko reloadu modulu Zakázek.");
                break;
            case "buttonRefreshPanel":
                var loc = $("div.table-responsive", $(this).parent().parent().parent()).attr("id");
                var tab = $("div.table-responsive table", $(this).parent().parent().parent()).data("table");
                $('div.alert-dismissable', $(this).parent().parent().parent()).remove();
                clearFilter($("div.table-responsive table", $(this).parent().parent().parent()));
                genTable(tab, loc, 1, 10, true);
                break;
            case "buttonRefresh":
                section = $(this).data("section");
                switch (section) {
                    case "klienti":
                        $(".klienti").remove();
                        klienti();
                        break;
                    case "zakazky":
                        $(".zakazky").remove();
                        zakazky();
                        break;
                    case "overeni":
                        $(".overeni").remove();
                        overeni();
                        break;
                    case "overeniKopie":
                        $(".overeniKopie").remove();
                        overeniKopie();
                        break;
                    case "uzivatele":
                        $(".uzivatele").remove();
                        uzivatele();
                        break;
                    case "ciselniky":
                        $(".ciselniky").remove();
                        ciselniky();
                        break;
                    case "vzkaznik":
                        $(".vzkaznik").remove();
                        vzkaznik();
                        break;
                    case "home":
                        $(".home").remove();
                        home();
                        break
                }
                break;
            case "buttonNewItem_cis__stav_zakazka":
                var mess = $('<form class="form-horizontal" role="form" id="buttonNewItem_cis__stav_zakazka">' +
                    '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" required/></div></div></form>');
                bootbox.dialog({
                    message: mess,
                    title: "Vložení nové položky číselníku",
                    buttons: {
                        success: {
                            label: "Vložit", className: "btn-success", callback: function () {
                                if ($("form#buttonNewItem_cis__stav_zakazka").valid()) {
                                    var e = $("input#hodnota", "form#buttonNewItem_cis__stav_zakazka").val();
                                    var i = itemSetRemove("add", null, e, "cis__stav_zakazka", null);
                                    if (i) {
                                        infoMessage("success", "div#c1", "Nová položka číselníku byla vložena.");
                                        genTable("cis__stav_zakazka", "c1", 1, ($("select#select_cis__stav_zakazka option:selected").length > 0) ? $("select#select_cis__stav_zakazka option:selected").val() : 10, true, getFilter($("div#c1"), "cis__stav_zakazka"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonNewItem_cis__stav_zakazka", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonNewItem_cis__stav_zakazka").validate({});
                break;
            case "buttonEditItem_cis__stav_zakazka":
                var d = getItemDetail(idDataButton, "cis__stav_zakazka");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__stav_zakazka">' +
                        '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" value="' + d.nazev_stav_zakazka + '" required/></div></div></form>')
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__stav_zakazka"></form>');
                    infoMessage("warning", "form#buttonEditItem_cis__stav_zakazka", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c,
                    title: "Editace položky číselníku, ID:" + d.id,
                    buttons: {
                        success: {
                            label: "Uložit", className: "btn-success", callback: function () {
                                if ($("form#buttonEditItem_cis__stav_zakazka").valid()) {
                                    var e = $("input#hodnota", "form#buttonEditItem_cis__stav_zakazka").val();
                                    var i = itemSetRemove("save", idDataButton, e, "cis__stav_zakazka", null);
                                    if (i) {
                                        infoMessage("success", "div#c1", "Položka číselníku byla uložena.");
                                        genTable("cis__stav_zakazka", "c1", 1, ($("select#select_cis__stav_zakazka option:selected").length > 0) ? $("select#select_cis__stav_zakazka option:selected").val() : 10, true, getFilter($("div#c1"), "cis__stav_zakazka"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonEditItem_cis__stav_zakazka", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonEditItem_cis__stav_zakazka").validate({});
                break;
            case "buttonDelItem_cis__stav_zakazka":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_cis__stav_zakazka"><p>Opravdu chcete provést smazání položky číselníku?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky číselníku",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "cis__stav_zakazka", null);
                                if (e) {
                                    infoMessage("success", "div#c1", "Položka číselníku byla úspěšně odstraněna.");
                                    genTable("cis__stav_zakazka", "c1", 1, ($("select#select_cis__stav_zakazka option:selected").length > 0) ? $("select#select_cis__stav_zakazka option:selected").val() : 10, true, getFilter($("div#c1"), "cis__stav_zakazka"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_cis__stav_zakazka", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItem_cis__popis_zakazka":
                var c = $('<form class="form-horizontal" role="form" id="buttonNewItem_cis__popis_zakazka">' +
                    '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" required/></div></div></form>');
                bootbox.dialog({
                    message: c,
                    title: "Vložení nové položky číselníku",
                    buttons: {
                        success: {
                            label: "Vložit", className: "btn-success", callback: function () {
                                if ($("form#buttonNewItem_cis__popis_zakazka").valid()) {
                                    var e = $("input#hodnota", "form#buttonNewItem_cis__popis_zakazka").val();
                                    var i = itemSetRemove("add", null, e, "cis__popis_zakazka", null);
                                    if (i) {
                                        infoMessage("success", "div#c2", "Nová položka číselníku byla vložena.");
                                        genTable("cis__popis_zakazka", "c2", 1, ($("select#select_cis__popis_zakazka option:selected").length > 0) ? $("select#select_cis__popis_zakazka option:selected").val() : 10, true, getFilter($("div#c2"), "cis__popis_zakazka"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonNewItem_cis__popis_zakazka", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonNewItem_cis__popis_zakazka").validate({});
                break;
            case "buttonEditItem_cis__popis_zakazka":
                var d = getItemDetail(idDataButton, "cis__popis_zakazka");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__popis_zakazka">' +
                        '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" value="' + d.nazev_popis_zakazka + '" required/></div></div></form>')
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__popis_zakazka"></form>');
                    infoMessage("warning", "form#buttonEditItem_cis__popis_zakazka", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c,
                    title: "Editace položky číselníku, ID:" + d.id,
                    buttons: {
                        success: {
                            label: "Uložit", className: "btn-success", callback: function () {
                                if ($("form#buttonEditItem_cis__popis_zakazka").valid()) {
                                    var e = $("input#hodnota", "form#buttonEditItem_cis__popis_zakazka").val();
                                    var i = itemSetRemove("save", idDataButton, e, "cis__popis_zakazka", null);
                                    if (i) {
                                        infoMessage("success", "div#c2", "Položka číselníku byla uložena.");
                                        genTable("cis__popis_zakazka", "c2", 1, ($("select#select_cis__popis_zakazka option:selected").length > 0) ? $("select#select_cis__popis_zakazka option:selected").val() : 10, true, getFilter($("div#c2"), "cis__popis_zakazka"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonEditItem_cis__popis_zakazka", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonEditItem_cis__popis_zakazka").validate({});
                break;
            case "buttonDelItem_cis__popis_zakazka":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_cis__popis_zakazka"><p>Opravdu chcete provést smazání položky číselníku?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky číselníku",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "cis__popis_zakazka", null);
                                if (e) {
                                    infoMessage("success", "div#c2", "Položka číselníku byla úspěšně odstraněna.");
                                    genTable("cis__popis_zakazka", "c2", 1, ($("select#select_cis__popis_zakazka option:selected").length > 0) ? $("select#select_cis__popis_zakazka option:selected").val() : 10, true, getFilter($("div#c2"), "cis__popis_zakazka"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_cis__popis_zakazka", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItem_cis__typ_ciselna_rada":
                var c = $('<form class="form-horizontal" role="form" id="buttonNewItem_cis__typ_ciselna_rada">' +
                    '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" required/></div></div></form>');
                bootbox.dialog({
                    message: c,
                    title: "Vložení nové položky číselníku",
                    buttons: {
                        success: {
                            label: "Vložit", className: "btn-success", callback: function () {
                                if ($("form#buttonNewItem_cis__typ_ciselna_rada").valid()) {
                                    var e = $("input#hodnota", "form#buttonNewItem_cis__typ_ciselna_rada").val();
                                    var i = itemSetRemove("add", null, e, "cis__typ_ciselna_rada", null);
                                    if (i) {
                                        infoMessage("success", "div#c3", "Nová položka číselníku byla vložena.");
                                        genTable("cis__typ_ciselna_rada", "c3", 1, ($("select#select_cis__typ_ciselna_rada option:selected").length > 0) ? $("select#select_cis__typ_ciselna_rada option:selected").val() : 10, true, getFilter($("div#c3"), "cis__typ_ciselna_rada"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonNewItem_cis__typ_ciselna_rada", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonNewItem_cis__typ_ciselna_rada").validate({});
                break;
            case "buttonEditItem_cis__typ_ciselna_rada":
                var d = getItemDetail(idDataButton, "cis__typ_ciselna_rada");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__typ_ciselna_rada">' +
                        '<div class="form-group"><label for="hodnota" class="col-sm-2 control-label">Hodnota</label><div class="col-sm-10"><input type="text" class="form-control" id="hodnota" placeholder="Název položky" minlength="2" value="' + d.nazev_typ_ciselna_rada + '" required/></div></div></form>')
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_cis__typ_ciselna_rada"></form>');
                    infoMessage("warning", "form#buttonEditItem_cis__typ_ciselna_rada", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c,
                    title: "Editace položky číselníku, ID:" + d.id,
                    buttons: {
                        success: {
                            label: "Uložit", className: "btn-success", callback: function () {
                                if ($("form#buttonEditItem_cis__typ_ciselna_rada").valid()) {
                                    var e = $("input#hodnota", "form#buttonEditItem_cis__typ_ciselna_rada").val();
                                    var i = itemSetRemove("save", idDataButton, e, "cis__typ_ciselna_rada", null);
                                    if (i) {
                                        infoMessage("success", "div#c3", "Položka číselníku byla uložena.");
                                        genTable("cis__typ_ciselna_rada", "c3", 1, ($("select#select_cis__typ_ciselna_rada option:selected").length > 0) ? $("select#select_cis__typ_ciselna_rada option:selected").val() : 10, true, getFilter($("div#c3"), "cis__typ_ciselna_rada"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonEditItem_cis__typ_ciselna_rada", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonEditItem_cis__typ_ciselna_rada").validate({});
                break;
            case "buttonDelItem_cis__typ_ciselna_rada":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_cis__typ_ciselna_rada"><p>Opravdu chcete provést smazání položky číselníku?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky číselníku",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "cis__typ_ciselna_rada", null);
                                if (e) {
                                    infoMessage("success", "div#c3", "Položka číselníku byla úspěšně odstraněna.");
                                    genTable("cis__typ_ciselna_rada", "c3", 1, ($("select#select_cis__typ_ciselna_rada option:selected").length > 0) ? $("select#select_cis__typ_ciselna_rada option:selected").val() : 10, true, getFilter($("div#c3"), "cis__typ_ciselna_rada"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_cis__typ_ciselna_rada", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItem_tab__ciselna_rada":
                var c = $('<form class="form-horizontal" role="form" id="buttonNewItem_tab__ciselna_rada">' +
                    '<div class="form-group"><label for="typ" class="col-sm-4 control-label">Typ</label><div class="col-sm-8"><select id="typ" name="typ" class="form-control">' + getSelectItems("cis__typ_ciselna_rada", null, null) + '</select></div></div>' +
                    '<div class="form-group"><label for="rok" class="col-sm-4 control-label">Rok</label><div class="col-sm-8"><input type="text" class="form-control" name="rok" id="rok" placeholder="Rok ke kterému se vztahuje řada" required/></div></div>' +
                    '<div class="form-group"><label for="uzivatel" class="col-sm-4 control-label">Uživatel</label><div class="col-sm-8"><select id="uzivatel" name="uzivatel" class="form-control">' + getSelectItems("sys_tab__uzivatel", null, "searchField=STU.je_zpracovatel_overeni&searchString=1&searchOper=eq") + '</select></div></div>' +
                    '<div class="form-group"><label for="posledni_cislo" class="col-sm-4 control-label">Poslední použité číslo</label><div class="col-sm-8"><input type="text" class="form-control" name="posledni_cislo" id="posledni_cislo" placeholder="Poslední přidělené číslo v rámci číselné řady" required/></div></div>' +
                    '<div class="form-group"><label for="uzavrena_rada" class="col-sm-4 control-label">Řada uzavřena</label><div class="col-sm-8"><select id="uzavrena_rada" name="uzavrena_rada" class="form-control">' + getSelectItems("ano_ne", 0, null) + "</select></div></div></form>");
                bootbox.dialog({
                    message: c, title: "Vložení nové číselné řady", buttons: {
                        success: {
                            label: "Vložit", className: "btn-success", callback: function () {
                                if ($("form#buttonNewItem_tab__ciselna_rada").valid()) {
                                    var j = $("select#typ option:selected", "form#buttonNewItem_tab__ciselna_rada").val();
                                    var m = $("input#rok", "form#buttonNewItem_tab__ciselna_rada").val();
                                    var e = $("select#uzivatel option:selected", "form#buttonNewItem_tab__ciselna_rada").val();
                                    var l = $("input#posledni_cislo", "form#buttonNewItem_tab__ciselna_rada").val();
                                    var i = $("select#uzavrena_rada option:selected", "form#buttonNewItem_tab__ciselna_rada").val();
                                    var k = itemSetRemove("add", null, null, "tab__ciselna_rada", "typ=" + j + "&rok=" + m + "&uzivatel=" + e + "&posledni_cislo=" + l + "&uzavrena_rada=" + i);
                                    if (k) {
                                        infoMessage("success", "div#c4", "Nová položka číselné řady byla vložena.");
                                        genTable("tab__ciselna_rada", "c4", 1, ($("select#select_cis__typ_ciselna_rada option:selected").length > 0) ? $("select#select_cis__typ_ciselna_rada option:selected").val() : 10, true, getFilter($("div#c4"), "tab__ciselna_rada"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonNewItem_tab__ciselna_rada", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonNewItem_tab__ciselna_rada").validate({
                    rules: {
                        rok: {required: true, range: [2000, 2100]},
                        posledni_cislo: {required: true, range: [0, 100000]}
                    }
                });
                break;
            case "buttonEditItem_tab__ciselna_rada":
                var d = getItemDetail(idDataButton, "tab__ciselna_rada");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__ciselna_rada">' +
                        '<div class="form-group"><label for="typ" class="col-sm-4 control-label">Typ</label><div class="col-sm-8"><select id="typ" name="typ" class="form-control">' + getSelectItems("cis__typ_ciselna_rada", d.id_typ_ciselna_rada, null) + '</select></div></div>' +
                        '<div class="form-group"><label for="rok" class="col-sm-4 control-label">Rok</label><div class="col-sm-8"><input type="text" class="form-control" name="rok" id="rok" placeholder="Rok ke kterému se vztahuje řada" value="' + d.rok_ciselna_rada + '" required/></div></div>' +
                        '<div class="form-group"><label for="uzivatel" class="col-sm-4 control-label">Uživatel</label><div class="col-sm-8"><select id="uzivatel" name="uzivatel" class="form-control">' + getSelectItems("sys_tab__uzivatel", d.id_uzivatel_systemu, "searchField=STU.je_zpracovatel_overeni&searchString=1&searchOper=eq") + '</select></div></div>' +
                        '<div class="form-group"><label for="posledni_cislo" class="col-sm-4 control-label">Poslední použité číslo</label><div class="col-sm-8"><input type="text" class="form-control" name="posledni_cislo" id="posledni_cislo" placeholder="Poslední přidělené číslo v rámci číselné řady" value="' + d.posledni_pouzite_cislo_ciselna_rada + '" required/></div></div>' +
                        '<div class="form-group"><label for="uzavrena_rada" class="col-sm-4 control-label">Řada uzavřena</label><div class="col-sm-8"><select id="uzavrena_rada" name="uzavrena_rada" class="form-control">' + getSelectItems("ano_ne", d.je_uzavrena_ciselna_rada, null) + "</select></div></div></form>")
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_tab__ciselna_rada"></form>');
                    infoMessage("warning", "form#buttonEditItem_tab__ciselna_rada", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c, title: "Editace položky číselné řády, ID:" + d.id, buttons: {
                        success: {
                            label: "Uložit", className: "btn-success", callback: function () {
                                if ($("form#buttonEditItem_tab__ciselna_rada").valid()) {
                                    var j = $("select#typ option:selected", "form#buttonEditItem_tab__ciselna_rada").val();
                                    var m = $("input#rok", "form#buttonEditItem_tab__ciselna_rada").val();
                                    var e = $("select#uzivatel option:selected", "form#buttonEditItem_tab__ciselna_rada").val();
                                    var l = $("input#posledni_cislo", "form#buttonEditItem_tab__ciselna_rada").val();
                                    var i = $("select#uzavrena_rada option:selected", "form#buttonEditItem_tab__ciselna_rada").val();
                                    var k = itemSetRemove("save", idDataButton, null, "tab__ciselna_rada", "typ=" + j + "&rok=" + m + "&uzivatel=" + e + "&posledni_cislo=" + l + "&uzavrena_rada=" + i);
                                    if (k) {
                                        infoMessage("success", "div#c4", "Položka číselné řady byla uložena.");
                                        genTable("tab__ciselna_rada", "c4", 1, ($("select#select_tab__ciselna_rada option:selected").length > 0) ? $("select#select_tab__ciselna_rada option:selected").val() : 10, true, getFilter($("div#c4"), "tab__ciselna_rada"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonEditItem_tab__ciselna_rada", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonEditItem_tab__ciselna_rada").validate({
                    rules: {
                        rok: {required: true, range: [2000, 2100]},
                        posledni_cislo: {required: true, range: [0, 100000]}
                    }
                });
                break;
            case "buttonDelItem_tab__ciselna_rada":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_tab__ciselna_rada"><p>Opravdu chcete provést smazání položky číselné řady?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky číselné řady",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "tab__ciselna_rada", null);
                                if (e) {
                                    infoMessage("success", "div#c4", "Položka číselné řady byla úspěšně odstraněna.");
                                    genTable("tab__ciselna_rada", "c4", 1, ($("select#select_tab__ciselna_rada option:selected").length > 0) ? $("select#select_tab__ciselna_rada option:selected").val() : 10, true, getFilter($("div#c4"), "tab__ciselna_rada"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_tab__ciselna_rada", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItem_tab__klient":
                newKlient();
                break;
            case "buttonEditItem_tab__klient":
                editKlient();
                break;
            case "buttonDelItem_tab__klient":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_tab__klient"><p>Opravdu chcete provést smazání položky databáze klientů?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky databáze klientů",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "tab__klient", null);
                                if (e) {
                                    infoMessage("success", "div#c5", "Položka databáze klientů byla úspěšně odstraněna.");
                                    genTable("tab__klient", "c5", 1, ($("select#select_tab__klient option:selected").length > 0) ? $("select#select_tab__klient option:selected").val() : 20, true, getFilter($("div#c5"), "tab__klient"));
                                    globalTabKlientSelectItems = "";
                                    globalRefreshZakazky = true;
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_tab__klient", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItemAres":
                var h = $("input#ic", "form#buttonNewItem_tab__klient").val();
                $.ajax({
                    type: "POST",
                    url: "/scripts/json/ares.php",
                    data: "ic=" + h,
                    dataType: "xml",
                    success: function (l) {
                        var n = parseInt($(l).find("are\\:Pocet_zaznamu, Pocet_zaznamu").text());
                        if (n == 1) {
                            var k = $(l).find("are\\:Obchodni_firma, Obchodni_firma").text();
                            var m = $(l).find("dtt\\:Nazev_ulice, Nazev_ulice").text();
                            var p = $(l).find("dtt\\:Cislo_domovni, Cislo_domovni").text();
                            var j = $(l).find("dtt\\:Cislo_orientacni, Cislo_orientacni").text();
                            if (j != "") {
                                j = "/" + j
                            } else {
                                j = ""
                            }
                            var q = $(l).find("dtt\\:Nazev_obce, Nazev_obce").text();
                            var o = $(l).find("dtt\\:Nazev_casti_obce, Nazev_casti_obce").text();
                            if ((o.length > 0) && (o != q)) {
                                q += ", " + o
                            }
                            var e = $(l).find("dtt\\:PSC, PSC").text();
                            var i = $(l).find("are\\:ICO, ICO").text();
                            if (m.length < 1) {
                                m = q
                            }
                            $("input#ulice", "form#buttonNewItem_tab__klient").val(m + " " + p + j);
                            $("input#mesto", "form#buttonNewItem_tab__klient").val(q);
                            $("input#psc", "form#buttonNewItem_tab__klient").val(e);
                            $("input#nazev", "form#buttonNewItem_tab__klient").val(k);
                            $("input#dic", "form#buttonNewItem_tab__klient").val("CZ" + h)
                        } else {
                            infoMessage("warning", "form#buttonNewItem_tab__klient", "Pro zadané IČ nebyl nalezen žádný záznam, zkuste to znovu s jiným IČ.")
                        }
                    },
                    error: function (e) {
                        $newDialog.html($unauthorized_problem)
                    }
                });
                break;
            case "buttonNewItem_sys_tab__uzivatel":
                var c = $('<form class="form-horizontal" role="form" id="buttonNewItem_sys_tab__uzivatel">' +
                    '<div class="form-group"><label for="nazev" class="col-sm-4 control-label">Název (celé jméno)</label><div class="col-sm-8"><input type="text" class="form-control" name="nazev" id="nazev" placeholder="Název uživatele" required/></div></div>' +
                    '<div class="form-group"><label for="jmeno" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno" id="jmeno" placeholder="Jméno"/></div></div>' +
                    '<div class="form-group"><label for="prijmeni" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni" id="prijmeni" placeholder="Příjmení"/></div></div>' +
                    '<div class="form-group"><label for="login" class="col-sm-4 control-label">Login</label><div class="col-sm-8"><input type="text" class="form-control" name="login" id="login" placeholder="Login uživatele" required/></div></div>' +
                    '<div class="form-group"><label for="heslo" class="col-sm-4 control-label">Heslo</label><div class="col-sm-8"><input type="password" class="form-control" name="heslo" id="heslo" placeholder="Heslo uživatele" required/></div></div>' +
                    '<div class="form-group"><label for="email" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input type="email" class="form-control" name="email" id="email" placeholder="E-mailová adresa uživatele" required/></div></div>' +
                    '<div class="form-group"><label for="zpracovatel" class="col-sm-4 control-label">Ověřovatel</label><div class="col-sm-8"><select id="zpracovatel" name="zpracovatel" class="form-control">' + getSelectItems("ano_ne", 1, null) + '</select></div></div>' +
                    '<div class="form-group"><label for="uzivatel" class="col-sm-4 control-label">Uživatel</label><div class="col-sm-8"><select id="uzivatel" name="uzivatel" class="form-control">' + getSelectItems("ano_ne", 1, null) + '</select></div></div>' +
                    '<div class="form-group"><label for="spravce" class="col-sm-4 control-label">Správce</label><div class="col-sm-8"><select id="spravce" name="spravce" class="form-control">' + getSelectItems("ano_ne", 0, null) + '</select></div></div>' +
                    '<div class="form-group"><label for="inicialy" class="col-sm-4 control-label">Iniciály</label><div class="col-sm-8"><input type="text" class="form-control" name="inicialy" id="inicialy" placeholder="Iniciály uživatele" required/></div></div></form>');
                bootbox.dialog({
                    message: c, title: "Vložení nového uživatele", buttons: {
                        success: {
                            label: "Vložit", className: "btn-success", callback: function () {
                                if ($("form#buttonNewItem_sys_tab__uzivatel").valid()) {
                                    var k = $("input#nazev", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var j = $("input#jmeno", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var l = $("input#prijmeni", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var p = $("input#login", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var heslo = MD5($("input#heslo", "form#buttonNewItem_sys_tab__uzivatel").val());
                                    var email = $("input#email", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var inicialy = $("input#inicialy", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var n = $("select#zpracovatel option:selected", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var e = $("select#uzivatel option:selected", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var m = $("select#spravce option:selected", "form#buttonNewItem_sys_tab__uzivatel").val();
                                    var q = itemSetRemove("add", null, null, "sys_tab__uzivatel", "nazev=" + k + "&jmeno=" + j + "&prijmeni=" + l + "&login=" + p + "&inicialy=" + inicialy + "&heslo=" + heslo + "&email=" + email + "&zpracovatel=" + n + "&uzivatel=" + e + "&spravce=" + m);
                                    if (q) {
                                        infoMessage("success", "div#c7", "Nová položka databáze uživatelů byla vložena.");
                                        genTable("sys_tab__uzivatel", "c7", 1, ($("select#select_sys_tab__uzivatel option:selected").length > 0) ? $("select#select_sys_tab__uzivatel option:selected").val() : 10, true, getFilter($("div#c7"), "sys_tab__uzivatel"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonNewItem_sys_tab__uzivatel", "Pozor, nepodařilo se vložit nový záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonNewItem_sys_tab__uzivatel").validate({});
                break;
            case "buttonEditItem_sys_tab__uzivatel":
                var d = getItemDetail(idDataButton, "sys_tab__uzivatel");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_sys_tab__uzivatel">' +
                        '<div class="form-group"><label for="nazev" class="col-sm-4 control-label">Název (celé jméno)</label><div class="col-sm-8"><input type="text" class="form-control" name="nazev" id="nazev" placeholder="Název uživatele" value="' + d.nazev_uzivatel + '" required /></div></div>' +
                        '<div class="form-group"><label for="jmeno" class="col-sm-4 control-label">Jméno</label><div class="col-sm-8"><input type="text" class="form-control" name="jmeno" id="jmeno" placeholder="Jméno" value="' + d.jmeno_uzivatel + '"/></div></div>' +
                        '<div class="form-group"><label for="prijmeni" class="col-sm-4 control-label">Příjmení</label><div class="col-sm-8"><input type="text" class="form-control" name="prijmeni" id="prijmeni" placeholder="Příjmení" value="' + d.prijmeni_uzivatel + '"/></div></div>' +
                        '<div class="form-group"><label for="login" class="col-sm-4 control-label">Login</label><div class="col-sm-8"><input type="text" class="form-control" name="login" id="login" placeholder="Login uživatele" value="' + d.login_uzivatel + '" required/></div></div>' +
                        '<div class="form-group"><label for="heslo" class="col-sm-4 control-label">Heslo</label><div class="col-sm-8"><input type="password" class="form-control" name="heslo" id="heslo" placeholder="Heslo uživatele"/></div></div>' +
                        '<div class="form-group"><label for="email" class="col-sm-4 control-label">E-mail</label><div class="col-sm-8"><input class="form-control" name="email" type="email" id="email" placeholder="E-mailová adresa uživatele" value="' + d.e_mail_uzivatel + '" required/></div></div>' +
                        '<div class="form-group"><label for="zpracovatel" class="col-sm-4 control-label">Ověřovatel</label><div class="col-sm-8"><select id="zpracovatel" name="zpracovatel" class="form-control">' + getSelectItems("ano_ne", d.je_zpracovatel_overeni, null) + '</select></div></div>' +
                        '<div class="form-group"><label for="uzivatel" class="col-sm-4 control-label">Uživatel</label><div class="col-sm-8"><select id="uzivatel" name="uzivatel" class="form-control">' + getSelectItems("ano_ne", d.uzivatel, null) + '</select></div></div>' +
                        '<div class="form-group"><label for="spravce" class="col-sm-4 control-label">Správce</label><div class="col-sm-8"><select id="spravce" name="spravce" class="form-control">' + getSelectItems("ano_ne", d.spravce, null) + '</select></div></div>' +
                        '<div class="form-group"><label for="inicialy" class="col-sm-4 control-label">Iniciály</label><div class="col-sm-8"><input type="text" class="form-control" name="inicialy" id="inicialy" placeholder="Iniciály uživatele" value="' + d.inicialy + '" required/></div></div>' +
                        '</form>')
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonEditItem_sys_tab__uzivatel"></form>');
                    infoMessage("warning", "form#buttonEditItem_sys_tab__uzivatel", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c,
                    title: "Editace položky uživatele, ID:" + d.id + "(" + d.nazev_uzivatel + ")",
                    buttons: {
                        success: {
                            label: "Uložit", className: "btn-success", callback: function () {
                                if ($("form#buttonEditItem_sys_tab__uzivatel").valid()) {
                                    var k = $("input#nazev", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var j = $("input#jmeno", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var l = $("input#prijmeni", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var p = $("input#login", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var i = MD5($("input#heslo", "form#buttonEditItem_sys_tab__uzivatel").val());
                                    var email = $("input#email", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var inicialy = $("input#inicialy", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var n = $("select#zpracovatel option:selected", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var e = $("select#uzivatel option:selected", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var m = $("select#spravce option:selected", "form#buttonEditItem_sys_tab__uzivatel").val();
                                    var q = "";
                                    if ($("input#heslo", "form#buttonEditItem_sys_tab__uzivatel").val() != "") {
                                        q = itemSetRemove("save", idDataButton, null, "sys_tab__uzivatel", "nazev=" + k + "&jmeno=" + j + "&prijmeni=" + l + "&login=" + p + "&heslo=" + i + "&email=" + email + "&inicialy=" + inicialy + "&zpracovatel=" + n + "&uzivatel=" + e + "&spravce=" + m)
                                    } else {
                                        q = itemSetRemove("save", idDataButton, null, "sys_tab__uzivatel", "nazev=" + k + "&jmeno=" + j + "&prijmeni=" + l + "&login=" + p + "&email=" + email + "&inicialy=" + inicialy + "&zpracovatel=" + n + "&uzivatel=" + e + "&spravce=" + m)
                                    }
                                    if (q) {
                                        infoMessage("success", "div#c7", "Položka databáze uživatelů byla uložena.");
                                        genTable("sys_tab__uzivatel", "c7", 1, ($("select#select_sys_tab__uzivatel option:selected").length > 0) ? $("select#select_sys_tab__uzivatel option:selected").val() : 10, true, getFilter($("div#c7"), "sys_tab__uzivatel"));
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonEditItem_tab__klient", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                $("form#buttonEditItem_sys_tab__uzivatel").validate({});
                break;
            case "buttonDelItem_sys_tab__uzivatel":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_sys_tab__uzivatel"><p>Opravdu chcete provést smazání položky databáze uživatelů?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky databáze uživatelů",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "sys_tab__uzivatel", null);
                                if (e) {
                                    infoMessage("success", "div#c7", "Položka databáze uživatelů byla úspěšně odstraněna.");
                                    genTable("sys_tab__uzivatel", "c7", 1, ($("select#select_sys_tab__uzivatel option:selected").length > 0) ? $("select#select_sys_tab__uzivatel option:selected").val() : 10, true, getFilter($("div#c7"), "sys_tab__uzivatel"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_sys_tab__uzivatel", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonNewItem_tab__zakazka":
                newZakazka();
                break;
            case "buttonEditItem_tab__zakazka":
                editZakazka();
                break;
            case "buttonShowItem_tab__zakazka":
                showZakazka();
                break;
            case "buttonDelItem_tab__zakazka":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_tab__zakazka"><p>Opravdu chcete provést smazání položky databáze zakázek?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky databáze zakázek",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "tab__zakazka", null);
                                if (e) {
                                    infoMessage("success", "div#c8", "Položka databáze uživatelů byla úspěšně odstraněna.");
                                    genTable("tab__zakazka", "c8", 1, ($("select#select_tab__zakazka option:selected").length > 0) ? $("select#select_tab__zakazka option:selected").val() : 50, true, getFilter($("div#c8"), "tab__zakazka"));
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_tab__zakazka", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonVerifyItem_tab__zakazka":
                var d = getItemDetail(idDataButton, "tab__zakazka");
                var c = "";
                if (d.id != "") {
                    c = $('<form class="form-horizontal" role="form" id="buttonVerifyItem_tab__zakazka">' +
                        '<div class="form-group"><label for="rok_zakazka" class="col-sm-4 control-label">Číslo / Rok zakázky</label><div class="col-sm-8"><p  style="text-align:left;" class="control-label">' + d.cislo_zakazka + "/" + d.rok_zakazka + '</p></div></div>' +
                        '<div class="form-group"><label for="ciselna_rada" class="col-sm-4 control-label">Ověřovatel</label><div class="col-sm-8"><select id="ciselna_rada" name="ciselna_rada" class="form-control">' + getSelectItems("tab__ciselna_rada_zpracovatel_rok", null, 'sord=DESC&filters={"groupOp":"AND","rules":[{"field":"TCR.id_typ_ciselna_rada","op":"eq","data":"2"},{"field":"TCR.je_uzavrena_ciselna_rada","op":"eq","data":"0"}]}') + '</select></div></div>' +
                        '<div class="form-group"><label for="overeni" class="col-sm-4 control-label">Existující ověření</label><div class="col-sm-8"><p style="text-align:left;" class="control-label">' + d.overeni + "</p></div></div></form>")
                } else {
                    c = $('<form class="form-horizontal" role="form" id="buttonVerifyItem_tab__zakazka"></form>');
                    infoMessage("warning", "form#buttonVerifyItem_tab__zakazka", "Pozor, nepodařilo se načíst detail záznamu. Zkontrolujte připojení k internetu.")
                }
                bootbox.dialog({
                    message: c,
                    title: "Přidělení čísla ovření pro zakázku, ID:" + d.id + " (číslo zakázky: " + d.cislo_zakazka + "/" + d.rok_zakazka + ")",
                    buttons: {
                        success: {
                            label: "Přiděl číslo ověření", className: "btn-success", callback: function () {
                                if ($("form#buttonVerifyItem_tab__zakazka").valid()) {
                                    var i = $("select#ciselna_rada", "form#buttonVerifyItem_tab__zakazka").val();
                                    var e = itemSetRemove("verify", idDataButton, null, "tab__overeni", "&id_ciselna_rada=" + i);
                                    if (e) {
                                        infoMessage("success", "div#c8", "Položce databáze zakázek bylo přiděleno číslo ověření.");
                                        genTable("tab__zakazka", "c8", 1, ($("select#select_tab__zakazka option:selected").length > 0) ? $("select#select_tab__zakazka option:selected").val() : 50, true, getFilter($("div#c8"), "tab__zakazka"));
                                        globalRefreshOvereni = true;
                                        globalRefreshOvereniKopie = true;
                                        return true
                                    } else {
                                        infoMessage("warning", "form#buttonVerifyItem_tab__zakazka", "Pozor, nepodařilo se uložit záznam. Zkontrolujte vkládaná data a zkuste to znovu.");
                                        return false
                                    }
                                } else {
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonVerifyItem_tab__overeni":
            case "buttonVerifyItem_tab__overeni_kopie":
                newOvereniZOvereni();
                break;
            case "buttonNewItem_tab__overeni":
                newOvereni();
                break;
            case "buttonNewItem_tab__overeni_kopie":
                newOvereniKopie();
                break;
            case "buttonEditItem_tab__overeni":
            case "buttonEditItem_tab__overeni_kopie":
                editOvereni();
                break;
            case "buttonDelItem_tab__overeni":
            case "buttonDelItem_tab__overeni_kopie":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_tab__overeni"><p>Opravdu chcete provést smazání položky databáze ověření?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky databáze ověření",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "tab__overeni", null);
                                if (e) {
                                    if (idButton == "buttonDelItem_tab__overeni") {
                                        infoMessage("success", "div#c9", "Položka knihy ověření byla úspěšně odstraněna.");
                                        genTable("tab__overeni", "c9", 1, ($("select#select_tab__overeni option:selected").length > 0) ? $("select#select_tab__overeni option:selected").val() : 50, true, getFilter($("div#c9"), "tab__overeni"))
                                    } else {
                                        infoMessage("success", "div#c9_kopie", "Položka knihy ověření kopií byla úspěšně odstraněna.");
                                        genTable("tab__overeni_kopie", "c9_kopie", 1, ($("select#select_tab__overeni_kopie option:selected").length > 0) ? $("select#select_tab__overeni_kopie option:selected").val() : 50, true, getFilter($("div#c9_kopie"), "tab__overeni_kopie"))
                                    }
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_tab__overeni", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            case "buttonShowItem_tab__overeni":
            case "buttonShowItem_tab__overeni_kopie":
                showOvereni();
                break;
            case "buttonNewItem_tab__vzkaznik":
                newVzkaznik();
                break;
            case "buttonEditItem_tab__vzkaznik":
            case "buttonEditItem_tab__vzkaznik_dovolena":
                editVzkaznik();
                break;
            case "buttonDelItem_tab__vzkaznik":
            case "buttonDelItem_tab__vzkaznik_dovolena":
                var c = $('<form class="form-horizontal" role="form" id="buttonDelItem_tab__vzkaznik"><p>Opravdu chcete provést smazání položky databáze nástěnky?</p></form>');
                bootbox.dialog({
                    message: c,
                    title: "Smazání položky nástěnky",
                    buttons: {
                        success: {
                            label: "Smazat", className: "btn-success", callback: function () {
                                var e = itemSetRemove("delete", idDataButton, null, "tab__vzkaznik", null);
                                if (e) {
                                    infoMessage("success", "div#c10", "Položka databáze nástěnky byla úspěšně odstraněna.");
                                    genTable("tab__vzkaznik", "c10", 1, ($("select#select_tab__vzkaznik option:selected").length > 0) ? $("select#select_tab__vzkaznik option:selected").val() : 50, true, getFilter($("div#c10"), "tab__vzkaznik"));
                                    $(".home").remove();
                                    return true
                                } else {
                                    infoMessage("warning", "form#buttonDelItem_tab__vzkaznik", "Pozor, nepodařilo se smazat záznam. Zkuste to znovu.");
                                    return false
                                }
                            }
                        }, main: {
                            label: "Zrušit", className: "btn-primary", callback: function () {
                            }
                        }
                    }
                });
                break;
            default:
                bootbox.alert("Bohužel toto tlačítko není zkonfigurováno :-(", function () {
                });
                break
        }
    })
}

function infoMessage(type, before, text) {
    switch (type) {
        case "warning":
            $(before).before('<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><strong>Upozornění!</strong><br/> ' + text + "</div>");
            break;
        case "warningLite":
            $(before).before('<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button> ' + text + "</div>");
            break;
        case "success":
            $(before).before('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><strong>V pořádku!</strong><br/>' + text + "</div>");
            break;
        case "info":
            $(before).before('<div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>' + text + "</div>");
            break
    }
}

function itemSetRemove(op, id, value, buttonType, values) {
    var returnValue = true;
    var url = "";
    var requestData = "";
    switch (op) {
        case "add":
            switch (buttonType) {
                case "cis__stav_zakazka":
                    url = "/scripts/json/setCisStavZakazka.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "cis__popis_zakazka":
                    url = "/scripts/json/setCisPopisZakazka.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "cis__typ_ciselna_rada":
                    url = "/scripts/json/setCisTypCiselnaRada.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "tab__ciselna_rada":
                    url = "/scripts/json/setTabCiselnaRada.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "tab__klient":
                    url = "/scripts/json/setTabKlient.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "sys_tab__uzivatel":
                    url = "/scripts/json/setTabUzivatel.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "tab__zakazka":
                    url = "/scripts/json/setTabZakazka.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "tab__overeni":
                    url = "/scripts/json/setTabOvereni.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break;
                case "tab__vzkaznik":
                    url = "/scripts/json/setTabVzkaznik.php";
                    if (values != null) {
                        requestData = "oper=add&" + values
                    } else {
                        requestData = "oper=add&value=" + value
                    }
                    break
            }
            switch (buttonType) {
                case "tab__klient":
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: requestData,
                        dataType: "json",
                        async: false,
                        success: function (data) {
                            switch (data.result) {
                                case 1:
                                    returnValue = data.id;
                                    break;
                                default:
                                    returnValue = false;
                                    break
                            }
                        }
                    });
                    break;
                default:
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: requestData,
                        dataType: "json",
                        async: false,
                        success: function (data) {
                            switch (data.result) {
                                case 1:
                                    break;
                                default:
                                    returnValue = false;
                                    break
                            }
                        }
                    });
                    break
            }
            break;
        case "delete":
            switch (buttonType) {
                case "cis__stav_zakazka":
                    url = "/scripts/json/setCisStavZakazka.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "cis__popis_zakazka":
                    url = "/scripts/json/setCisPopisZakazka.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "cis__typ_ciselna_rada":
                    url = "/scripts/json/setCisTypCiselnaRada.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "tab__ciselna_rada":
                    url = "/scripts/json/setTabCiselnaRada.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "tab__klient":
                    url = "/scripts/json/setTabKlient.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "sys_tab__uzivatel":
                    url = "/scripts/json/setTabUzivatel.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "tab__zakazka":
                    url = "/scripts/json/setTabZakazka.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "tab__overeni":
                    url = "/scripts/json/setTabOvereni.php";
                    requestData = "oper=del&id=" + id;
                    break;
                case "tab__vzkaznik":
                    url = "/scripts/json/setTabVzkaznik.php";
                    requestData = "oper=del&id=" + id;
                    break
            }
            $.ajax({
                type: "POST", url: url, data: requestData, dataType: "json", async: false, success: function (i) {
                    switch (i.result) {
                        case 1:
                            break;
                        default:
                            returnValue = false;
                            break
                    }
                }
            });
            break;
        case "save":
            switch (buttonType) {
                case "cis__stav_zakazka":
                    url = "/scripts/json/setCisStavZakazka.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "cis__popis_zakazka":
                    url = "/scripts/json/setCisPopisZakazka.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "cis__typ_ciselna_rada":
                    url = "/scripts/json/setCisTypCiselnaRada.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "tab__ciselna_rada":
                    url = "/scripts/json/setTabCiselnaRada.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "tab__klient":
                    url = "/scripts/json/setTabKlient.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "sys_tab__uzivatel":
                    url = "/scripts/json/setTabUzivatel.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "tab__zakazka":
                    url = "/scripts/json/setTabZakazka.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "tab__overeni":
                    url = "/scripts/json/setTabOvereni.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break;
                case "tab__vzkaznik":
                    url = "/scripts/json/setTabVzkaznik.php";
                    if (values != null) {
                        requestData = "&id=" + id + "&" + values
                    } else {
                        requestData = "value=" + value + "&id=" + id
                    }
                    break
            }
            $.ajax({
                type: "POST", url: url, data: requestData, dataType: "json", async: false, success: function (i) {
                    switch (i.result) {
                        case 1:
                        case 0:
                            break;
                        default:
                            returnValue = false;
                            break
                    }
                }
            });
            break;
        case "verify":
            switch (buttonType) {
                case "tab__overeni":
                    url = "/scripts/json/setTabOvereni.php";
                    if (values != null) {
                        requestData = "oper=verify&id_zakazka=" + id + "&" + values
                    } else {
                        requestData = "oper=verify&value=" + value + "&id_zakazka=" + id
                    }
                    break
            }
            $.ajax({
                type: "POST", url: url, data: requestData, dataType: "json", async: false, success: function (i) {
                    switch (i.result) {
                        case 1:
                        case 0:
                            break;
                        default:
                            returnValue = false;
                            break
                    }
                }
            });
            break;
        case "verify_copy":
            switch (buttonType) {
                case "tab__overeni":
                    url = "/scripts/json/setTabOvereni.php";
                    if (values != null) {
                        requestData = "oper=verify_copy&id=" + id + "&" + values
                    } else {
                        requestData = "oper=verify_copy&value=" + value + "&id=" + id
                    }
                    break
            }
            $.ajax({
                type: "POST", url: url, data: requestData, dataType: "json", async: false, success: function (i) {
                    switch (i.result) {
                        case 1:
                        case 0:
                            break;
                        default:
                            returnValue = false;
                            break
                    }
                }
            });
            break
    }
    return returnValue
}

function getItemDetail(id, buttonType) {
    var resultData = "";
    var url = "";
    var requestdata = "";
    switch (buttonType) {
        case "cis__stav_zakazka":
            url = "/scripts/json/getCisStavZakazka.php";
            requestdata = "id=" + id;
            break;
        case "cis__popis_zakazka":
            url = "/scripts/json/getCisPopisZakazka.php";
            requestdata = "id=" + id;
            break;
        case "cis__typ_ciselna_rada":
            url = "/scripts/json/getCisTypCiselnaRada.php";
            requestdata = "id=" + id;
            break;
        case "tab__ciselna_rada":
            url = "/scripts/json/getTabCiselnaRada.php";
            requestdata = "id=" + id;
            break;
        case "tab__klient":
            url = "/scripts/json/getTabKlient.php";
            requestdata = "id=" + id;
            break;
        case "tab__klient_kontaktni_osoba":
            url = "/scripts/json/getTabKlient.php";
            requestdata = "detail=1&id=" + id;
            break;
        case "sys_tab__uzivatel":
            url = "/scripts/json/getTabUzivatel.php";
            requestdata = "id=" + id;
            break;
        case "tab__zakazka":
            url = "/scripts/json/getTabZakazka.php";
            requestdata = "id=" + id;
            break;
        case "tab__overeni":
            url = "/scripts/json/getTabOvereni.php";
            requestdata = "id=" + id;
            break;
        case "tab__vzkaznik":
            url = "/scripts/json/getTabVzkaznik.php";
            requestdata = "id=" + id;
            break
    }
    $.ajax({
        type: "POST", url: url, data: requestdata, dataType: "json", async: false, success: function (data) {
            resultData = data
        }
    });
    return resultData
}

function klienti() {
    $(".content").hide();
    if ($(".klienti").length > 0) {
        $(".klienti").show();
    } else {
        $("#page-wrapper").append($('<div class="content klienti"></div>'));
        $(".klienti").html('<h1>Klienti<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="klienti"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("klienti");
        var b = $('<div class="row"></div>');
        var a = "";
        if (globalJeAdmin == 1) {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-suitcase "></i> klienti<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__klient"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c5"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        } else {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-suitcase "></i> klienti<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__klient"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c5"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        }
        b.append(a);
        $(".klienti").append(b);
        genTable("tab__klient", "c5", 1, 20, true)
    }
}

function zakazky(filter = '') {
    $(".content").hide();
    if (($(".zakazky").length > 0) && (globalRefreshZakazky == false)) {
        $(".zakazky").show()
    } else {
        if ($(".zakazky").length > 0) {
            $(".zakazky").remove()
        }
        globalRefreshZakazky = false;
        $("#page-wrapper").append($('<div class="content zakazky"></div>'));
        $(".zakazky").html('<h1>Zakázky<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="zakazky"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("zakazky");
        var b = $('<div class="row"></div>');
        var a = "";
        if (globalJeAdmin == 1) {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-suitcase "></i> zakázky<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__zakazka"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c8"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        } else {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-suitcase "></i> zakázky<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__zakazka"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c8"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        }
        b.append(a);
        $(".zakazky").append(b);
        if (filter != '') {
            genTable("tab__zakazka", "c8", 1, 50, true, filter);
        } else {
            genTable("tab__zakazka", "c8", 1, 50, true);
        }
    }
}

function overeni() {
    $(".content").hide();
    if (($(".overeni").length > 0) && (globalRefreshOvereni == false)) {
        $(".overeni").show()
    } else {
        if ($(".overeni").length > 0) {
            $(".overeni").remove()
        }
        globalRefreshOvereni = false;
        $("#page-wrapper").append($('<div class="content overeni"></div>'));
        $(".overeni").html('<h1>Kniha ověření<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="overeni"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("overeni");
        var b = $('<div class="row"></div>');
        var a = "";
        if (globalJeAdmin == 1) {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-archive"></i> Ověření<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success mr-5" id="buttonNewItem_tab__overeni"><i class="fa fa-plus-square"></i> Nové ověření</a></div><div class="table-responsive" id="c9"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        } else {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-archive"></i> Ověření<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success mr-5" id="buttonNewItem_tab__overeni"><i class="fa fa-plus-square"></i> Nové ověření</a></div><div class="table-responsive" id="c9"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        }
        b.append(a);
        $(".overeni").append(b);
        genTable("tab__overeni", "c9", 1, 50, true, 'filters={"groupOp":"AND","rules":[{"field":"TOV.id_typ_overeni","op":"eq","data":"1"}]}')
    }
}

function overeniKopie() {
    $(".content").hide();
    if (($(".overeniKopie").length > 0) && (globalRefreshOvereniKopie == false)) {
        $(".overeniKopie").show()
    } else {
        if ($(".overeniKopie").length > 0) {
            $(".overeniKopie").remove()
        }
        globalRefreshOvereniKopie = false;
        $("#page-wrapper").append($('<div class="content overeniKopie"></div>'));
        $(".overeniKopie").html('<h1>Kniha ověření kopií<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="overeniKopie"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("overeniKopie");
        var b = $('<div class="row"></div>');
        var a = "";
        if (globalJeAdmin == 1) {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-archive"></i> Ověření kopií<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success mr-5" id="buttonNewItem_tab__overeni_kopie"><i class="fa fa-plus-square"></i> Nové ověření kopie</a></div><div class="table-responsive" id="c9_kopie"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        } else {
            a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-archive"></i> Ověření kopií<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success mr-5" id="buttonNewItem_tab__overeni_kopie"><i class="fa fa-plus-square"></i> Nové ověření kopie</a></div><div class="table-responsive" id="c9_kopie"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        }
        b.append(a);
        $(".overeniKopie").append(b);
        genTable("tab__overeni_kopie", "c9_kopie", 1, 50, true, 'filters={"groupOp":"AND","rules":[{"field":"TOV.id_typ_overeni","op":"eq","data":"2"}]}')
    }
}

function uzivatele() {
    $(".content").hide();
    if ($(".uzivatele").length > 0) {
        $(".uzivatele").show()
    } else {
        $("#page-wrapper").append($('<div class="content uzivatele"></div>'));
        $(".uzivatele").html('<h1>Uživatelé<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="uzivatele"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("uzivatele");
        var b = $('<div class="row"></div>');
        if (globalJeAdmin == 1) {
            var a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-users"></i> uživatelé systému<a class="alertButton btn-xs btn-info pull-right" href="#" id="buttonRefreshPanel"><i class="fa fa-refresh"></i> </a></h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_sys_tab__uzivatel"><i class="fa fa-plus-square"></i> Nový uživatel</a></div><div class="table-responsive" id="c7"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
            b.append(a)
        } else {
            var a = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-users"></i> uživatelé systému</h3></div> <div class="panel-body"><div class="table-responsive" id="c7"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
            b.append(a)
        }
        $(".uzivatele").append(b);
        genTable("sys_tab__uzivatel", "c7", 1, 10, true)
    }
}

function ciselniky() {
    $(".content").hide();
    if ($(".ciselniky").length > 0) {
        $(".ciselniky").show()
    } else {
        $("#page-wrapper").append($('<div class="content ciselniky"></div>'));
        $(".ciselniky").html('<h1>Číselníky<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="ciselniky"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("ciselniky");
        var divRow = $('<div class="row"></div>');
        var b = "";
        var a = "";
        if (globalJeAdmin == 1) {
            b = $('<div class="col-lg-4"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník stavu zakázek</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_cis__stav_zakazka"><i class="fa fa-plus-square"></i> Nová položka číselníku</a></div><div class="table-responsive" id="c1"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník popisu zakázek</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_cis__popis_zakazka"><i class="fa fa-plus-square"></i> Nová položka číselníku</a></div><div class="table-responsive" id="c2"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník typů číselných řad</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_cis__typ_ciselna_rada"><i class="fa fa-plus-square"></i> Nová položka číselníku</a></div><div class="table-responsive" id="c3"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
            a = $('<div class="col-lg-8"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselné řady</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__ciselna_rada"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c4"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> katastrální území</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__katastralni_uzemi"><i class="fa fa-plus-square"></i> Nová položka</a></div><div class="table-responsive" id="c6"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        } else {
            b = $('<div class="col-lg-4"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník stavu zakázek</h3></div> <div class="panel-body"><div class="table-responsive" id="c1"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník popisu zakázek</h3></div> <div class="panel-body"><div class="table-responsive" id="c2"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselník typů číselných řad</h3></div> <div class="panel-body"><div class="table-responsive" id="c3"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
            a = $('<div class="col-lg-8"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> číselné řady</h3></div> <div class="panel-body"><div class="table-responsive" id="c4"><img src="/images/ajax-loader.gif "/></div></div></div><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> katastrální území</h3></div> <div class="panel-body"><div class="table-responsive" id="c6"><img src="/images/ajax-loader.gif "/></div></div></div></div>')
        }
        divRow.append(b);
        divRow.append(a);
        $(".ciselniky").append(divRow);
        genTable("cis__stav_zakazka", "c1", 1, 10, true);
        genTable("cis__popis_zakazka", "c2", 1, 10, true);
        genTable("cis__typ_ciselna_rada", "c3", 1, 10, true);
        genTable("tab__ciselna_rada", "c4", 1, 10, true);
        genTable("tab__katastralni_uzemi", "c6", 1, 20, true)
    }
}

function vzkaznik() {
    $(".content").hide();
    if ($(".vzkaznik").length > 0) {
        $(".vzkaznik").show()
    } else {
        $("#page-wrapper").append($('<div class="content vzkaznik"></div>'));
        $(".vzkaznik").html('<h1>Nástěnka<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="vzkaznik"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("vzkaznik");
        var divRow = $('<div class="row"></div>');
        var divContent = "";
        divContent = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> Nástěnka</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__vzkaznik"><i class="fa fa-plus-square"></i> Nový příspěvěk nástěnky</a></div><div class="table-responsive" id="c10"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
        divRow.append(divContent);
        $(".vzkaznik").append(divRow);
        genTable("tab__vzkaznik", "c10", 1, 10, true);

        var divRow = $('<div class="row"></div>');
        var divContent = "";
        divContent = $('<div class="col-lg-12"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-desktop"></i> Nástěnka / Dovolené</h3></div> <div class="panel-body"><div class="divButtons mb-20"><a href="#" class="alertButton btn btn-success" id="buttonNewItem_tab__vzkaznik"><i class="fa fa-plus-square"></i> Nový příspěvěk nástěnky</a></div><div class="table-responsive" id="c101"><img src="/images/ajax-loader.gif "/></div></div></div></div>');
        divRow.append(divContent);
        $(".vzkaznik").append(divRow);
        genTable("tab__vzkaznik_dovolena", "c101", 1, 10, true);
    }
}

function dashboard() {
    $(".content").hide();
    if ($(".dashboard").length > 0) {
        $(".dashboard").show()
    } else {
        $("#page-wrapper").append($('<div class="content dashboard"></div>'));
        $(".dashboard").html('<h1>Dashboard<a href="#" class="alertButton btn btn-success pull-right" id="buttonRefresh" data-section="dashboard"><i class="fa fa-refresh"></i> </a></h1>');
        breadcrumb("dashboard");


        $.getJSON("/scripts/json/getUserInfo.php?full=1", function (data) {
            switch (data.result) {
                case "1":
                    var n = 0;
                    $c_vzkaznik = $('<div class="row" id="c_vzkaznik"></div>');

                    $.each(data.vzkaznikIds, function (vzkaznikKey, vzkaznikValue) {
                        //$c_vzkaznikUser = $('<div class="col-lg-2 col-sm-4 col-xs-6"><div id="c_vzkaznik_'+data.vzkaznikIds[vzkaznikKey]['id_autor_vzkaznik']+'" title="'+data.vzkaznikIds[vzkaznikKey]['nazev_uzivatel']+'"></div></div>');
                        $c_vzkaznikUser = $('<div class="col-lg-3 col-sm-4 col-xs-6"><div class="panel panel-primary"><div class="panel-heading"><h3 class="panel-title"><i class="fa fa-bullhorn"></i> ' + data.vzkaznikIds[vzkaznikKey]['nazev_uzivatel'] + '</h3></div> <div class="panel-body"><div id="c_vzkaznik_' + data.vzkaznikIds[vzkaznikKey]['id_autor_vzkaznik'] + '"></div></div></div></div>');
                        $c_vzkaznik.append($c_vzkaznikUser);
                    });
                    $(".dashboard").append($c_vzkaznik);

                    $.each(data.vzkaznik, function (o, t) {
                        o = String(o);
                        var id_autor_vzkaznik = "";
                        var popis_vzkaznik = "";
                        var datum_vzkaznik_od = "";
                        var datum_vzkaznik_do = "";
                        var nazev_uzivatel = "";
                        var je_dovolena = "0";
                        $.each(data.vzkaznik[o], function (key, value) {
                            if (key == "popis_vzkaznik") {
                                popis_vzkaznik = value;
                            }
                            if (key == "id_autor_vzkaznik") {
                                id_autor_vzkaznik = value;
                            }
                            if (key == "datum_vzkaznik_od") {
                                datum_vzkaznik_od = value;
                            }
                            if (key == "datum_vzkaznik_do") {
                                datum_vzkaznik_do = value;
                            }
                            if (key == "nazev_uzivatel") {
                                nazev_uzivatel = value;
                            }
                            if (key == "je_dovolena") {
                                je_dovolena = value;
                            }
                            n++
                        });
                        if (parseInt(je_dovolena) == 0) {
                            infoMessage("info", "div#c_vzkaznik_" + id_autor_vzkaznik, '<strong> ' + datum_vzkaznik_od + " - " + datum_vzkaznik_do + "</strong><br/>" + popis_vzkaznik);
                        } else {
                            //infoMessage("warningLite", "div#c_vzkaznik_" + id_autor_vzkaznik, '<strong> ' + datum_vzkaznik_od + " - " + datum_vzkaznik_do + "</strong><br/>" + popis_vzkaznik);
                        }
                    });
                    if (n > 0) {
                    }
            }
        });

    }
}

function getSelectItems(type, id, filter) {
    var return_items = "";
    var storedLocaly = false;
    var url = "";
    var data = "";
    switch (type) {
        case "cis__stav_zakazka":
            url = "/scripts/json/getCisStavZakazka.php";
            data = "page=1&rows=1000";
            if (globalCisStavZakazkaSelectItems != "" && id == null && filter == null) {
                storedLocaly = true;
                return_items = globalCisStavZakazkaSelectItems
            } else {
                return_items = '<option value="">---</option>'
            }
            break;
        case "cis__stav_zakazka__plain":
            url = "/scripts/json/getCisStavZakazka.php";
            data = "page=1&rows=1000";
            break;
        case "cis__popis_zakazka":
            url = "/scripts/json/getCisPopisZakazka.php";
            data = "page=1&rows=1000";
            if (globalCisPopisZakazkaSelectItems != "" && id == null && filter == null) {
                storedLocaly = true;
                return_items = globalCisPopisZakazkaSelectItems
            } else {
                return_items = '<option value="">---</option>'
            }
            break;
        case "cis__typ_ciselna_rada":
            url = "/scripts/json/getCisTypCiselnaRada.php";
            data = "page=1&rows=1000";
            break;
        case "tab__ciselna_rada":
            url = "/scripts/json/getTabCiselnaRada.php";
            data = "page=1&rows=1000";
            break;
        case "tab__ciselna_rada_rok":
            url = "/scripts/json/getTabCiselnaRada.php";
            data = "page=1&rows=1000";
            break;
        case "tab__ciselna_rada_zpracovatel_rok":
            url = "/scripts/json/getTabCiselnaRada.php";
            data = "page=1&rows=1000";
            break;
        case "sys_tab__uzivatel":
            url = "/scripts/json/getSysTabUzivatel.php";
            data = "page=1&rows=1000";
            return_items = '<option value="">---</option>';
            break;
        case "tab__klient":
            url = "/scripts/json/getTabKlient.php";
            data = "page=1&rows=1000&sidx=TKL.nazev_klient";
            if (globalTabKlientSelectItems != "" && id == null && filter == null) {
                storedLocaly = true;
                return_items = globalTabKlientSelectItems
            } else {
                return_items = '<option value="">---</option>'
            }
            break
    }
    if (filter != null) {
        data += "&" + filter
    }
    switch (type) {
        case "ano_ne":
            if (id != null) {
                if (id == 1) {
                    return_items = '<option value="1" selected="selected">Ano</option><option value="0">Ne</option>'
                } else {
                    return_items = '<option value="1">Ano</option><option value="0" selected="selected">Ne</option>'
                }
            } else {
                return_items = '<option value="1">Ano</option><option value="0">Ne</option>'
            }
            break;
        case "ano_ne_nevim":
            if (id != null) {
                if (id == 1) {
                    return_items = '<option value="">---</option><option value="1" selected="selected">Ano</option><option value="0">Ne</option>'
                } else {
                    return_items = '<option value="">---</option><option value="1">Ano</option><option value="0" selected="selected">Ne</option>'
                }
            } else {
                return_items = '<option value="">---</option><option value="1">Ano</option><option value="0">Ne</option>'
            }
            break;
        case "perPage":
            if (id != null) {
                if (id == 10) {
                    return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                } else {
                    if (id == 20) {
                        return_items = '<option value="10">10</option><option value="20" selected="selected">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                    } else {
                        if (id == 30) {
                            return_items = '<option value="10">10</option><option value="20">20</option><option value="30" selected="selected">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                        } else {
                            if (id == 50) {
                                return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50" selected="selected">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                            } else {
                                if (id == 100) {
                                    return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100" selected="selected">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                                } else {
                                    if (id == 200) {
                                        return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200" selected="selected">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
                                    } else {
                                        if (id == 300) {
                                            return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300" selected="selected">300</option><option value="500">500</option><option value="1000">1000</option>'
                                        } else {
                                            if (id == 500) {
                                                return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500" selected="selected">500</option><option value="1000">1000</option>'
                                            } else {
                                                if (id == 1000) {
                                                    return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000" selected="selected">1000</option>'
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            } else {
                return_items = '<option value="10">10</option><option value="20">20</option><option value="30">30</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="300">300</option><option value="500">500</option><option value="1000">1000</option>'
            }
            break;
        default:
            if (!storedLocaly) {
                $.ajax({
                    type: "POST", url: url, data: data, dataType: "json", async: false, success: function (ajaxData) {
                        switch (ajaxData.result) {
                            case "-1":
                                break;
                            default:
                                $.each(ajaxData.rows, function (key, val) {
                                    key = String(key);
                                    var j = "";
                                    var l = "";
                                    $.each(ajaxData.rows[key], function (key1, val1) {
                                        if (key1 == "cell") {
                                            switch (type) {
                                                case "tab__ciselna_rada":
                                                    var idItem = val1[0];
                                                    var typ = val1[2];
                                                    var rok = val1[3];
                                                    var uzivatel = val1[5];
                                                    var posledniCislo = val1[6];
                                                    var uzvarenaRada = val1[8];
                                                    break;
                                                case "tab__ciselna_rada_rok":
                                                    var idItem = val1[0];
                                                    var name = val1[3];
                                                    if (idItem == id) {
                                                        return_items += '<option selected="selected" value="' + idItem + '">' + name + "</option>"
                                                    } else {
                                                        return_items += '<option value="' + idItem + '">' + name + "</option>"
                                                    }
                                                    break;
                                                case "tab__ciselna_rada_zpracovatel_rok":
                                                    var idItem = val1[0];
                                                    var name = val1[5] + " / " + val1[3];
                                                    if (idItem == id) {
                                                        return_items += '<option selected="selected" value="' + idItem + '">' + name + "</option>"
                                                    } else {
                                                        return_items += '<option value="' + idItem + '">' + name + "</option>"
                                                    }
                                                    break;
                                                default:
                                                    var idItem = val1[0];
                                                    var name = val1[1];
                                                    if (idItem == id) {
                                                        return_items += '<option selected="selected" value="' + idItem + '">' + name + "</option>"
                                                    } else {
                                                        return_items += '<option value="' + idItem + '">' + name + "</option>"
                                                    }
                                                    break
                                            }
                                        }
                                    })
                                })
                        }
                    }
                })
            }
            switch (type) {
                case "tab__klient":
                    globalTabKlientSelectItems = return_items;
                    break;
                case "cis__stav_zakazka":
                    globalCisStavZakazkaSelectItems = return_items;
                    break;
                case "cis__popis_zakazka":
                    globalCisPopisZakazkaSelectItems = return_items;
                    break
            }
            break
    }
    return return_items
}

function genTable(table, loc, page, perPage, fresh, filter) {
    var cloneThead = null;
    if ($("table thead", "div#" + loc).length > 0) {
        cloneThead = $("table thead", "div#" + loc).clone(true, true);
        $("select", "div#" + loc).each(function () {
            var id = $(this).attr("id");
            var value = $(this).val();
            $("select[id=" + id + "] option", cloneThead).removeAttr("selected");
            if ((value >= 0)) {
                $("select[id=" + id + "]", cloneThead).val(value)
            } else {
                $("select option[1]", cloneThead).attr("selected", "selected")
            }
        })
    }
    $("div#" + loc).html('<img src="/images/ajax-loader.gif "/>');
    switch (table) {
        case "cis__stav_zakazka":
        case "cis__popis_zakazka":
        case "cis__typ_ciselna_rada":
        case "tab__ciselna_rada":
        case "tab__klient":
        case "tab__katastralni_uzemi":
        case "sys_tab__uzivatel":
        case "tab__zakazka":
        case "tab__overeni":
        case "tab__overeni_kopie":
        case "tab__vzkaznik":
        case "tab__vzkaznik_dovolena":
            var url = "";
            var ajaxRequestData = "";
            switch (table) {
                case "cis__stav_zakazka":
                    url = "/scripts/json/getCisStavZakazka.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "cis__popis_zakazka":
                    url = "/scripts/json/getCisPopisZakazka.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "cis__typ_ciselna_rada":
                    url = "/scripts/json/getCisTypCiselnaRada.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "tab__ciselna_rada":
                    url = "/scripts/json/getTabCiselnaRada.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "tab__klient":
                    url = "/scripts/json/getTabKlient.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage + "&sord=ASC";
                    break;
                case "tab__katastralni_uzemi":
                    url = "/scripts/json/getTabKatastralniUzemi.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "sys_tab__uzivatel":
                    url = "/scripts/json/getTabUzivatel.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage;
                    break;
                case "tab__zakazka":
                    url = "/scripts/json/getTabZakazka.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage + "&sord=DESC";
                    break;
                case "tab__overeni":
                case "tab__overeni_kopie":
                    url = "/scripts/json/getTabOvereni.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage + "&sord=DESC&sidx=TOV.rok_overeni DESC,TOV.cislo_overeni";
                    break;
                case "tab__vzkaznik":
                case "tab__vzkaznik_dovolena":
                    url = "/scripts/json/getTabVzkaznik.php";
                    ajaxRequestData = "page=" + page + "&rows=" + perPage + "&sord=DESC&sidx=TVZ.datum_vzkaznik_do&loc=" + loc;
                    break
            }
            if (filter != null) {
                ajaxRequestData += "&" + filter
            }
            $.ajax({
                type: "POST", url: url, data: ajaxRequestData, dataType: "json", async: true, success: function (dataLocal) {
                    switch (dataLocal.result) {
                        case "-1":
                            window.location = globalServerHome;
                            break;
                        default:
                            var tableElement = $('<table class="table table-bordered table-hover table-striped tablesorter" data-table="' + table + '"></table>');
                            var thead = $("<thead></thead>");
                            var tbody = $("<tbody></tbody>");
                            switch (table) {
                                case "tab__ciselna_rada":
                                    thead.append($('<tr><th class="header" style="width:120px;">ID<i class="fa fa-sort"></i></th><th class="header">Typ<i class="fa fa-sort"></i></th><th class="header">Rok<i class="fa fa-sort"></i></th><th class="header">Uživatel<i class="fa fa-sort"></i></th><th class="header">Poslední použité číslo<i class="fa fa-sort"></i></th><th class="header">Uzavřená řada<i class="fa fa-sort"></i></th></tr>'));
                                    break;
                                case "tab__klient":
                                    thead.append($('<tr><th class="header" style="width:120px;">ID<i class="fa fa-sort"></i></th><th class="header">Název<i class="fa fa-sort"></i></th><th class="header">IČ<i class="fa fa-sort"></i></th><th class="header">DIČ<i class="fa fa-sort"></i></th><th class="header">Ulice, číslo<i class="fa fa-sort"></i></th><th class="header">Město<i class="fa fa-sort"></i></th><th class="header">PSČ<i class="fa fa-sort"></i></th></tr>'));
                                    thead.append($('<tr><th> <input type="text" class="filtr form-control" name="id" id="id" placeholder="Filtr dle ID záznamu" data-filtr-field="TKL.id_klient" /></th><th> <input type="text" class="filtr form-control" name="nazev" id="nazev" placeholder="Filtr dle název klienta" data-filtr-field="TKL.nazev_klient" /></th><th> <input type="text" class="filtr form-control" name="ic" id="ic" placeholder="Filtr dle IČ klienta" data-filtr-field="TKL.ic_klient" /></th><th> <input type="text" class="filtr form-control" name="dic" id="dic" placeholder="Filtr dle DIČ klienta" data-filtr-field="TKL.dic_klient" /></th><th> <input type="text" class="filtr form-control" name="ulice" id="ulice" placeholder="Filtr dle ulice a číslo klienta" data-filtr-field="TKL.ulice_cislo_klient" /></th><th><input type="text" class="filtr form-control" name="mesto" id="mesto" placeholder="Filtr dle město klienta" data-filtr-field="TKL.mesto_klient" /></th><th> <input type="text" class="filtr form-control" name="psc" id="psc" placeholder="Filtr dle PSČ klienta" data-filtr-field="TKL.psc_klient" /></th></tr>'));
                                    break;
                                case "tab__katastralni_uzemi":
                                    thead.append($('<tr><th class="header" style="width:120px;">ID<i class="fa fa-sort"></i></th><th class="header">Název<i class="fa fa-sort"></i></th><th class="header">Kód<i class="fa fa-sort"></i></th><th class="header">Obec<i class="fa fa-sort"></i></th><th class="header">Kraj<i class="fa fa-sort"></i></th></tr>'));
                                    break;
                                case "sys_tab__uzivatel":
                                    thead.append($('<tr><th class="header" style="width:120px;">ID<i class="fa fa-sort"></i></th><th class="header">Název<i class="fa fa-sort"></i></th><th class="header">Jméno<i class="fa fa-sort"></i></th><th class="header">Příjmení<i class="fa fa-sort"></i></th><th class="header">Login<i class="fa fa-sort"></i></th><th class="header">E-mail<i class="fa fa-sort"></i></th><th class="header">Je ověřovatel<i class="fa fa-sort"></i></th><th class="header">Je uživatel<i class="fa fa-sort"></i></th><th class="header">Je správce<i class="fa fa-sort"></i></th><th class="header">Iniciály<i class="fa fa-sort"></i></th></tr>'));
                                    thead.append($('<tr><th> <input type="text" class="filtr form-control" placeholder="Filtr dle ID záznamu" data-filtr-field="STU.id_uzivatel" /></th><th> <input type="text" class="filtr form-control" placeholder="Filtr dle název uživatele" data-filtr-field="STU.nazev_uzivatel" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle jména uživatele" data-filtr-field="STU.jmeno_uzivatel" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle příjmení uživatele" data-filtr-field="STU.prijmeni_uzivatel" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle loginu uživatele" data-filtr-field="STU.login_uzivatel" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle e-mailu uživatele" data-filtr-field="STU.e_mail_uzivatel" /></th><th><select id="zpracovatel" name="zpracovatel" class="filtr form-control" data-filtr-field="STU.je_zpracovatel_overeni">' + getSelectItems("ano_ne_nevim", null, null) + "</select></th><th></th><th></th></tr>"));
                                    break;
                                case "tab__zakazka":
                                    thead.append($('<tr><th class="header">Číslo <i class="fa fa-sort"></i></th><th class="header">Rok <i class="fa fa-sort"></i></th><th class="header">Stav <i class="fa fa-sort"></i></th><th class="header">Klient <i class="fa fa-sort"></i></th><th class="header">Katastrální území <i class="fa fa-sort"></i></th><th class="header">Datum přijetí <i class="fa fa-sort"></i></th><th class="header">Datum požadované <i class="fa fa-sort"></i></th><th class="header">Zpracovatel <i class="fa fa-sort"></i></th><th class="header">Popis <i class="fa fa-sort"></i></th><th class="header" style="width:130px;">Akce</th></tr>'));
                                    thead.append($('<tr><th> <input type="text" class="filtr form-control" placeholder="Filtr dle čísla záznamu" data-filtr-field="TZ.cislo_zakazka" /></th><th> <input type="text" class="filtr form-control" placeholder="Filtr dle roku zakázky" data-filtr-field="TZ.rok_zakazka" /></th><th><select id="stav" name="typ" class="filtr form-control" data-filtr-field="TZ.id_stav_zakazka">' + getSelectItems("cis__stav_zakazka", null, null) + '</select></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle klienta, kontaktní osoby, telefonu" data-filtr-field="klient_ko" /></th><th><input class="filtr typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" data-filtr-field="TZ.id_katastralni_uzemi_zakazka" id="id_katastralni_uzemi_zakazka"/></th><th><input type="text" class="filtr form-control date" placeholder="Filtr dle data přijetí zakázky" data-filtr-field="TZ.datum_prijeti_zakazka" /></th><th><input type="text" class="filtr form-control date" placeholder="Filtr dle požadovaného data zakázky" data-filtr-field="TZ.pozadovany_termin_zakazka" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle Zpracovatele" data-filtr-field="STU.nazev_uzivatel" /></th><th><input type="text" class="filtr form-control" placeholder="Filtr dle popisu" data-filtr-field="TZ.popis_zakazka" /></th><th></th></tr>'));
                                    break;
                                case "tab__overeni":
                                case "tab__overeni_kopie":
                                    thead.append($('<tr><th class="header">Číslo <i class="fa fa-sort"></i></th><th class="header">Rok <i class="fa fa-sort"></i></th><th class="header">Datum <i class="fa fa-sort"></i></th><th class="header">Ověřovatel <i class="fa fa-sort"></i></th><th class="header">Popis <i class="fa fa-sort"></i></th><th class="header">Katastrální území <i class="fa fa-sort"></i></th><th class="header">Zpracovatel <i class="fa fa-sort"></i></th><th class="header">Zdroj</th><th class="header" style="width:140px;">Akce</th></tr>'));
                                    thead.append($('<tr><th> <input type="text" class="filtr form-control" placeholder="Filtr dle čísla záznamu" data-filtr-field="TOV.cislo_overeni" /></th><th> <input type="text" class="filtr form-control" placeholder="Filtr dle roku zakázky" data-filtr-field="TOV.rok_overeni" /></th><th><input type="text" class="filtr form-control date" placeholder="Filtr dle data ověření" data-filtr-field="TOV.datum_overeni" /></th><th><select id="id_uzivatel_systemu" name="id_uzivatel_systemu" class="filtr form-control" data-filtr-field="TCR.id_uzivatel_systemu">' + getSelectItems("sys_tab__uzivatel", null, "searchField=STU.je_zpracovatel_overeni&searchString=1&searchOper=eq") + '</select></th><th> <input type="text" class="filtr form-control" placeholder="Filtr dle popisu" data-filtr-field="TOV.popis_overeni" /></th><th><input class="filtr typeahead typeaheadKU" type="text" data-provide="typeahead" autocomplete="on" data-filtr-field="TOV.id_katastralni_uzemi_overeni" id="id_katastralni_uzemi_overeni"/></th><th><select id="id_uzivatel_zpracovatel" name="id_uzivatel_zpracovatel" class="filtr form-control" data-filtr-field="TOV.id_uzivatel_zpracovatel">' + getSelectItems("sys_tab__uzivatel", null, null) + "</select></th><th></th><th></th></tr>"));
                                    break;
                                case "tab__vzkaznik":
                                case "tab__vzkaznik_dovolena":
                                    thead.append($('<tr><th class="header" style="width:120px;">ID<i class="fa fa-sort"></i></th><th class="header" style="width:110px;">Datum od<i class="fa fa-sort"></i></th><th class="header" style="width:110px;">Datum do<i class="fa fa-sort"></i></th><th class="header">Zpráva<i class="fa fa-sort"></i></th><th class="header" style="width:120px;">Uživatel<i class="fa fa-sort"></i></th><!-- <th class="header">Jde o dovolenou?</th>--></tr>'));
                                    break;
                                default:
                                    thead.append($('<tr><th class="header headerSortDown" style="width:120px;">ID <i class="fa fa-sort"></i></th><th class="header">Název <i class="fa fa-sort"></i></th></tr>'));
                                    break
                            }
                            var m = dataLocal;
                            $.each(dataLocal.rows, function (key1, val1) {
                                key1 = String(key1);
                                var tableRow = "";
                                var idItem = "";
                                var name = "";
                                var typ = "";
                                var D = "";
                                var at = "";
                                var posledniCislo = "";
                                var uzavrenaRada = "";
                                var ic = "";
                                var dic = "";
                                var ulice = "";
                                var mesto = "";
                                var psc = "";
                                var kod = "";
                                var obec = "";
                                var kraj = "";
                                var jmeno = "";
                                var primeni = "";
                                var login = "";
                                var email = "";
                                var jeZpracovatel = "";
                                var jeSpravce = "";
                                var jeUzivatel = "";
                                var cislo = "";
                                var rok = "";
                                var idStav = "";
                                var stav = "";
                                var t = "";
                                var ae = "";
                                var datumOd = "";
                                var datumDo = "";
                                var zpmz = "";
                                var cisloKatastr = "";
                                var popis = "";
                                var R = "";
                                var cena = "";
                                var overeni = "";
                                var klientKo = "";
                                var idTypOvereni = "";
                                var idZakazkaZdroj = "";
                                var idOvereniZdroj = "";
                                var ku = "";
                                var poznamka = "";
                                var klient = "";
                                var pocet = "";
                                var uzivatel = "";
                                var zpracovatel = "";
                                var u = "";
                                var zeZakazky = "";
                                var zOvereni = "";
                                var datumVzkaznikOd = "";
                                var datumVzkaznikDo = "";
                                var nadpisVzkaznik = "";
                                var nazevUzivatel = "";
                                var idAutorVzkaznik = 0;
                                var aktivni = 0;
                                var uzivatel = "";
                                var inicialy = "";
                                var dovolena = "";
                                $.each(dataLocal.rows[key1], function (subkey, subvalue) {
                                    if (subkey == "cell") {
                                        switch (table) {
                                            case "tab__vzkaznik":
                                            case "tab__vzkaznik_dovolena":
                                                idItem = subvalue[0];
                                                datumVzkaznikOd = subvalue[2];
                                                datumVzkaznikDo = subvalue[3];
                                                nadpisVzkaznik = subvalue[1];
                                                nazevUzivatel = subvalue[5];
                                                aktivni = subvalue[6];
                                                dovolena = subvalue[7];
                                                idAutorVzkaznik = subvalue[4];
                                                break;
                                            case "tab__ciselna_rada":
                                                idItem = subvalue[0];
                                                typ = subvalue[2];
                                                rok = subvalue[3];
                                                uzivatel = subvalue[5];
                                                posledniCislo = subvalue[6];
                                                uzavrenaRada = subvalue[8];
                                                break;
                                            case "tab__klient":
                                                idItem = subvalue[0];
                                                $nazev = subvalue[1];
                                                ic = subvalue[2];
                                                dic = subvalue[3];
                                                ulice = subvalue[4];
                                                mesto = subvalue[5];
                                                psc = subvalue[6];
                                                break;
                                            case "tab__katastralni_uzemi":
                                                idItem = subvalue[0];
                                                $nazev = subvalue[1];
                                                kod = subvalue[2];
                                                obec = subvalue[3];
                                                kraj = subvalue[4];
                                                break;
                                            case "sys_tab__uzivatel":
                                                idItem = subvalue[0];
                                                $nazev = subvalue[1];
                                                jmeno = subvalue[2];
                                                primeni = subvalue[3];
                                                login = subvalue[4];
                                                email = subvalue[5];
                                                inicialy = subvalue[10];
                                                jeZpracovatel = subvalue[7];
                                                if (subvalue[8] == "1") {
                                                    jeSpravce = "Ano"
                                                } else {
                                                    jeSpravce = "Ne"
                                                }
                                                if (subvalue[9] == "2") {
                                                    jeUzivatel = "Ano"
                                                } else {
                                                    jeUzivatel = "Ne"
                                                }
                                                break;
                                            case "tab__zakazka":
                                                idItem = subvalue[0];
                                                cislo = subvalue[1];
                                                rok = subvalue[2];
                                                idStav = subvalue[3];
                                                stav = subvalue[4];
                                                klient = subvalue[6];
                                                ku = subvalue[8];
                                                datumOd = subvalue[9];
                                                datumDo = subvalue[10];
                                                zpmz = subvalue[11];
                                                cisloKatastr = subvalue[12];
                                                popis = subvalue[13];
                                                poznamka = subvalue[14];
                                                cena = subvalue[15];
                                                overeni = subvalue[16];
                                                klientKo = subvalue[16];
                                                uzivatel = subvalue[17];
                                                break;
                                            case "tab__overeni":
                                            case "tab__overeni_kopie":
                                                idItem = subvalue[0];
                                                cislo = subvalue[1];
                                                rok = subvalue[2];
                                                $datum = subvalue[3];
                                                popis = subvalue[4];
                                                idTypOvereni = subvalue[11];
                                                idZakazkaZdroj = subvalue[13];
                                                idOvereniZdroj = subvalue[16];
                                                ku = subvalue[6];
                                                poznamka = subvalue[7];
                                                klient = subvalue[9];
                                                pocet = subvalue[10];
                                                uzivatel = subvalue[21];
                                                zpracovatel = subvalue[23];
                                                zeZakazky = subvalue[14] + "/" + subvalue[15];
                                                if (subvalue[14] == "") {
                                                    zeZakazky = ""
                                                }
                                                zOvereni = subvalue[17] + "/" + subvalue[18] + " (" + subvalue[19] + ")";
                                                if (subvalue[17] == "") {
                                                    zOvereni = ""
                                                }
                                                break;
                                            default:
                                                idItem = subvalue[0];
                                                name = subvalue[1];
                                                break
                                        }
                                    }
                                });
                                if (globalJeAdmin == 1) {
                                    switch (table) {
                                        case "tab__ciselna_rada":
                                            tableRow = $("<tr><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + typ + "</td><td>" + rok + "</td><td>" + uzivatel + "</td><td>" + posledniCislo + "</td><td>" + uzavrenaRada + "</td></tr>");
                                            break;
                                        case "tab__vzkaznik":
                                        case "tab__vzkaznik_dovolena":
                                            var rowClass = "";
                                            if (aktivni == 0) {
                                                rowClass = ' class="info"'
                                            } else {
                                                if (aktivni == 1) {
                                                    rowClass = ' class="success"'
                                                }
                                            }
                                            if (dovolena == "Ano") {
                                                rowClass = ' class="warning"'
                                            }
                                            tableRow = $("<tr" + rowClass + "><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + datumVzkaznikOd + "</td><td>" + datumVzkaznikDo + "</td><td>" + nadpisVzkaznik + "</td><td>" + nazevUzivatel + "</td><!-- <td style='text-align: center'>" + dovolena + "</td>--></tr>");
                                            break;
                                        case "tab__klient":
                                            tableRow = $("<tr><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + $nazev + "</td><td>" + ic + "</td><td>" + dic + "</td><td>" + ulice + "</td><td>" + mesto + "</td><td>" + psc + "</td></tr>");
                                            break;
                                        case "tab__katastralni_uzemi":
                                            tableRow = $("<tr><td>" + idItem + "</td><td>" + $nazev + "</td><td>" + kod + "</td><td>" + obec + "</td><td>" + kraj + "</td></tr>");
                                            break;
                                        case "sys_tab__uzivatel":
                                            tableRow = $("<tr><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + $nazev + "</td><td>" + jmeno + "</td><td>" + primeni + "</td><td>" + login + "</td><td>" + email + "</td><td style='text-align: center'>" + jeZpracovatel + "</td><td style='text-align: center'>" + jeUzivatel + "</td><td style='text-align: center'>" + jeSpravce + "</td><td style='text-align: center'>" + inicialy + "</td></tr>");
                                            break;
                                        case "tab__zakazka":
                                            var trClass = "";
                                            if (idStav == 1) {
                                                trClass = ' class="info"'
                                            } else {
                                                if (idStav == 2) {
                                                    trClass = ' class="warning"'
                                                } else {
                                                    if (idStav == 4) {
                                                        trClass = ' class="success"'
                                                    } else {
                                                        if (idStav == 7) {
                                                            trClass = ' class="danger"'
                                                        }
                                                    }
                                                }
                                            }
                                            tableRow = $("<tr" + trClass + '><td class="text-center">' + cislo + '</td><td class="text-center">' + rok + "</td><td>" + stav + "</td><td>" + klientKo + "</td><td>" + ku + "</td><td>" + datumOd + "</td><td>" + datumDo + "</td><td>" + uzivatel + "</td><td>" + popis + '</td><td><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonVerifyItem_' + table + '" data-id="' + idItem + '" title="Přiděl číslo ověření"><i class="fa fa-check-circle"></i> </a><a href="#" class="alertButton btn btn-danger btn-xs pull-right mr-5" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a><a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i></a><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-search-plus"></i></a></td></tr>');
                                            break;
                                        case "tab__overeni":
                                        case "tab__overeni_kopie":
                                            var trClass = "";
                                            if (idTypOvereni == 1) {
                                                trClass = ' class="success"'
                                            } else {
                                                if (idTypOvereni == 2) {
                                                    trClass = ' class="info"'
                                                }
                                            }
                                            var T = "";
                                            if (zOvereni != "") {
                                                T = '<a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idOvereniZdroj + '"><i class="fa fa-search-plus"></i></a>Ově: ' + zOvereni
                                            } else {
                                                if (zeZakazky != "") {
                                                    T = '<a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_tab__zakazka" data-id="' + idZakazkaZdroj + '"><i class="fa fa-search-plus"></i></a>Zak: ' + zeZakazky
                                                } else {
                                                    T = ""
                                                }
                                            }
                                            tableRow = $("<tr" + trClass + '><td class="text-center">' + cislo + '</td><td class="text-center">' + rok + "</td><td>" + $datum + "</td><td>" + uzivatel + "</td><td>" + popis + "</td><td>" + ku + "</td><td>" + zpracovatel + "</td><td>" + T + '</td><td><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonVerifyItem_' + table + '" data-id="' + idItem + '" title="Vytvoř kopii ověření"><i class="fa fa-check-circle"></i></a><a href="#" class="alertButton btn btn-danger btn-xs pull-right mr-5" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a><a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i></a><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-search-plus"></i></a></td></tr>');
                                            break;
                                        default:
                                            tableRow = $("<tr><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + name + "</td></tr>");
                                            break
                                    }
                                } else {
                                    switch (table) {
                                        case "tab__ciselna_rada":
                                            tableRow = $("<tr><td>" + idItem + "</td><td>" + typ + "</td><td>" + rok + "</td><td>" + uzivatel + "</td><td>" + posledniCislo + "</td><td>" + uzavrenaRada + "</td></tr>");
                                            break;
                                        case "tab__vzkaznik":
                                        case "tab__vzkaznik_dovolena":
                                            var trClass = "";
                                            if (aktivni == 0) {
                                                trClass = ' class="info"'
                                            } else {
                                                if (aktivni == 1) {
                                                    trClass = ' class="success"'
                                                }
                                            }
                                            tableRow = $("<tr" + trClass + "><td>" + idItem + '<a href="#" class="alertButton btn btn-danger btn-xs pull-right" id="buttonDelItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-times-circle"></i> </a>&#160;<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + datumVzkaznikOd + "</td><td>" + datumVzkaznikDo + "</td><td>" + nadpisVzkaznik + "</td><td>" + nazevUzivatel + "</td></tr>");
                                            break;
                                        case "tab__klient":
                                            tableRow = $("<tr><td>" + idItem + '<a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i> </a></td><td>' + $nazev + "</td><td>" + ic + "</td><td>" + dic + "</td><td>" + ulice + "</td><td>" + mesto + "</td><td>" + psc + "</td></tr>");
                                            break;
                                        case "tab__katastralni_uzemi":
                                            tableRow = $("<tr><td>" + idItem + "</td><td>" + $nazev + "</td><td>" + kod + "</td><td>" + obec + "</td><td>" + kraj + "</td></tr>");
                                            break;
                                        case "sys_tab__uzivatel":
                                            tableRow = $("<tr><td>" + idItem + "</td><td>" + $nazev + "</td><td>" + jmeno + "</td><td>" + primeni + "</td><td>" + login + "</td><td>" + email + "</td><td>" + jeZpracovatel + "</td><td>" + jeUzivatel + "</td><td>" + jeSpravce + "</td></tr>");
                                            break;
                                        case "tab__zakazka":
                                            var trClass = "";
                                            if (idStav == 1) {
                                                trClass = ' class="info"'
                                            } else {
                                                if (idStav == 2) {
                                                    trClass = ' class="warning"'
                                                } else {
                                                    if (idStav == 4) {
                                                        trClass = ' class="success"'
                                                    } else {
                                                        if (idStav == 7) {
                                                            trClass = ' class="danger"'
                                                        }
                                                    }
                                                }
                                            }
                                            tableRow = $("<tr" + trClass + '><td class="text-center">' + cislo + '</td><td class="text-center">' + rok + "</td><td>" + stav + "</td><td>" + klientKo + "</td><td>" + ku + "</td><td>" + datumOd + "</td><td>" + datumDo + "</td><td>" + uzivatel + "</td><td>" + popis + '</td><td><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonVerifyItem_' + table + '" data-id="' + idItem + '" title="Přiděl číslo ověření"><i class="fa fa-check-circle"></i> </a><a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i></a><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-search-plus"></i></a></td></tr>');
                                            break;
                                        case "tab__overeni":
                                        case "tab__overeni_kopie":
                                            var trClass = "";
                                            if (idTypOvereni == 1) {
                                                trClass = ' class="success"'
                                            } else {
                                                if (idTypOvereni == 2) {
                                                    trClass = ' class="info"'
                                                }
                                            }
                                            if (zOvereni != "") {
                                                T = "Ově: " + zOvereni + '<a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idOvereniZdroj + '"><i class="fa fa-search-plus"></i></a>'
                                            } else {
                                                if (zeZakazky != "") {
                                                    T = "Zak: " + zeZakazky + '<a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_tab__zakazka" data-id="' + idZakazkaZdroj + '"><i class="fa fa-search-plus"></i></a>'
                                                } else {
                                                    T = ""
                                                }
                                            }
                                            tableRow = $("<tr" + trClass + '><td class="text-center">' + cislo + '</td><td class="text-center">' + rok + "</td><td>" + $datum + "</td><td>" + uzivatel + "</td><td>" + popis + "</td><td>" + ku + "</td><td>" + zpracovatel + "</td><td>" + T + '</td><td><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonVerifyItem_' + table + '" data-id="' + idItem + '" title="Vytvoř kopii ověření"><i class="fa fa-check-circle"></i></a> </a><a href="#" class="alertButton btn btn-success btn-xs pull-right mr-5" id="buttonEditItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-pencil"></i></a><a href="#" class="alertButton btn btn-info btn-xs pull-right mr-5" id="buttonShowItem_' + table + '" data-id="' + idItem + '"><i class="fa fa-search-plus"></i></a></td></tr>');
                                            break;
                                        default:
                                            tableRow = $("<tr><td>" + idItem + "</td><td>" + name + "</td></tr>");
                                            break
                                    }
                                }
                                tbody.append(tableRow)
                            });
                            if (cloneThead != null) {
                                tableElement.append(cloneThead);
                                tableElement.append(tbody);
                                $("div#" + loc).html(tableElement);
                                $("input.date", "div#" + loc).datepicker("update")
                            } else {
                                tableElement.append(thead);
                                tableElement.append(tbody);
                                $("div#" + loc).html(tableElement);
                                $("input.date", "div#" + loc).datepicker({
                                    format: "yyyy-mm-dd",
                                    language: "cs",
                                    todayBtn: "linked",
                                    autoclose: true,
                                    todayHighlight: true,
                                    orientation: "100px 100px",
                                })
                            }
                            $("table", "div#" + loc).tablesorter({
                                headerTemplate: "{icon}{content}",
                                selectorHeaders: "> thead th.header"
                            });
                            $("input.typeaheadKU", "div#" + loc).each(function () {
                                var thisItem = $(this);
                                thisItem.typeahead({
                                    highlight: true,
                                    items: 10,
                                    minLength: 2,
                                    hint: false
                                }, {
                                    name: "typeaheadKU",
                                    displayKey: "value",
                                    source: globalKatastralniUzemiBH.ttAdapter()
                                }).on("typeahead:selected", function (u, y) {
                                    thisItem.data("filtr-value", y.id);
                                    var tableLocal = thisItem.parent().parent().parent().parent().parent().data("table");
                                    var filterLocal = getFilter(thisItem.parent().parent().parent(), tableLocal);
                                    var locLocal = thisItem.parent().parent().parent().parent().parent().parent().attr("id");
                                    var paginatorLocal = "";
                                    var pageLocal = "";
                                    var perPageLocal = "";
                                    if ($("ul#" + tableLocal).length > 0) {
                                        paginatorLocal = $("ul#" + tableLocal).bootstrapPaginator("getPages");
                                        pageLocal = paginatorLocal.current;
                                        perPageLocal = $("select#select_" + tableLocal + " option:selected").val()
                                    } else {
                                        pageLocal = 1;
                                        perPageLocal = 10
                                    }
                                    thisItem.typeahead("close");
                                    $("input.typeaheadKU", "div#" + locLocal).each(function () {
                                        $thisOne = $(this);
                                        $thisOne.typeahead("close");
                                        $thisOne.typeahead("destroy", "NoCached")
                                    });
                                    genTable(tableLocal, locLocal, pageLocal, perPageLocal, true, filterLocal)
                                })
                            });
                            if (parseInt(dataLocal.total) > 1) {
                                if ($("ul#" + table).length > 0) {
                                    if (fresh) {
                                        $("div#row_" + table).remove();
                                        var n = $('<div class="row" id="row_' + table + '"><div class="col-lg-6"><ul id="' + table + '"></ul></div><div class="col-lg-6"><div class="row"><div class="col-lg-6"><label for="select_' + table + '">Záznamů na stránku</label></div><div class="col-lg-6"><select id="select_' + table + '" class="form-control alertSelect">' + getSelectItems("perPage", perPage, null) + "</select></div></div></div></div>");
                                        $("div#" + loc).before(n)
                                    }
                                } else {
                                    var n = $('<div class="row" id="row_' + table + '"><div class="col-lg-6"><ul id="' + table + '"></ul></div><div class="col-lg-6"><div class="row"><div class="col-lg-6"><label for="select_' + table + '">Záznamů na stránku</label></div><div class="col-lg-6"><select id="select_' + table + '" class="form-control alertSelect">' + getSelectItems("perPage", perPage, null) + "</select></div></div></div></div>");
                                    $("div#" + loc).before(n)
                                }
                                var paginatorOptionsLocal = {
                                    currentPage: parseInt(dataLocal.page),
                                    totalPages: parseInt(dataLocal.total),
                                    bootstrapMajorVersion: 3,
                                    onPageClicked: function (t, q, r, pagePaginatorLocal) {
                                        genTable(table, loc, pagePaginatorLocal, ($("select#select_" + table + " option:selected").length > 0) ? $("select#select_" + table + " option:selected").val() : 10, false, getFilter($("div#" + loc), table))
                                    }
                                };
                                //console.log("calling bootstrapPaginator for ul#"+table+" with currentPage="+paginatorOptionsLocal.currentPage+",totalPages="+paginatorOptionsLocal.totalPages);
                                $("ul#" + table).bootstrapPaginator(paginatorOptionsLocal);
                            } else {
                                if ($("ul#" + table).length > 0) {
                                    $("div#row_" + table).remove()
                                }
                            }
                    }
                }
            });
            break
    }
}

function breadcrumb(menu) {
    var a = "";
    switch (menu) {
        case "home":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Přehled</li></ol></div>';
            $(".home").append(a);
            break;
        case "klienti":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-suitcase "></i> Klienti</li></ol></div>';
            $(".klienti").append(a);
            break;
        case "zakazky":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-book"></i> Kniha zakázek</li></ol></div>';
            $(".zakazky").append(a);
            break;
        case "overeni":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-archive"></i> Kniha ověření</li></ol></div>';
            $(".overeni").append(a);
            break;
        case "overeniKopie":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-archive"></i> Kniha ověření kopií</li></ol></div>';
            $(".overeniKopie").append(a);
            break;
        case "uzivatele":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-users"></i> Uživatelé</li></ol></div>';
            $(".uzivatele").append(a);
            break;
        case "ciselniky":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-wrench"></i> Číselníky</li></ol></div>';
            $(".ciselniky").append(a);
            break;
        case "vzkaznik":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-bullhorn"></i> Nástěnka</li></ol></div>';
            $(".vzkaznik").append(a);
            break
        case "dashboard":
            a = '<div class="row"><ol class="breadcrumb"><li class="active"><i class="fa fa-dashboard"></i> Home / <i class="fa fa-calendad"></i> Dashboard</li></ol></div>';
            $(".dashboard").append(a);
            break
    }
    return a
}

$(document).ready(function () {
    $("table tr:even td").addClass("even");
    $("table tr:odd td").addClass("odd")
});