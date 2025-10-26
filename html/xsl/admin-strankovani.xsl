<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="strankovani">
		<xsl:param name="query_string"></xsl:param>
		<xsl:param name="zobrazit_text">ano</xsl:param>
		<xsl:param name="nazev_parametr_cislo_stranky"></xsl:param>
		<xsl:param name="kod_jazyk">cs</xsl:param>
		<xsl:for-each select="strankovani">
			<xsl:if test="$zobrazit_text='ano'">
				<div class="strankovani-zobrazeni-poctu-zaznamu">
					<!--
				<xsl:choose>
					<xsl:when test="$kod_jazyk='cs'">Zobrazuji záznamy <strong><xsl:value-of select="pocet_zaznamu_zacatek+1"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> z <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:when>
					<xsl:when test="$kod_jazyk='de'">Ergebnisse <strong><xsl:value-of select="pocet_zaznamu_zacatek"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> von <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:when>
					<xsl:otherwise>Results <strong><xsl:value-of select="pocet_zaznamu_zacatek"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> of <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:otherwise>
				</xsl:choose>
					-->
					<xsl:value-of select="key('preklad','interface-showing-post')"/>
					<xsl:text> </xsl:text>
					<strong>
						<xsl:value-of select="pocet_zaznamu_zacatek+1"/>
					</strong> - <strong>
						<xsl:value-of select="pocet_zaznamu_konec"/>
					</strong>&#160;<xsl:value-of select="key('preklad','general-of')"/>&#160;<strong>
						<xsl:value-of select="pocet_zaznamu_celkem"/>
					</strong>
				</div>
			</xsl:if>
			<xsl:variable name="prvni_stranka">
				<xsl:choose>
					<xsl:when test="aktualni_stranka - 5&lt;1 or pocet_stranek_celkem&lt;=11">1</xsl:when>
					<xsl:when test="aktualni_stranka + 5&gt;=pocet_stranek_celkem">
						<xsl:value-of select="pocet_stranek_celkem - 10"/>
					</xsl:when>
					<xsl:otherwise>
						<xsl:value-of select="aktualni_stranka - 5"/>
					</xsl:otherwise>
				</xsl:choose>
			</xsl:variable>
			<xsl:if test="pocet_stranek_celkem&gt;1">
				<div class="btn-group">
					<xsl:choose>
						<xsl:when test="pocet_zaznamu_celkem&gt;0 and aktualni_stranka&gt;1">
							<a class="btn btn-white">
								<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=1<xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>&#171;</a>
						</xsl:when>
						<xsl:otherwise>
							<span class="btn btn-white">&#171;</span>
						</xsl:otherwise>
					</xsl:choose>
					<xsl:choose>
						<xsl:when test="aktualni_stranka&gt;1">
							<a class="btn btn-white">
								<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"></xsl:value-of>=<xsl:value-of select="aktualni_stranka - 1"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>&lt;</a>
						</xsl:when>
						<xsl:otherwise>
							<span class="btn btn-white">&lt;</span>
						</xsl:otherwise>
					</xsl:choose>
					<xsl:if test="$prvni_stranka&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 1&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 1=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 1"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 1"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+1"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 2&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 2=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 2"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 2"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+2"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 3&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 3=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 3"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 3"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+3"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 4&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 4=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 4"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 4"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+4"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 5&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 5=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 5"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 5"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+5"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 6&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 6=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 6"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 6"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+6"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 7&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 7=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 7"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 7"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+7"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 8&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 8=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 8"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 8"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+8"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 9&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 9=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 9"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 9"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+9"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:if test="$prvni_stranka + 10&lt;=pocet_stranek_celkem">
						<xsl:choose>
							<xsl:when test="$prvni_stranka + 10=aktualni_stranka">
								<strong class="btn btn-white active">
									<xsl:value-of select="$prvni_stranka + 10"/>
								</strong>
							</xsl:when>
							<xsl:otherwise>
								<a class="btn btn-white">
									<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 10"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>
									<xsl:value-of select="$prvni_stranka+10"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:if>
					<xsl:choose>
						<xsl:when test="aktualni_stranka&lt;pocet_stranek_celkem">
							<a class="btn btn-white">
								<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="aktualni_stranka+1"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>&gt;</a>
						</xsl:when>
						<xsl:otherwise>
							<span class="btn btn-white">&gt;</span>
						</xsl:otherwise>
					</xsl:choose>
					<xsl:choose>
						<xsl:when test="pocet_zaznamu_celkem&gt;0 and pocet_stranek_celkem&gt;aktualni_stranka">
							<a class="btn btn-white">
								<xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="pocet_stranek_celkem"/><xsl:if test="$query_string!=''">&amp;<xsl:value-of select="$query_string"/></xsl:if></xsl:attribute>&#187;</a>
						</xsl:when>
						<xsl:otherwise>
							<span class="btn btn-white">&#187;</span>
						</xsl:otherwise>
					</xsl:choose>
				</div>
			</xsl:if>
		</xsl:for-each>
	</xsl:template>
</xsl:stylesheet>
