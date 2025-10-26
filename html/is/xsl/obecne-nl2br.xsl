<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="nl2br">
		<xsl:param name="input"/>
		<xsl:choose>
			<xsl:when test="contains($input,'&#xA;')">
				<xsl:value-of select="substring-before($input,'&#xA;')"/>
				<br/>
				<xsl:call-template name="nl2br">
					<xsl:with-param name="input">
						<xsl:value-of select="substring-after($input,'&#xA;')"/>
					</xsl:with-param>
				</xsl:call-template>
			</xsl:when>
			<xsl:otherwise>
				<xsl:value-of select="$input"/>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>	
	<xsl:template name="nl2n">
		<xsl:param name="input"/>
		<xsl:choose>
			<xsl:when test="contains($input,'&#xD;&#xA;')"><xsl:value-of select="substring-before($input,'&#xD;&#xA;')"/>\n<xsl:call-template name="nl2n"><xsl:with-param name="input"><xsl:value-of select="substring-after($input,'&#xD;&#xA;')"/></xsl:with-param></xsl:call-template></xsl:when>
			<xsl:otherwise><xsl:value-of select="$input"/></xsl:otherwise>
		</xsl:choose>
	</xsl:template>	
</xsl:stylesheet>
