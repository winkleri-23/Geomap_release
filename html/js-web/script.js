jQuery(document).ready(function ($) {
    $("#mygallery").justifiedGallery({
      rowHeight: 250,
      margins: 15
    });
    $('a[data-gal]').each(function () {
        $(this).attr('rel', $(this).data('gal'));
   });
   $("a[data-rel='prettyPhoto']").prettyPhoto({animationSpeed: 'slow', theme: 'light_square', slideshow: 3000, social_tools: false,keyboard_shortcuts: true,});
                  
                    
    $('.queryButton').each(function(){
        var c = $(this).data('c');
        var b = $('<a href="#" class="btn btnMyForm" style="background-color:#a49c4e;color:white;" data-c="'+c+'"><i class="fa fa-envelope"></i> Nezávazně poptat službu<br/> <span style="font-weight:bold;">'+c+'</span><br/><span style="text-transform:uppercase;font-size:0.8em;">[přejít na online formulář]</span></a>');
        $(this).append(b);
    });
    if ($('.queryButton').length>0) {
        var sel='';
        $('.queryButton').each(function(){
            sel+='<option value="'+$(this).data('c')+'">'+$(this).data('c')+'</option>';
        });
        var h = ''
        + '<h3>Nezávazný poptávkový formulář</h3>'
        
        + '<div style="padding:2em;background-color:rgb(111, 137, 178);margin-bottom:2em;">'
        + '<p style="color:white;">Uveďte prosíme stručný popis vaší poptávky, ideálně uveďte okres / či katastrální území.</p>'
        + '<p style="color:white;font-weight:bold;" id="mess"></p>'
        + '<form action="#" onsubmit="onSubmit()">'
        +' <div class="row"><div class="col"><label for="typ" style="text-align:right;display:block;color:white;">Zvolte službu: <select name="typ" id="typ">'+sel+'</select></label></div></div>'
        +' <div class="row"><div class="col"><label for="name" style="text-align:right;display:block;color:white;">Vaše jméno: <input type="text" name="name" id="name" style="width:70%;"/></label></div></div>'
        + '<div class="row"><div class="col"><label for="phone" style="text-align:right;display:block;color:white;">Váš telefon: <input type="text" name="phone" id="phone" style="width:70%;"/></label></div></div>'
        + '<div class="row"><div class="col"><label for="email" style="text-align:right;display:block;color:white;">Váš email: <input type="text" name="email" id="email" style="width:70%;"/></label></div></div>'
        + '<div class="row"><div class="col"><label for="message" style="text-align:left;display:block;color:white;">Dotaz ke službě:<br/><textarea name="message" id="message" cols="40" style="width:100%"></textarea></label></div></div>'
        + '<div class="row"><div class="col"><a class="btn btn-success btnMyFormSubmit" href="#"><i class="fa fa-send"/> Odeslat</a></div></div>'
        +'</form></div>';
        
        $('div#formular').html(h);
        
    }
    $('.btnMyForm').click(function(){
        $.scrollTo($('div#formular'));
        var localC = $(this).data('c');
        $('select#typ').val(localC);
        $('select#typ option[value=localC]').attr("selected","selected");
        return false;
    });
    
    $('a.btnMyFormSubmit').click(function(e) {
       $('input#name').css("border","1px solid silver");
       $('input#phone').css("border","1px solid silver");
       $('input#email').css("border","1px solid silver");
       $('textarea#message').css("border","1px solid silver");
       
        var check=true;
        var mess="";
        if ($('input#name').val()!="" && $('input#name').val().length>5) {
        } else { 
            $('input#name').css("border","1px solid red");                        
            check =false;
            mess+="Vyplňte prosím Vaše celé jméno<br/>"; 
        }
        if ($('input#phone').val()!="" && $('input#phone').val().length>8) {
        } else { 
            $('input#phone').css("border","1px solid red");                        
            check =false;
            mess+="Vyplňte prosím Váš telefon (alespoň 9 číslic)<br/>"; 
        }
        if ($('input#email').val()!="" && $('input#email').val().length>5) {
        } else { 
            $('input#email').css("border","1px solid red");     
            mess+="Vyplňte prosím Vaši e-mailovou adresu<br/>";                   
            check =false; 
        }
        
        if ($('textarea#message').val()!="" && $('textarea#message').val().length>1) {
        } else { 
            $('textarea#message').css("border","1px solid red");                        
            check =false; 
            mess+="Vyplňte prosím popis poptávky (alespoň okres)<br/>";
        }
       if (check) {
         e.preventDefault();
          $('a.btnMyFormSubmit').hide();
          grecaptcha.ready(function() {
            grecaptcha.execute('6Ldk1_UkAAAAAE6kJZboEBWfu_R_JL7IivUz3EIB', {action: 'submit'}).then(function(token) {
                var load = 'token='+token+'&sluzba='+encodeURIComponent($('select#typ').val())+'&name='+encodeURIComponent($('input#name').val())+'&phone='+encodeURIComponent($('input#phone').val())+'&email='+encodeURIComponent($('input#email').val())+'&message='+encodeURIComponent($('textarea#message').val());  
                $.ajax({
                  type: "POST",
                  url: "/scripts/json/poptavka.php",
                  data: load,
                  dataType: "json",
                  async: true,
                  success: function (data) {
                      if (data['result']=='1') {
                          $('input#name').val("");
                          $('input#phone').val("");
                          $('input#email').val("");
                          $('textarea#message').val("");
                          $('p#mess').text("Děkujeme za odeslání poptávky. Nejpozději do druhého pracovního dne vás budeme kontaktovat na uvedeném telefonu: "+data['phone']+" nebo e-mailu: "+data['email']+".");
                          
                      } else {
                        $('p#mess').text("Bohužel odeslání poptávky nedopadlo úspěšně :-( Zkuste to prosím znovu, pokud budete vyzváni k zadání ověření, že se nejedná o automatizované vyplnění formuláře - projděte prosím ověřěním Captcha. Pokud se Vám stále nedaří formulář odeslat, omlouváme se za komplikace, prosíme kontaktuje nás na telefonu: tel: 274 822 770 nebo e-mailu : info@geomap.cz");
                      }
                      $('a.btnMyFormSubmit').show();
                  }
              });
            });
          });
        } else {
            $('p#mess').html("Bohužel odeslání poptávky není z neúplného formuláře možné:<br/><br/>"+mess);
        }
        return false;

    });
});
