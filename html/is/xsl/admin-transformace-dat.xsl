<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:param name="root"/>
	<xsl:param name="root_zaznam"/>
	
	<xsl:output version="1.0" encoding="UTF-8" indent="yes" method="xml"/>
	
	<xsl:template match="modul">
		<xsl:element name="xsl:stylesheet">
			<xsl:attribute name="version">1.0</xsl:attribute>
			
			<xsl:element name="xsl:template">
				<xsl:attribute name="match"><xsl:value-of select="$root"/></xsl:attribute>
				<modul_data>
					<xsl:element name="xsl:for-each">
						<xsl:attribute name="select"><xsl:value-of select="$root_zaznam"/></xsl:attribute>
						<modul>
							<xsl:attribute name="jazykove_zavisle"><xsl:value-of select="@jazykove_zavisle"/></xsl:attribute>
							<xsl:attribute name="publikovatelne"><xsl:value-of select="@publikovatelne"/></xsl:attribute>
							<xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute>
							<xsl:attribute name="editovatelne"><xsl:value-of select="@editovatelne"/></xsl:attribute>
							<xsl:element name="xsl:if">
								<xsl:attribute name="test">@pravo_zapis!=''</xsl:attribute>
								<xsl:element name="xsl:attribute">
									<xsl:attribute name="name">pravo_zapis</xsl:attribute>
									<xsl:element name="xsl:value-of">
										<xsl:attribute name="select">@pravo_zapis</xsl:attribute>
									</xsl:element>
								</xsl:element>
							</xsl:element>
							<xsl:apply-templates select="databaze"/>
							<obecne_informace>
								<popisek><xsl:value-of select="obecne_informace/popisek"/></popisek>
								<napoveda><xsl:value-of select="obecne_informace/napoveda"/></napoveda>
								<zaznamu_na_stranku><xsl:value-of select="obecne_informace/zaznamu_na_stranku"/></zaznamu_na_stranku>
								<id_zaznam><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev"><xsl:value-of select="databaze/id_sloupec/@nazev"/></xsl:with-param></xsl:call-template></id_zaznam>
								<nazev_zaznam><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev"><xsl:value-of select="databaze/nazev_sloupec/@nazev"/></xsl:with-param></xsl:call-template></nazev_zaznam>
							</obecne_informace>
							<akce_seznam>
								<xsl:for-each select="akce_seznam/akce">
									<akce>
										<xsl:attribute name="popisek"><xsl:value-of select="@popisek"/></xsl:attribute>
										<xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute>
										<xsl:attribute name="globalni"><xsl:value-of select="@globalni"/></xsl:attribute>
										<xsl:attribute name="zobrazeno"><xsl:value-of select="@zobrazeno"/></xsl:attribute>
									</akce>
								</xsl:for-each>
							</akce_seznam>
							<razeni_seznam>
								<xsl:for-each select="razeni_seznam/razeni">
									<razeni>
										<xsl:attribute name="smer_razeni"><xsl:value-of select="@smer_razeni"/></xsl:attribute>
										<xsl:attribute name="popisek"><xsl:value-of select="@popisek"/></xsl:attribute>
										<xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute>
									</razeni>
								</xsl:for-each>
							</razeni_seznam>
							<skupina_seznam>
								<xsl:for-each select="skupina_seznam/skupina">
									<skupina>
										<xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute>
										<xsl:attribute name="seznam"><xsl:value-of select="@seznam"/></xsl:attribute>
										<xsl:element name="popisek"><xsl:value-of select="popisek"/></xsl:element>
										<xsl:apply-templates select="databaze"/>
										
										<xsl:choose>
											<xsl:when test="@seznam=1">
												<polozka_seznam vyplneno="0">
													<xsl:attribute name="vyplneno">0</xsl:attribute>
													<xsl:call-template name="polozka_seznam"/>
												</polozka_seznam>
												<xsl:element name="xsl:for-each">
													<xsl:attribute name="select"><xsl:value-of select="@nazev"/>_seznam/<xsl:value-of select="@nazev"/></xsl:attribute>
													<xsl:element name="xsl:if">
														<xsl:attribute name="test"><xsl:value-of select="databaze/id_sloupec/@nazev"/>&gt;0</xsl:attribute>
														<polozka_seznam vyplneno="1">
															<xsl:element name="xsl:attribute">
																<xsl:attribute name="name">id_zaznam</xsl:attribute>
																<xsl:element name="xsl:value-of">
																	<xsl:attribute name="select"><xsl:value-of select="databaze/id_sloupec/@nazev"/></xsl:attribute>
																</xsl:element>
															</xsl:element>
															<xsl:call-template name="polozka_seznam">
																<xsl:with-param name="hodnota">1</xsl:with-param>
															</xsl:call-template>
														</polozka_seznam>
													</xsl:element>
												</xsl:element>
											</xsl:when>
											<xsl:otherwise>
												<polozka_seznam vyplneno="1">
													<xsl:element name="xsl:for-each">
														<xsl:attribute name="select"><xsl:value-of select="@nazev"/></xsl:attribute>
														<xsl:call-template name="polozka_seznam">
															<xsl:with-param name="hodnota">1</xsl:with-param>
														</xsl:call-template>
													</xsl:element>
												</polozka_seznam>
											</xsl:otherwise>
										</xsl:choose>
									</skupina>
								</xsl:for-each>
							</skupina_seznam>
						</modul>
					</xsl:element>
					<!--
					<strankovani>
						<pocet_zaznamu_na_stranku><xsl:value-of select="strankovani/pocet_zaznamu_na_stranku"/></pocet_zaznamu_na_stranku>
						<pocet_zaznamu_celkem><xsl:value-of select="strankovani/pocet_zaznamu_celkem"/></pocet_zaznamu_celkem>
						<pocet_stranek_celkem><xsl:value-of select="strankovani/pocet_stranek_celkem"/></pocet_stranek_celkem>
						<aktualni_stranka><xsl:value-of select="strankovani/aktualni_stranka"/></aktualni_stranka>
						<pocet_zaznamu_zacatek><xsl:value-of select="strankovani/pocet_zaznamu_zacatek"/></pocet_zaznamu_zacatek>
						<pocet_zaznamu_konec><xsl:value-of select="strankovani/pocet_zaznamu_konec"/></pocet_zaznamu_konec>
					</strankovani>
					-->
					<xsl:element name="xsl:for-each">
						<xsl:attribute name="select">strankovani</xsl:attribute>
						<strankovani>
							<pocet_zaznamu_na_stranku><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">pocet_zaznamu_na_stranku</xsl:with-param></xsl:call-template></pocet_zaznamu_na_stranku>
							<pocet_zaznamu_celkem><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">pocet_zaznamu_celkem</xsl:with-param></xsl:call-template></pocet_zaznamu_celkem>
							<pocet_stranek_celkem><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">pocet_stranek_celkem</xsl:with-param></xsl:call-template></pocet_stranek_celkem>
							<aktualni_stranka><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">aktualni_stranka</xsl:with-param></xsl:call-template></aktualni_stranka>
							<pocet_zaznamu_zacatek><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">pocet_zaznamu_zacatek</xsl:with-param></xsl:call-template></pocet_zaznamu_zacatek>
							<pocet_zaznamu_konec><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="nazev">pocet_zaznamu_konec</xsl:with-param></xsl:call-template></pocet_zaznamu_konec>
						</strankovani>
					</xsl:element>
				</modul_data>
			</xsl:element>
		</xsl:element>
	</xsl:template>
	<xsl:template name="polozka_seznam">
		<xsl:param name="hodnota">0</xsl:param>
		<xsl:for-each select="polozka_seznam/polozka">
			<polozka>
				<xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute>
				<xsl:attribute name="datovy_typ"><xsl:value-of select="@datovy_typ"/></xsl:attribute>
				<xsl:attribute name="editovatelne"><xsl:value-of select="@editovatelne"/></xsl:attribute>
				<xsl:attribute name="skryte"><xsl:value-of select="@skryte"/></xsl:attribute>
				<xsl:attribute name="filtrovatelne"><xsl:value-of select="@filtrovatelne"/></xsl:attribute>
				<xsl:attribute name="fulltext"><xsl:value-of select="@fulltext"/></xsl:attribute>
				<xsl:attribute name="povinne"><xsl:value-of select="@povinne"/></xsl:attribute>
				<xsl:attribute name="maxdelka"><xsl:value-of select="@maxdelka"/></xsl:attribute>
				<xsl:attribute name="regex"><xsl:value-of select="@regex"/></xsl:attribute>
				<xsl:element name="popisek"><xsl:value-of select="popisek"/></xsl:element>
				<xsl:apply-templates select="databaze"/>
				<xsl:apply-templates select="ciselnik">
					<xsl:with-param name="hodnota"><xsl:value-of select="$hodnota"/></xsl:with-param>
				</xsl:apply-templates>
				<xsl:apply-templates select="velikost_obrazek_seznam"/>
				<xsl:if test="$hodnota=1">
					<hodnota>
						<xsl:choose>
							<xsl:when test="@datovy_typ='ciselnik'">
								<id>
									<xsl:call-template name="vrat_hodnotu">
										<xsl:with-param name="nazev"><xsl:value-of select="ciselnik/id_sloupec/@nazev"/></xsl:with-param>
										<xsl:with-param name="alias"><xsl:value-of select="ciselnik/id_sloupec/@alias"/></xsl:with-param>
									</xsl:call-template>
								</id>
								<nazev>
									<xsl:call-template name="vrat_hodnotu">
										<xsl:with-param name="nazev"><xsl:value-of select="ciselnik/nazev_sloupec/@nazev"/></xsl:with-param>
										<xsl:with-param name="alias"><xsl:value-of select="ciselnik/nazev_sloupec/@alias"/></xsl:with-param>
									</xsl:call-template>
								</nazev>
							</xsl:when>
							<xsl:when test="@datovy_typ='logicky_stav'">
								<xsl:call-template name="vrat_hodnotu">
									<xsl:with-param name="nazev"><xsl:if test="databaze/nazev_sloupec/@nazev">id_<xsl:value-of select="databaze/nazev_sloupec/@nazev"/></xsl:if></xsl:with-param>
									<xsl:with-param name="alias"><xsl:if test="databaze/nazev_sloupec/@alias">id_<xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:if></xsl:with-param>
								</xsl:call-template>
							</xsl:when>
							<xsl:when test="@datovy_typ='soubor'">
								<id_soubor><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="alias">id_soubor_<xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:with-param></xsl:call-template></id_soubor>
								<filename><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="alias">filename_soubor_<xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:with-param></xsl:call-template></filename>
								<filesize><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="alias">velikost_vystup_original_soubor_<xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:with-param></xsl:call-template></filesize>
								<velikost><xsl:call-template name="vrat_hodnotu"><xsl:with-param name="alias">nazev_velikost_soubor_<xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:with-param></xsl:call-template></velikost>
							</xsl:when>
							<xsl:when test="@datovy_typ='formular'">
								<id>
									<xsl:call-template name="vrat_hodnotu">
										<xsl:with-param name="nazev"><xsl:value-of select="databaze/nazev_sloupec/@nazev"/>/id_formular</xsl:with-param>
										<xsl:with-param name="alias"><xsl:value-of select="databaze/nazev_sloupec/@alias"/>/id_formular</xsl:with-param>
									</xsl:call-template>
								</id>
								<nazev>
									<xsl:call-template name="vrat_hodnotu">
										<xsl:with-param name="nazev"><xsl:value-of select="databaze/nazev_sloupec/@nazev"/>/nazev_formular</xsl:with-param>
										<xsl:with-param name="alias"><xsl:value-of select="databaze/nazev_sloupec/@alias"/>/nazev_formular</xsl:with-param>
									</xsl:call-template>
								</nazev>
								<popisek>
									<xsl:call-template name="vrat_hodnotu">
										<xsl:with-param name="nazev"><xsl:value-of select="databaze/nazev_sloupec/@nazev"/>/popisek_formular</xsl:with-param>
										<xsl:with-param name="alias"><xsl:value-of select="databaze/nazev_sloupec/@alias"/>/popisek_formular</xsl:with-param>
									</xsl:call-template>
								</popisek>
							</xsl:when>
							<xsl:otherwise>
								<xsl:call-template name="vrat_hodnotu">
									<xsl:with-param name="nazev"><xsl:value-of select="databaze/nazev_sloupec/@nazev"/></xsl:with-param>
									<xsl:with-param name="alias"><xsl:value-of select="databaze/nazev_sloupec/@alias"/></xsl:with-param>
								</xsl:call-template>
							</xsl:otherwise>
						</xsl:choose>
					</hodnota>
				</xsl:if>
			</polozka>
		</xsl:for-each>
	</xsl:template>
	<xsl:template match="databaze">
		<databaze>
			<xsl:for-each select="tabulka">
				<tabulka>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</tabulka>
			</xsl:for-each>
			<xsl:for-each select="id_sloupec">
				<id_sloupec>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</id_sloupec>
			</xsl:for-each>
			<xsl:for-each select="nazev_sloupec">
				<nazev_sloupec>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</nazev_sloupec>
			</xsl:for-each>
		</databaze>
	</xsl:template>
	<xsl:template match="ciselnik">
		<xsl:param name="hodnota"/>
		<ciselnik>
			<xsl:if test="@typ"><xsl:attribute name="typ"><xsl:value-of select="@typ"/></xsl:attribute></xsl:if>
			<xsl:if test="@modul"><xsl:attribute name="modul"><xsl:value-of select="@modul"/></xsl:attribute></xsl:if>
			<xsl:if test="@preklad"><xsl:attribute name="preklad"><xsl:value-of select="@preklad"/></xsl:attribute></xsl:if>
			<xsl:for-each select="tabulka">
				<tabulka>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</tabulka>
			</xsl:for-each>
			<xsl:for-each select="id_sloupec">
				<id_sloupec>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</id_sloupec>
			</xsl:for-each>
			<xsl:for-each select="nazev_sloupec">
				<nazev_sloupec>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</nazev_sloupec>
			</xsl:for-each>
			<xsl:for-each select="doplnkovy_sloupec">
				<doplnkovy_sloupec>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@alias"><xsl:attribute name="alias"><xsl:value-of select="@alias"/></xsl:attribute></xsl:if>
				</doplnkovy_sloupec>
			</xsl:for-each>
			<xsl:if test="sql">
				<sql>
					<xsl:value-of select="sql"/>
				</sql>
			</xsl:if>
		</ciselnik>
	</xsl:template>
	<xsl:template match="velikost_obrazek_seznam">
		<velikost_obrazek_seznam>
			<xsl:for-each select="velikost_obrazek">
				<velikost_obrazek>
					<xsl:if test="@popisek"><xsl:attribute name="popisek"><xsl:value-of select="@popisek"/></xsl:attribute></xsl:if>
					<xsl:if test="@nazev"><xsl:attribute name="nazev"><xsl:value-of select="@nazev"/></xsl:attribute></xsl:if>
					<xsl:if test="@sirka_nahled"><xsl:attribute name="sirka_nahled"><xsl:value-of select="@sirka_nahled"/></xsl:attribute></xsl:if>
					<xsl:if test="@vyska_nahled"><xsl:attribute name="vyska_nahled"><xsl:value-of select="@vyska_nahled"/></xsl:attribute></xsl:if>
					<xsl:if test="@sirka_zvetsena"><xsl:attribute name="sirka_zvetsena"><xsl:value-of select="@sirka_zvetsena"/></xsl:attribute></xsl:if>
					<xsl:if test="@vyska_zvetsena"><xsl:attribute name="vyska_zvetsena"><xsl:value-of select="@vyska_zvetsena"/></xsl:attribute></xsl:if>
				</velikost_obrazek>
			</xsl:for-each>
		</velikost_obrazek_seznam>
	</xsl:template>
	<xsl:template name="vrat_hodnotu">
		<xsl:param name="nazev"/>
		<xsl:param name="alias"/>
		<xsl:choose>
			<xsl:when test="string-length($alias)&gt;0">
				<xsl:element name="xsl:value-of"><xsl:attribute name="select"><xsl:value-of select="$alias"/></xsl:attribute></xsl:element>
			</xsl:when>
			<xsl:otherwise>
				<xsl:element name="xsl:value-of"><xsl:attribute name="select"><xsl:value-of select="$nazev"/></xsl:attribute></xsl:element>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
  </xsl:stylesheet>
