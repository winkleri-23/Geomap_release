<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template match="diskuze_detail">
		<div class="span-18 container box last" id="discussion{diskuze/@id}">
			<xsl:if test="key('p','mode')='discussion'">
				<p>
					<a href="{$uri}" class="button">&#171;&#160;<xsl:value-of select="diskuze/@nazev"/></a>
					<a href="{$uri}#discussion{diskuze/@id}" class="button">&#171;&#160;Seznam témat</a>
				</p>
				<div class="clear"></div>
			</xsl:if>
			<h2>Diskuze</h2>
			
			<xsl:if test="count(diskuze/prispevek_diskuze_seznam/prispevek_diskuze)=0">
				<p><strong>Nikdo zatím nediskutoval. Buďte první.</strong></p>
			</xsl:if>
			
			<xsl:choose>
				<xsl:when test="not(key('p','mode'))">
					<xsl:apply-templates select="diskuze/prispevek_diskuze_seznam" mode="seznam"/>
				</xsl:when>
				<xsl:when test="key('p','mode')='discussion'">
					<xsl:apply-templates select="diskuze/prispevek_diskuze_seznam" mode="strom"/>
				</xsl:when>
			</xsl:choose>
			
			<xsl:if test="not(key('p','mode')) or (key('p','mode')='discussion' and (key('p','action')='response' or key('p','action')='edit'))">
				<div class="clear"></div>
				<xsl:call-template name="formular_prispevek_diskuze">
					<xsl:with-param name="id_tema_diskuze"><xsl:value-of select="diskuze/@id"/></xsl:with-param>
					<xsl:with-param name="id_prispevek_diskuze_nadrizeny"><xsl:value-of select="key('p','id')"/></xsl:with-param>
					<xsl:with-param name="root"><xsl:value-of select="key('p','root')"/></xsl:with-param>
					<xsl:with-param name="id_prispevek_diskuze">
						<xsl:if test="key('p','action')='edit'"><xsl:value-of select="diskuze/prispevek_diskuze_seznam/prispevek_diskuze/@id_prispevek_diskuze"/></xsl:if>
					</xsl:with-param>
					<xsl:with-param name="nazev_prispevek_diskuze">
						<xsl:if test="key('p','action')='edit' or key('p','action')='response'"><xsl:value-of select="diskuze/prispevek_diskuze_seznam/prispevek_diskuze/nazev_prispevek_diskuze"/></xsl:if>
					</xsl:with-param>
					<xsl:with-param name="obsah_prispevek_diskuze">
						<xsl:if test="key('p','action')='edit'"><xsl:value-of select="diskuze/prispevek_diskuze_seznam/prispevek_diskuze/obsah_prispevek_diskuze"/></xsl:if>
					</xsl:with-param>
					<xsl:with-param name="id_uzivatel_vlozeno">
						<xsl:if test="key('p','action')='edit'"><xsl:value-of select="diskuze/prispevek_diskuze_seznam/prispevek_diskuze/id_uzivatel_vlozeno"/></xsl:if>
					</xsl:with-param>
				</xsl:call-template>
			</xsl:if>
			
			<xsl:if test="key('p','mode')='discussion' and key('p','action')='delete'">
				<div class="error span-8">
				
						Opravdu chcete vymazat tento příspěvek?
						<form action="/scripts/smazat-prispevek-diskuze.php" method="post">
							<input type="hidden" name="id" value="{key('p','id')}"/>
							<input type="hidden" name="root" value="{key('p','root')}"/>
							<input type="hidden" name="callback" value="{$uri}"/>
							<button class="button negative">Vymazat příspěvek</button>
							<a class="button positive">
								<xsl:attribute name="href"><xsl:choose>
									<xsl:when test="key('p','root')=''"><xsl:value-of select="$uri"/>?mode=discussion&amp;id=<xsl:value-of select="key('p','id')"/></xsl:when>
									<xsl:otherwise><xsl:value-of select="$uri"/>?mode=discussion&amp;id=<xsl:value-of select="key('p','root')"/></xsl:otherwise>
								</xsl:choose></xsl:attribute>
								Storno
							</a>
						</form>
					<div class="clear"></div>
				</div>
			</xsl:if>
		</div>
	</xsl:template>
	<xsl:template match="prispevek_diskuze_seznam" mode="seznam">
		<div>
			<xsl:if test="count(prispevek_diskuze)&gt;0">
				<ul>
					<xsl:for-each select="prispevek_diskuze">
						<li>
							<strong><a href="{$uri}?mode=discussion&amp;id={@id_prispevek_diskuze}"><xsl:value-of select="nazev_prispevek_diskuze"/></a></strong><br/>
							<xsl:value-of select="nazev_uzivatel_vlozeno"/>, <xsl:value-of select="datum_vlozeno"/>
						</li>
					</xsl:for-each>
				</ul>
				<p>
					<a href="{$uri}?mode=discussion" class="button">zobrazit všechny příspěvky</a>
				</p>
			</xsl:if>
		</div>
	</xsl:template>
	<xsl:template match="prispevek_diskuze_seznam" mode="strom">
		<xsl:param name="root"/>
		<xsl:if test="count(prispevek_diskuze)&gt;0">
			<ul>
				<xsl:for-each select="prispevek_diskuze">
				<li>
					<xsl:choose>
						<xsl:when test="je_zamitnuto_prispevek_diskuze=1">
							<p>
								<strong><em>Příspěvek byl vymazán.</em></strong><br />
								<xsl:value-of select="nazev_uzivatel_vlozeno"/>, <xsl:value-of select="datum_vlozeno"/>
							</p>
							<p>
								<em>Možné důvody vymazání:</em>
								<ul>
									<li><em>Požadavek uživatele</em></li>
									<li><em>Příspěvek porušoval pravidla slušné diskuze</em></li>
									<li><em>Příspěvek porušoval zákony ČR</em></li>
								</ul>
							</p>
						</xsl:when>
						<xsl:otherwise>
							<p>
								<strong><xsl:value-of select="nazev_prispevek_diskuze"/></strong>&#160;<br/>
								<xsl:value-of select="nazev_uzivatel_vlozeno"/>, <xsl:value-of select="datum_vlozeno"/>
							</p>
							<p>
								<xsl:call-template name="nl2br"><xsl:with-param name="input" select="obsah_prispevek_diskuze"/></xsl:call-template>
							</p>
							<p>
								<xsl:if test="key('u','id_uzivatel')&gt;0 and not(key('p','action'))">
									<a href="{$uri}?mode=discussion&amp;id={@id_prispevek_diskuze}&amp;action=response&amp;root={$root}" class="button positive">reagovat</a>
								</xsl:if>
								<xsl:if test="key('u','id_uzivatel')=id_uzivatel_vlozeno and not(key('p','action'))">
									<a href="{$uri}?mode=discussion&amp;id={@id_prispevek_diskuze}&amp;action=edit&amp;root={$root}" class="button">upravit</a>
									<a href="{$uri}?mode=discussion&amp;id={@id_prispevek_diskuze}&amp;action=delete&amp;root={$root}" class="button negative">smazat</a>
								</xsl:if>
							</p>
						</xsl:otherwise>
					</xsl:choose>
					<hr/>
					<div class="clear"></div>
					<xsl:apply-templates select="prispevek_diskuze_seznam" mode="strom">
						<xsl:with-param name="root">
							<xsl:choose>
								<xsl:when test="@level_prispevek_diskuze='1'"><xsl:value-of select="@id_prispevek_diskuze"/></xsl:when>
								<xsl:otherwise><xsl:value-of select="$root"/></xsl:otherwise>
							</xsl:choose>
						</xsl:with-param>
					</xsl:apply-templates>
				</li>
				</xsl:for-each>
			</ul>
		</xsl:if>
	</xsl:template>
	<xsl:template name="formular_prispevek_diskuze">
		<xsl:param name="akce"/>
		<xsl:param name="id_tema_diskuze"/>
		<xsl:param name="id_prispevek_diskuze_nadrizeny"/>
		<xsl:param name="id_prispevek_diskuze"/>
		<xsl:param name="nazev_prispevek_diskuze"/>
		<xsl:param name="obsah_prispevek_diskuze"/>
		<xsl:param name="id_uzivatel_vlozeno"/>
		<xsl:param name="root"/>
		<div>
			<xsl:choose>
				<xsl:when test="not(key('u','id_uzivatel'))">
					<div class="notice">
						Pokud chcete přidat příspěvek do diskuze, přihlaste se, nebo se 
						<a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='registrace_uzivatele']/cesta_stranka}">zaregistrujte</a>
					</div>
				</xsl:when>
				<xsl:when test="not(key('p','action')) or key('p','action')='response' or (key('p','action')='edit' and key('u','id_uzivatel')=$id_uzivatel_vlozeno)">
					<form method="post" enctype="mulipart/form-data">
						<xsl:attribute name="action"><xsl:choose>
							<xsl:when test="key('p','action')='edit'">/scripts/aktualizovat-prispevek-diskuze.php</xsl:when>
							<xsl:otherwise>/scripts/pridat-prispevek-diskuze.php</xsl:otherwise>
						</xsl:choose></xsl:attribute>
						<input type="hidden" name="callback">
							<xsl:attribute name="value">
								<xsl:choose>
									<xsl:when test="key('p','nazev_pro_uri')!=''"><xsl:value-of select="concat('/',key('p','kod_jazyk'),key('p','nazev_pro_uri'))"/></xsl:when>
									<xsl:otherwise><xsl:value-of select="concat('/',key('p','kod_jazyk'),'/')"/></xsl:otherwise>
								</xsl:choose>
							</xsl:attribute>
						</input>
						<input type="hidden" name="lang" value="{key('p','kod_jazyk')}"/>
						<input type="hidden" name="id_tema_diskuze" value="{$id_tema_diskuze}"/>
						<input type="hidden" name="id_prispevek_diskuze_nadrizeny" value="{$id_prispevek_diskuze_nadrizeny}"/>
						<input type="hidden" name="id_prispevek_diskuze" value="{$id_prispevek_diskuze}"/>
						<input type="hidden" name="root" value="{$root}"/>
						<fieldset>
							<legend>Nový příspěvek diskuze</legend>
							
							<ul>
								<li>
									<label for="nazev_prispevek_diskuze" class="required">Předmět:</label><br />
									<input type="text" id="nazev_prispevek_diskuze" name="nazev_prispevek_diskuze" class="title required" size="50" value="{$nazev_prispevek_diskuze}"/>
									<xsl:if test="key('c','navrat')/chyba/chyba[text()='nazev_prispevek_diskuze']">
										<div class="error">
											Není vyplněn předmět.
										</div>
									</xsl:if>
								</li>
								<li>
									<label for="obsah_prispevek_diskuze" class="required">Obsah:</label><br />
									<textarea rows="3" cols="40" id="obsah_prispevek_diskuze" name="obsah_prispevek_diskuze" class="text">
										<xsl:value-of select="$obsah_prispevek_diskuze"/>
									</textarea>
									<xsl:if test="key('c','navrat')/chyba/chyba[text()='obsah_prispevek_diskuze']">
										<div class="error">
											Není vyplněn obsah příspěvku.
										</div>
									</xsl:if>
								</li>
							</ul>
							<p>
								<button type="submit" class="button positive"><img src="/css/blueprint/plugins/buttons/icons/tick.png" alt=""/> <xsl:choose>
									<xsl:when test="key('p','action')='edit'">Upravit příspěvek</xsl:when>
									<xsl:otherwise>Přidat příspěvek</xsl:otherwise>
								</xsl:choose></button>
								<a href="{$uri}?mode=discussion&amp;id={key('p','root')}" class="button negative"><img src="/css/blueprint/plugins/buttons/icons/cross.png" alt=""/> Storno</a>
							</p>
						</fieldset>
					</form>
				</xsl:when>
				<xsl:otherwise>
					<div class="error">Na editaci příspěvku diskuze nemáte dostatečná oprávnění.</div>
				</xsl:otherwise>
			</xsl:choose>
		</div>
	</xsl:template>
</xsl:stylesheet>
