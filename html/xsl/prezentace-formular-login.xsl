<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template name="formular_login">
        <xsl:param name="callbackParams"/>
        <form action="/scripts/login.php" method="post" enctype="multipart/form-data" id="formular-prihlas">
            <input name="authHash" id="authHash" value="" type="hidden"/>
            <input name="authPrihlasit" value="1" type="hidden"/>
            <input name="c" value="{concat(key('p','nazev_pro_uri'),$callbackParams)}" type="hidden"/>
            <fieldset class="sc">
                <div class="row">
                    <div class="col-md-4">
                        <label for="authLogin" class="required">E-mail (login):</label>
                    </div>
                    <div class="col-md-8">
                        <input name="authLogin" id="authLogin" value="" size="20" type="text"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="authHeslo" class="required">Heslo:</label>
                    </div>
                    <div class="col-md-8">
                        <input name="authHeslo" id="authHeslo" value="" size="20" type="password"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4"></div>
                    <div class="col-md-8">
                        <div class="buttons">
                            <button type="submit" class="left bb-button bb-yellow bb-large inverse"><i class="fa fa-key">&#160;Přihlásit</i></button>
                            <a href="/obchod/zapomenute-heslo/" class="right" style="margin-top:7px;">
                                <i class="fa fa-envelope"></i>&#160;Zapomenuté heslo?</a>
                        
                        </div>		
                    </div>
                </div>
                
                
					
				
                <!--<hr class="cleaner"/>
				
                <p class="uzivatelsky_formular_odeslani">
                    <button type="submit" class="xbutton">
                        <span>Přihlásit</span>
                    </button>
					
                    <a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='zapomenute_heslo']/cesta_stranka}" class="zap_heslo">
                        <span>Zapomenuté heslo</span>
                    </a>
                    <a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='registrace_uzivatele']/cesta_stranka}" class="registrace">
                        <span>Registrace</span>
                    </a>
					
                </p>-->
            </fieldset>
        </form>
    </xsl:template>
</xsl:stylesheet>
