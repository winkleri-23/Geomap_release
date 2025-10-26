<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template name="formular_registrace_uzivatele">
        <xsl:param name="uri"/>
        
        <form action="{$uri}" method="post" enctype="multipart/form-data" class="registrace-uzivatele" id="form_registrace_uzivatele">
            <xsl:choose>
                <xsl:when test="count(key('c','navrat')/chyba/chyba)&gt;0 and key('c','navrat')/id_uzivatel&gt;0">
                    <div class="success">Registrace proběhla úspěšně. Prosím zkontrolujte Vaši e-mailovou schránku, kde naleznete aktivační e-mail. Po aktivaci se můžete přihlásit.</div>
                </xsl:when>
                <xsl:when test="count(key('c','navrat')/chyba/chyba)&gt;0">
                    <div class="error">
                        Nastala chyba při registraci. Zkontrolujte prosím formulář, kde jsou vyznačeny chyby při zpracování.
                        <!--
                        <ul>
                                <xsl:for-each select="key('c','navrat')/chyba/chyba">
                                        <li><xsl:value-of select="text()" disable-output-escaping="yes"/></li>
                                </xsl:for-each>
                        </ul>
                        -->
                    </div>
                </xsl:when>
            </xsl:choose>
            <input type="hidden" name="callback" value="{key('p','nazev_pro_uri')}"/>
            
            <fieldset class="sc">
                <legend>Základní údaje</legend>
                <div class="row">
                    <div class="col-md-4">
                        <label for="jmeno_uzivatel" class="required">Jméno: *</label>
                    </div>
                    <div class="col-md-8">
                        <input type="text" class="text mandatory" id="jmeno_uzivatel" name="jmeno_uzivatel" value="{key('o','jmeno_uzivatel')}" title="povinná položka">
                            <xsl:if test="contains(key('c','navrat'), 'jmeno_uzivatel')">
                                <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                            </xsl:if>
                        </input>
                    </div>
                </div>
           
                 
                <div class="row">
                    <div class="col-md-4">
                        <label for="prijmeni_uzivatel" class="required">Příjmení: *</label>
                    </div>
                    <div class="col-md-8">
                        <span class="obalInput">
                            <input type="text" id="prijmeni_uzivatel" name="prijmeni_uzivatel" class="text required" value="{key('c','navrat')/data/prijmeni_uzivatel}"/>
                        </span>
                        <xsl:if test="key('c','navrat')/chyba/chyba[text()='prijmeni_uzivatel']">
                            <div class="error">
                                Příjmení není vyplněné nebo je ve špatném formátu
                            </div>
                        </xsl:if>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="telefon_uzivatel">Telefon:</label>
                    </div>
                    <div class="col-md-8">
                        <span class="obalInput">
                            <input type="text" id="telefon_uzivatel" name="telefon_uzivatel" class="text" value="{key('c','navrat')/data/telefon_uzivatel}"/>
                        </span>
                        <xsl:if test="key('c','navrat')/chyba/chyba[text()='telefon_uzivatel']">
                            <div class="error">
                                Telefon je ve špatném formátu.
                            </div>
                        </xsl:if>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="e_mail_uzivatel" class="required">E-mail (login): *</label>
                    </div>
                    <div class="col-md-8">
                        <span class="obalInput">
                            <input type="text" id="e_mail_uzivatel" name="e_mail_uzivatel" class="text required" value="{key('c','navrat')/data/e_mail_uzivatel}"/>
                        </span>
                        <xsl:if test="key('c','navrat')/chyba/chyba[text()='e_mail_uzivatel']">
                            <div class="error">
                                <xsl:choose>
                                    <xsl:when test="key('c','navrat')/chyba/chyba[text()='existujici_e_mail']">E-mail je již zaregistrován. Pokud jste zapoměl(a) své přihlašovací údaje, nechte si zaslat <a href="{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='zapomenute_heslo']/cesta_stranka}">zapomenuté heslo</a></xsl:when>
                                    <xsl:otherwise>E-mail je ve špatném formátu, nebo není vyplněn.</xsl:otherwise>
                                </xsl:choose>
                            </div>
                        </xsl:if>
                    </div>
                </div>
            </fieldset>
            <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-8">
                    <div class="buttons">
                        <button type="submit" class="right bb-button bb-green bb-large inverse">Zaregistrovat&#160;<i class="fa fa-chevron-circle-right"></i></button>
                    </div>
                </div>
            </div>
        </form>
    </xsl:template>
</xsl:stylesheet>
