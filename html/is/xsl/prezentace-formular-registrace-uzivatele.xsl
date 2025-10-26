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
			<input type="hidden" name="callback" value="/{key('p','kod_jazyk')}{key('p','nazev_pro_uri')}"/>
			<fieldset>
				<legend>Základní údaje</legend>
				<ul>
					<li>
						<label for="jmeno_uzivatel" class="required">Jméno: *</label>
						<span class="obalInput"><input type="text" id="jmeno_uzivatel" name="jmeno_uzivatel" class="text required" value="{key('c','navrat')/data/jmeno_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='jmeno_uzivatel']">
							<div class="error">
								Jméno není vyplněné nebo je ve špatném formátu
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="prijmeni_uzivatel" class="required">Příjmení: *</label>
						<span class="obalInput"><input type="text" id="prijmeni_uzivatel" name="prijmeni_uzivatel" class="text required" value="{key('c','navrat')/data/prijmeni_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='prijmeni_uzivatel']">
							<div class="error">
								Příjmení není vyplněné nebo je ve špatném formátu
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="nazev_uzivatel" class="required">Přezdívka: *</label>
						<span class="obalInput"><input type="text" id="nazev_uzivatel" name="nazev_uzivatel" class="text required" value="{key('c','navrat')/data/nazev_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='nazev_uzivatel']">
							<div class="error">
								Přezdívka není vyplněna ve správném formátu.
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="telefon_uzivatel">Telefon:</label>
						<span class="obalInput"><input type="text" id="telefon_uzivatel" name="telefon_uzivatel" class="text" value="{key('c','navrat')/data/telefon_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='telefon_uzivatel']">
							<div class="error">
								Telefon je ve špatném formátu.
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="e_mail_uzivatel" class="required">E-mail (login): *</label>
						<span class="obalInput"><input type="text" id="e_mail_uzivatel" name="e_mail_uzivatel" class="text required" value="{key('c','navrat')/data/e_mail_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='e_mail_uzivatel']">
							<div class="error">
								<xsl:choose>
									<xsl:when test="key('c','navrat')/chyba/chyba[text()='existujici_e_mail']">E-mail je již zaregistrován. Pokud jste zapoměl(a) své přihlašovací údaje, nechte si zaslat <a href="{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='zapomenute_heslo']/cesta_stranka}">zapomenuté heslo</a></xsl:when>
									<xsl:otherwise>E-mail je ve špatném formátu, nebo není vyplněn.</xsl:otherwise>
								</xsl:choose>
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="heslo_uzivatel" class="required">Heslo: *</label>
						<span class="obalInput"><input type="password" id="heslo_uzivatel" name="heslo_uzivatel" class="text required" value="{key('c','navrat')/data/heslo_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='heslo_uzivatel']">
							<div class="error">
								Heslo není dostatečně složité. Musí obsahovat velká písmena, malá písmena a čísla. Musí být minimálně 8 znaků dlouhé.
							</div>
						</xsl:if>
					</li>
					<li class="span-15 last">
						<label for="heslo2_uzivatel" class="required">Heslo (pro kontrolu): *</label>
						<span class="obalInput"><input type="password" id="heslo2_uzivatel" name="heslo2_uzivatel" class="text required" value="{key('c','navrat')/data/heslo2_uzivatel}"/></span>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='heslo_uzivatel']">
							<div class="error">
								Heslo pro kontrolu nesouhlasí s heslem výše. Opravte prosím zadání.
							</div>
						</xsl:if>
					</li>
				</ul>
			</fieldset>
			<fieldset>
				<legend>Adresa</legend>
				<ul>
					<li class="span-15 last">
						<label for="ulice_adresa_uzivatel">Ulice</label>
						<span class="obalInput"><input type="text" id="ulice_adresa_uzivatel" name="ulice_adresa_uzivatel" class="text" value="{key('c','navrat')/data/ulice_adresa_uzivatel}"/></span>
					</li>
					<li class="span-15 last">
						<label for="cislo_adresa_uzivatel">Číslo popisné/orientační</label>
						<span class="obalInput"><input type="text" id="cislo_adresa_uzivatel" name="cislo_adresa_uzivatel" class="text" value="{key('c','navrat')/data/cislo_adresa_uzivatel}"/></span>
					</li>
					<li class="span-15 last">
						<label for="obec_adresa_uzivatel">Obec</label>
						<span class="obalInput"><input type="text" id="obec_adresa_uzivatel" name="obec_adresa_uzivatel" class="text" value="{key('c','navrat')/data/obec_adresa_uzivatel}"/></span>
					</li>
					<li class="span-15 last">
						<label for="cast_obce_adresa_uzivatel">Část obce</label>
						<span class="obalInput"><input type="text" id="cast_obce_adresa_uzivatel" name="cast_obce_adresa_uzivatel" class="text" value="{key('c','navrat')/data/cast_obce_adresa_uzivatel}"/></span>
					</li>
					<li class="span-15 last">
						<label for="psc_adresa_uzivatel">PSČ</label>
						<span class="obalInput"><input type="text" id="psc_adresa_uzivatel" name="psc_adresa_uzivatel" class="text" value="{key('c','navrat')/data/psc_adresa_uzivatel}"/></span>
					</li>
					<li class="span-15 last">
						<label for="id_zeme_adresa_uzivatele">Země</label>
						<span class="obalInput"><select name="id_zeme_adresa_uzivatel" id="id_zeme_adresa_uzivatel">
							<xsl:variable name="id_zeme" select="key('c','navrat')/data/id_zeme_adresa_uzivatel"/>
							<option value="">-- prázdné --</option>
							<xsl:for-each select="//root/zeme_seznam/zeme">
								<option value="{@id}">
									<xsl:if test="@id=$id_zeme"><xsl:attribute name="selected">selected</xsl:attribute></xsl:if>
									<xsl:value-of select="@nazev"/>
								</option>
							</xsl:for-each>
						</select></span>
					</li>
				</ul>
			</fieldset>
<hr class="cleaner"/>
			<p class="uzivatelsky_formular_odeslani">
				<button type="submit" class="button positive"><span>Registrovat</span></button> 
				<a href="/" class="button storno" id="storno"><span>Storno</span></a>
			</p>			
						
		</form>
	</xsl:template>
</xsl:stylesheet>
