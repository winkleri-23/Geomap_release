<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform" xmlns:fo="http://www.w3.org/1999/XSL/Format">
	<xsl:template match="objednavka_seznam">
		<xsl:if test="count(objednavka)&gt;0">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>Datum</th>
						<th>Stav</th>
						<th>Cena bez DPH</th>
						<th>Cena s DPH</th>
						<th>Detail</th>
					</tr>
				</thead>
				<tbody>
					<xsl:for-each select="objednavka">
						<tr>
							<td><xsl:value-of select="id_objednavka"/></td>
							<td><xsl:value-of select="systemove_informace/datum_vlozeno"/></td>
							<td><xsl:value-of select="obecne_informace/nazev_stav_objednavka"/></td>
							<td class="align-right"><xsl:value-of select="format-number(obecne_informace/cena_bez_dph_objednavka,'###.##0,00','cesky')"/> Kč</td>
							<td class="align-right"><xsl:value-of select="format-number(obecne_informace/cena_s_dph_objednavka,'###.##0,00','cesky')"/> Kč</td>
							<td>
								<a href="?id={id_objednavka}" class="button">detail</a>
							</td>
						</tr>
					</xsl:for-each>
				</tbody>
			</table>
		</xsl:if>
	</xsl:template>
	<xsl:template match="objednavka_detail">
		<xsl:for-each select="objednavka">
			<h2>Detail objednávky ID <xsl:value-of select="id_objednavka"/></h2>
			<h3>Obecné informace</h3>
			<ul>
				<li>
					<strong>Datum:</strong>&#160;<xsl:value-of select="systemove_informace/datum_vlozeno"/>
				</li>
				<li>
					<strong>Stav:</strong>&#160;<xsl:value-of select="obecne_informace/nazev_stav_objednavka"/>
				</li>
				<li>
					<strong>Firma:</strong>&#160;<xsl:value-of select="obecne_informace/nazev_firma_objednavka"/>
				</li>
				<li>
					<strong>IČ:</strong>&#160;<xsl:value-of select="obecne_informace/ic_firma_objednavka"/>
				</li>
				<li>
					<strong>DIČ:</strong>&#160;<xsl:value-of select="obecne_informace/dic_firma_objednavka"/>
				</li>
				<li>
					<strong>Jméno:</strong>&#160;<xsl:value-of select="obecne_informace/jmeno_objednavka"/>
				</li>
				<li>
					<strong>Příjmení:</strong>&#160;<xsl:value-of select="obecne_informace/prijmeni_objednavka"/>
				</li>
			</ul>
			
			<h3>Kontaktní informace</h3>
			<ul>
				<li>
					<strong>E-mail:</strong>&#160;<xsl:value-of select="kontaktni_informace/datum_vlozeno"/>
				</li>
				<li>
					<strong>Telefon:</strong>&#160;<xsl:value-of select="kontaktni_informace/telefon_objednavka"/>
				</li>
				<li>
					<strong>Ulice:</strong>&#160;<xsl:value-of select="kontaktni_informace/ulice_adresa_objednavka"/>
				</li>
				<li>
					<strong>Číslo:</strong>&#160;<xsl:value-of select="kontaktni_informace/cislo_adresa_objednavka"/>
				</li>
				<li>
					<strong>Obec:</strong>&#160;<xsl:value-of select="kontaktni_informace/obec_adresa_objednavka"/>
				</li>
				<li>
					<strong>Část obce:</strong>&#160;<xsl:value-of select="kontaktni_informace/cast_obce_adresa_objednavka"/>
				</li>
				<li>
					<strong>PSČ:</strong>&#160;<xsl:value-of select="kontaktni_informace/psc_adresa_objednavka"/>
				</li>
			</ul>
			
			<h3>Dodací adresa</h3>
			<p>Pokud není vyplněna, použije se kontaktní adresa</p>
			<ul>
				<li>
					<strong>Ulice:</strong>&#160;<xsl:value-of select="dodaci_adresa/ulice_dodaci_adresa_objednavka"/>
				</li>
				<li>
					<strong>Číslo:</strong>&#160;<xsl:value-of select="dodaci_adresa/cislo_dodaci_adresa_objednavka"/>
				</li>
				<li>
					<strong>Obec:</strong>&#160;<xsl:value-of select="dodaci_adresa/obec_dodaci_adresa_objednavka"/>
				</li>
				<li>
					<strong>Část obce:</strong>&#160;<xsl:value-of select="dodaci_adresa/cast_obce_dodaci_adresa_objednavka"/>
				</li>
				<li>
					<strong>PSČ:</strong>&#160;<xsl:value-of select="dodaci_adresa/psc_dodaci_adresa_objednavka"/>
				</li>
			</ul>
			
			<h3>Položky objednávky</h3>
			<table>
				<thead>
					<tr>
						<th>Název</th>
						<th>Cena bez DPH</th>
						<th>Počet</th>
						<th>Celkem bez DPH</th>
						<th>Celkem s DPH</th>
						<th>DPH Celkem</th>
					</tr>
				</thead>
				<tbody>
					<xsl:for-each select="objednavka_polozka_seznam/objednavka_polozka">
						<tr>
							<td><xsl:value-of select="nazev_objednavka_polozka"/></td>
							<td class="align-right"><xsl:value-of select="format-number(cena_bez_dph_objednavka_polozka,'###.##0,00','cesky')"/> Kč</td>
							<td class="align-right"><xsl:value-of select="pocet_kusu_objednavka_polozka"/></td>
							<td class="align-right"><xsl:value-of select="format-number(cena_celkem_bez_dph_objednavka_polozka,'###.##0,00','cesky')"/> Kč</td>
							<td class="align-right"><xsl:value-of select="format-number(cena_celkem_s_dph_objednavka_polozka,'###.##0,00','cesky')"/> Kč</td>
							<td class="align-right"><xsl:value-of select="format-number(celkem_dph_objednavka_polozka,'###.##0,00','cesky')"/> Kč</td>
						</tr>
					</xsl:for-each>
				</tbody>
				<tfoot>
					<tr>
						<th class="align-right" colspan="3">Celkem:</th>
						<th class="align-right"><xsl:value-of select="format-number(obecne_informace/cena_bez_dph_objednavka,'###.##0,00','cesky')"/> Kč</th>
						<th class="align-right"><xsl:value-of select="format-number(obecne_informace/cena_s_dph_objednavka,'###.##0,00','cesky')"/> Kč</th>
						<th class="align-right"><xsl:value-of select="format-number(obecne_informace/dph_objednavka,'###.##0,00','cesky')"/> Kč</th>
					</tr>
				</tfoot>
			</table>
		</xsl:for-each>
	</xsl:template>
</xsl:stylesheet>