<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template name="strankovani">
        <xsl:param name="query_string"></xsl:param>
        <xsl:param name="zobrazit_text">ano</xsl:param>
        <xsl:param name="nazev_parametr_cislo_stranky"></xsl:param>
        <xsl:param name="kod_jazyk">cs</xsl:param>
        <xsl:for-each select="strankovani">
            <section class="pagination">
                <xsl:if test="$zobrazit_text='ano'">
                    <div class="strankovani-zobrazeni-poctu-zaznamu">
                        <!--
                <xsl:choose>
                        <xsl:when test="$kod_jazyk='cs'">Zobrazuji záznamy <strong><xsl:value-of select="pocet_zaznamu_zacatek+1"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> z <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:when>
                        <xsl:when test="$kod_jazyk='de'">Ergebnisse <strong><xsl:value-of select="pocet_zaznamu_zacatek"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> von <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:when>
                        <xsl:otherwise>Results <strong><xsl:value-of select="pocet_zaznamu_zacatek"/></strong> - <strong><xsl:value-of select="pocet_zaznamu_konec"/></strong> of <strong><xsl:value-of select="pocet_zaznamu_celkem"/></strong></xsl:otherwise>
                </xsl:choose>
                        -->
                        Zobrazuji záznamy&#160;
                        <xsl:text> </xsl:text>
                        <strong>
                            <xsl:value-of select="pocet_zaznamu_zacatek+1"/>
                        </strong> - <strong>
                            <xsl:value-of select="pocet_zaznamu_konec"/>
                        </strong>&#160;z&#160;<strong>
                            <xsl:value-of select="pocet_zaznamu_celkem"/>
                        </strong>
                    </div>
                </xsl:if>
                <xsl:if test="pocet_stranek_celkem&gt;1">
                <ul class="bluebox-pagination pagination">
                    <xsl:variable name="prvni_stranka">
                        <xsl:choose>
                            <xsl:when test="aktualni_stranka - 5&lt;1 or pocet_stranek_celkem&lt;=11">
                                <li>
                                    <a href="#">1</a>
                                </li>
                            </xsl:when>
                            <xsl:when test="aktualni_stranka + 5&gt;=pocet_stranek_celkem">
                                <li class="active">
                                    <a href="#">
                                        <xsl:value-of select="pocet_stranek_celkem - 10"/>
                                    </a>
                                </li>
                            </xsl:when>
                            <xsl:otherwise>
                                <li>
                                    <xsl:value-of select="aktualni_stranka - 5"/>
                                </li>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <xsl:if test="pocet_stranek_celkem&gt;1">
				
                        <xsl:choose>
                            <xsl:when test="pocet_zaznamu_celkem&gt;0 and aktualni_stranka&gt;1">
                                <li>
                                    <a>
                                        <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=1<xsl:if test="$query_string!=''">&amp;
                                                <xsl:value-of select="$query_string"/>
                                            </xsl:if>
                                        </xsl:attribute>&#171;
                                    </a>
                                </li>
                            </xsl:when>
                            <xsl:otherwise>
							
                            </xsl:otherwise>
                        </xsl:choose>
                        <xsl:choose>
                            <xsl:when test="aktualni_stranka&gt;1">
                                <li>
                                    <a>
                                        <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"></xsl:value-of>=<xsl:value-of select="aktualni_stranka - 1"/>
                                            <xsl:if test="$query_string!=''">&amp;
                                                <xsl:value-of select="$query_string"/>
                                            </xsl:if>
                                        </xsl:attribute>&lt;
                                    </a>
                                </li>
                            </xsl:when>
                            <xsl:otherwise>
							
                            </xsl:otherwise>
                        </xsl:choose>
                        <xsl:if test="$prvni_stranka&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 1&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 1=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 1"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 1"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+1"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 2&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 2=aktualni_stranka">
                                    <li class="current">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 2"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 2"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+2"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 3&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 3=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 3"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 3"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+3"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 4&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 4=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 4"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 4"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+4"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 5&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 5=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 5"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 5"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+5"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 6&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 6=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 6"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 6"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+6"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 7&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 7=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 7"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 7"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+7"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 8&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 8=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 8"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 8"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+8"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 9&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 9=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 9"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 9"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+9"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:if test="$prvni_stranka + 10&lt;=pocet_stranek_celkem">
                            <xsl:choose>
                                <xsl:when test="$prvni_stranka + 10=aktualni_stranka">
                                    <li class="active">
                                        <a href="#">
                                            <xsl:value-of select="$prvni_stranka + 10"/>
                                        </a>
                                    </li>
                                </xsl:when>
                                <xsl:otherwise>
                                    <li>
                                        <a>
                                            <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="$prvni_stranka + 10"/>
                                                <xsl:if test="$query_string!=''">&amp;
                                                    <xsl:value-of select="$query_string"/>
                                                </xsl:if>
                                            </xsl:attribute>
                                            <xsl:value-of select="$prvni_stranka+10"/>
                                        </a>
                                    </li>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:if>
                        <xsl:choose>
                            <xsl:when test="aktualni_stranka&lt;pocet_stranek_celkem">
                                <li>
                                    <a>
                                        <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="aktualni_stranka+1"/>
                                            <xsl:if test="$query_string!=''">&amp;
                                                <xsl:value-of select="$query_string"/>
                                            </xsl:if>
                                        </xsl:attribute>&gt;
                                    </a>
                                </li>
                            </xsl:when>
                            <xsl:otherwise>
							
                            </xsl:otherwise>
                        </xsl:choose>
                        <xsl:choose>
                            <xsl:when test="pocet_zaznamu_celkem&gt;0 and pocet_stranek_celkem&gt;aktualni_stranka">
                                <li>
                                    <a>
                                        <xsl:attribute name="href">?<xsl:value-of select="$nazev_parametr_cislo_stranky"/>=<xsl:value-of select="pocet_stranek_celkem"/>
                                            <xsl:if test="$query_string!=''">&amp;
                                                <xsl:value-of select="$query_string"/>
                                            </xsl:if>
                                        </xsl:attribute>&#187;
                                    </a>
                                </li>
                            </xsl:when>
                            <xsl:otherwise>
							
                            </xsl:otherwise>
                        </xsl:choose>
				
                    </xsl:if>
                </ul>
            </xsl:if>
            </section>
        </xsl:for-each>
    </xsl:template>
</xsl:stylesheet>
