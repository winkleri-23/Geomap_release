<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:output omit-xml-declaration="yes" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd" encoding="UTF-8" media-type="text/html" method="xml" indent="yes"/>
	<xsl:decimal-format name="cesky" decimal-separator="," grouping-separator="." digit="#" zero-digit="0"/>
	<xsl:key use="@id" name="preklad" match="/sprava_prekladu/preklad_seznam/preklad"/>
	<xsl:template match="sprava_prekladu">
		<html xml:lang="cs" lang="cs">
			<head>
				<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
				<title>Správa jazykových překladů</title>
				<link rel="stylesheet" type="text/css" media="screen, projection" href="/css/sprava_prekladu.css"/>
			</head>
			<body>
				<h1>Správa překladů</h1>
				<!-- <xsl:apply-templates select="sql" />-->
				<xsl:apply-templates select="neprihlasen"/>
				<xsl:apply-templates select="filtr_seznam"/>
				<xsl:apply-templates select="ulozeno"/>
				<xsl:apply-templates select="preklad_seznam"/>
			</body>
		</html>
	</xsl:template>
	<xsl:template match="ulozeno">
		<div id="ulozeno">
			<xsl:value-of select="text()" disable-output-escaping="yes"/>
		</div>
	</xsl:template>
	<xsl:template match="neprihlasen">
		<div id="neprihlasenyUzivatel">
			<xsl:value-of select="text()" disable-output-escaping="yes"/>
		</div>
	</xsl:template>
	<xsl:template match="filtr_seznam">
		<div id="filtrovaciFormular">
			<strong>Filtrování</strong>
			<br/>
			<form action="sprava-prekladu.php" method="get" id="sprava-prekladu-formular">
				<input type="hidden" name="filtrujeme" value="1"/>
				<xsl:for-each select="filtr">
					<label for="{nazev}">
						<xsl:value-of select="popis"/>
					</label>
					<xsl:choose>
						<xsl:when test="typ='varchar'">
							<input type="text" name="{nazev}" value="{hodnota}" id="{nazev}"/>
						</xsl:when>
						<xsl:when test="typ='checkbox'">
							<xsl:choose>
								<xsl:when test="vybrano='1'">
									<input type="checkbox" name="{nazev}" value="1" id="{nazev}" checked="checked"/>
								</xsl:when>
								<xsl:otherwise>
									<input type="checkbox" name="{nazev}" value="1" id="{nazev}"/>
								</xsl:otherwise>
							</xsl:choose>
						</xsl:when>
						<xsl:when test="typ='select'">
							<xsl:variable name="vybrano">
								<xsl:value-of select="hodnota"/>
							</xsl:variable>
							<select name="{nazev}" id="{nazev}">
								<option value="0">vše</option>
								<xsl:for-each select="ciselnik/ciselnik_polozka">
									<xsl:choose>
										<xsl:when test="id=$vybrano">
											<option value="{id}" selected="selected">
												<xsl:value-of select="nazev"/>
											</option>
										</xsl:when>
										<xsl:otherwise>
											<option value="{id}">
												<xsl:value-of select="nazev"/>
											</option>
										</xsl:otherwise>
									</xsl:choose>
								</xsl:for-each>
							</select>
						</xsl:when>
					</xsl:choose>
				</xsl:for-each>
				<button id="submitBtn" type="submit">Zobrazit</button>
			</form>
		</div>
	</xsl:template>
	<xsl:template match="preklad_seznam">
		<div id="vypis-prekladu">
			<xsl:choose>
				<xsl:when test="count(preklad) &gt; 0">
					<form action="uloz-sprava-prekladu.php" method="post" id="sprava-prekladu-formular">
						<button id="submitBtn1" type="submit" class="btnUlozPreklad">Uložit</button>
						<hr class="cleaner"/>
						<table>
							<thead>
								<tr>
									<td class="formularova"> </td>
									<td class="ident">Identifikátor</td>
									<td class="preklad">Jazyk + překlad</td>
									<td class="prezentace">Pro prezentaci</td>
									<td class="administrace">Pro administraci</td>
									<td class="kategorie">Kategorie</td>
								</tr>
							</thead>
							<tbody>
								<xsl:apply-templates select="preklad"/>
							</tbody>
						</table>
						<button id="submitBtn2" type="submit" class="btnUlozPreklad">Uložit</button>
						<hr class="cleaner"/>
					</form>
				</xsl:when>
				<xsl:otherwise>
					<div id="bez-vysledku">Pro daný požadavek nebyl nalezen žádný překlad</div>
				</xsl:otherwise>
			</xsl:choose>
		</div>
	</xsl:template>
	<xsl:template match="preklad">
		<xsl:variable name="idPreklad"><xsl:value-of select="@id"/></xsl:variable>
		<tr>
			<td class="formularova"> </td>
			<td class="ident">
				<xsl:value-of select="@nazev"/>
			</td>
			<td class="preklad">
				<xsl:apply-templates select="//sprava_prekladu/jazyk_seznam/jazyk">
					<xsl:with-param name="idPreklad" select="$idPreklad"/>
				</xsl:apply-templates>
				<br/>
			</td>
			<td class="prezentace">
				<xsl:choose>
					<xsl:when test="@prezentace='1'">
						<input name="formular[{@id}][prezentace]" value="1" type="checkbox" id="id" checked="checked" class="class"/>
					</xsl:when>
					<xsl:otherwise>
						<input name="formular[{@id}][prezentace]" value="1" type="checkbox" id="id" class="class"/>
					</xsl:otherwise>
				</xsl:choose>
			</td>
			<td class="administrace">
				<xsl:choose>
					<xsl:when test="@administrace='1'">
						<input name="formular[{@id}][administrace]" value="1" type="checkbox" id="id" checked="checked" class="class"/>
					</xsl:when>
					<xsl:otherwise>
						<input name="formular[{@id}][administrace]" value="1" type="checkbox" id="id" class="class"/>
					</xsl:otherwise>
				</xsl:choose>
			</td>
			<td class="kategorie">
				<xsl:apply-templates select="//sprava_prekladu/kategorie_seznam/kategorie">
					<xsl:with-param name="idPreklad" select="$idPreklad"/>
				</xsl:apply-templates>
			</td>
		</tr>
	</xsl:template>
	<xsl:template match="//sprava_prekladu/jazyk_seznam/jazyk">
		<xsl:param name="idPreklad"/>
		<xsl:variable name="idJazyk">
			<xsl:value-of select="id"/>
		</xsl:variable>
		<xsl:variable name="vybranyJazyk">
			<xsl:value-of select="//sprava_prekladu/filtr_seznam/filtr[nazev='jazyk']/hodnota"/>
		</xsl:variable>
		<div class="polozka_preklad">
			<xsl:if test="$vybranyJazyk=$idJazyk or not($vybranyJazyk&gt;0)">
				<div class="nazev_jazyka">
					<label>
						<xsl:attribute name="for">formular[<xsl:value-of select="$idPreklad"/>][jazykova_varianta][<xsl:value-of select="id"/>][hodnota_prekladu]</xsl:attribute>
						<xsl:value-of select="nazev"/>
					</label>
				</div>
			</xsl:if>
			<input>
				<xsl:attribute name="name">formular[<xsl:value-of select="$idPreklad"/>][jazykova_varianta][<xsl:value-of select="id"/>][hodnota_prekladu]</xsl:attribute>
				<xsl:attribute name="id">formular[<xsl:value-of select="$idPreklad"/>][jazykova_varianta][<xsl:value-of select="id"/>][hodnota_prekladu]</xsl:attribute>
				<xsl:attribute name="value"><xsl:value-of select="key('preklad',$idPreklad)/jazykova_varianta[@jazyk=$idJazyk]"/></xsl:attribute>
				<xsl:choose>
					<xsl:when test="$vybranyJazyk=$idJazyk or not($vybranyJazyk&gt;0)">
						<xsl:attribute name="type">text</xsl:attribute>
					</xsl:when>
					<xsl:otherwise>
						<xsl:attribute name="type">hidden</xsl:attribute>
					</xsl:otherwise>
				</xsl:choose>
			</input>
			<hr class="cleaner"/>
		</div>
	</xsl:template>
	<xsl:template match="//sprava_prekladu/kategorie_seznam/kategorie">
		<xsl:param name="idPreklad"/>
		<input>
			<xsl:attribute name="name">formular[<xsl:value-of select="$idPreklad"/>][kategorie][<xsl:value-of select="id"/>][1]</xsl:attribute>
			<xsl:attribute name="id">formular[<xsl:value-of select="$idPreklad"/>][kategorie][<xsl:value-of select="id"/>][1]</xsl:attribute>
			<xsl:attribute name="value">1</xsl:attribute>
			<xsl:attribute name="type">checkbox</xsl:attribute>
			<xsl:choose>
				<xsl:when test="key('preklad',$idPreklad)/kategorie/@id=id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:when>
			</xsl:choose>
		</input>
		<label>
			<xsl:attribute name="for">formular[<xsl:value-of select="$idPreklad"/>][kategorie][<xsl:value-of select="id"/>][1]</xsl:attribute>
			<xsl:value-of select="nazev"/>
		</label>
		<br/>
	</xsl:template>
	<xsl:template name="vrat_ciselnik">
		<xsl:for-each select="//sprava_prekladu/kategorie_seznam/kategorie">
			<input name="formular[{$idPreklad}][kategorie][{id}][test]" value="1" type="checkbox" id="id" class="class"/>
			<xsl:value-of select="nazev"/>
			<br/>
		</xsl:for-each>
	</xsl:template>
</xsl:stylesheet>
