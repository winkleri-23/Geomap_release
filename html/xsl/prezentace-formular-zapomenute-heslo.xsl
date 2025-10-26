<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="formular_zapomenute_heslo">
		<xsl:param name="uri"/>
		<form action="{$uri}" method="post" enctype="multipart/form-data" class="overeni-emailu">
			<xsl:choose>
				<xsl:when test="key('c','navrat')='OK'">
					<div class="success">E-mail s instrukcemi pro změnu hesla byl odeslán. Zkontrolujte prosím svou e-mailovou schránku.</div>
				</xsl:when>
				<xsl:when test="key('c','navrat')='CHYBA'">
					<div class="error">Nastala chyba při odesílání e-mailu pro změnu hesla. Zadejte svůj e-mail znovu, nebo kontaktujte administrátora.</div>
				</xsl:when>
			</xsl:choose>
			<input type="hidden" name="callback" value="/{key('p','kod_jazyk')}{key('p','nazev_pro_uri')}"/>
			<input type="hidden" name="zmena_hesla" value="1"/>
			<fieldset>
				<legend>
					<xsl:choose>
						<xsl:when test="key('p','kod_jazyk')='cs'">krok 1</xsl:when>
					</xsl:choose>
				</legend>
				<p>Zadejte prosím svůj e-mail, se kterým se přihlašujete. Na tuto e-mailovou adresu budou zaslány instrukce pro změnu hesla.</p>
				<p>
					<label for="e_mail_uzivatel">E-mail:</label>
					<span class="obalInput"><input type="text" id="e_mail_uzivatel" name="e_mail_uzivatel" class="text required" value="{key('c','navrat')/data/e_mail_uzivatel}"/></span>
				</p>
				<p class="uzivatelsky_formular_odeslani">
					<button type="submit" class="button positive"><span>Odeslat</span></button> 
					<a href="/" class="button negative"><span>Storno</span></a>
				</p>
			</fieldset>
		</form>
	</xsl:template>
</xsl:stylesheet>
