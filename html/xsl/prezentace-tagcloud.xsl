<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="tag_cloud">
		<xsl:param name="callbackParams"/>
			
		<xsl:variable name="max_cetnost" select="number(klicove_slovo_seznam/klicove_slovo[1]/obecne_informace/max_cetnost_klicove_slovo)"/>

		<xsl:variable name="velikost1">		
			<xsl:choose>
				<xsl:when test="$max_cetnost &gt; 0">
					<xsl:value-of select="round($max_cetnost * 0.25)"/>
				</xsl:when>
				<xsl:otherwise>
					1
				</xsl:otherwise>
			</xsl:choose>
		</xsl:variable>

		<xsl:variable name="velikost2">		
			<xsl:choose>
				<xsl:when test="$max_cetnost &gt; 0">
					<xsl:value-of select="round($max_cetnost * 0.5)"/>
				</xsl:when>
				<xsl:otherwise>
					1
				</xsl:otherwise>
			</xsl:choose>
		</xsl:variable>

		<xsl:variable name="velikost3">		
			<xsl:choose>
				<xsl:when test="$max_cetnost &gt; 0">
					<xsl:value-of select="round($max_cetnost * 0.75)"/>
				</xsl:when>
				<xsl:otherwise>
					1
				</xsl:otherwise>
			</xsl:choose>
		</xsl:variable>

		
		<div class="tagcloud">
			<xsl:for-each select="klicove_slovo_seznam/klicove_slovo">
				<span>
					<xsl:attribute name="class">
						<xsl:choose>
							<xsl:when test="obecne_informace/cetnost_klicove_slovo &gt; $velikost3">velikost4</xsl:when>
							<xsl:when test="obecne_informace/cetnost_klicove_slovo &gt; $velikost2">velikost3</xsl:when>
							<xsl:when test="obecne_informace/cetnost_klicove_slovo &gt; $velikost1">velikost2</xsl:when>
							<xsl:otherwise>velikost1</xsl:otherwise>
						</xsl:choose>
					</xsl:attribute>
					<a href="/{key('p','kod_jazyk')}/vyhledavani/?w={nazev_klicove_slovo}">
					   <xsl:value-of select="nazev_klicove_slovo" disable-output-escaping="yes"/>
					</a>
				</span>
				<xsl:text> </xsl:text> 
			</xsl:for-each>
		</div>		
		
	</xsl:template>
</xsl:stylesheet>
