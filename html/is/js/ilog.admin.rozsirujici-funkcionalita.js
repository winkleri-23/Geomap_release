function odesliObjednavku(id_zaznam, nazev_zaznam, obj)
{
    $.ajax({
        url: '/scripts/vrat-email-objednavka.php?id='+id_zaznam+'&rand='+Math.random(),
        async: false,
        cache: false,
        dataType: 'json',
        success: function(data) {
            $('body').append('<div id="dialogOdeslatMail" title="Odeslat e-mail zákazníkovi">');

            $('#dialogOdeslatMail').append('<p>');
            $('#dialogOdeslatMail p:last').append('Zadejte předmět a text zprávy pro zákazníka, prosím.');

            $('#dialogOdeslatMail').append('<p>');
            $('#dialogOdeslatMail p:last').append('<label for="dialogPredmet">Předmět:</label><br />');
            $('#dialogOdeslatMail p:last').append('<input id="dialogPredmet" value="' + data.predmet + '" size="80" />');

            $('#dialogOdeslatMail').append('<p>');
            $('#dialogOdeslatMail p:last').append('<label for="dialogTelo">Zpráva:</label><br />');
            $('#dialogOdeslatMail p:last').append('<textarea id="dialogTelo" cols="80" rows="10">' + data.telo + '</textarea>');
            
            $('#dialogOdeslatMail').append('<input type="hidden" id="dialogOd" value="' + data.od + '"/>');
            $('#dialogOdeslatMail').append('<input type="hidden" id="dialogKomu" value="' + data.e_mail_objednavka + '"/>');

            $('#dialogOdeslatMail').dialog({
                modal: true,
                width: 650,
                close: function(){$('#dialogOdeslatMail').remove()},
                buttons: {
                    'Storno' : function() {
                        $('#dialogOdeslatMail').dialog('close');
                    },
                    'Odeslat': function() {
                        $.ajax({
                            url: '/scripts/odeslat-mail.php',
                            async: false,
                            cache: false,
                            dataType: 'text',
                            type: 'post',
                            data: {
                                'predmet': $('#dialogPredmet').val(),
                                'telo': $('#dialogTelo').val(),
                                'od': $('#dialogOd').val(),
                                'komu': $('#dialogKomu').val()
                            },
                            success: function(data) {
                                if(data == 'OK') {
                                    alert('Objednávka byla odeslána zákazníkovi');
                                } else {
                                    alert('Objednávku se nepodařilo odeslat. Text chyby: \n\n' + data);
                                }
                                $('#dialogOdeslatMail').dialog('close');
                            }
                        })
                    }
                }
            });
        }
    });
}

function zobrazTemaDiskuze(id_zaznam, nazev_zaznam, obj) {
    $.ajax({
        url: '/scripts/vrat-url-tema-diskuze.php?id='+id_zaznam+'&rand='+Math.random(),
        async: false,
        cache: false,
        dataType: 'text',
        success: function(data) {
            if(data.length > 0) {
                window.open(data);
            } else {
                alert('Nelze získat URL.');
            }
        }
    });
}
function odhlasit(id_zaznam) {
    $.ajax({
        url: '/scripts/aktulizovat-ucast.php?id='+id_zaznam,
        async: false,
        cache: false,
        dataType: 'json',
        success: function(data) {
            alert(data);
            if(data == 'OK') {
               window.location.href=window.location.href;
            } else {
              alert("Nastala chyba při aktualizace stavu rezervace: " + data);
            }
        }
    });
}

function rozkopirovat(id_termin_aktivity) {
      if($('#diagZkopirujRezervaciObjektu').length == 0)
            $('body').append('<div id="diagZkopirujRezervaciObjektu" title="Kopírovat termín">');

        var diag = $('#diagZkopirujRezervaciObjektu');
        
        
        diag.dialog({
            modal: true,
            width: 400,
            close: function(){$(this).remove()},
            buttons: {
                'Storno': function(){
                    $(this).dialog('close');
                },
                'Ok': function() {
                        
                        
                        var interval = $('#diagZkopirujRezervaciObjektu #interval').val();
                        var datumOd = $('#diagZkopirujRezervaciObjektu #zacatekOpakovani').val();
                        var datumDo = $('#diagZkopirujRezervaciObjektu #konecOpakovani').val();
                        
                        var url = '/scripts/kopiruj-termin.php?id_termin_aktivity=' + id_termin_aktivity + '&interval=' + interval + '&od=' + datumOd + '&do=' + datumDo;
                        $.get(url, function(data, textStatus, XMLHttpRequest) {
                            if(data == 'OK') {
                                diag.html('<p>Rezervace byla úspěšně zkopírována dle zadaných kritérií.</p>');
                                diag.dialog('option','buttons',{
                                    'Ok': function(){
                                        $(this).dialog('close');
                                        window.location.reload();
                                    }
                                });
                            } else {
                                diag.html('<p><strong>Nastala chyba při kopírování termínu: ' + data + '</strong></p>');
                                diag.dialog('option','buttons',{
                                    'Zavřít': function(){$(this).dialog('close');}
                                });
                            }
                        },'json');
                }
            }
        });

        
        
        
                diag.append('<p>');

                $('p:last',diag).append('<strong>Interval, začátek a konec opakování:</strong><br/>');
                $('p:last',diag).append('<select id="interval">');
                $('select:last',diag).append('<option value="neopakovat">Neopakovat</option>');
                $('select:last',diag).append('<option value="tyden">Po týdnu</option>');
                $('select:last',diag).append('<option value="mesic">Po měsici</option>');
                $('p:last',diag).append('<input id="zacatekOpakovani" type="text" size="10" value=""/>');
                $('p:last',diag).append('<input id="konecOpakovani" type="text" size="10" value="" />');
                var dates = $('#zacatekOpakovani, #konecOpakovani').datepicker({
                  dateFormat: 'dd.mm.yy',
                  changeMonth: true,
	                changeYear: true,
	                showOtherMonths: true,
                    selectOtherMonths: true,
                    onSelect: function(selectedDate) {
                        var option = this.id == "zacatekOpakovani" ? "minDate" : "maxDate";
                        var instance = $(this).data("datepicker");
                        var date = $.datepicker.parseDate(instance.settings.dateFormat || $.datepicker._defaults.dateFormat, selectedDate, instance.settings);
                        dates.not(this).datepicker("option", option, date);
                    }
                });
}     