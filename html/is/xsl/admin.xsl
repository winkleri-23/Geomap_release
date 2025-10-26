<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:output omit-xml-declaration="yes" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd" encoding="utf-8" media-type="text/html" method="xml" indent="no"/>
	<xsl:include href="obecne-class-ico.xsl" />
	<xsl:include href="admin-strankovani.xsl"/>
	<xsl:include href="obecne-nl2br.xsl"/>
	<xsl:variable name="prvni_verze_ilog">2007</xsl:variable>
	<xsl:variable name="nazev_modul"><xsl:value-of select="//root/parametr_seznam/modul"/></xsl:variable>
	<xsl:variable name="predfiltr"><xsl:choose>
		<xsl:when test="//root/parametr_seznam/predfiltr/predfiltr"><xsl:value-of select="//root/parametr_seznam/predfiltr/predfiltr"/></xsl:when>
		<xsl:otherwise><xsl:value-of select="//root/parametr_seznam/predfiltr"/></xsl:otherwise>
	</xsl:choose></xsl:variable>
	<xsl:variable name="modul"><xsl:value-of select="translate(//root/parametr_seznam/modul,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstubwxyz')"/></xsl:variable>
	<xsl:variable name="akce"><xsl:value-of select="//root/parametr_seznam/akce"/></xsl:variable>
	<xsl:variable name="root"><xsl:value-of select="$modul"/>_<xsl:value-of select="$akce"/></xsl:variable>
	<xsl:variable name="id_sloupec"><xsl:value-of select="//root/modul/databaze/id_sloupec/@nazev"/></xsl:variable>
	<xsl:variable name="nazev_sloupec"><xsl:value-of select="//root/modul/databaze/nazev_sloupec/@nazev"/></xsl:variable>
	<xsl:variable name="id_zaznam"><xsl:value-of select="//root/parametr_seznam/id_zaznam"/></xsl:variable>
	<xsl:variable name="link_zmena_hesla">/admin/zmena-hesla/</xsl:variable>
	<xsl:variable name="link_odhlaseni">/admin/odhlaseni/</xsl:variable>
	<xsl:variable name="lang">
		<xsl:choose>
			<xsl:when test="//root/parametr_seznam/lang">
				<xsl:value-of select="//root/parametr_seznam/lang"/>
			</xsl:when>
			<xsl:otherwise>en</xsl:otherwise>
		</xsl:choose>
	</xsl:variable>
	<xsl:variable name="base">http://<xsl:value-of select="//root/parametr_seznam/domena"/>/</xsl:variable>
	<xsl:key use="../@ident" name="preklad" match="fraze_seznam/fraze/preklad[@lang=//root/parametr_seznam/lang]"/>
	
	<!-- HLAVNÍ TEMPLATE -->
	<xsl:template match="root">
		<html xml:lang="cs" lang="cs">
			<head>
				<meta http-equiv="content-type" content="text/html; charset=utf-8" />
				<title>
                                        <xsl:value-of select="key('preklad','general-interface-egsc-cms')"/>
							<xsl:if test="parametr_seznam/modul">
								| <xsl:value-of select="key('preklad',modul/obecne_informace/popisek)"/>
							</xsl:if>
                                    <!--<xsl:value-of select="titulek" disable-output-escaping="yes"/>-->
                                    
                                 </title>
				<link rel="stylesheet" type="text/css" media="screen" href="/css/ico.css" />
				<link rel="stylesheet" type="text/css" media="screen" href="/css/admin-screen.css?v2" />
				<xsl:text disable-output-escaping="yes">&lt;!--[if IE ]&gt;</xsl:text><link rel="stylesheet" type="text/css" media="screen" href="/css/admin-screen-ie.css" /><xsl:text disable-output-escaping="yes">&lt;![endif]--&gt;</xsl:text>
				<script type="text/javascript">
					var hlaskaOdhlaseni = "<xsl:value-of select="key('preklad','general-interface-automatic-logout')"/>";
					var hlaskaOdeberSkupinu = "<xsl:value-of select="key('preklad','interface-remove-post')"/>";
					var hlaskaOpravduSmazat = "<xsl:value-of select="key('preklad','interface-really-to-delete')"/>"; 
					var hlaskaOdeberSkupinu = "<xsl:value-of select="key('preklad','interface-remove-post')"/>"; 
					var hlaskaPotvrdte = "<xsl:value-of select="key('preklad','interface-confirm')"/>"; 
					var hlaskaUzivatelskaPodpora = "<xsl:value-of select="key('preklad','interface-user-support')"/>";  
					var hlaskaZobrazFiltr = "<xsl:value-of select="key('preklad','interface-show-filter')"/>";
					var hlaskaSkryjFiltr = "<xsl:value-of select="key('preklad','interface-hide-filter')"/>";
					var hlaskaNe= "<xsl:value-of select="key('preklad','general-calendar-short-sunday')"/>";
					var hlaskaPo= "<xsl:value-of select="key('preklad','general-calendar-short-monday')"/>";
					var hlaskaUt= "<xsl:value-of select="key('preklad','general-calendar-short-tuesday')"/>";
					var hlaskaSt= "<xsl:value-of select="key('preklad','general-calendar-short-wednesday')"/>";
					var hlaskaCt= "<xsl:value-of select="key('preklad','general-calendar-short-thrusday')"/>";
					var hlaskaPa= "<xsl:value-of select="key('preklad','general-calendar-short-friday')"/>";
					var hlaskaSo= "<xsl:value-of select="key('preklad','general-calendar-short-saturday')"/>";
					var hlaskaLeden= "<xsl:value-of select="key('preklad','general-calendar-january')"/>";
					var hlaskaUnor= "<xsl:value-of select="key('preklad','general-calendar-february')"/>";
					var hlaskaBrezen= "<xsl:value-of select="key('preklad','general-calendar-march')"/>";
					var hlaskaDuben= "<xsl:value-of select="key('preklad','general-calendar-april')"/>";
					var hlaskaKveten= "<xsl:value-of select="key('preklad','general-calendar-may')"/>";
					var hlaskaCerven= "<xsl:value-of select="key('preklad','general-calendar-june')"/>";
					var hlaskaCervenec= "<xsl:value-of select="key('preklad','general-calendar-july')"/>";
					var hlaskaSrpen= "<xsl:value-of select="key('preklad','general-calendar-august')"/>";
					var hlaskaZari= "<xsl:value-of select="key('preklad','general-calendar-september')"/>";
					var hlaskaRijen= "<xsl:value-of select="key('preklad','general-calendar-october')"/>";
					var hlaskaListopad= "<xsl:value-of select="key('preklad','general-calendar-november')"/>";
					var hlaskaProsinec= "<xsl:value-of select="key('preklad','general-calendar-december')"/>";
					var hlaskaNasledujiciMesic= "<xsl:value-of select="key('preklad','general-calendar-next-month')"/>";
					var hlaskaPredchoziMesic= "<xsl:value-of select="key('preklad','general-calendar-previous-month')"/>";
					var hlaskaVycistit= "<xsl:value-of select="key('preklad','general-calendar-clear')"/>";
					var hlaskaVycistitData= "<xsl:value-of select="key('preklad','general-calendar-clear-data')"/>";
					var hlaskaMaximalniRozsah= "<xsl:value-of select="key('preklad','general-calendar-maximal-range')"/>";
					var hlaskaUploadifySouborNahran = "<xsl:value-of select="key('preklad','uploadify-file-uploaded')"/>";
					var hlaskaUploadifyProchazet = "<xsl:value-of select="key('preklad','uploadify-browse')"/>";
				</script>
				
				<!-- jQuery -->
				<script type="text/javascript" src="/js/jquery-1.8.2.min.js"/>
				<!-- / jQuery -->
				
				<!-- jQuery - UI -->
				<link rel="stylesheet" type="text/css" href="/css/start/jquery-ui-1.9.2.custom.min.css" />
				<script type="text/javascript" src="/js/jquery-ui-1.9.2.custom.min.js"><!-- // --></script>
				<!-- / jQuery - UI -->
				
				<!-- jQuery - Alerts -->
				<link href="/js/jquery.alerts/jquery.alerts.css" rel="stylesheet" type="text/css" media="screen" />
				<script src="/js/jquery.alerts/jquery.alerts.js" type="text/javascript"></script>
				<!-- / jQuery - Alerts -->
				
				<!-- jQuery - Uploadify -->
				<link rel="stylesheet" type="text/css" media="screen" href="/js/jquery.uploadify/uploadify.css" />
				<script type="text/javascript" src="/js/jquery.uploadify/swfobject.js"></script>
				<script type="text/javascript" src="/js/jquery.uploadify/jquery.uploadify.v2.1.0.js"></script>
				<!-- / jQuery - Uploadify -->
				
				<!-- Zaklad -->
				<script type="text/javascript" src="/js/ilog.md5.js"></script>
				<script type="text/javascript" src="/js/ilog.admin.js?v4"></script>
				<script type="text/javascript" src="/js/ilog.admin.rozsirujici-funkcionalita.js"></script>
				<!-- /Zaklad -->
				
                                <!-- TinyMCE -->
                                <script type="text/javascript" src="/jscripts/tinymce/jquery.tinymce.min.js"></script>
                                <script type="text/javascript" src="/jscripts/tinymce/tinymce.min.js"></script>
                                <!-- /TinyMCE -->
                                <xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
                                link_list_array=""; 
                                image_list_array="";
				<xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
				<xsl:if test="$akce='editace' and $id_zaznam&gt;0">
                                        <script type="text/javascript" src="/jscripts/external_link_list_url.php"></script>
                                        <script type="text/javascript" src="/jscripts/external_image_list_url.php"></script>
                                
					<xsl:apply-templates select="modul_data" mode="editace_javascript"/>
					<xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
					$(document).ready(function() {
						inicialiaze_formulare();
					});
					<xsl:text disable-output-escaping="yes">&lt;/script&gt;
					</xsl:text>
				</xsl:if>
				<xsl:if test="$akce='editace' and $id_zaznam&lt;0">
					<xsl:apply-templates select="modul" mode="editace_javascript"/>
				</xsl:if>
			</head>
			<body>
				<div id="zahlavi">
					<div class="odsazeni">
						<h1>
							<xsl:value-of select="key('preklad','general-interface-egsc-cms')"/>
							<xsl:if test="parametr_seznam/modul">
								| <xsl:value-of select="key('preklad',modul/obecne_informace/popisek)"/>
							</xsl:if>
						</h1>
						<p>
							<xsl:choose>
								<xsl:when test="not(parametr_seznam/uzivatel/login)"><xsl:value-of select="key('preklad','interface-not-login')"/> (</xsl:when>
								<xsl:otherwise><xsl:value-of select="key('preklad','general-user')"/>: <strong><xsl:value-of select="parametr_seznam/uzivatel/nazev_uzivatel" disable-output-escaping="yes"/></strong> (<a href="{$link_odhlaseni}"><xsl:value-of select="key('preklad','interface-logout')"/></a> | <a href="{$link_zmena_hesla}"><xsl:value-of select="key('preklad','interface-password-change')"/></a> | <a href="/scripts/sprava-prekladu.php"><xsl:value-of select="key('preklad','interface-translation-administration')"/></a> | </xsl:otherwise>
							</xsl:choose>
							<a href="/"><xsl:value-of select="key('preklad','interface-leave-administration')"/></a>) 
						</p>
						<form action="" method="post" class="choose-lang">
							<label for="choose-lang">Language:</label>&#160;
							<select name="lang" id="choose-lang" onchange="this.form.submit();">
								<xsl:for-each select="jazyk_seznam/jazyk">
									<option value="{@kod}">
										<xsl:if test="@kod=//root/parametr_seznam/lang">
											<xsl:attribute name="selected">selected</xsl:attribute>
										</xsl:if>
										<xsl:value-of select="@nazev"/> (<xsl:value-of select="@kod"/>)
									</option>
								</xsl:for-each>
							</select>
						</form>
						<p class="skryte"><a href="#navigace"><xsl:value-of select="key('preklad','interface-continue-to-navigation')"/></a></p>
					</div>
				</div>
				<hr class="skryte" />
				<div id="obsah">
					<div class="odsazeni">
						<xsl:if test="//root/parametr_seznam/zprava_pro_uzivatele!=''">
							<p class="zprava_pro_uzivatele">
								<span class="i">i</span>
								<xsl:value-of select="//root/parametr_seznam/zprava_pro_uzivatele" disable-output-escaping="yes"/>
							</p>
						</xsl:if>
						
						<!-- Osetreni vyjimek -->
						<xsl:apply-templates select="chyba"/>
						
						<!-- Vypsání hlášení -->
						<xsl:if test="//root/parametr_seznam/info">
							<p id="info-hlaseni">
								<xsl:value-of select="//root/parametr_seznam/info"/>
								<br/>
								<button type="button" onclick="this.parentNode.parentNode.removeChild(this.parentNode);">Ok</button>
							</p>
						</xsl:if>
						
						<!-- Úvodní stránka -->
						<xsl:choose>
							<xsl:when test="//root/parametr_seznam/zmenaHesla=1">
								<xsl:call-template name="zmena_hesla"/>
							</xsl:when>
							<xsl:when test="count(modul)=0 and count(chyba)=0">
							
								<h2><xsl:value-of select="key('preklad','interface-welcome-to-cms')"/></h2>
								<p>
									<xsl:value-of select="key('preklad','interface-continue-to-choice-modul')"/>
								</p>
							</xsl:when>
						</xsl:choose>
						
						<!-- Moduly -->
						<xsl:choose>
							<xsl:when test="$akce='seznam'">
								<xsl:apply-templates select="modul" mode="filtrovani"/>
								<xsl:apply-templates select="modul_data" mode="seznam"/>
							</xsl:when>
							<xsl:when test="$akce='detail'">
								<xsl:apply-templates select="modul_data" mode="detail"/>
							</xsl:when>
							<xsl:when test="$akce='editace' and $id_zaznam&gt;0">
								<xsl:apply-templates select="modul_data" mode="editace"/>
							</xsl:when>
							<xsl:when test="$akce='editace' and $id_zaznam&lt;0">
								<xsl:apply-templates select="modul" mode="editace"/>
							</xsl:when>
						</xsl:choose>
					</div>
				</div>
				<xsl:apply-templates select="skupina_modulu_seznam" />
				<hr class="skryte" />
				<div id="zapati">
					<div class="odsazeni">
						<xsl:text disable-output-escaping="yes">&amp;copy;</xsl:text>2013&#160;<a href="http://www.egsc.cz/"><xsl:value-of select="key('preklad','general-interface-egsc')"/></a>
					</div>
				</div>
			</body>
		</html>
	</xsl:template>


	<!-- VRÁCENÍ HODNOTY POLOŽKY NA ZÁKLADĚ SKUPINY A POLOŽKY -->
	<xsl:template name="vrat_hodnotu_polozky">
		<xsl:param name="skupina"/>
		<xsl:param name="polozka"/>
		<xsl:param name="index"/>
		<xsl:choose>
			<xsl:when test="$index"><xsl:value-of select="//root/child::node()[name()=$root]/child::node()[name()=$modul]/child::node()[name()=concat($skupina,'_seznam')]/child::node()[name()=$skupina and position()=$index]/child::node()[name()=$polozka]/text()"/></xsl:when>
			<xsl:otherwise><xsl:value-of select="//root/child::node()[name()=$root]/child::node()[name()=$modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]/text()"/></xsl:otherwise>
		</xsl:choose>
	</xsl:template>


	<!-- NAVIGACE -->
	<xsl:template match="skupina_modulu_seznam">
		<hr class="skryte" />
		<div id="navigace">
			<h2 class="skryte"><xsl:value-of select="key('preklad','interface-navigation')"/></h2>
			<ul class="first">
				<li>
					<a>
						<xsl:attribute name="href">/admin/</xsl:attribute>
						<xsl:if test="count(//root/modul)=0 and count(//root/chyba)=0 ">
							<xsl:attribute name="class">aktualni</xsl:attribute>
						</xsl:if>
						<xsl:value-of select="key('preklad','interface-intro')"/>
					</a>
				</li>
			</ul>
			<xsl:for-each select="skupina[@nazev=//root/modul_seznam/modul/skupina_modulu]">
				<xsl:sort select="@poradi" data-type="number" order="ascending"/>
				<div class="skupina-modulu"><xsl:value-of select="key('preklad',concat('group-modul-',@nazev))"/></div>
				<xsl:apply-templates select="//root/modul_seznam">
					<xsl:with-param name="skupina_modulu"><xsl:value-of select="@nazev"/></xsl:with-param>
				</xsl:apply-templates>
			</xsl:for-each>
		</div>
	</xsl:template>
	<xsl:template match="modul_seznam">
		<xsl:param name="skupina_modulu"/>
		<xsl:if test="count(modul[skupina_modulu=$skupina_modulu])&gt;0">
			<ul>
				<xsl:for-each select="modul[skupina_modulu=$skupina_modulu]">
					<xsl:sort select="popisek_modul" order="ascending" lang="cs"/>
					<li>
						<a>
							<xsl:variable name="modul"><xsl:value-of select="nazev_modul"/></xsl:variable>
							<xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:if test="count(//root/cookie_seznam/filtr/child::*[name()=$modul])&gt;0">?zrusFiltr=true</xsl:if></xsl:attribute>
							<xsl:if test="nazev_modul=/root/parametr_seznam/modul">
								<xsl:attribute name="class">aktualni</xsl:attribute>
							</xsl:if>
							<xsl:value-of select="popisek_modul" disable-output-escaping="yes"/>
						</a>
					</li>
				</xsl:for-each>
			</ul>
		</xsl:if>
	</xsl:template>


	<!-- PŘIHLÁŠENÍ UŽIVATELE -->
	<xsl:template name="prihlaseni">
		<xsl:param name="status_code" select="//root/status_code"/>
		<xsl:choose>
			<xsl:when test="$status_code='401' or $status_code='400'">
				<xsl:value-of select="key('preklad','general-interface-error-401')" disable-output-escaping="yes"/>
				<form action="" method="post" enctype="multipart/form-data" onsubmit="return proved_md5();">
					<input type="hidden" name="authHash" id="authHash" value=""/>
					<input type="hidden" name="authPrihlasit" value="1"/>
					<fieldset class="ui-widget-content" style="width:28%;">
						<legend class="ui-widget-header"><xsl:value-of select="key('preklad','interface-login-form')" disable-output-escaping="yes"/></legend>
						  <label for="authLogin" class="required loginLabel"><xsl:value-of select="key('preklad','general-user-name')"/>:</label>
							<input type="text" name="authLogin" id="authLogin" value="" size="20" />
							<div class="spacer">&#160;</div>
              <div class="spacer">&#160;</div>
									
							<label for="authHeslo" class="required loginLabel"><xsl:value-of select="key('preklad','general-password')" disable-output-escaping="yes"/>:</label>
							<input type="password" name="authHeslo" id="authHeslo" value="" size="20" />
							<div class="spacer">&#160;</div>		
									
							<button class="button login" type="submit" style="float:right;"><xsl:value-of select="key('preklad','interface-login')" disable-output-escaping="yes"/></button>
									
					</fieldset>
				</form>
			</xsl:when>
		</xsl:choose>
	</xsl:template>


	<!-- SEZNAM ZÁZNAMŮ - FILTROVANI -->
	<xsl:template match="modul" mode="filtrovani">
		<h2><xsl:value-of select="key('preklad',obecne_informace/popisek)" disable-output-escaping="yes"/></h2>
		<xsl:if test="obecne_informace/napoveda!=''">
			<p><xsl:value-of select="key('preklad',obecne_informace/napoveda)" disable-output-escaping="yes"/></p>
		</xsl:if>
		
		<xsl:if test="count(skupina_seznam/skupina/polozka_seznam/polozka[@filtrovatelne='1'])">
			<form enctype="multipart/form-data" method="post">
				<input type="hidden" name="XML" value="0"/>
				<fieldset class="ui-widget-content">
					<legend class="ui-widget-header">&#160;<xsl:value-of select="key('preklad','general-interface-filtering')"/>&#160;[<a href="#" onclick="zobraz_filtrovani(); return false;" id="zobrazeni_filtru"><xsl:value-of select="key('preklad','interface-show-filter')"/> ( + )</a>]&#160;</legend>
					
					<p>
					<xsl:for-each select="predfiltr_seznam/predfiltr[@povoleno=1]">
						<xsl:if test="position()&gt;1">&#160;|&#160;</xsl:if>
						<xsl:choose>
							<xsl:when test="@nazev=$predfiltr">
								<strong><xsl:value-of select="key('preklad',@popisek)"/></strong>
								<xsl:if test="count(//root/cookie_seznam/filtr/child::node()[name()=$modul])&gt;0"> (filtrované)</xsl:if>
							</xsl:when>
							<xsl:otherwise>
								<a>
									<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="@nazev"/>/</xsl:attribute>
									<xsl:value-of select="key('preklad',@popisek)"/>
								</a>
							</xsl:otherwise>
						</xsl:choose>
					</xsl:for-each>
					</p>
					
					<table width="99%" style="display: none;" id="tabulka_filtrovani" class="obsah">
						<xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@filtrovatelne='1']">
							<xsl:variable name="skupina"><xsl:value-of select="../../@nazev"/></xsl:variable>
							<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
							<tr>
								<th width="40%">
									<label>
										<xsl:attribute name="for">filtrovani_<xsl:value-of select="$polozka"/></xsl:attribute>
										<xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
									</label>
								</th>
								<td>
									<xsl:choose>
										<xsl:when test="@datovy_typ='ciselnik' and ciselnik/@typ='jednoduchy'">
											<xsl:variable name="preklad" select="ciselnik/@preklad"/>
											<select>
												<xsl:attribute name="name">filtr[<xsl:value-of select="$nazev_modul"/>][<xsl:value-of select="$skupina"/>][<xsl:value-of select="$polozka"/>]</xsl:attribute>
												<xsl:attribute name="id">filtrovani_<xsl:value-of select="$polozka"/></xsl:attribute>
												<xsl:attribute name="style">width: 99%;</xsl:attribute>
												
												<option value="">-- <xsl:value-of select="key('preklad','interface-nondeterminate')"/> --</option>
												<xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
													<option>
														<xsl:attribute name="value"><xsl:value-of select="id_polozka"/></xsl:attribute>
														<xsl:if test="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]=id_polozka">
															<xsl:attribute name="selected">selected</xsl:attribute>
														</xsl:if>
														<xsl:choose>
															<xsl:when test="$preklad=1"><xsl:value-of select="key('preklad',nazev_polozka)"/></xsl:when>
															<xsl:otherwise>
																<xsl:value-of select="nazev_polozka"/>
															</xsl:otherwise>
														</xsl:choose>
													</option>
												</xsl:for-each>
											</select>
										</xsl:when>
										<xsl:when test="@datovy_typ='logicky_stav'">
											<input>
												<xsl:attribute name="type">checkbox</xsl:attribute>
												<xsl:attribute name="name">filtr[<xsl:value-of select="$nazev_modul"/>][<xsl:value-of select="$skupina"/>][<xsl:value-of select="$polozka"/>]</xsl:attribute>
												<xsl:attribute name="id">filtrovani_<xsl:value-of select="$polozka"/></xsl:attribute>
												<xsl:attribute name="value">1</xsl:attribute>
												<xsl:if test="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]='1'">
													<xsl:attribute name="checked">checked</xsl:attribute>
												</xsl:if>
											</input>
										</xsl:when>
										<xsl:when test="@datovy_typ='datum'">
											<xsl:value-of select="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]"/>
										</xsl:when>
										<xsl:otherwise>
											<input>
												<xsl:attribute name="type">text</xsl:attribute>
												<xsl:attribute name="name">filtr[<xsl:value-of select="$nazev_modul"/>][<xsl:value-of select="$skupina"/>][<xsl:value-of select="$polozka"/>]</xsl:attribute>
												<xsl:attribute name="id">filtrovani_<xsl:value-of select="$polozka"/></xsl:attribute>
												<xsl:attribute name="value"><xsl:value-of select="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]"/></xsl:attribute>
												<xsl:attribute name="style">width: 99%;</xsl:attribute>
											</input>
										</xsl:otherwise>
									</xsl:choose>
								</td>
							</tr>
						</xsl:for-each>
						<tr>
							<td colspan="2">
								<button type="submit"><xsl:value-of select="key('preklad','general-interface-apply-filter')"/></button>
								&#160;
								<button type="button" onclick="location.href=location.href+(location.href.indexOf('?') &gt; 0 ? '&amp;' : '?')+'zrusFiltr=true'; this.disabled=true"><xsl:value-of select="key('preklad','interface-filter-off')"/></button>
							</td>
						</tr>
					</table>
				</fieldset>
			</form>
		</xsl:if>
		<div class="spacer">&#160;</div>
	</xsl:template>
	
	<!-- SEZNAM ZÁZNAMŮ - DATA -->
	<xsl:template match="modul_data" mode="seznam">
		<p>
		  <xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=1 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')]">
			 <xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>
				<a class="button _{@nazev}">
					<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/-1/<xsl:value-of select="@nazev"/>/</xsl:attribute>
					<xsl:value-of select="key('preklad',@popisek)"/>
				</a>
		  </xsl:for-each>
    </p>
		<xsl:choose>
			<xsl:when test="count(modul)&gt;0">
				<xsl:call-template name="strankovani">
					<xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_<xsl:value-of select="$modul"/></xsl:with-param>
				</xsl:call-template>
				<table class="obsah">
					<thead>
						<tr>
							<th rowspan="2">id</th>
							<xsl:if test="$nazev_modul='obrazek'">
								<th rowspan="2"><xsl:value-of select="key('preklad','general-interface-preview')"/></th>
							</xsl:if>
							<th rowspan="2"><xsl:value-of select="key('preklad','interface-post')"/></th>
							<xsl:if test="count(modul/skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
								<th colspan="2"><xsl:value-of select="key('preklad','general-system-information')"/></th>
							</xsl:if>
							<xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
								<th rowspan="2"><xsl:value-of select="key('preklad','general-interface-action')"/></th>
							</xsl:if>
						</tr>
						<xsl:if test="count(modul/skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
							<tr>
								<th><xsl:value-of select="key('preklad','interface-insert')"/></th>
								<th><xsl:value-of select="key('preklad','interface-last-change')"/></th>
							</tr>
						</xsl:if>
					</thead>
					<tbody>
						<xsl:for-each select="modul">
							<xsl:variable name="pravo_zapis">
								<xsl:choose>
									<xsl:when test="@pravo_zapis=1">1</xsl:when>
									<xsl:when test="@pravo_zapis=0">0</xsl:when>
									<xsl:otherwise>1</xsl:otherwise>
								</xsl:choose>
							</xsl:variable>
							<tr>
								<td>
									<xsl:value-of select="obecne_informace/id_zaznam"/>
								</td>
								<xsl:if test="$nazev_modul='obrazek'">
									<td>
									    <xsl:variable name="velikost"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename"/></xsl:variable>
										<img>
										    <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename"/></xsl:attribute>
											<!--
											<xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
											<xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
											-->
											<xsl:attribute name="width">100</xsl:attribute>
											<xsl:attribute name="alt"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:attribute>
										</img>
									</td>
								</xsl:if>
								<td>
									<xsl:choose>
										<xsl:when test="$nazev_modul='termin_aktivity'">
											<strong>
												<xsl:choose>
													<xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
														<a>
															<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
															<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='datum_konani']/hodnota"/> - <xsl:value-of select="obecne_informace/nazev_zaznam"/>
															(<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_typ_aktivity']/hodnota/nazev"/>)
														</a>
													</xsl:when>
													<xsl:otherwise>
														<xsl:value-of select="obecne_informace/nazev_zaznam"/>
													</xsl:otherwise>
												</xsl:choose>
												
												<xsl:if test="$nazev_modul='promo'"><br/>
													<img>
														<xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
														<!--
														<xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
														<xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
														-->
														<xsl:attribute name="width">300</xsl:attribute>
														<xsl:attribute name="alt"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:attribute>
													</img>
												</xsl:if>
											</strong>										
											<xsl:call-template name="zaznam_modul"/>
										</xsl:when>
										<xsl:when test="$nazev_modul='ucastnik_aktivity'">
											<strong>
												<xsl:choose>
													<xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
														<a>
															<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
															<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='jmeno']/hodnota"/>&#160;<xsl:value-of select="obecne_informace/nazev_zaznam"/>
															(<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_termin_aktivity']/hodnota/nazev"/>)
														</a>
													</xsl:when>
													<xsl:otherwise>
														<xsl:value-of select="obecne_informace/nazev_zaznam"/>
													</xsl:otherwise>
												</xsl:choose>
												
												<xsl:if test="$nazev_modul='promo'"><br/>
													<img>
														<xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
														<!--
														<xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
														<xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
														-->
														<xsl:attribute name="width">300</xsl:attribute>
														<xsl:attribute name="alt"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:attribute>
													</img>
												</xsl:if>
											</strong>										
											<xsl:call-template name="zaznam_modul"/>
										</xsl:when>
										<xsl:otherwise>
											<strong>
												<xsl:choose>
													<xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
														<a>
															<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
															<xsl:value-of select="obecne_informace/nazev_zaznam"/>
														</a>
													</xsl:when>
													<xsl:otherwise>
														<xsl:value-of select="obecne_informace/nazev_zaznam"/>
													</xsl:otherwise>
												</xsl:choose>
												
												<xsl:if test="$nazev_modul='promo'"><br/>
													<img>
														<xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
														<!--
														<xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
														<xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
														-->
														<xsl:attribute name="width">300</xsl:attribute>
														<xsl:attribute name="alt"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:attribute>
													</img>
												</xsl:if>
											</strong>										
											<xsl:call-template name="zaznam_modul"/>
										</xsl:otherwise>
									</xsl:choose>
									
									
									
								</td>
								<xsl:if test="count(skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
									<td>
										<xsl:for-each select="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka">
											<xsl:if test="@nazev='id_uzivatel_vlozeno'">
												<xsl:variable name="modul"><xsl:value-of select="ciselnik/@modul"/></xsl:variable>
												<xsl:choose>
													<xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
														<a>
															<xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
															<xsl:choose>
																<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
																<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
															</xsl:choose>
														</a>
													</xsl:when>
													<xsl:otherwise>
														<xsl:choose>
															<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
															<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
														</xsl:choose>
													</xsl:otherwise>
												</xsl:choose>
												<br/>
											</xsl:if>
											<xsl:if test="@nazev='datum_vlozeno'">
												<xsl:value-of select="hodnota"/>
												<br/>
											</xsl:if>
										</xsl:for-each>
									</td>
									<td>
										<xsl:for-each select="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka">
											<xsl:if test="@nazev='id_uzivatel_zmena'">
												<xsl:variable name="modul"><xsl:value-of select="ciselnik/@modul"/></xsl:variable>
												<xsl:choose>
													<xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
														<a>
															<xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
															<xsl:choose>
																<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
																<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
															</xsl:choose>
														</a>
													</xsl:when>
													<xsl:otherwise>
														<xsl:choose>
															<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
															<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
														</xsl:choose>
													</xsl:otherwise>
												</xsl:choose>
												<br/>
											</xsl:if>
											<xsl:if test="@nazev='datum_zmena'">
												<xsl:value-of select="hodnota"/>
												<br/>
											</xsl:if>
										</xsl:for-each>
									</td>
								</xsl:if>
								<xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
									<td>
										<xsl:variable name="id_zaznam"><xsl:value-of select="obecne_informace/id_zaznam"/></xsl:variable>
										<xsl:variable name="nazev_zaznam"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:variable>
										<xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')]">
											<xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>
											<xsl:if test="not(@zapis=1) or (@zapis=1 and $pravo_zapis=1)">
												<a class="button {@nazev}">
													<xsl:if test="@nazev='smazat'">
														<xsl:attribute name="onclick">return smazat_zaznam('<xsl:value-of select="$nazev_modul"/>',<xsl:value-of select="$id_zaznam"/>,'<xsl:value-of select="$nazev_zaznam"/>');</xsl:attribute>
													</xsl:if>
													<xsl:if test="not(@javascript)">
														<xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/<xsl:value-of select="@nazev"/>/</xsl:attribute>
													</xsl:if>
													<xsl:if test="@javascript!=''">
														<xsl:attribute name="href">#</xsl:attribute>
														<xsl:attribute name="onclick">
															<xsl:call-template name="replace-string">
																<xsl:with-param name="text">
																	<xsl:call-template name="replace-string">
																		<xsl:with-param name="text">
																			<xsl:call-template name="replace-string">
																				<xsl:with-param name="text"><xsl:value-of select="@javascript"/></xsl:with-param>
																				<xsl:with-param name="replace">%id_zaznam%</xsl:with-param>
																				<xsl:with-param name="with"><xsl:value-of select="$id_zaznam"/></xsl:with-param>
																			</xsl:call-template>
																		</xsl:with-param>
																		<xsl:with-param name="replace">%nazev_zaznam%</xsl:with-param>
																		<xsl:with-param name="with"><xsl:value-of select="$nazev_zaznam"/></xsl:with-param>
																	</xsl:call-template>
																</xsl:with-param>
																<xsl:with-param name="replace">%modul%</xsl:with-param>
																<xsl:with-param name="with"><xsl:value-of select="$modul"/></xsl:with-param>
															</xsl:call-template>
														</xsl:attribute>
													</xsl:if>
													<xsl:value-of select="key('preklad',@popisek)"/>
												</a>
												<br/>
											</xsl:if>
										</xsl:for-each>
									</td>
								</xsl:if>
							</tr>
						</xsl:for-each>
					</tbody>
				</table>
				<xsl:call-template name="strankovani">
					<xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_<xsl:value-of select="$modul"/></xsl:with-param>
				</xsl:call-template>
			</xsl:when>
		</xsl:choose>
	</xsl:template>
	
	
	<!-- DETAIL ZÁZNAMU -->
	<xsl:template match="modul_data" mode="detail">
		<h2><xsl:value-of select="modul/obecne_informace/nazev_zaznam"/> (ID <xsl:value-of select="modul/obecne_informace/id_zaznam"/>)</h2>
		<p style="align: right">
			<button class="button back" onclick="history.back()"><xsl:value-of select="key('preklad','interface-back')"/></button>
			<xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
				<xsl:variable name="id_zaznam"><xsl:value-of select="modul/obecne_informace/id_zaznam"/></xsl:variable>
				<xsl:variable name="nazev_zaznam"><xsl:value-of select="modul/obecne_informace/nazev_zaznam"/></xsl:variable>
				<xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='') and @nazev!='detail']">
					<xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>
					<xsl:if test="not(@zapis=1) or (@zapis=1 and $pravo_zapis=1)">
						&#160;
						<button type="button" class="button {@nazev}">
							<xsl:variable name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/<xsl:value-of select="@nazev"/>/</xsl:variable>
							<xsl:choose>
								<xsl:when test="@nazev='smazat'">
									<xsl:attribute name="onclick">smazat_zaznam('<xsl:value-of select="$nazev_modul"/>',<xsl:value-of select="$id_zaznam"/>,'<xsl:value-of select="$nazev_zaznam"/>');</xsl:attribute>
								</xsl:when>
								<xsl:when test="not(@javascript)">
									<xsl:attribute name="onclick">window.location.href='<xsl:value-of select="$href"/>';</xsl:attribute>
								</xsl:when>
								<xsl:when test="@javascript!=''">
									<xsl:attribute name="onclick">
										<xsl:call-template name="replace-string">
											<xsl:with-param name="text">
												<xsl:call-template name="replace-string">
													<xsl:with-param name="text">
														<xsl:call-template name="replace-string">
															<xsl:with-param name="text"><xsl:value-of select="@javascript"/></xsl:with-param>
															<xsl:with-param name="replace">%id_zaznam%</xsl:with-param>
															<xsl:with-param name="with"><xsl:value-of select="$id_zaznam"/></xsl:with-param>
														</xsl:call-template>
													</xsl:with-param>
													<xsl:with-param name="replace">%nazev_zaznam%</xsl:with-param>
													<xsl:with-param name="with"><xsl:value-of select="$nazev_zaznam"/></xsl:with-param>
												</xsl:call-template>
											</xsl:with-param>
											<xsl:with-param name="replace">%modul%</xsl:with-param>
											<xsl:with-param name="with"><xsl:value-of select="$modul"/></xsl:with-param>
										</xsl:call-template>
									</xsl:attribute>
								</xsl:when>
							</xsl:choose>
							<xsl:value-of select="key('preklad',@popisek)"/>
						</button>
					</xsl:if>
				</xsl:for-each>
			</xsl:if>
		</p>
		<xsl:for-each select="modul[skupina_seznam/skupina/polozka_seznam/@vyplneno=1]">
			<xsl:call-template name="zaznam_modul">
				<xsl:with-param name="detail"><xsl:value-of select="key('preklad','general-interface-yes')"/></xsl:with-param>
			</xsl:call-template>
		</xsl:for-each>
	</xsl:template>


	<!-- OBSAH ZÁZNAMU -->
	<xsl:template name="zaznam_modul">
		<xsl:param name="detail">ne</xsl:param>
		<xsl:for-each select="skupina_seznam/skupina[(@nazev!='systemove_informace' or $detail='ano') and count(polozka_seznam/polozka/hodnota)&gt;0]">
			<xsl:if test="@seznam=0 or @seznam=1">
				<div class="nadpis_skupiny"><xsl:value-of select="key('preklad',popisek)"/></div>
				<div class="spacer">&#160;</div>
				
				<xsl:for-each select="polozka_seznam[@vyplneno=1 and count(polozka/hodnota)&gt;0]">
					<xsl:if test="position()!=1">
						<div class="oddelovac">&#160;</div>
					</xsl:if>
					<xsl:for-each select="polozka[hodnota!='']">
						<div>
							<div class="nadpis_polozky">
								<xsl:value-of select="key('preklad',popisek)"/>:
							</div>
							<xsl:choose>
								<xsl:when test="@datovy_typ='html'">
									<!--<div class="spacer">&#160;</div>-->
									<div class="hodnota_polozky_cely_radek">
										<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='dlouhy_text'">
									<!--<div class="spacer">&#160;</div>-->
									<div class="hodnota_polozky_cely_radek">
										<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='ciselnik'">
									<div class="hodnota_polozky">
										<xsl:variable name="modul"><xsl:value-of select="ciselnik/@modul"/></xsl:variable>
										<xsl:choose>
											<xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
												<a>
													<xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
													<xsl:choose>
														<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
														<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
													</xsl:choose>
												</a>
											</xsl:when>
											<xsl:otherwise>
												<xsl:choose>
													<xsl:when test="ciselnik/@preklad=1"><xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/></xsl:when>
													<xsl:otherwise><xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/></xsl:otherwise>
												</xsl:choose>
											</xsl:otherwise>
										</xsl:choose>
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='formular'">
									<div class="hodnota_polozky">
										<xsl:value-of select="hodnota/popisek" disable-output-escaping="yes"/>
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='soubor'">
									<div class="hodnota_polozky">
										<a onclick="window.open(this.href);return false;">
											<xsl:choose>
												<xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
													<xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="hodnota/filename"/></xsl:attribute>
												</xsl:when>
												<xsl:otherwise>
													<xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="hodnota/filename"/></xsl:attribute>
												</xsl:otherwise>
											</xsl:choose>
											<xsl:attribute name="class">
												<xsl:call-template name="class_ico">
													<xsl:with-param name="filename"><xsl:value-of select="hodnota/filename"/></xsl:with-param>
												</xsl:call-template>
											</xsl:attribute>
											<xsl:value-of select="hodnota/filename"/>
										</a> [<xsl:value-of select="hodnota/filesize"/>]
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='logicky_stav'">
									<div class="hodnota_polozky">
										<xsl:choose>
											<xsl:when test="hodnota=1"><xsl:value-of select="key('preklad','general-interface-yes')"/></xsl:when>
											<xsl:when test="hodnota=0"><xsl:value-of select="key('preklad','interface-no')"/></xsl:when>
											<xsl:otherwise><xsl:value-of select="key('preklad','interface-nondeterminate')"/></xsl:otherwise>
										</xsl:choose>
									</div>
								</xsl:when>
								<xsl:when test="@datovy_typ='e_mail'">
									<div class="hodnota_polozky">
										<xsl:if test="hodnota!=''">
											<a><xsl:attribute name="href">mailto:<xsl:value-of select="hodnota"/></xsl:attribute><xsl:value-of select="hodnota"/></a>
										</xsl:if>
									</div>
								</xsl:when>
								<xsl:otherwise>
									<div class="hodnota_polozky">
										<xsl:value-of select="hodnota" disable-output-escaping="yes"/>
									</div>
								</xsl:otherwise>
							</xsl:choose>
						</div>
						<div class="spacer">&#160;</div>
					</xsl:for-each>
				</xsl:for-each>
				
				<div class="spacer">&#160;</div>
			</xsl:if>
		</xsl:for-each>
	</xsl:template>
	
	<!-- EDITAČNÍ ROZHRANÍ - JAVASCRIPT -->
	<xsl:template match="modul_data" mode="editace_javascript">
		<xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
			function inicialiaze_formulare()
			{
                                $(document).ready(function() {
                                    $(".jq-calendar").live('focus',function(){
                                        $(this).datepicker({dateFormat: 'dd.mm.yy', firstDay: 1,
                                        dayNamesShort:['Ne', 'Po', 'Út', 'St', 'Čt', 'Pá', 'So'],
                                        dayNamesMin:['Ne', 'Po', 'Út', 'St', 'Čt', 'Pá', 'So'],
                                        dayNames:['Neděle', 'Ponděli', 'Úterý', 'Středa','Čtvrtek', 'Pátek', 'Sobota'],
                                        monthNamesShort:['Led', 'Úno', 'Bře', 'Dub', 'Kvě', 'Čer','Čec', 'Srp', 'Zář', 'Říj', 'Lis', 'Pro'],
                                        monthNames:['Leden', 'Únor', 'Březen', 'Duben', 'Květen', 'Červen', 'Červenec','Srpen', 'Září', 'Říjen', 'Listopad', 'Prosinec']
                                      });
                                });
                        });
				
				<!-- ovladani html editoru -->
				<xsl:if test="count(modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='html' and @editovatelne=1])&gt;0">
					<xsl:for-each select="modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='html' and @editovatelne='1']">
						<xsl:variable name="skupina"><xsl:value-of select="../../@nazev"/></xsl:variable>
						<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
						<xsl:choose>
							<xsl:when test="../../@seznam='1'">
								zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/>');
							</xsl:when>
							<xsl:otherwise>
								zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>');
							</xsl:otherwise>
						</xsl:choose>
					</xsl:for-each>
				</xsl:if>
				
				<!-- upload souboru -->
				<xsl:if test="count(modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='soubor' and @editovatelne=1])&gt;0">
					$(document).ready(function() {
					<xsl:for-each select="modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='soubor' and @editovatelne=1]">
						<xsl:variable name="skupina"><xsl:value-of select="../../@nazev"/></xsl:variable>
						<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
						<xsl:variable name="id_polozka"><xsl:choose>
							<xsl:when test="../../@seznam='1'"><xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/></xsl:when>
							<xsl:otherwise><xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/></xsl:otherwise>
						</xsl:choose></xsl:variable>
						<xsl:variable name="multiple"><xsl:choose>
							<xsl:when test="../../@seznam=1">true</xsl:when>
							<xsl:otherwise>false</xsl:otherwise>
						</xsl:choose></xsl:variable>
						zaregistrujUploadify('<xsl:value-of select="hodnota/id_soubor"/>','<xsl:value-of select="$id_polozka"/>','<xsl:choose><xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">obrazek</xsl:when><xsl:otherwise>soubor</xsl:otherwise></xsl:choose>', <xsl:value-of select="$multiple"/>);
					</xsl:for-each>
					});
				</xsl:if>
				
				<!-- podformuláře -->
				<xsl:for-each select="modul/skupina_seznam/skupina[@seznam=1]">
					indexSkupina["<xsl:value-of select="@nazev"/>"] = <xsl:value-of select="count(polozka_seznam[@vyplneno=1])"/>;
				</xsl:for-each>
				
				<xsl:for-each select="modul/skupina_seznam/skupina[@seznam=1 and polozka_seznam/@vyplneno=0 and polozka_seznam/polozka/@editovatelne=1]">
					<xsl:for-each select="polozka_seznam[@vyplneno=0]">
					polozkaPodformular["<xsl:value-of select="../@nazev"/>"] = '<xsl:call-template name="editacni_rozhrani_polozka"><xsl:with-param name="skupina"><xsl:value-of select="../@nazev"/></xsl:with-param><xsl:with-param name="id_zaznam_skupina">%id_zaznam_skupina%</xsl:with-param><xsl:with-param name="index">%index%</xsl:with-param><xsl:with-param name="je_seznam">1</xsl:with-param></xsl:call-template>';
					</xsl:for-each>
					zasobnikEditor["<xsl:value-of select="@nazev"/>"] = Array();
					zasobnikSoubor["<xsl:value-of select="@nazev"/>"] = Array();
					zasobnikObrazek["<xsl:value-of select="@nazev"/>"] = Array();
					<xsl:for-each select="polozka_seznam[@vyplneno=0]/polozka[@editovatelne=1]">
						<xsl:choose>
							<xsl:when test="@datovy_typ='html'">
							zasobnikEditor["<xsl:value-of select="../../@nazev"/>"][zasobnikEditor.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
							<xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam)&gt;0">
							zasobnikObrazek["<xsl:value-of select="../../@nazev"/>"][zasobnikObrazek.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
							<xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam)=0">
							zasobnikSoubor["<xsl:value-of select="../../@nazev"/>"][zasobnikSoubor.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
						</xsl:choose>
					</xsl:for-each>
				</xsl:for-each>
				}
		<xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
	</xsl:template>
	
	<xsl:template match="modul" mode="editace_javascript">
		<xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
			function inicialiaze_formulare()
			{
                                $(document).ready(function() {
                                    $(".jq-calendar").live('focus',function(){
                                        $(this).datepicker({
                                            dateFormat: 'dd.mm.yy', firstDay: 1,dayNamesShort:['Ne', 'Po', 'Út', 'St', 'Čt', 'Pá', 'So'],
                                            dayNamesMin:['Ne', 'Po', 'Út', 'St', 'Čt', 'Pá', 'So'],
                                            dayNames:['Neděle', 'Ponděli', 'Úterý', 'Středa','Čtvrtek', 'Pátek', 'Sobota'],
                                            monthNamesShort:['Led', 'Úno', 'Bře', 'Dub', 'Kvě', 'Čer','Čec', 'Srp', 'Zář', 'Říj', 'Lis', 'Pro'],
                                            monthNames:['Leden', 'Únor', 'Březen', 'Duben', 'Květen', 'Červen', 'Červenec','Srpen', 'Září', 'Říjen', 'Listopad', 'Prosinec']
                                        });
                                    });
                                });
				
				
				<!-- ovladani html editoru -->
				<xsl:if test="count(skupina_seznam/skupina[@seznam=0]/polozka_seznam/polozka[@datovy_typ='html' and @editovatelne=1])&gt;0">
					<xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='html' and @editovatelne='1']">
						<xsl:variable name="skupina"><xsl:value-of select="../../@nazev"/></xsl:variable>
						<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
						zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>');
					</xsl:for-each>
				</xsl:if>
				
				<!-- upload souboru -->
				<xsl:if test="count(skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='soubor' and @editovatelne=1])&gt;0">
					$(document).ready(function() {
					<xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='soubor' and @editovatelne=1]">
						<xsl:variable name="skupina"><xsl:value-of select="../../@nazev"/></xsl:variable>
						<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
						<xsl:variable name="id_polozka"><xsl:choose>
							<xsl:when test="../../@seznam='1'"><xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/></xsl:when>
							<xsl:otherwise><xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/></xsl:otherwise>
						</xsl:choose></xsl:variable>
						<xsl:variable name="multiple"><xsl:choose>
							<xsl:when test="../../@seznam=1">true</xsl:when>
							<xsl:otherwise>false</xsl:otherwise>
						</xsl:choose></xsl:variable>
						zaregistrujUploadify('<xsl:value-of select="hodnota/id_soubor"/>','<xsl:value-of select="$id_polozka"/>','<xsl:choose><xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">obrazek</xsl:when><xsl:otherwise>soubor</xsl:otherwise></xsl:choose>', <xsl:value-of select="$multiple"/>);
					</xsl:for-each>
					});
				</xsl:if>
				
				<!-- podformuláře -->
				<xsl:for-each select="skupina_seznam/skupina[@seznam=1]">
					indexSkupina["<xsl:value-of select="@nazev"/>"] = 0;
				</xsl:for-each>
				
				<xsl:for-each select="skupina_seznam/skupina[@seznam=1 and polozka_seznam/polozka/@editovatelne=1]">
					<xsl:for-each select="polozka_seznam">
					polozkaPodformular["<xsl:value-of select="../@nazev"/>"] = '<xsl:call-template name="editacni_rozhrani_polozka"><xsl:with-param name="skupina"><xsl:value-of select="../@nazev"/></xsl:with-param><xsl:with-param name="id_zaznam_skupina">%id_zaznam_skupina%</xsl:with-param><xsl:with-param name="index">%index%</xsl:with-param><xsl:with-param name="je_seznam">1</xsl:with-param></xsl:call-template>';
					</xsl:for-each>
					zasobnikEditor["<xsl:value-of select="@nazev"/>"] = Array();
					zasobnikSoubor["<xsl:value-of select="@nazev"/>"] = Array();
					zasobnikObrazek["<xsl:value-of select="@nazev"/>"] = Array();
					<xsl:for-each select="polozka_seznam/polozka[@editovatelne=1]">
						<xsl:choose>
							<xsl:when test="@datovy_typ='html'">
							zasobnikEditor["<xsl:value-of select="../../@nazev"/>"][zasobnikEditor.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
							<xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
							zasobnikObrazek["<xsl:value-of select="../../@nazev"/>"][zasobnikObrazek.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
							<xsl:when test="@datovy_typ='soubor'">
							zasobnikSoubor["<xsl:value-of select="../../@nazev"/>"][zasobnikSoubor.length] = "<xsl:value-of select="@nazev"/>";
							</xsl:when>
						</xsl:choose>
					</xsl:for-each>
				</xsl:for-each>
			}
		<xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
	</xsl:template>
	
	
	<!-- EDITAČNÍ ROZHRANÍ - EDITACE -->
	<xsl:template match="modul_data" mode="editace">
		<h2><xsl:value-of select="key('preklad','general-interface-post-id')"/>&#160;<xsl:value-of select="modul/obecne_informace/id_zaznam"/> - <xsl:value-of select="modul/obecne_informace/nazev_zaznam"/></h2>
		<form enctype="multipart/form-data" method="post" id="editacni_formular" onsubmit="return edituj_zaznam();">
			<xsl:attribute name="action">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/aktualizovat/</xsl:attribute>
			<div>
				<button type="submit" class="button ok">
					<xsl:value-of select="key('preklad','interface-ok')"/>
				</button>
				&#160;
				<button type="button" class="button use">
					<xsl:attribute name="onclick"><xsl:text>this.form.action+='?redir='+location.href; edituj_zaznam(); document.getElementById('editacni_formular').submit();</xsl:text></xsl:attribute>
					<xsl:value-of select="key('preklad','interface-apply')"/>
				</button>
				&#160;
				<button type="button" class="button cancel">
					<xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
					<xsl:value-of select="key('preklad','interface-storno')"/>
				</button>
			</div>
			
			<xsl:for-each select="modul/skupina_seznam/skupina">
				<fieldset class="ui-widget-content">
					<xsl:attribute name="id">skupina__<xsl:value-of select="@nazev"/></xsl:attribute>
					<legend class="ui-widget-header"><xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/></legend>
					<xsl:variable name="skupina"><xsl:value-of select="@nazev"/></xsl:variable>
					<xsl:variable name="popisek"><xsl:value-of select="key('preklad',@popisek)"/></xsl:variable>
					<xsl:variable name="je_seznam"><xsl:value-of select="@seznam"/></xsl:variable>
					
					<xsl:choose>
						<xsl:when test="$je_seznam=1">
							<a href="#" onclick="vlozSkupinu('{$skupina}'); return false;"><xsl:value-of select="key('preklad','interface-add-post')"/></a>
							<div class="oddelovac">&#160;</div>
							<div class="spacer">&#160;</div>
							<xsl:for-each select="polozka_seznam[@vyplneno=1]">
								<div class="spacer">&#160;</div>
								<div>
									<xsl:attribute name="id">polozka_skupina_<xsl:value-of select="../@nazev"/>_index_<xsl:value-of select="position()"/></xsl:attribute>
									<xsl:if test="polozka/@editovatelne=1">
										<div class="zarovnani_vpravo">
											<a href="#">
												<xsl:attribute name="onclick">odeberSkupinu('<xsl:value-of select="../@nazev"/>','polozka_skupina_<xsl:value-of select="../@nazev"/>_index_<xsl:value-of select="position()"/>'); return false;</xsl:attribute>
												<xsl:value-of select="key('preklad','interface-remove-post')"/>
											</a>
										</div>
									</xsl:if>
									<xsl:call-template name="editacni_rozhrani_polozka">
										<xsl:with-param name="skupina"><xsl:value-of select="$skupina"/></xsl:with-param>
										<xsl:with-param name="id_sloupec"><xsl:value-of select="$id_sloupec"/></xsl:with-param>
										<xsl:with-param name="id_zaznam_skupina"><xsl:value-of select="@id_zaznam"/></xsl:with-param>
										<xsl:with-param name="index"><xsl:value-of select="position()"/></xsl:with-param>
										<xsl:with-param name="je_seznam"><xsl:value-of select="$je_seznam"/></xsl:with-param>
									</xsl:call-template>
									<div class="oddelovac">&#160;</div>
								</div>
							</xsl:for-each>
						</xsl:when>
						<xsl:otherwise>
							<xsl:for-each select="polozka_seznam[@vyplneno=1]">
								<xsl:call-template name="editacni_rozhrani_polozka">
									<xsl:with-param name="skupina"><xsl:value-of select="$skupina"/></xsl:with-param>
									<xsl:with-param name="id_sloupec"><xsl:value-of select="$id_sloupec"/></xsl:with-param>
									<xsl:with-param name="je_seznam"><xsl:value-of select="$je_seznam"/></xsl:with-param>
								</xsl:call-template>
							</xsl:for-each>
						</xsl:otherwise>
					</xsl:choose>
				</fieldset>
			</xsl:for-each>
			<div class="tlacitka">
				<button type="submit" class="button ok">
					<xsl:value-of select="key('preklad','interface-ok')"/>
				</button>
				&#160;
				<button type="button" class="button use">
					<xsl:attribute name="onclick"><xsl:text>this.form.action+='?redir='+location.href; edituj_zaznam(); document.getElementById('editacni_formular').submit();</xsl:text></xsl:attribute>
					<xsl:value-of select="key('preklad','interface-apply')"/>
				</button>
				&#160;
				<button type="button" class="button cancel">
					<xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
					<xsl:value-of select="key('preklad','interface-storno')"/>
				</button>
			</div>
		</form>
	</xsl:template>
	

	<!-- EDITAČNÍ ROZHRANÍ - VKLADANI -->
	<xsl:template match="modul" mode="editace">
		<h2><xsl:value-of select="key('preklad','general-new-post')"/></h2>
		<form enctype="multipart/form-data" method="post" id="editacni_formular" onsubmit="return edituj_zaznam();">
			<xsl:attribute name="action">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/vlozit/</xsl:attribute>
			
			<div>
				<button type="submit" class="button ok">
					<xsl:value-of select="key('preklad','interface-ok')"/>
				</button>
				&#160;
				<button type="button" class="button cancel">
					<xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
					<xsl:value-of select="key('preklad','interface-storno')"/>
				</button>
			</div>
			
			<xsl:for-each select="skupina_seznam/skupina[polozka_seznam/polozka/@editovatelne=1]">
				<fieldset class="ui-widget-content">
					<xsl:attribute name="id">skupina__<xsl:value-of select="@nazev"/></xsl:attribute>
					<legend class="ui-widget-header"><xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/></legend>
					<xsl:variable name="skupina"><xsl:value-of select="@nazev"/></xsl:variable>
					<xsl:variable name="je_seznam"><xsl:value-of select="@seznam"/></xsl:variable>
					<xsl:if test="$je_seznam=1">
						<a href="#" onclick="vlozSkupinu('{$skupina}'); return false;"><xsl:value-of select="key('preklad','interface-add-post')"/></a>
						<div class="oddelovac">&#160;</div>
						<div class="spacer">&#160;</div>
					</xsl:if>
					<xsl:if test="$je_seznam=0">
						<xsl:for-each select="polozka_seznam[polozka/@editovatelne=1]">
							<xsl:call-template name="editacni_rozhrani_polozka">
								<xsl:with-param name="skupina"><xsl:value-of select="$skupina"/></xsl:with-param>
								<xsl:with-param name="id_sloupec"><xsl:value-of select="$id_sloupec"/></xsl:with-param>
								<xsl:with-param name="je_seznam"><xsl:value-of select="$je_seznam"/></xsl:with-param>
							</xsl:call-template>
						</xsl:for-each>
					</xsl:if>
				</fieldset>
			</xsl:for-each>
			<div class="tlacitka">
				<button type="submit" class="button ok">
					<xsl:value-of select="key('preklad','interface-ok')"/>
				</button>
				&#160;
				<button type="button" class="button cancel">
					<xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
					<xsl:value-of select="key('preklad','interface-storno')"/>
				</button>
			</div>
		</form>
		<xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>inicialiaze_formulare();<xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
	</xsl:template>
	
	
	<!-- POLOZKA EDITACNIHO ROZHRANI -->
	<xsl:template name="editacni_rozhrani_polozka">
		<xsl:param name="skupina"/>
		<xsl:param name="id_sloupec"/>
		<xsl:param name="index"/>
		<xsl:param name="je_seznam">0</xsl:param>
		<xsl:param name="id_zaznam_skupina"/>
		
		<xsl:variable name="index_nazev_polozka"><xsl:choose>
			<xsl:when test="$je_seznam=1">[<xsl:value-of select="$index"/>]</xsl:when>
			<xsl:otherwise></xsl:otherwise>
		</xsl:choose></xsl:variable>
		
		<input type="hidden">
			<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[id]</xsl:attribute>
			<xsl:attribute name="value"><xsl:value-of select="$id_zaznam_skupina"/></xsl:attribute>
		</input>
		<xsl:for-each select="polozka">
			<xsl:variable name="polozka"><xsl:value-of select="@nazev"/></xsl:variable>
			<xsl:variable name="id_polozka">
				<xsl:choose>
					<xsl:when test="$je_seznam=1"><xsl:value-of select="$skupina"/>__<xsl:value-of select="$id_zaznam_skupina"/>__<xsl:value-of select="$polozka"/></xsl:when>
					<xsl:otherwise><xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/></xsl:otherwise>
				</xsl:choose>
			</xsl:variable>
			<div>
				<xsl:attribute name="id"><xsl:value-of select="$skupina"/>__<xsl:value-of select="$id_zaznam_skupina"/></xsl:attribute>
				<xsl:if test="popisek!=''">
					<div class="polozka_popisek">
						<label>
							<xsl:if test="@povinne=1">
								<xsl:attribute name="class">required</xsl:attribute>
							</xsl:if>
							<xsl:attribute name="for"><xsl:value-of select="$id_polozka"/></xsl:attribute>
							<xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
						</label>
					</div>
				</xsl:if>
                                <xsl:if test="@datovy_typ='html'"><div class="spacer">&#160;</div></xsl:if>
				<div class="polozka_hodnota" id="{$id_polozka}_obal">
                                    <!--<xsl:if test="@datovy_typ='html'">
                                        <xsl:attribute name="style">margin-left:0px;</xsl:attribute>
                                    </xsl:if>-->
					<xsl:choose>
						<xsl:when test="@editovatelne!=1">
							<span>
								<xsl:choose>
									<xsl:when test="@datovy_typ='soubor'">
										<xsl:variable name="velikost"><xsl:value-of select="hodnota/velikost"/></xsl:variable>
										<xsl:variable name="filename"><xsl:value-of select="hodnota/filename"/></xsl:variable>
										<xsl:variable name="filesize"><xsl:value-of select="hodnota/filesize"/></xsl:variable>
										<a onclick="window.open(this.href);return false;">
											<xsl:choose>
												<xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
													<xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="$filename"/></xsl:attribute>
												</xsl:when>
												<xsl:otherwise>
													<xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="$filename"/></xsl:attribute>
												</xsl:otherwise>
											</xsl:choose>
											<xsl:attribute name="class">soubor_odkaz <xsl:call-template name="class_ico"><xsl:with-param name="filename"><xsl:value-of select="$filename"/></xsl:with-param></xsl:call-template></xsl:attribute>
											<xsl:value-of select="$filename"/>
										</a> [<span class="soubor_velikost"><xsl:value-of select="$filesize"/></span>]<br/><xsl:if test="$filename!=''"><img src="/upload/obrazek/nahled/{$filename}" height="100" /></xsl:if>
									</xsl:when>
									<xsl:when test="@datovy_typ='ciselnik'">
										<xsl:variable name="hodnota"><xsl:value-of select="hodnota/id"/></xsl:variable>
										<xsl:variable name="preklad"><xsl:value-of select="ciselnik/@preklad"/></xsl:variable>
										<xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
											<xsl:if test="id_polozka=$hodnota">
												<xsl:choose>
													<xsl:when test="$preklad=1"><xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/></xsl:when>
													<xsl:otherwise><xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/></xsl:otherwise>
												</xsl:choose>
											</xsl:if>
										</xsl:for-each>
									</xsl:when>
									<xsl:when test="@datovy_typ='formular'">
										<xsl:variable name="hodnota"><xsl:value-of select="hodnota/id"/></xsl:variable>
										<xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
											<xsl:if test="id_polozka=$hodnota">
												<xsl:choose>
													<xsl:when test="@preklad=1"><xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/></xsl:when>
													<xsl:otherwise><xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/></xsl:otherwise>
												</xsl:choose>
											</xsl:if>
										</xsl:for-each>
									</xsl:when>
									<xsl:when test="@datovy_typ='logicky_stav'">
										<xsl:choose>
		          							<xsl:when test="hodnota=1"><xsl:value-of select="key('preklad','general-yes')" disable-output-escaping="yes"/></xsl:when>
											<xsl:otherwise><xsl:value-of select="key('preklad','general-no')" disable-output-escaping="yes"/></xsl:otherwise>
                                        </xsl:choose>
									</xsl:when>
									<xsl:when test="@datovy_typ='hidden'"></xsl:when>
									<xsl:otherwise>
										<xsl:value-of select="hodnota"/>
									</xsl:otherwise>
								</xsl:choose>
							</span>
						</xsl:when>
						<xsl:when test="@datovy_typ='dlouhy_text'">
							<xsl:attribute name="class">polozka_hodnota cely_radek</xsl:attribute>
							<textarea>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka" disable-output-escaping="yes"/></xsl:attribute>
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="cols">40</xsl:attribute>
								<xsl:attribute name="rows">3</xsl:attribute>
								<xsl:value-of select="hodnota"/>
							</textarea>
						</xsl:when>
						<xsl:when test="@datovy_typ='html'">
							<input type="hidden">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
							</input>
                                                        <div>
                                                            <textarea id="{$id_polozka}_editor" class="tinyMCE" width="80%">
                                                              <xsl:value-of select="hodnota"/> 
                                                            </textarea>
                                                        </div>
							<!--
                                                        <object type="application/x-xstandard" width="100%" height="550">
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/>_editor</xsl:attribute>
								<param name="Value"><xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute></param>
								<param name="Lang"><xsl:attribute name="value"><xsl:value-of select="$lang"/></xsl:attribute></param>
								<param name="IndentOutput" value="yes"/>
								<param name="EnablePasteMarkup" value="yes"/>
								<param name="Base"><xsl:attribute name="value"><xsl:value-of select="$base"/></xsl:attribute></param>
								<param name="CSS"><xsl:attribute name="value"><xsl:value-of select="$base"/>css/admin-xstandard.css</xsl:attribute></param>
								<param name="PreviewXSLT"><xsl:attribute name="value"><xsl:value-of select="$base"/>xstandard/preview.xsl</xsl:attribute></param>
								<param name="Styles"><xsl:attribute name="value"><xsl:value-of select="$base"/>xstandard/styles-<xsl:value-of select="$lang"/>.xml</xsl:attribute></param>
								<param name="Buttons"><xsl:attribute name="value"><xsl:value-of select="$base"/>xstandard/buttons-<xsl:value-of select="$lang"/>.xml</xsl:attribute></param>
								<param name="Screenreader"><xsl:attribute name="value"><xsl:value-of select="$base"/>xstandard/screenreader-<xsl:value-of select="$lang"/>.xml</xsl:attribute></param>
								<param name="Localization"><xsl:attribute name="value"><xsl:value-of select="$base"/>xstandard/localization-<xsl:value-of select="$lang"/>.xml</xsl:attribute></param>
								<param name="EnableCache" value="no"/>
								<param name="ToolbarWysiwyg" value="undo,|,copy,paste,cut,|,strong,em,strikethrough,sup,sub,|,image,hyperlink,line,copyright,registered-trade-mark,,trade-mark,euro,|,align-left,align-center,align-right,blockquote,undo-blockquote,indent,|,ordered-list,unordered-list,indent,data-table,draw-data-table,|,wysiwyg,expand" />
								<span class="message"><xsl:value-of select="key('preklad','interface-you-havent-xstandart')" disable-output-escaping="yes"/></span>
							</object>
                                                        -->
						</xsl:when>
						<xsl:when test="@datovy_typ='kratky_text'">
							<input type="text" class="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">50</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='e_mail'">
							<input type="text" class="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">50</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='telefon'">
							<input type="text" class="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">50</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='datum'">
							<input type="text">
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">10</xsl:attribute>
								<xsl:attribute name="class">jq-calendar</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='cele_cislo'">
							<input type="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">10</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='desetinne_cislo'">
							<input type="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">10</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="@datovy_typ='hidden'">
							<input type="hidden">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">50</xsl:attribute>
							</input>
							<!--<span><xsl:value-of select="hodnota"/></span>-->
						</xsl:when>
						<xsl:when test="@datovy_typ='soubor'">
							<xsl:variable name="velikost"><xsl:value-of select="hodnota/velikost"/></xsl:variable>
							<xsl:variable name="filename"><xsl:value-of select="hodnota/filename"/></xsl:variable>
							<xsl:variable name="filesize"><xsl:value-of select="hodnota/filesize"/></xsl:variable>
							<div>
								<input type="hidden">
									<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][id_soubor]</xsl:attribute>
									<xsl:attribute name="value"><xsl:value-of select="hodnota/id_soubor"/></xsl:attribute>
								</input>
								<input type="hidden">
									<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][filename]</xsl:attribute>
									<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/>__filename</xsl:attribute>
									<xsl:attribute name="value"><xsl:value-of select="hodnota/filename"/></xsl:attribute>
								</input>
								<input type="file" class="text">
									<xsl:attribute name="name"><xsl:value-of select="$skupina"/><xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
									<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
									<xsl:attribute name="size">20</xsl:attribute>
								</input>
							</div>
							<xsl:if test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
								<div><xsl:value-of select="key('preklad','interface-image-size')"/>:<select>
										<xsl:attribute name="id"><xsl:choose>
											<xsl:when test="$index_nazev_polozka!=''"><xsl:value-of select="$skupina"/>__<xsl:value-of select="$index_nazev_polozka"/>__<xsl:value-of select="$polozka"/></xsl:when>
											<xsl:otherwise><xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/></xsl:otherwise>
										</xsl:choose>__velikost</xsl:attribute>
										<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][velikost]</xsl:attribute>
										<xsl:for-each select="velikost_obrazek_seznam/velikost_obrazek">
											<option>
												<xsl:attribute name="value"><xsl:value-of select="@nazev"/></xsl:attribute>
												<xsl:if test="@nazev=$velikost">
													<xsl:attribute name="selected">selected</xsl:attribute>
												</xsl:if>
												<xsl:value-of select="key('preklad',@popisek)"/>
											</option>
										</xsl:for-each>
									</select>
								</div>
							</xsl:if>
							<div id="{$id_polozka}__odkaz_na_soubor">
								<xsl:if test="string-length($filename)=0">
									<xsl:attribute name="style">display: none;</xsl:attribute>
								</xsl:if>
								<input type="checkbox">
									<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][smazat]</xsl:attribute>
									<xsl:attribute name="value">1</xsl:attribute>
									<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/>_smazat</xsl:attribute>
								</input>
								<label>
									<xsl:attribute name="for"><xsl:value-of select="$id_polozka"/>_smazat</xsl:attribute>
									<xsl:value-of select="key('preklad','general-delete-small')" disable-output-escaping="yes"/>
								</label>&#160;<a onclick="window.open(this.href);return false;">
									<xsl:choose>
										<xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
											<xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="$filename"/></xsl:attribute>
										</xsl:when>
										<xsl:otherwise>
											<xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="$filename"/></xsl:attribute>
										</xsl:otherwise>
									</xsl:choose>
									<xsl:attribute name="class">soubor_odkaz <xsl:call-template name="class_ico"><xsl:with-param name="filename"><xsl:value-of select="$filename"/></xsl:with-param></xsl:call-template></xsl:attribute>
									<xsl:value-of select="$filename"/>
								</a> [<span class="soubor_velikost"><xsl:value-of select="$filesize"/></span>]<br/><xsl:if test="$filename!=''"><img src="/upload/obrazek/nahled/{$filename}" height="100" /></xsl:if>
							</div>
						</xsl:when>
						<xsl:when test="@datovy_typ='heslo'">
							<input type="password" class="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">20</xsl:attribute>
							</input>
						</xsl:when>
						<xsl:when test="(@datovy_typ='ciselnik')">
							<div>
								<xsl:variable name="hodnota"><xsl:value-of select="hodnota/id"/></xsl:variable>
								<xsl:variable name="preklad"><xsl:value-of select="ciselnik/@preklad"/></xsl:variable>
								<select>
									<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
									<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
									<xsl:if test="@povinne='0'">
										<option value="" style="font-style: italic;">-- <xsl:value-of select="key('preklad','interface-blank')" disable-output-escaping="yes"/> --</option>
									</xsl:if>
									<xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
										<option>
											<xsl:attribute name="value"><xsl:value-of select="id_polozka"/></xsl:attribute>
											<xsl:if test="id_polozka=$hodnota">
												<xsl:attribute name="selected">selected</xsl:attribute>
											</xsl:if>
											<xsl:choose>
												<xsl:when test="$preklad=1"><xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/></xsl:when>
												<xsl:otherwise><xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/></xsl:otherwise>
											</xsl:choose>
										</option>
									</xsl:for-each>
								</select>
							</div>
						</xsl:when>
						<xsl:when test="(@datovy_typ='formular')">
							<div>
								<xsl:variable name="hodnota"><xsl:value-of select="hodnota/id"/></xsl:variable>
								<select>
									<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
									<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
									<xsl:if test="@povinne='0'">
										<option value="" style="font-style: italic;">-- <xsl:value-of select="key('preklad','interface-blank')" disable-output-escaping="yes"/> --</option>
									</xsl:if>
									<xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
										<option>
											<xsl:attribute name="value"><xsl:value-of select="id_polozka"/></xsl:attribute>
											<xsl:if test="id_polozka=$hodnota">
												<xsl:attribute name="selected">selected</xsl:attribute>
											</xsl:if>
											<xsl:choose>
												<xsl:when test="@preklad=1"><xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/></xsl:when>
												<xsl:otherwise><xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/></xsl:otherwise>
											</xsl:choose>
										</option>
									</xsl:for-each>
								</select>
							</div>
						</xsl:when>
						<xsl:when test="@datovy_typ='logicky_stav'">
							<input type="checkbox">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value">1</xsl:attribute>
								<xsl:if test="hodnota=1">
									<xsl:attribute name="checked">checked</xsl:attribute>
								</xsl:if>
							</input>
						</xsl:when>
						<xsl:otherwise>
							<input type="text" class="text">
								<xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
								<xsl:attribute name="id"><xsl:value-of select="$id_polozka"/></xsl:attribute>
								<xsl:attribute name="value"><xsl:value-of select="hodnota"/></xsl:attribute>
								<xsl:attribute name="size">50</xsl:attribute>
							</input>
						</xsl:otherwise>
					</xsl:choose>
				</div>
			</div>
			<div class="spacer"><xsl:text disable-output-escaping="yes">&amp;nbsp;</xsl:text></div>
		</xsl:for-each>
	</xsl:template>
	
	<!-- OSETRENI VYJIMKY -->
	<xsl:template match="chyba">
		<div class="polozka_chyba">
			<xsl:if test="zprava!=''">
				<p class="ui-state-highlight" style="padding:10px;">
					<strong>
						<xsl:call-template name="nl2br">
							<xsl:with-param name="input"><xsl:value-of select="zprava" disable-output-escaping="yes"/></xsl:with-param>
						</xsl:call-template>
					</strong>
				</p>
			</xsl:if>
			<div style="display: none;" id="{generate-id()}">
				<xsl:if test="code&gt;0">
					<p>
						<strong><xsl:value-of select="key('preklad','general-interface-number-of-error')" disable-output-escaping="yes"/>:</strong>&#160;<xsl:value-of select="code"/>
					</p>
				</xsl:if>
				<xsl:if test="soubor!=''">
					<p>
						<strong><xsl:value-of select="key('preklad','interface-file')" disable-output-escaping="yes"/>:</strong>&#160;<xsl:value-of select="soubor"/>
					</p>
				</xsl:if>
				<xsl:if test="radka!=''">
					<p>
						<strong><xsl:value-of select="key('preklad','interface-row')" disable-output-escaping="yes"/>:</strong>&#160;<xsl:value-of select="radka"/>
					</p>
				</xsl:if>
				<xsl:if test="zprava!=''">
					<p>
						<strong><xsl:value-of select="key('preklad','interface-trace')" disable-output-escaping="yes"/>:</strong><br/>
						<xsl:call-template name="nl2br">
							<xsl:with-param name="input"><xsl:value-of select="trace"/></xsl:with-param>
						</xsl:call-template>
					</p>
				</xsl:if>
			</div>
			<!--<xsl:if test="code!=401">-->
				<div>
					<button type="button" class="button back" onclick="history.back(); this.disabled = true;  return true;"><xsl:value-of select="key('preklad','interface-back')" disable-output-escaping="yes"/></button>
					<button type="button" class="button refresh" onclick="location.reload(); this.disabled = true; return true;"><xsl:value-of select="key('preklad','interface-refresh')" disable-output-escaping="yes"/></button>
					<!--<button type="button" class="button show" onclick="zobrazitSkrytElement('{generate-id()}');return true;"><xsl:value-of select="key('preklad','interface-show-hidden-details')" disable-output-escaping="yes"/></button>-->
				</div>
			<!--</xsl:if>-->
		</div>
		<xsl:if test="code=401">
			<xsl:call-template name="prihlaseni">
				<xsl:with-param name="status_code"><xsl:value-of select="code"/></xsl:with-param>
			</xsl:call-template>
		</xsl:if>
	</xsl:template>
	<xsl:template name="zmena_hesla">
		<h1><xsl:value-of select="key('preklad','interface-change-of-password')"/></h1>
		<xsl:choose>
			<xsl:when test="//root/parametr_seznam/zmenaHeslaUspesna=1">
				<p>
					<xsl:value-of select="key('preklad','interface-password-change-success')"/>
				</p>
			</xsl:when>
			<xsl:otherwise>
				<xsl:value-of select="key('preklad','interface-password-change-description')" disable-output-escaping="yes"/>
				<form action="{$link_zmena_hesla}" method="post" enctype="multipart/form-data" onsubmit="return provedZmenuHesla();">
					<input type="hidden" name="authZmenaHesla" value="1"/>
					<fieldset>
						<legend><xsl:value-of select="key('preklad','interface-change-of-password')"/></legend>
						<div>
							<div class="polozka_popisek">
								<label for="authHeslo_stare" class="required"><xsl:value-of select="key('preklad','interface-current-password')"/></label>
							</div>
							<div class="polozka_hodnota">
								<input type="password" name="authHeslo_stare" id="authHeslo_stare" value="" size="20" />
							</div>
						</div>
						<div>
							<div class="polozka_popisek">
								<label for="authHeslo_nove1" class="required"><xsl:value-of select="key('preklad','interface-new-password')"/></label>
							</div>
							<div class="polozka_hodnota">
								<input type="password" name="authHeslo_nove1" id="authHeslo_nove1" value="" size="20" />
							</div>
						</div>
						<div>
							<div class="polozka_popisek">
								<label for="authHeslo_nove2" class="required"><xsl:value-of select="key('preklad','interface-new-password-check')"/></label>
							</div>
							<div class="polozka_hodnota">
								<input type="password" name="authHeslo_nove2" id="authHeslo_nove2" value="" size="20" />
							</div>
						</div>
						<button type="submit"><xsl:value-of select="key('preklad','interface-password-change')"/></button>
					</fieldset>
				</form>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
	<xsl:template name="replace-string">
		<xsl:param name="text"/>
		<xsl:param name="replace"/>
		<xsl:param name="with"/>
		<xsl:choose>
			<xsl:when test="contains($text,$replace)">
				<xsl:value-of select="substring-before($text,$replace)"/>
				<xsl:value-of select="$with"/>
				<xsl:call-template name="replace-string">
					<xsl:with-param name="text" select="substring-after($text,$replace)"/>
					<xsl:with-param name="replace" select="$replace"/>
					<xsl:with-param name="with" select="$with"/>
				</xsl:call-template>
			</xsl:when>
			<xsl:otherwise>
				<xsl:value-of select="$text"/>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
</xsl:stylesheet>
