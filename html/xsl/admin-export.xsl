<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:variable name="lang">
		<xsl:choose>
			<xsl:when test="//root/parametr_seznam/lang">
				<xsl:value-of select="//root/parametr_seznam/lang"/>
			</xsl:when>
			<xsl:otherwise>en</xsl:otherwise>
		</xsl:choose>
	</xsl:variable>
	<!--<xsl:key use="../@ident" name="preklad" match="fraze_seznam/fraze/preklad[@lang=$lang]"/>-->
        <xsl:key use="../@ident" name="preklad" match="fraze_seznam/fraze/preklad[@lang=//root/parametr_seznam/lang]"/>
	<xsl:template match="root">
		<html>
			<head>
				<title>export</title>
			</head>
			<body>
				<table style="border-collapse:collapse;table-layout:fixed;">
					<!-- zahlavi -->
					<xsl:apply-templates select="modul/skupina_seznam" mode="zahlavi"/>
					<!-- data -->
					<xsl:apply-templates select="modul_data/modul" mode="data"/>
				</table>
			</body>
		</html>
	</xsl:template>
	<xsl:template match="modul/skupina_seznam" mode="zahlavi">
		<tr>
			<xsl:for-each select="skupina">
				<th style="border-bottom: 0.3mm solid black; border-left: 0.3mm dotted silver; border-right: 0.3mm dotted silver;">
					<xsl:value-of select="key('preklad',popisek)"/>
					<table>
						<tr>
							<xsl:for-each select="polozka_seznam/polozka">
								<th><xsl:value-of select="key('preklad',popisek)"/></th>
							</xsl:for-each>
						</tr>
					</table>
				</th>
			</xsl:for-each>
		</tr>
	</xsl:template>
	<xsl:template match="modul_data/modul" mode="data">
		<tr>
			<xsl:apply-templates select="skupina_seznam/skupina"/>
		</tr>
	</xsl:template>
	<xsl:template match="skupina">
		<td style="border-bottom: 0.3mm solid silver; border-left: 0.3mm dotted silver; border-right: 0.3mm dotted silver;">
			<table>
				<xsl:choose>
					<xsl:when test="@seznam=1 and count(polozka_seznam[@vyplneno=1])&gt;0">
						<xsl:for-each select="polozka_seznam[@vyplneno=1]">
							<tr>
								<xsl:apply-templates select="polozka"/>
							</tr>
						</xsl:for-each>
					</xsl:when>
					<xsl:when test="@seznam=1 and count(polozka_seznam[@vyplneno=1])=0">
						<xsl:for-each select="polozka_seznam[@vyplneno=0]">
							<tr>
								<xsl:apply-templates select="polozka"/>
							</tr>
						</xsl:for-each>
					</xsl:when>
					<xsl:otherwise>
						<xsl:for-each select="polozka_seznam">
							<tr>
								<xsl:apply-templates select="polozka"/>
							</tr>
						</xsl:for-each>
					</xsl:otherwise>
				</xsl:choose>
			</table>
		</td>
	</xsl:template>
	<xsl:template match="polozka">
		<td>
			<xsl:choose>
				<xsl:when test="@datovy_typ='html'">
					<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
					<xsl:if test="hodnota='' or not(hodnota)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='dlouhy_text'">
					<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
					<xsl:if test="hodnota='' or not(hodnota)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='ciselnik'">
					<xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
					<xsl:if test="hodnota/nazev='' or not(hodnota/nazev)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='formular'">
					<xsl:value-of select="hodnota/popisek" disable-output-escaping="yes"/>
					<xsl:if test="hodnota/popisek='' or not(hodnota/popisek)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='soubor'">
					<xsl:value-of select="hodnota/filename"/> [<xsl:value-of select="hodnota/filesize"/>]
					<xsl:if test="hodnota/filename='' or not(hodnota/filename)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='logicky_stav'">
						<xsl:choose>
							<xsl:when test="hodnota=1">Ano</xsl:when>
							<xsl:when test="hodnota=0">Ne</xsl:when>
							<xsl:otherwise>Neurčeno</xsl:otherwise>
						</xsl:choose>
				</xsl:when>
				<xsl:when test="@datovy_typ='e_mail'">
					<xsl:value-of select="hodnota"/>
					<xsl:if test="hodnota='' or not(hodnota)">&#160;</xsl:if>
				</xsl:when>
				<xsl:when test="@datovy_typ='e_mail'">
					<xsl:value-of select="hodnota"/>
					<xsl:if test="hodnota='' or not(hodnota)">&#160;</xsl:if>
				</xsl:when>
				<xsl:otherwise>
					<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
					<xsl:if test="hodnota='' or not(hodnota)">&#160;</xsl:if>
				</xsl:otherwise>
			</xsl:choose>
		</td>
	</xsl:template>
</xsl:stylesheet>
