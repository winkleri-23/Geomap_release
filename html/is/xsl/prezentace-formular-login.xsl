<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="formular_login">
		<xsl:param name="callbackParams"/>
		<form action="/scripts/login.php" method="post" enctype="multipart/form-data" id="formular-prihlas">
			<input name="authHash" id="authHash" value="" type="hidden"/>
			<input name="authPrihlasit" value="1" type="hidden"/>
			<input name="callback" value="{concat('/',key('p','kod_jazyk'),key('p','nazev_pro_uri'),$callbackParams)}" type="hidden"/>
			<fieldset>
				
				<p>
					<label for="authLogin" class="required">E-mail (login):</label>
					<span class="obalInput"><input name="authLogin" id="authLogin" value="" size="20" type="text"/></span>
				</p>
				<p>
					<label for="authHeslo" class="required">Heslo:</label>
					<span class="obalInput">
					<input name="authHeslo" id="authHeslo" value="" size="20" type="password"/>
					</span>
				</p>
			<hr class="cleaner"/>
				
				<p class="uzivatelsky_formular_odeslani">
					<button type="submit" class="xbutton"><span>Přihlásit</span></button>
					
					<a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='zapomenute_heslo']/cesta_stranka}" class="zap_heslo"><span>Zapomenuté heslo</span></a>
					<a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='registrace_uzivatele']/cesta_stranka}" class="registrace"><span>Registrace</span></a>
					
				</p>
			</fieldset>
		</form>
	</xsl:template>
</xsl:stylesheet>
