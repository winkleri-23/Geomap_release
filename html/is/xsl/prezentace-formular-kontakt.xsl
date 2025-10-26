<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="formular_kontakt">
		<xsl:param name="callbackParams"/>
		
		
<div class="kontakt">
	<h2>Napište nám</h2>
	<form action="/scripts/kontakt.php" method="post" enctype="multipart/form-data" id="kontakt">
		<!-- bylo odeslano? -->
		<xsl:if test="/root/parametr_seznam/kontakt = 'ok'">
			<xsl:attribute name="class">send</xsl:attribute>
		</xsl:if>

		<div>
			<div class="obalFormPrvku"><input name="email" type="text" value="e-mail" /></div>
			<div class="obalFormPrvku"><textarea name="text" cols="5" rows="5"></textarea></div>
			<div id="ast" class="obalAS"><xsl:value-of select="//parametr_seznam/form_antispam_otazka" /><input type="hidden" id="as_otazka" name="as_otazka" value="{//parametr_seznam/form_antispam_otazka}"/></div>
			<div class="obalFormPrvku" id="as-pole"><input type="text" id="as" name="as" /></div>
			<p><button type="submit"><img alt="levy_sloupec_odeslat.png, 618B" height="20" src="/images/levy_sloupec_odeslat.png" title="levy_sloupec_odeslat" width="74" /></button></p>
		</div>
	</form>
</div>		
		
		

	</xsl:template>
</xsl:stylesheet>
