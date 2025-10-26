<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template match="kosik_souhrn">
		<div class="span-5 last">
			<div class="notice">
				<strong><a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='kosik_detail']/cesta_stranka}">Košík</a></strong><br/>
				<xsl:value-of select="format-number(celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/>
			</div>
		</div>
	</xsl:template>
	<xsl:template name="pridat-do-kosiku">
		<div class="span-5 last box">
			<h3>Přidat do košíku</h3>
			<xsl:choose>
				<xsl:when test="key('p','action')='addToBasket' and key('p','result')='OK' and id_sortiment=key('p','id_sortiment')"><div class="success">Zboží bylo úspěšně přidáno do košíku</div></xsl:when>
				<xsl:when test="key('p','action')='addToBasket' and key('p','result')='ERROR' and id_sortiment=key('p','id_sortiment')"><div class="error">Zboží se nepodařilo přidat do košíku</div></xsl:when>
			</xsl:choose>
			<form action="/scripts/aktualizovat-kosik.php" method="post" enctype="multipart/form-data">
				<input type="hidden" name="callback" value="{key('p','nazev_pro_uri')}"/>
				<input type="hidden" name="id_sortiment" value="{id_sortiment}"/>
				<input type="hidden" name="akce" value="pridat"/>
				<div class="span-4 last"><label for="pocet-sortiment-{id_sortiment}">Počet:</label><br/><input type="text" size="3" name="pocet" id="pocet-sortiment-{id_sortiment}" value="1" class="text span-1"/>&#160;<button class="button positive" type="submit">Koupit</button></div>
			</form>
		</div>
	</xsl:template>
	<xsl:template name="formular_kosik">
		<xsl:param name="uri_formular"/>
		<xsl:if test="key('p','action')='order' or key('p','action')='summary'">
			<h2>Souhrn objednávaného zboží</h2>
		</xsl:if>
		<table>
			<tbody>
				<thead>
					<tr>
						<th>Sortiment</th>
						<th>Jednotková cena s DPH</th>
						<th>Počet</th>
						<th>Cena s DPH</th>
					</tr>
				</thead>
				<tbody>
					<xsl:for-each select="/root/kosik_detail/sortiment">
						<tr>
							<td><xsl:value-of select="nazev"/></td>
							<td><xsl:value-of select="format-number(cena_s_dph,'###.##0,00 Kč','cesky')"/></td>
							<td>
								<xsl:choose>
									<xsl:when test="key('p','action')='order' or key('p','action')='summary'">
										<xsl:value-of select="pocet_kusu"/>
									</xsl:when>
									<xsl:otherwise>
										<form action="{$uri_formular}" method="post" enctype="multipart/form-data">
											<input type="hidden" name="akce" value="aktualizovat"/>
											<input type="hidden" name="id_sortiment" value="{@id}"/>
											<input type="hidden" name="callback" value="{$uri}"/>
											<input type="text" name="pocet" value="{pocet_kusu}" class="text span-2"/>
											<button type="submit" class="button positive">ok</button>
										</form>
										<form action="{$uri_formular}" method="post" enctype="multipart/form-data">
											<input type="hidden" name="akce" value="aktualizovat"/>
											<input type="hidden" name="id_sortiment" value="{@id}"/>
											<input type="hidden" name="callback" value="{$uri}"/>
											<input type="hidden" name="pocet" value="0"/>
											<button type="submit" class="button negative">x</button>
										</form>
									</xsl:otherwise>
								</xsl:choose>
							</td>
							<td><xsl:value-of select="format-number(celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/></td>
						</tr>
					</xsl:for-each>
				</tbody>
				<tfoot>
					<tr>
						<th colspan="2">Celkem:</th>
						<th><xsl:value-of select="/root/kosik_souhrn/pocet_kusu"/></th>
						<th><xsl:value-of select="format-number(/root/kosik_souhrn/celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/></th>
					</tr>
				</tfoot>
			</tbody>
		</table>
		<xsl:choose>
			<xsl:when test="key('p','action')='order' or key('p','action')='summary'">
				<xsl:variable name="typ_text"><xsl:choose>
					<xsl:when test="key('p','action')='summary'">hidden</xsl:when>
					<xsl:otherwise>text</xsl:otherwise>
				</xsl:choose></xsl:variable>
				<xsl:variable name="typ_checkbox"><xsl:choose>
					<xsl:when test="key('p','action')='summary'">hidden</xsl:when>
					<xsl:otherwise>checkbox</xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<xsl:choose>
					<xsl:when test="not(key('u','id_uzivatel'))">
						<h2>Přihlášení</h2>
						<p>Pro pokračování se prosím nejdříve přihlaste.</p>
						<div class="container box span-10">
							<xsl:call-template name="formular_login">
								<xsl:with-param name="callbackParams">?action=order</xsl:with-param>
							</xsl:call-template>
						</div>
					</xsl:when>
					<xsl:when test="/root/kosik_souhrn/pocet_kusu&gt;0">
						<h2>Závazná objednávka</h2>
						<form action="/scripts/vlozit-objednavku.php" method="post" enctype="multipart/form-data">
							<xsl:variable name="key">
								<xsl:choose>
									<xsl:when test="key('p','action')='summary' or key('p','result')='ERROR'">o</xsl:when>
									<xsl:when test="key('p','action')='order'">u</xsl:when>
								</xsl:choose>
							</xsl:variable>
							<input type="hidden" name="callback" value="{$uri}"/>
							<input type="hidden" name="kod_jazyk" value="{key('p','kod_jazyk')}"/>
							
							<xsl:if test="key('p','action')='summary'">
								<input type="hidden" name="odeslat" value="1"/>
							</xsl:if>
							
							<xsl:choose>
								<xsl:when test="key('p','action')='summary' or key('p','result')='ERROR'">
								</xsl:when>
								<xsl:when test="key('p','action')='order'">
								</xsl:when>
							</xsl:choose>
							
							<xsl:if test="key('p','result')='ERROR'">
								<div class="error">
									<strong>Při odesílání objednávky došlo k chybě:</strong>
									<ul>
										<xsl:for-each select="key('c','navrat')/child::*">
											<li>
												<xsl:choose>
													<xsl:when test="text()='jmeno_uzivatel'">Vyplňte prosím své jméno.</xsl:when>
													<xsl:when test="text()='prijmeni_uzivatel'">Vyplňte prosím své příjmení.</xsl:when>
													<xsl:when test="text()='ic_firma_uzivatel'">IČ neodpovídá správnému formátu „00000000“</xsl:when>
													<xsl:when test="text()='dic_firma_uzivatel'">DIČ neodpovídá správnému formátu „CZ00000000“</xsl:when>
													<xsl:when test="text()='telefon_uzivatel'">Telefon je povinný</xsl:when>
													<xsl:when test="text()='ulice_adresa_uzivatel'">Ulice  fakturační adresy je povinná</xsl:when>
													<xsl:when test="text()='cislo_adresa_uzivatel'">Číslo popisné/orientační  fakturační adresy je povinné</xsl:when>
													<xsl:when test="text()='psc_adresa_uzivatel'">PSČ fakturační adresy neodpovídá správnému formátu „000 00“</xsl:when>
													<xsl:when test="text()='psc_dodaci_adresa_objednavka'">PSČ dodací adresy neodpovídá správnému formátu „000 00“</xsl:when>
													<xsl:when test="text()='souhlas'">Musíte udělit souhlas s obchodními podmínkami a potvrdit závazně objednávku pomocí zaškrtávacího tlačítka na konci formuláře.</xsl:when>
												</xsl:choose>
											</li>
										</xsl:for-each>
									</ul>
								</div>
							</xsl:if>
							<fieldset>
								<legend>Informace o odběrateli</legend>
								<ul>
									<li>
										<label for="jmeno_uzivatel">Jméno: *</label><br />
										<input type="{$typ_text}" class="text" id="jmeno_uzivatel" name="jmeno_uzivatel" value="{key($key,'jmeno_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'jmeno_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="prijmeni_uzivatel">Příjmení: *</label><br />
										<input type="{$typ_text}" class="text" id="prijmeni_uzivatel" name="prijmeni_uzivatel" value="{key($key,'prijmeni_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'prijmeni_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="nazev_firma_uzivatel">Firma: </label><br />
										<input type="{$typ_text}" class="text" id="nazev_firma_uzivatel" name="nazev_firma_uzivatel" value="{key($key,'nazev_firma_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'nazev_firma_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="ic_firma_uzivatel">IČ: </label><br />
										<input type="{$typ_text}" class="text" id="ic_firma_uzivatel" name="ic_firma_uzivatel" value="{key($key,'ic_firma_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'ic_firma_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="dic_firma_uzivatel">DIČ: </label><br />
										<input type="{$typ_text}" class="text" id="dic_firma_uzivatel" name="dic_firma_uzivatel" value="{key($key,'dic_firma_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'dic_firma_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="telefon_uzivatel">Telefon: </label><br />
										<input type="{$typ_text}" class="text" id="telefon_uzivatel" name="telefon_uzivatel" value="{key($key,'telefon_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'telefon_uzivatel')"/></xsl:if>
									</li>
								</ul>
							</fieldset>
							<fieldset>
								<legend>Fakturační adresa</legend>
								<ul>
									<li>
										<label for="ulice_adresa_uzivatel">Ulice: *</label><br />
										<input type="{$typ_text}" class="text" id="ulice_adresa_uzivatel" name="ulice_adresa_uzivatel" value="{key($key,'ulice_adresa_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'ulice_adresa_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="cislo_adresa_uzivatel">Číslo: *</label><br />
										<input type="{$typ_text}" class="text" id="cislo_adresa_uzivatel" name="cislo_adresa_uzivatel" value="{key($key,'cislo_adresa_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'cislo_adresa_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="psc_adresa_uzivatel">PSČ: *</label><br />
										<input type="{$typ_text}" class="text" id="psc_adresa_uzivatel" name="psc_adresa_uzivatel" value="{key($key,'psc_adresa_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'psc_adresa_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="obec_adresa_uzivatel">Obec: *</label><br />
										<input type="{$typ_text}" class="text" id="obec_adresa_uzivatel" name="obec_adresa_uzivatel" value="{key($key,'obec_adresa_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'obec_adresa_uzivatel')"/></xsl:if>
									</li>
									<li>
										<label for="cast_obce_adresa_uzivatel">Část obce: </label><br />
										<input type="{$typ_text}" class="text" id="cast_obce_adresa_uzivatel" name="cast_obce_adresa_uzivatel" value="{key($key,'cast_obce_adresa_uzivatel')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'cast_obce_adresa_uzivatel')"/></xsl:if>
									</li>
								</ul>
							</fieldset>
							<fieldset>
								<legend>Dodací adresa (nevyplňujte, pokud je shodná s fakturační)</legend>
								<ul>
									<li>
										<label for="ulice_dodaci_adresa_objednavka">Ulice: </label><br />
										<input type="{$typ_text}" class="text" id="ulice_dodaci_adresa_objednavka" name="ulice_dodaci_adresa_objednavka" value="{key($key,'ulice_dodaci_adresa_objednavka')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'ulice_dodaci_adresa_objednavka')"/></xsl:if>
									</li>
									<li>
										<label for="cislo_dodaci_adresa_objednavka">Číslo: </label><br />
										<input type="{$typ_text}" class="text" id="cislo_dodaci_adresa_objednavka" name="cislo_dodaci_adresa_objednavka" value="{key($key,'cislo_dodaci_adresa_objednavka')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'cislo_dodaci_adresa_objednavka')"/></xsl:if>
									</li>
									<li>
										<label for="psc_dodaci_adresa_objednavka">PSČ: </label><br />
										<input type="{$typ_text}" class="text" id="psc_dodaci_adresa_objednavka" name="psc_dodaci_adresa_objednavka" value="{key($key,'psc_dodaci_adresa_objednavka')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'psc_dodaci_adresa_objednavka')"/></xsl:if>
									</li>
									<li>
										<label for="obec_dodaci_adresa_objednavka">Obec: </label><br />
										<input type="{$typ_text}" class="text" id="obec_dodaci_adresa_objednavka" name="obec_dodaci_adresa_objednavka" value="{key($key,'obec_dodaci_adresa_objednavka')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'obec_dodaci_adresa_objednavka')"/></xsl:if>
									</li>
									<li>
										<label for="cast_obce_dodaci_adresa_objednavka">Část obce: </label><br />
										<input type="{$typ_text}" class="text" id="cast_obce_dodaci_adresa_objednavka" name="cast_obce_dodaci_adresa_objednavka" value="{key($key,'cast_obce_dodaci_adresa_objednavka')}"/>
										<xsl:if test="key('p','action')='summary'"><xsl:value-of select="key($key,'cast_obce_dodaci_adresa_objednavka')"/></xsl:if>
									</li>
								</ul>
							</fieldset>
							<fieldset>
								<legend>Potvrzení objednávky</legend>
								<ul>
									<li>
										<label for="poznamka_objednavka">Poznámka k objednávce: </label><br />
										<xsl:if test="key('p','action')!='summary'">
											<textarea rows="3" cols="40" name="poznamka_objednavka" id="poznamka_objednavka"><xsl:value-of select="key($key,'poznamka_objednavka')"/></textarea>
										</xsl:if>
										<xsl:if test="key('p','action')='summary'">
											<input type="hidden" id="poznamka_objednavka" name="poznamka_objednavka" value="{key($key,'poznamka_objednavka')}"/>
											<xsl:value-of select="key($key,'poznamka_objednavka')"/>
										</xsl:if>
									</li>
									<li>
										<input type="{$typ_checkbox}" id="souhlas" name="souhlas" value="1"/>
										<xsl:if test="key('p','action')='summary'">ANO&#160;-&#160;</xsl:if>
										<label for="souhlas">Souhlasím s obchodními podmínkami a závazně potvrzuji objednávku</label>
									</li>
								</ul>
								<p>
									<a href="{$uri}" class="button negative">Zpět</a>
									<button type="submit" class="button positive">Závazně objednat</button>
								</p>
							</fieldset>
						</form>
					</xsl:when>
				</xsl:choose>
			</xsl:when>
			<xsl:when test="/root/kosik_souhrn/pocet_kusu&gt;0">
				<p>
					<a href="?action=order" class="button positive">Závazně objednat</a>
				</p>
			</xsl:when>
			<xsl:otherwise>
				<div class="notice">Košík je prázdný</div>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
</xsl:stylesheet>
