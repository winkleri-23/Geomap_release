<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="formular_editace_uzivatele">
		<xsl:param name="uri"/>
		<form action="{$uri}" method="post" enctype="multipart/form-data" class="registrace-uzivatele">
			<xsl:choose>
				<xsl:when test="count(key('c','navrat')/chyba/chyba)=0 and key('c','navrat')/id_uzivatel&gt;0">
					<div class="success">Editace proběhla úspěšně.</div>
				</xsl:when>
				<xsl:when test="count(key('c','navrat')/chyba/chyba)&gt;0">
					<div class="error">
						Nastala chyba při editaci. Zkontrolujte prosím formulář, kde jsou vyznačeny chyby při zpracování.
					</div>
				</xsl:when>
			</xsl:choose>
			<input type="hidden" name="callback" value="/{key('p','kod_jazyk')}{key('p','nazev_pro_uri')}"/>
			<fieldset>
				<legend>Základní údaje</legend>
				<ul>
					<li>
						<label for="jmeno_uzivatel" class="required">Jméno: *</label><br />
						<input type="text" id="jmeno_uzivatel" name="jmeno_uzivatel" class="text required" value="{key('u','jmeno_uzivatel')}"/>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='jmeno_uzivatel']">
							<div class="error">
								Jméno není vyplněné nebo je ve špatném formátu
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="prijmeni_uzivatel" class="required">Příjmení: *</label><br />
						<input type="text" id="prijmeni_uzivatel" name="prijmeni_uzivatel" class="text required" value="{key('u','prijmeni_uzivatel')}"/>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='prijmeni_uzivatel']">
							<div class="error">
								Příjmení není vyplněné nebo je ve špatném formátu
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="nazev_uzivatel" class="required">Přezdívka: *</label><br />
						<input type="text" id="nazev_uzivatel" name="nazev_uzivatel" class="text required" value="{key('u','nazev_uzivatel')}"/>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='nazev_uzivatel']">
							<div class="error">
								Přezdívka není vyplněna ve správném formátu.
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="telefon_uzivatel">Telefon:</label><br />
						<input type="text" id="telefon_uzivatel" name="telefon_uzivatel" class="text" value="{key('u','telefon_uzivatel')}"/>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='telefon_uzivatel']">
							<div class="error">
								Telefon je ve špatném formátu.
							</div>
						</xsl:if>
					</li>
					<li>
						<label for="e_mail_uzivatel" class="required">E-mail (login): *</label><br />
						<input type="text" id="e_mail_uzivatel" name="e_mail_uzivatel" class="text required" value="{key('u','e_mail_uzivatel')}" disabled="disabled"/>
					</li>
					<li>
						<label for="heslo_uzivatel" class="required">Heslo: *</label><br />
						<input type="password" id="heslo_uzivatel" name="heslo_uzivatel" class="text required" value=""/>
						<xsl:if test="key('c','navrat')/chyba/chyba[text()='heslo_uzivatel']">
							<div class="error">
								Heslo není dostatečně složité. Musí obsahovat velká písmena, malá písmena a čísla. Musí být minimálně 8 znaků dlouhé.
							</div>
						</xsl:if>
					</li>
					<li class="span-15 last">
						<label for="heslo2_uzivatel" class="required">Heslo (pro kontrolu): *</label><br />
						<input type="password" id="heslo2_uzivatel" name="heslo2_uzivatel" class="text required" value=""/>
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
						<label for="ulice_adresa_uzivatel">Ulice</label><br />
						<input type="text" id="ulice_adresa_uzivatel" name="ulice_adresa_uzivatel" class="text" value="{key('u','ulice_adresa_uzivatel')}"/>
					</li>
					<li class="span-15 last">
						<label for="cislo_adresa_uzivatel">Číslo popisné/orientační</label><br />
						<input type="text" id="cislo_adresa_uzivatel" name="cislo_adresa_uzivatel" class="text" value="{key('u','cislo_adresa_uzivatel')}"/>
					</li>
					<li class="span-15 last">
						<label for="obec_adresa_uzivatel">Obec</label><br />
						<input type="text" id="obec_adresa_uzivatel" name="obec_adresa_uzivatel" class="text" value="{key('u','obec_adresa_uzivatel')}"/>
					</li>
					<li class="span-15 last">
						<label for="cast_obce_adresa_uzivatel">Část obce</label><br />
						<input type="text" id="cast_obce_adresa_uzivatel" name="cast_obce_adresa_uzivatel" class="text" value="{key('u','cast_obce_adresa_uzivatel')}"/>
					</li>
					<li class="span-15 last">
						<label for="psc_adresa_uzivatel">PSČ</label><br />
						<input type="text" id="psc_adresa_uzivatel" name="psc_adresa_uzivatel" class="text" value="{key('u','psc_adresa_uzivatel')}"/>
					</li>
					<li class="span-15 last">
						<label for="id_zeme_adresa_uzivatele">Země</label><br/>
						<select name="id_zeme_adresa_uzivatel" id="id_zeme_adresa_uzivatel">
							<xsl:variable name="id_zeme" select="key('u','id_zeme')"/>
							<option value="">-- prázdné --</option>
							<xsl:for-each select="//root/zeme_seznam/zeme">
								<option value="{@id}">
									<xsl:if test="@id=$id_zeme"><xsl:attribute name="selected">selected</xsl:attribute></xsl:if>
									<xsl:value-of select="@nazev"/>
								</option>
							</xsl:for-each>
						</select>
					</li>
				</ul>
			</fieldset>
			<p>
				<button type="submit" class="button positive"><img src="/css/blueprint/plugins/buttons/icons/tick.png" alt=""/> Upravit</button>
				<a href="/" class="button negative"><img src="/css/blueprint/plugins/buttons/icons/cross.png" alt=""/> Storno</a>
			</p>
		</form>
	</xsl:template>
</xsl:stylesheet>
