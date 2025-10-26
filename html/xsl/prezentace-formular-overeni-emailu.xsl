<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="formular_overeni_emailu">
		<xsl:param name="uri"/>
		<form action="{$uri}" method="post" enctype="multipart/form-data" class="overeni-emailu">
			<xsl:choose>
				<xsl:when test="key('c','navrat')='OK'">
					<div class="success">E-mail byl úspěšně odeslán. Zkontrolujte prosím svou e-mailovou schránku.</div>
				</xsl:when>
				<xsl:when test="key('c','navrat')='CHYBA'">
					<div class="error">
						<p>Nastala chyba při odesílání e-mailu pro ověření. Kontaktujte prosím administrátora.</p>
					</div>
				</xsl:when>
			</xsl:choose>
			<input type="hidden" name="callback" value="/{key('p','kod_jazyk')}{key('p','nazev_pro_uri')}"/>
			<input type="hidden" name="znovuzaslani" value="1"/>
			<fieldset>
				<legend>Ověření e-mailu</legend>
				<p>
					<label for="e_mail" class="required">E-mail:</label><br />
					<input type="text" id="e_mail_uzivatel" name="e_mail_uzivatel" class="text required" value="{key('c','navrat')/data/e_mail_uzivatel}"/>
					<xsl:if test="key('c','navrat')/chyba/chyba[text()='e_mail_uzivatel']">
						<div class="error">
							<xsl:choose>
								<xsl:when test="key('c','navrat')/chyba/chyba[text()='existujici_e_mail']">E-mail je již zaregistrován. Pokud jste zapoměl(a) své přihlašovací údaje, nechte si zaslat <a href="{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='zapomenute_heslo']/cesta_stranka}">zapomenuté heslo</a></xsl:when>
								<xsl:otherwise>E-mail je ve špatném formátu, nebo není vyplněn.</xsl:otherwise>
							</xsl:choose>
						</div>
					</xsl:if>
				</p>
				<p>
					<button type="submit" class="button positive"><img src="/css/blueprint/plugins/buttons/icons/tick.png" alt=""/> Ověřit</button>
					<a href="/" class="button negative"><img src="/css/blueprint/plugins/buttons/icons/cross.png" alt=""/> Storno</a>
				</p>
			</fieldset>
		</form>
	</xsl:template>
</xsl:stylesheet>
