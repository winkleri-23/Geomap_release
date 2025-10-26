<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template match="kosik_souhrn">
        <div class="span-5 last">
            <div class="notice">
                <strong>
                    <a href="/{key('p','kod_jazyk')}{//root/stranka_navigace_seznam/stranka[obecne_informace/nazev_formular='kosik_detail']/cesta_stranka}">Košík</a>
                </strong>
                <br/>
                <xsl:value-of select="format-number(celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/>
            </div>
        </div>
    </xsl:template>
    <xsl:template name="pridat-do-kosiku">
        <xsl:if test="obecne_informace/id_dostupnost=1 or obecne_informace/id_dostupnost=2">
            <xsl:choose>
                <xsl:when test="key('p','action')='addToBasket' and key('p','result')='OK' and id_sortiment=key('p','id_sortiment')">
                    <div class="success">Zboží bylo úspěšně přidáno do košíku</div>
                </xsl:when>
                <xsl:when test="key('p','action')='addToBasket' and key('p','result')='ERROR' and id_sortiment=key('p','id_sortiment')">
                    <div class="error">Zboží se nepodařilo přidat do košíku</div>
                </xsl:when>
            </xsl:choose>
            <!--
            onSubmit="productAdd('{sortiment_preklad_seznam/sortiment_preklad[id_jazyk=//root/parametr_seznam/id_jazyk]/nazev_sortiment_preklad}','{id_sortiment}','{obecne_informace/cena_kc_s_dph_sortiment}','{udalosti/interpret_udalosti}',this)"
            -->
            <form action="/scripts/aktualizovat-kosik.php" method="post" enctype="multipart/form-data" class="cart">
                <input type="hidden" name="c" value="{key('p','nazev_pro_uri')}"/>
                <input type="hidden" name="si" value="{id_sortiment}"/>
                <input type="hidden" name="akce" value="pridat"/>
                <label for="pocet-sortiment-{id_sortiment}">Kus(ů):</label>
                <input type="text" size="3" name="sp" id="pocet-sortiment-{id_sortiment}" value="1" class="text span-1"/>&#160;
                <div class="buttons">          
                    <button class="default" type="submit">
                        <i class="fa fa-shopping-cart"></i>&#160;Přidat do košíku</button>
                </div>
            </form>
        </xsl:if>
    </xsl:template>
    <xsl:template name="formular_kosik">
        <xsl:variable name="uri_formular">/scripts/aktualizovat-kosik.php</xsl:variable>
        <xsl:variable name="noreg">
            <xsl:choose>
                <xsl:when test="key('p','noreg')='1'">1</xsl:when>
                <xsl:when test="key('o','noreg')='1'">1</xsl:when>
                <xsl:otherwise>0</xsl:otherwise>
            </xsl:choose>
        </xsl:variable>
        <xsl:choose>
            <xsl:when test="key('p','action')='order'">
                <div class="row">
                    <div class="col-md-6">
                        <h1>Dodací údaje</h1>
                    </div>
                    <div class="col-md-6">
                        <h2 class="sc">krok 2/4</h2>
                        <ul class="rating">
                            <li class="fill"></li>
                            <li class="fill"></li>
                            <li></li>
                            <li></li>
                        </ul>
                    </div>
                </div>
            </xsl:when>
            <xsl:when test="key('p','action')='summary'">
                
                <div class="row">
                    <div class="col-md-6">
                        <h1>Souhrn objednávky</h1>
                    </div>
                    <div class="col-md-6">
                        <h2 class="sc">krok 3/4</h2>
                        <ul class="rating">
                            <li class="fill"></li>
                            <li class="fill"></li>
                            <li class="fill"></li>
                            <li></li>
                        </ul>
                    </div>
                </div>
            </xsl:when>
            <xsl:when test="key('p','action')='sent' and key('p','result')='OK'">
                <div class="row">
                    <div class="col-md-10">
                        <h1>Objednávka byla úspěšně odeslána, děkujeme.</h1>
                    </div>
                    <div class="col-md-2">
                        <h2 class="sc">krok 4/4</h2>
                        <ul class="rating" style="top:30px;margin-right:0px;width:95px;">
                            <li class="fill"></li>
                            <li class="fill"></li>
                            <li class="fill"></li>
                            <li class="fill"></li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p>A co dále?</p>
                        <ul>
                            <li>
                                <strong>Potvrzení objednávky</strong>
                                <br/>Do Vašeho emailu jsme odeslali přehled Vaší objednávky. Měl by Vám dorazit do pár minut. Pokud se tomu tak nestane, zkontrolujte si svojí spamovou složku resp. sloužku nevyžádané pošty, zdali se tam shrnutí objednávky nezatoulalo.<br/>
                                <br/>
                                Pokud Vám potvrzení objednávky nedorazí ani po 30 minutách, kontaktujte nás na emailu <a href="mailto:info@okolotrebone.cz">info@okolotrebone.cz</a>.<br/>&#160;
                            </li>
                            <li>
                                <strong>Úhrada objednávky</strong>
                                <br/>
                                Pokud jste zvolili úhradu objednávky bankovním převodem, proveďte prosím co nejdříve platbu na základě údajů zaslaných v emailovém potvrzení.
                            </li>
                        </ul>
                        
                    </div>
                </div>
            </xsl:when>
            <xsl:when test="key('p','action')='sent' and key('p','result')='ERROR'">
                <div class="row">
                    <div class="col-md-12">
                        <h1>Objednávka bohužel NEBYLA úspěšně odeslána, omlouváme se za komplikace.</h1>
                        <p>Jaké máte možnosti?</p>
                        <ul>
                            <li>
                                <strong>Kontrola dat v objednávce</strong>
                                <br/>
                                zkuste znovu projít objednávkovým procesem a zkontrolujte si znovu zadávané údaje. 
                                Pokud jste si jisti, že data jsou v pořádku, kontaktujte nás prosím na emailu <a href="mailto:info@okolotrebone.cz">info@kolotrebone.cz</a>.<br/>&#160;
                            </li>
                            
                        </ul>
                        
                    </div>
                </div>
            </xsl:when>
            <xsl:otherwise>
                <div class="row">
                    <div class="col-md-6">
                        <h1>Obsah košíku</h1>
                    </div>
                    <div class="col-md-6">
                        <xsl:if test="/root/kosik_souhrn/pocet_kusu&gt;0">
                            <h2 class="sc">krok 1/4</h2>
                            <ul class="rating">
                                <li class="fill"></li>
                                <li></li>
                                <li></li>
                                <li></li>
                            </ul>
                        </xsl:if>
                    </div>
                </div>
            </xsl:otherwise>
        </xsl:choose>
        <xsl:if  test="/root/kosik_souhrn/pocet_kusu&gt;0">
            <h4>Položky objednávky:</h4>
        </xsl:if>
        <div class="events-list events-page">
            <xsl:for-each select="/root/kosik_detail/sortiment">
                <xsl:variable name="uri_sortiment">
                    <xsl:value-of select="cesta_sortiment"/>
                </xsl:variable>
                
                <section class="event">
                    <div class="date">
                        <xsl:if test="nazev_soubor">
                            <img alt="{nazev_sortiment_preklad}" src="/upload/obrazek/nahled/{nazev_soubor}"/>
                        </xsl:if>
                    </div>
                    <div class="details">
                        <div class="detail_col_left">
                            <h1>
                                <a href="{$uri_sortiment}" data-c="{celkova_cena_s_dph}" data-i="{@id}" class="ps">
                                    <xsl:value-of select="nazev_sortiment_preklad"/>
                                </a>
                            </h1>
                            <span>
                                <xsl:value-of select="anotace_sortiment_preklad"/>
                            </span>
                            <span>
                                <i class="fa fa-money"></i>Cena: 
                                <strong class="color-hilite">
                                    <xsl:value-of select="format-number(cena_s_dph,'###.##0,00 Kč','cesky')"/>
                                </strong> s DPH / 1ks<br/>
                                 <i class="fa fa-truck"></i>
                                Dostupnost:  
                                <span class="color-green"> 
                                    <xsl:value-of select="nazev_dostupnost_cz"/>
                                </span>
                            </span>
                        </div>
                        <div class="detail_col_right">
                            
                            <xsl:choose>
                                <xsl:when test="key('p','action')='order' or key('p','action')='summary'">
                                    <div class="buttons">
                                        <label for="pocet-sortiment-{@id}">
                                            Kus(ů): <xsl:value-of select="pocet_kusu"/>
                                        </label>
                                        <br/>
                                        <span>
                                            <i class="fa fa-calculator"></i>Cena 
                                            <strong class="color-hilite">
                                                <xsl:value-of select="format-number(celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/>
                                            </strong> s DPH / <xsl:value-of select="pocet_kusu"/> ks</span>
                                    </div>
                                </xsl:when>
                                <xsl:otherwise>
                                    <div class="buttons">
                                        <form action="{$uri_formular}" method="post" enctype="multipart/form-data" class="cart">
                                            <input type="hidden" name="akce" value="aktualizovat"/>
                                            <input type="hidden" name="si" value="{@id}"/>
                                            <input type="hidden" name="c" value="{key('p','nazev_pro_uri')}"/>
                                            <label for="pocet-sortiment-{@id}">Kus(ů):</label>
                                            <input type="text" id="pocet-sortiment-{@id}" name="sp" value="{pocet_kusu}" class="text span-2">
                                                <xsl:if test="je_zakazano_samostatne_objednat=1">
                                                    <xsl:attribute name="disabled">disabled</xsl:attribute>
                                                </xsl:if>
                                            </input>
                                            <xsl:if test="je_zakazano_samostatne_objednat=1">
                                                <span>&#160;Pozn: závislá položka</span>
                                            </xsl:if>
                                            <xsl:if test="not(je_zakazano_samostatne_objednat=1)">
                                                <button type="submit" class="bb-button bb-green">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </xsl:if>
                                            
                                        </form>
                                        <xsl:if test="not(je_zakazano_samostatne_objednat=1)">
                                            <form action="{$uri_formular}" method="post" enctype="multipart/form-data" class="cart">
                                                <input type="hidden" name="akce" value="aktualizovat"/>
                                                <input type="hidden" name="si" value="{@id}"/>
                                                <input type="hidden" name="c" value="{key('p','nazev_pro_uri')}"/>
                                                <input type="hidden" name="sp" value="0"/>
                                                <button type="submit" class="bb-button bb-red">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </form>
                                        </xsl:if>
                                    </div>
                                    <span>
                                        <i class="fa fa-calculator"></i>Cena 
                                        <strong class="color-hilite">
                                            <xsl:value-of select="format-number(celkova_cena_s_dph,'###.###,00','cesky')"/>
                                        </strong> s DPH / <xsl:value-of select="pocet_kusu"/> ks</span>
                                </xsl:otherwise>
                            </xsl:choose>
                        </div>
                        <div class="clear"></div>
                    </div>
                </section>
            </xsl:for-each>
            <xsl:if  test="/root/kosik_souhrn/pocet_kusu&gt;0">
                <section class="event" style="height:50px;min-height:50px;">
                    <div class="date">
                        
                    </div>
                    <div class="details">
                        <div class="detail_col_left" style="text-align:right;">
                            Celkem cena za položky v košíku:
                        </div>
                        <div class="detail_col_right">
                            <strong class="color-hilite">
                                <xsl:value-of select="format-number(/root/kosik_souhrn/celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/> s DPH</strong>
                        </div>
                    </div>
                </section>
            </xsl:if>    
            
        </div>
        <!--
        <table>
            <tbody>
                <thead>
                    <tr>
                        <th>Položka</th>
                        <th>Jednotková cena s DPH</th>
                        <th>Počet</th>
                        <th>Cena s DPH</th>
                    </tr>
                </thead>
                <tbody>
                    <xsl:for-each select="/root/kosik_detail/sortiment">
                        <tr>
                            <td>
                                <xsl:value-of select="nazev"/>
                            </td>
                            <td>
                                <xsl:value-of select="format-number(cena_s_dph,'###.##0,00 Kč','cesky')"/>
                            </td>
                            <td>
                                <xsl:choose>
                                    <xsl:when test="key('p','action')='order' or key('p','action')='summary'">
                                        <xsl:value-of select="pocet_kusu"/>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <form action="{$uri_formular}" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="akce" value="aktualizovat"/>
                                            <input type="hidden" name="id_sortiment" value="{@id}"/>
                                            <input type="hidden" name="callback" value="{key('p','nazev_pro_uri')}"/>
                                            <input type="text" name="pocet" value="{pocet_kusu}" class="text span-2"/>
                                            <button type="submit" class="button positive">ok</button>
                                        </form>
                                        <form action="{$uri_formular}" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="akce" value="aktualizovat"/>
                                            <input type="hidden" name="id_sortiment" value="{@id}"/>
                                            <input type="hidden" name="callback" value="{key('p','nazev_pro_uri')}"/>
                                            <input type="hidden" name="pocet" value="0"/>
                                            <button type="submit" class="button negative">x</button>
                                        </form>
                                    </xsl:otherwise>
                                </xsl:choose>
                            </td>
                            <td>
                                <xsl:value-of select="format-number(celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/>
                            </td>
                        </tr>
                    </xsl:for-each>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Celkem:</th>
                        <th>
                            <xsl:value-of select="/root/kosik_souhrn/pocet_kusu"/>
                        </th>
                        <th>
                            <xsl:value-of select="format-number(/root/kosik_souhrn/celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/>
                        </th>
                    </tr>
                </tfoot>
            </tbody>
        </table>
        -->
        <xsl:choose>
            <xsl:when test="key('p','action')='order' or key('p','action')='summary'">
                <xsl:variable name="typ_text">
                    <xsl:choose>
                        <xsl:when test="key('p','action')='summary'">hidden</xsl:when>
                        <xsl:otherwise>text</xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <xsl:variable name="typ_checkbox">
                    <xsl:choose>
                        <xsl:when test="key('p','action')='summary'">hidden</xsl:when>
                        <xsl:otherwise>checkbox</xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <xsl:variable name="typ_radio">
                    <xsl:choose>
                        <xsl:when test="key('p','action')='summary'">hidden</xsl:when>
                        <xsl:otherwise>radio</xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
				
                <xsl:choose>
                    <xsl:when test="not(key('u','id_uzivatel')) and ($noreg=0)">
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Jste již v našem eShopu zaregistrovaní?</h4>
                                <p>Pokud ano, přihlaste se pomocí následujícího formuláře:</p>
                                <xsl:call-template name="formular_login">
                                    <xsl:with-param name="callbackParams">?action=order</xsl:with-param>
                                </xsl:call-template>
                                <p>
                                    <br/>
                                </p>
                                <h4>Chcete se zaregistrovat?</h4>
                                <p>Registrace vám ušetří čas při opakovaných nákupech, umožní personalizovat nabídky, získávat aktuální informace ...</p>
                                <div class="buttons">
                                    <a class="left bb-button bb-blue bb-large inverse" href="/obchod/registrace/">
                                        <i class="fa fa-user-plus">&#160;Registrace</i>
                                    </a>
                                    
                        
                                </div>	
                            </div>
                            <div class="col-md-6">
                                <h4>Nemáte zájem o registraci?</h4>
                                <p>Nakupovat můžete pochopitelně i bez registrace ...</p>
                                <div class="buttons">
                                    <a class="left bb-button bb-green bb-large inverse" href="/obchod/kosik/?action=order&amp;noreg=1">
                                        <i class="fa fa-hand-o-right"></i>&#160;Pokračovat bez registrace
                                    </a>
                                    
                        
                                </div>
                            </div>
                        </div>
                    </xsl:when>
                    <xsl:when test="/root/kosik_souhrn/pocet_kusu&gt;0">
                        <h2>Závazná objednávka</h2>
                        <form action="/scripts/vlozit-objednavku.php" method="post" enctype="multipart/form-data">
                            <xsl:variable name="key">
                                <xsl:choose>
                                    <xsl:when test="key('p','action')='summary' or key('p','result')='ERROR'">o</xsl:when>
                                    <xsl:when test="key('p','action')='order'">u</xsl:when>
                                </xsl:choose>
                            </xsl:variable>
                            <input type="hidden" name="c" value="{key('p','nazev_pro_uri')}"/>
                            <input type="hidden" name="noreg" value="{$noreg}"/>
                            <input type="hidden" name="kod_jazyk" value="{key('p','kod_jazyk')}"/>
                            <input type="hidden" name="k" value="{//root/cookie_seznam/kodKosiku}"/>
                            <xsl:choose>
                                <xsl:when test="key('p','action')='summary'">
                                    <input type="hidden" name="odeslat" value="1"/>
                                </xsl:when>
                                <xsl:otherwise>
                                    <input type="hidden" name="odeslat" value="0"/>
                                </xsl:otherwise>
                            </xsl:choose>
                            				
                            <!--<xsl:choose>
                                <xsl:when test="key('p','action')='summary' or key('p','result')='ERROR'"></xsl:when>
                                <xsl:when test="key('p','action')='order'"></xsl:when>
                            </xsl:choose>-->
							
                            <xsl:if test="key('p','result')='ERROR'">
                                <div class="error">
                                    <strong>Při odesílání objednávky došlo k chybě:</strong>
                                    <ul>
                                        <xsl:for-each select="key('c','navrat')/child::*">
                                            <li>
                                                <xsl:choose>
                                                    <xsl:when test="text()='jmeno_uzivatel'">Vyplňte prosím své jméno.</xsl:when>
                                                    <xsl:when test="text()='email_uzivatel'">Vyplňte prosím vaší emailovou adresu.</xsl:when>
                                                    <xsl:when test="text()='prijmeni_uzivatel'">Vyplňte prosím své příjmení.</xsl:when>
                                                    <xsl:when test="text()='ic_firma_uzivatel'">IČ neodpovídá správnému formátu „00000000“</xsl:when>
                                                    <xsl:when test="text()='dic_firma_uzivatel'">DIČ neodpovídá správnému formátu „CZ00000000“</xsl:when>
                                                    <xsl:when test="text()='telefon_uzivatel'">Telefon je povinný</xsl:when>
                                                    <xsl:when test="text()='ulice_adresa_uzivatel'">Ulice  fakturační adresy je povinná</xsl:when>
                                                    <xsl:when test="text()='obec_adresa_uzivatel'">Obec  fakturační adresy je povinná</xsl:when>
                                                    <xsl:when test="text()='cislo_adresa_uzivatel'">Číslo popisné/orientační  fakturační adresy je povinné</xsl:when>
                                                    <xsl:when test="text()='psc_adresa_uzivatel'">PSČ fakturační adresy neodpovídá správnému formátu „000 00“</xsl:when>
                                                    <xsl:when test="text()='psc_dodaci_adresa_objednavka'">PSČ dodací adresy neodpovídá správnému formátu „000 00“</xsl:when>
                                                    <xsl:when test="text()='souhlas'">Musíte udělit souhlas s obchodními podmínkami a potvrdit závazně objednávku pomocí zaškrtávacího tlačítka na konci formuláře.</xsl:when>
                                                    <xsl:when test="text()='platba'">Zvolte prosím způsob platy a dodání.</xsl:when>
                                                    <xsl:when test="text()='pocetkusu'">Počet kusů položky/ek v košíku byl změněn vhledem k omezené dostupnosti. Zkontrolujte si nové počty kusů a potvrďte odeslání objednávky.</xsl:when>
                                                </xsl:choose>
                                            </li>
                                        </xsl:for-each>
                                    </ul>
                                </div>
                            </xsl:if>
                            
                                
                            <div class="row">
                                <div class="col-md-6">
                                    <fieldset class="sc">
                                        <legend>Informace o odběrateli</legend>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="jmeno_uzivatel">Jméno: *</label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="jmeno_uzivatel" name="jmeno_uzivatel" value="{key('o','jmeno_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'jmeno_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','jmeno_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="prijmeni_uzivatel">Příjmení: *</label> 
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="prijmeni_uzivatel" name="prijmeni_uzivatel" value="{key('o','prijmeni_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'prijmeni_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','prijmeni_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="email_uzivatel">E-mail: *</label> 
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="email_uzivatel" name="email_uzivatel" value="{key('o','email_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'email_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','email_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="telefon_uzivatel">Telefon: *</label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="telefon_uzivatel" name="telefon_uzivatel" value="{key('o','telefon_uzivatel')}" title="není povinná položka, ale doporučujeme vyplnit"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','telefon_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="sc">
                                        <legend>Doplňující informace</legend>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="platba">Způsob platby a dodání:*</label>
                                            </div>
                                            <div class="col-md-8">
                                                <xsl:for-each select="//platba_dodavka_seznam/platba_dodavka">
                                                    <xsl:if test="key('p','action')!='summary'">
                                                        <xsl:choose>
                                                            <xsl:when test="count(//root/kosik_detail/sortiment[id_dostupnost=2])&gt;0">
                                                                <xsl:if test="id_sortiment_platba_dodavka=1">
                                                                    <input type="{$typ_radio}" id="platba_{id_sortiment_platba_dodavka}" name="platba" value="{id_sortiment_platba_dodavka}" style="float:left;margin-right:10px;clear:left;" data-c="{obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka}" class="platba">
                                                                        <xsl:if test="id_sortiment_platba_dodavka=key('o','platba')">
                                                                            <xsl:attribute name="checked">checked</xsl:attribute>
                                                                        </xsl:if>
                                                                    </input>
                                                                    <label for="platba_{id_sortiment_platba_dodavka}" style="float:left;padding:0px;padding-top:0px;width:80%;">
                                                                        <xsl:value-of select="obecne_informace/nazev_sortiment_platba_dodavka"/> (<xsl:value-of select="obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka"/> Kč)
                                                                    </label>
                                                                    <p><em>Ostatní způsoby úhrady nejsou možné.<br/>V košíku máte položku, kterou lze objednat pouze s osobním odběrem.</em></p>
                                                                </xsl:if>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <input type="{$typ_radio}" id="platba_{id_sortiment_platba_dodavka}" name="platba" value="{id_sortiment_platba_dodavka}" style="float:left;margin-right:10px;clear:left;" data-c="{obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka}" class="platba">
                                                                    <xsl:if test="id_sortiment_platba_dodavka=key('o','platba')">
                                                                        <xsl:attribute name="checked">checked</xsl:attribute>
                                                                    </xsl:if>
                                                                </input>
                                                                <label for="platba_{id_sortiment_platba_dodavka}" style="float:left;padding:0px;padding-top:0px;width:80%;">
                                                                    <xsl:value-of select="obecne_informace/nazev_sortiment_platba_dodavka"/> (<xsl:value-of select="obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka"/> Kč)
                                                                </label>        
                                                            </xsl:otherwise>                                                       
                                                        </xsl:choose>
                                                        
                                                    </xsl:if>
                                                    <xsl:if test="key('p','action')='summary' and id_sortiment_platba_dodavka=key('o','platba')">
                                                        <input type="{$typ_radio}" id="platba_{id_sortiment_platba_dodavka}" name="platba" value="{id_sortiment_platba_dodavka}" style="float:left;margin-right:10px;clear:left;" data-c="{obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka}" class="platba">
                                                            <xsl:if test="id_sortiment_platba_dodavka=key('o','platba')">
                                                                <xsl:attribute name="checked">checked</xsl:attribute>
                                                            </xsl:if>
                                                        </input>
                                                        <span class="ss">
                                                            <xsl:value-of select="obecne_informace/nazev_sortiment_platba_dodavka"/> (<xsl:value-of select="obecne_informace/cena_kc_s_dph_sortiment_platba_dodavka"/> Kč)
                                                        </span>
                                                    
                                                    </xsl:if>
                                                </xsl:for-each>
                                                <!--
                                                <xsl:if test="key('p','action')='summary'"></xsl:if>
                                                <label for="platba_1" style="float:left;padding:0px;padding-top:12px;">
                                                    <input type="radio" id="platba_1" name="platba" value="1"/>&#160;Bankovním převodem
                                                </label>
                                                <label for="platba_2" style="float:left;clear:left;padding:0px;">
                                                    <input type="radio" id="platba_2" name="platba" value="2"/>&#160;V hotovosti
                                                </label>
                                                -->
                                            </div>
                                        </div>
                                        <!--<div class="row">
                                            <div class="col-md-4">
                                                <label for="doruceni">Způsob doručení</label>
                                            </div>
                                            <div class="col-md-8">
                                                <xsl:if test="key('p','action')='summary'"></xsl:if>
                                                <label for="doruceni_1" style="float:left;padding:0px;padding-top:12px;">
                                                    <input type="radio" id="doruceni_1" name="doruceni" value="1"/>&#160;Doporučeně poštou
                                                </label>
                                                <label for="doruceni_2" style="float:left;clear:left;padding:0px;">
                                                    <input type="radio" id="doruceni_2" name="doruceni" value="2"/>&#160;Osobní odběr
                                                </label>
                                            </div>
                                        </div>-->
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="poznamka_objednavka">Poznámka k objednávce: </label>  
                                            </div>
                                            <div class="col-md-8">
                                                <xsl:if test="key('p','action')!='summary'">
                                                    <textarea rows="5" cols="30" name="poznamka_objednavka" id="poznamka_objednavka">
                                                        <xsl:value-of select="key('o','poznamka_objednavka')"/>
                                                    </textarea>
                                                </xsl:if>
                                                <xsl:if test="key('p','action')='summary'">
                                                    
                                                    <input type="hidden" id="poznamka_objednavka" name="poznamka_objednavka" value="{key('o','poznamka_objednavka')}"/>
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','poznamka_objednavka')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Obchodní podmínky*</label>
                                            </div>
                                            <div class="col-md-8">
                                                
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">ANO&#160;-&#160;</span>
                                                </xsl:if>
                                                <label for="souhlas" style="float:left;">
                                                    <input type="{$typ_checkbox}" id="souhlas" name="souhlas" value="1" class="mandatory">
                                                        <xsl:if test="key('o','souhlas')=1">
                                                            <xsl:attribute name="checked">checked</xsl:attribute>
                                                        </xsl:if>
                                                    </input>&#160;Souhlasím s <a href="/obchod/obchodni-podminky/" target="_blank">obchodními podmínkami</a> a závazně potvrzuji objednávku</label>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="slevovy_kod">Slevový kód:</label>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="{$typ_text}" class="text" id="slevovy_kod" name="slevovy_kod" value="{key('o','slevovy_kod')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','slevovy_kod')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                            <div class="col-md-4">
                                                <xsl:if test="key('p','action')!='summary'">
                                                    <div class="buttons" style="margin-top:3px;">
                                                        <button id="slevovy_kod_check" class="left bb-button bb-green bb-large inverse">ověřit&#160;<i class="fa fa-eye"></i></button>
                                                    </div>
                                                </xsl:if>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <div class="buttons" style="margin-top:3px;">
                                                        <button id="slevovy_kod_check" class="left bb-button bb-green bb-large inverse" style="display:none;">ověřit&#160;<i class="fa fa-eye"></i></button>
                                                    </div>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4"></div>
                                            <div class="col-md-8">
                                                <div id="slevovy_kod_check_result"></div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-md-6">
                                    <fieldset class="sc">
                                        <legend>Fakturační údaje</legend>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="nazev_firma_uzivatel">Firma: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="nazev_firma_uzivatel" name="nazev_firma_uzivatel" value="{key('o','nazev_firma_uzivatel')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','nazev_firma_uzivatel')"/>
                                                    </span>
                                                </xsl:if> 
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="ic_firma_uzivatel">IČ: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="ic_firma_uzivatel" name="ic_firma_uzivatel" value="{key('o','ic_firma_uzivatel')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','ic_firma_uzivatel')"/>
                                                    </span>
                                                </xsl:if> 
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="dic_firma_uzivatel">DIČ: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="dic_firma_uzivatel" name="dic_firma_uzivatel" value="{key('o','dic_firma_uzivatel')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','dic_firma_uzivatel')"/>
                                                    </span>
                                                </xsl:if> 
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="ulice_adresa_uzivatel">Ulice: *</label> 
                                            </div>
                                            <div class="col-md-4" style="text-align:left;">
                                                <input type="{$typ_text}" class="text mandatory" id="ulice_adresa_uzivatel" name="ulice_adresa_uzivatel" value="{key('o','ulice_adresa_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'ulice_adresa_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if> 
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','ulice_adresa_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="cislo_adresa_uzivatel">Číslo: *</label>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="{$typ_text}" class="text mandatory" id="cislo_adresa_uzivatel" name="cislo_adresa_uzivatel" value="{key('o','cislo_adresa_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'cislo_adresa_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','cislo_adresa_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="obec_adresa_uzivatel">Obec: *</label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="obec_adresa_uzivatel" name="obec_adresa_uzivatel" value="{key('o','obec_adresa_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'obec_adresa_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','obec_adresa_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="cast_obce_adresa_uzivatel">Část obce: </label> 
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="cast_obce_adresa_uzivatel" name="cast_obce_adresa_uzivatel" value="{key('o','cast_obce_adresa_uzivatel')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','cast_obce_adresa_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="psc_adresa_uzivatel">PSČ: *</label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text mandatory" id="psc_adresa_uzivatel" name="psc_adresa_uzivatel" value="{key('o','psc_adresa_uzivatel')}" title="povinná položka">
                                                    <xsl:if test="contains(key('c','navrat'), 'psc_adresa_uzivatel')">
                                                        <xsl:attribute name="class">text mandatory wrong</xsl:attribute>
                                                    </xsl:if>
                                                </input>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','psc_adresa_uzivatel')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="sc">
                                        <legend>Dodací adresa <span style="font-size:12px;">(nevyplňujte, pokud je shodná s fakturační)</span></legend>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="ulice_dodaci_adresa_objednavka">Ulice: </label>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="{$typ_text}" class="text" id="ulice_dodaci_adresa_objednavka" name="ulice_dodaci_adresa_objednavka" value="{key('o','ulice_dodaci_adresa_objednavka')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','ulice_dodaci_adresa_objednavka')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="cislo_dodaci_adresa_objednavka">Číslo: </label>
                                            </div>
                                            <div class="col-md-2"> 
                                                <input type="{$typ_text}" class="text" id="cislo_dodaci_adresa_objednavka" name="cislo_dodaci_adresa_objednavka" value="{key('o','cislo_dodaci_adresa_objednavka')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','cislo_dodaci_adresa_objednavka')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="obec_dodaci_adresa_objednavka">Obec: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="obec_dodaci_adresa_objednavka" name="obec_dodaci_adresa_objednavka" value="{key('o','obec_dodaci_adresa_objednavka')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','obec_dodaci_adresa_objednavka')"/>
                                                    </span>
                                                </xsl:if>  
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="cast_obce_dodaci_adresa_objednavka">Část obce: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="cast_obce_dodaci_adresa_objednavka" name="cast_obce_dodaci_adresa_objednavka" value="{key('o','cast_obce_dodaci_adresa_objednavka')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','cast_obce_dodaci_adresa_objednavka')"/>
                                                    </span>
                                                </xsl:if> 
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="psc_dodaci_adresa_objednavka">PSČ: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="{$typ_text}" class="text" id="psc_dodaci_adresa_objednavka" name="psc_dodaci_adresa_objednavka" value="{key('o','psc_dodaci_adresa_objednavka')}"/>
                                                <xsl:if test="key('p','action')='summary'">
                                                    <span class="ss">
                                                        <xsl:value-of select="key('o','psc_dodaci_adresa_objednavka')"/>
                                                    </span>
                                                </xsl:if>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <fieldset class="sc">
                                        <legend>Sumarizace</legend>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="obec_dodaci_adresa_objednavka">Konečná cena: </label>
                                            </div>
                                            <div class="col-md-8">
                                                <p style="margin-top:13px;" data-c="{/root/kosik_souhrn/celkova_cena_s_dph}" data-d="0" data-a="0" data-r="0" id="cena">
                                                    
                                                    <strong class="color-hilite">
                                                        <xsl:value-of select="format-number(/root/kosik_souhrn/celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/> s DPH
                                                    </strong>
                                                    <span class="sumarizace show">z toho</span>
                                                    <span id="c" class="sumarizace show">+ košík: <xsl:value-of select="format-number(/root/kosik_souhrn/celkova_cena_s_dph,'###.##0,00 Kč','cesky')"/> s DPH</span>
                                                    <span id="d" class="sumarizace"></span>
                                                    <span id="s" class="sumarizace"></span>
                                                </p> 
                                            </div>
                                        </div>    
                                    </fieldset>
                                    
                                    
                                </div>
                            </div>
                            
                            <div class="buttons">
                                <xsl:choose>
                                    <xsl:when test="key('p','action')='order'">
                                        <button type="submit" class="right bb-button bb-green bb-large inverse">Pokračovat k přehledu objednávky&#160;<i class="fa fa-chevron-circle-right"></i></button>
                                        <a href="/obchod/kosik/?noreg={$noreg}" class="left bb-button bb-orange bb-large inverse">
                                            <i class="fa fa-chevron-circle-left"></i>&#160;Zpět k úpravě položek košíku</a>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <button type="submit" class="right bb-button bb-green bb-large inverse">Finálně potvrdit objednávku&#160;<i class="fa fa-thumbs-up"></i></button>
                                        <a href="/obchod/kosik/?action=order&amp;noreg={$noreg}" class="left bb-button bb-orange bb-large inverse">
                                            <i class="fa fa-chevron-circle-left"></i>&#160;Zpět k dodacím údajům</a>
                                    </xsl:otherwise>
                                </xsl:choose>
                                    
                            </div>
                            <!-- <p>
                                <a href="{key('p','nazev_pro_uri')}" class="button negative">Zpět</a>
                                <button type="submit" class="button positive">Závazně objednat</button>
                            </p>-->
                            
                        </form>
                    </xsl:when>
                </xsl:choose>
            </xsl:when>
            <xsl:when test="/root/kosik_souhrn/pocet_kusu&gt;0">
                <div class="buttons">
                    <a href="/obchod/kosik/?action=order&amp;noreg=1" class="right bb-button bb-green bb-large inverse">Pokračovat k dodacím údajům&#160;<i class="fa fa-chevron-circle-right"></i></a>
                </div>
            </xsl:when>
            <xsl:when test="key('p','action')='sent' and key('p','result')='OK'">
              
            </xsl:when>
            <xsl:otherwise>
                <div class="row">
                    <div class="col-md-4">
                        <h4>
                            <i class="fa fa-frown-o"></i>&#160;Ups, košík je prázdný</h4>
                    </div>
                    <div class="col-md-8">
                        <h4>
                            <i class="fa fa-ambulance"></i>&#160;Máme pro Vás řešení ... <br/>
                            <br/>... podívejte se do rubriky <a href="/obchod/">Obchod / vstupenky</a> na aktuální nabídku.
                        </h4>
                    </div>
                </div>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>
</xsl:stylesheet>
