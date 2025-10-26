<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output omit-xml-declaration="yes" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN"
                doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd" encoding="UTF-8"
                media-type="text/html" method="xml" indent="yes"/>
    <xsl:include href="prezentace-diskuze.xsl"/>
    <xsl:include href="prezentace-kosik.xsl"/>
    <xsl:include href="prezentace-strankovani.xsl"/>
    <xsl:include href="prezentace-formular-registrace-uzivatele.xsl"/>
    <xsl:include href="prezentace-formular-editace-uzivatele.xsl"/>
    <xsl:include href="prezentace-formular-overeni-emailu.xsl"/>
    <xsl:include href="prezentace-formular-zapomenute-heslo.xsl"/>
    <xsl:include href="prezentace-formular-login.xsl"/>
    <xsl:include href="prezentace-formular-kontakt.xsl"/>
    <xsl:include href="prezentace-tagcloud.xsl"/>
    <xsl:include href="prezentace-objednavka.xsl"/>
    <xsl:include href="obecne-nl2br.xsl"/>
    <xsl:include href="obecne-class-ico.xsl"/>
    <xsl:decimal-format name="cesky" decimal-separator="," grouping-separator="." digit="#" zero-digit="0"/>
    <xsl:variable name="verze_css_js">1.1</xsl:variable>
    <xsl:variable name="prvni_verze_ilog">2007</xsl:variable>
    <xsl:key use="name()" name="p" match="//root/parametr_seznam/child::*"/>
    <xsl:key use="name()" name="c" match="//root/cookie_seznam/child::*"/>
    <xsl:key use="name()" name="c_z" match="//root/cookie_seznam/zmena_hesla/child::*"/>
    <xsl:key use="name()" name="u" match="//root/prihlaseny_uzivatel_detail/uzivatel/child::*/child::*"/>
    <xsl:key use="../nazev_konstanta" name="k"
             match="//root/konstanta_seznam/konstanta/obecne_informace/hodnota_konstanta"/>
    <xsl:key use="../nazev_konstanta" name="kt"
             match="//root/konstanta_seznam/konstanta/obecne_informace/hodnota_text_konstanta"/>
    <xsl:key use="name()" name="o" match="//root/cookie_seznam/objednavka/child::*"/>

    <!--
    <xsl:variable name="kod_jazyk">
        <xsl:value-of select="key('p','kod_jazyk')"/>
    </xsl:variable>
    <xsl:variable name="uri">/
        <xsl:value-of select="key('p','kod_jazyk')"/>
        <xsl:choose>
            <xsl:when test="key('p','nazev_pro_uri')=''">/</xsl:when>
            <xsl:otherwise>
                <xsl:value-of select="key('p','nazev_pro_uri')"/>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:variable>
    <xsl:variable name="nazev_pro_uri">
        <xsl:choose>
            <xsl:when test="string-length(key('p','nazev_pro_uri'))&gt;0">
                <xsl:value-of select="key('p','nazev_pro_uri')"/>
            </xsl:when>
            <xsl:otherwise>/</xsl:otherwise>
        </xsl:choose>
    </xsl:variable>-->
    <!-- Strip tags -->
    <xsl:template name="strip-tags">
        <xsl:param name="text"/>
        <xsl:choose>
            <xsl:when test="contains($text, '&lt;')">
                <xsl:value-of select="substring-before($text, '&lt;')"/>
                <xsl:call-template name="strip-tags">
                    <xsl:with-param name="text" select="substring-after($text, '&gt;')"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:otherwise>
                <xsl:value-of select="$text"/>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>
    <!-- Titulek -->
    <xsl:template name="titulek">
        <xsl:apply-templates select="//root/chyba" mode="titulek"/>
        <xsl:apply-templates select="//root/clanek_detail" mode="titulek"/>
        <xsl:apply-templates select="//root/sortiment_detail" mode="titulek"/>
        <xsl:apply-templates select="//root/uredni_deska_detail" mode="titulek"/>
        <xsl:apply-templates select="//root/uzivatel_detail" mode="titulek"/>
        <xsl:apply-templates select="//root/stranka_navigace_seznam" mode="titulek"/>
    </xsl:template>
    <xsl:template match="stranka_navigace_seznam" mode="titulek">
        <xsl:variable name="nazev_pro_uri">
            <xsl:choose>
                <xsl:when test="string-length(key('p','nazev_pro_uri'))&gt;0">
                    <xsl:value-of select="key('p','nazev_pro_uri')"/>
                </xsl:when>
                <xsl:otherwise>/</xsl:otherwise>
            </xsl:choose>
        </xsl:variable>
        <xsl:for-each select="stranka[contains($nazev_pro_uri,cesta_stranka) and (cesta_stranka!='/')]">
            <xsl:apply-templates select="stranka_seznam" mode="titulek"/>
            <xsl:value-of select="nazev_stranka"/>&#160;|&#160;
        </xsl:for-each>

        <xsl:value-of select="key('kt','nazev_website')" disable-output-escaping="yes"/>

        <!--<xsl:call-template name="strip-tags">
            <xsl:with-param name="text">
                <xsl:value-of select="key('kt','nazev_website')" disable-output-escaping="yes"/>
            </xsl:with-param>
        </xsl:call-template>-->
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="titulek">
        <xsl:for-each select="stranka[contains(key('p','nazev_pro_uri'),cesta_stranka)]">
            <xsl:apply-templates select="stranka_seznam" mode="titulek"/>
            <xsl:value-of select="nazev_stranka"/>&#160;|&#160;
        </xsl:for-each>
    </xsl:template>
    <xsl:template match="chyba" mode="titulek">
        Stránka nenalezena (chyba 404) |
    </xsl:template>

    <xsl:template match="clanek_detail" mode="titulek">
        <xsl:value-of select="clanek/nazev_clanek"/> / <xsl:value-of select="clanek/obecne_informace/datum_razeni"/> &#160;|&#160;
    </xsl:template>
    <xsl:template match="sortiment_detail" mode="titulek">
        <xsl:value-of select="sortiment/nazev_sortiment"/>&#160;|&#160;
    </xsl:template>
    <xsl:template match="uzivatel_detail" mode="titulek">
        <xsl:value-of select="uzivatel/nazev_uzivatel"/>&#160;|&#160;
    </xsl:template>
    <!-- Cesta -->
    <xsl:template name="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <ul class="breadcrumb">
            <li>
                <xsl:variable name="local_url">
                    <xsl:choose>
                        <xsl:when test="$url_vcetne_languge_code!=1">/</xsl:when>
                        <xsl:otherwise>
                            <xsl:value-of select="concat('/',key('p','kod_jazyk'),'/')"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <a href="{$local_url}" class="first">Home</a>
                <span class="divider"></span>
            </li>
            <xsl:apply-templates select="//root/stranka_navigace_seznam" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/clanek_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/uredni_deska_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/sortiment_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/uzivatel_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
        </ul>
    </xsl:template>
    <xsl:template match="stranka_navigace_seznam" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:for-each select="stranka[contains(key('p','nazev_pro_uri'),cesta_stranka) and (cesta_stranka!='/')]">
            <li>
                <xsl:if test="count(stranka_seznam/stranka[contains(key('p','nazev_pro_uri'),cesta_stranka)])&lt;1">
                    <xsl:attribute name="class">active</xsl:attribute>
                </xsl:if>
                <xsl:variable name="local_url">
                    <xsl:choose>
                        <xsl:when test="$url_vcetne_languge_code!=1">
                            <xsl:value-of select="cesta_stranka"/>
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <xsl:choose>
                    <xsl:when test="(string-length(//root/clanek_detail/clanek/nazev_clanek)&lt;1) and (count(stranka_seznam/stranka[contains(key('p','nazev_pro_uri'),cesta_stranka)])&lt;1)">
                        <xsl:value-of select="nazev_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <a href="{$local_url}" title="{nazev_stranka}">
                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                    </xsl:otherwise>
                </xsl:choose>
                
            </li>
            <xsl:apply-templates select="stranka_seznam" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                <xsl:with-param name="cesta" select="cesta_stranka"/>
                <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
            </xsl:apply-templates>
        </xsl:for-each>
    </xsl:template>
    <xsl:template match="uredni_deska_detail" mode="titulek">
        <xsl:value-of select="uredni_deska/nazev_uredni_deska"/>&#160;|&#160;
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:param name="cesta"/>
        <xsl:param name="nazev_pro_uri"/>
        <xsl:for-each select="stranka[contains($nazev_pro_uri,cesta_stranka)]">
            <xsl:variable name="aktualni_cesta" select="cesta_stranka"/>

            <xsl:variable name="aktualni_cesta_full">
                <xsl:choose>
                    <xsl:when test="$url_vcetne_languge_code!=1">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>


            <li>
                <xsl:choose>
                    <xsl:when test="count(stranka_seznam/stranka[contains(key('p','nazev_pro_uri'),cesta_stranka)])&lt;1  and (count(//root/uredni_deska_detail/uredni_deska)&lt;1)">
                        <xsl:value-of select="nazev_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <a href="{$aktualni_cesta_full}" title="{nazev_stranka}">
                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                    </xsl:otherwise>
                </xsl:choose>
               
            </li>
            <xsl:apply-templates select="stranka_seznam" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                <xsl:with-param name="cesta" select="$aktualni_cesta"/>
                <xsl:with-param name="nazev_pro_uri" select="$nazev_pro_uri"/>
            </xsl:apply-templates>
        </xsl:for-each>
    </xsl:template>

    <xsl:template match="clanek_detail" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>

        <li class="active">
            <xsl:variable name="local_url">
                <xsl:choose>
                    <xsl:when test="$url_vcetne_languge_code!=1">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),clanek/obecne_informace/cesta_clanek)"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>
           
            <xsl:value-of select="clanek/nazev_clanek"/>
           
        </li>

    </xsl:template>
    <xsl:template match="uredni_deska_detail" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <li>
            <xsl:variable name="local_url">
                <xsl:choose>
                    <xsl:when test="$url_vcetne_languge_code!=1">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>
            <!--<a href="{$local_url}" title="{uredni_deska/nazev_uredni_deska}">-->
                <xsl:value-of select="uredni_deska/nazev_uredni_deska"/>
            <!--</a>-->
        </li>
		
    </xsl:template>
    <xsl:template match="uzivatel_detail" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:variable name="local_url">
            <xsl:choose>
                <xsl:when test="$url_vcetne_languge_code!=1">
                    <xsl:value-of select="cesta_stranka"/>
                </xsl:when>
                <xsl:otherwise>
                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                </xsl:otherwise>
            </xsl:choose>
        </xsl:variable>


        &#160;&#187;&#160;
        <a href="{$local_url}">
            <xsl:value-of select="uzivatel/nazev_uzivatel"/>
        </a>
    </xsl:template>
    <xsl:template match="sortiment_detail" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:variable name="local_url">
            <xsl:choose>
                <xsl:when test="$url_vcetne_languge_code!=1">
                    <xsl:value-of select="cesta_stranka"/>
                </xsl:when>
                <xsl:otherwise>
                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                </xsl:otherwise>
            </xsl:choose>
        </xsl:variable>


        &#160;&#187;&#160;
        <a href="{$local_url}">
            <xsl:value-of select="sortiment/nazev_sortiment"/>
        </a>
    </xsl:template>


    <!-- Navigace -->

    <xsl:template name="stranka_navigace">
        <ul>
            <xsl:for-each select="stranka[obecne_informace/je_navigace_stranka=1]">
                <li>
                    <a href="/{key('p','kod_jazyk')}{cesta_stranka}">
                        <xsl:if test="cesta_stranka='/'">
                            <xsl:attribute name="rel">home</xsl:attribute>
                        </xsl:if>
                        <xsl:if test="cesta_stranka=$nazev_pro_uri">
                            <xsl:attribute name="class">active</xsl:attribute>
                        </xsl:if>
                        <xsl:value-of select="nazev_stranka"/>
                    </a>
                    <xsl:if test="count(stranka_seznam/stranka)&gt;0">
                        <xsl:for-each select="stranka_seznam">
                            <xsl:call-template name="stranka_navigace"/>
                        </xsl:for-each>
                    </xsl:if>
                </li>
            </xsl:for-each>
        </ul>
    </xsl:template>
    <!-- Jazyk -->
    <xsl:template match="jazyk_seznam">
        <div>
            <strong>Language:</strong>
            <br/>
            <ul>
                <xsl:for-each select="jazyk/obecne_informace">
                    <li>
                        <a href="/{kod_jazyk}/">
                            <xsl:value-of select="nazev_jazyk"/>
                        </a>
                    </li>
                </xsl:for-each>
            </ul>
        </div>
    </xsl:template>
    <!-- Stránka -->
    <xsl:template match="root">
        <xsl:variable name="url_vcetne_languge_code">0</xsl:variable>
        <html xml:lang="cs" lang="cs" class="no-js">
            <head>
                <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
                <meta name="viewport" content="width=device-width, initial-scale=1.0 user-scalable=no"/>
                <meta name="apple-mobile-web-app-status-bar-style" content="black"/>
                <meta name="apple-mobile-web-app-capable" content="yes"/>
                <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,700;1,300&amp;display=swap" rel="stylesheet"/>                   
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous"/>
                <link rel="stylesheet" href="/css-web/style.css?v1"/>
               <title>
                    <xsl:call-template name="titulek"/>
                </title>
                
                <xsl:if test="//root/stranka_detail/stranka/obecne_informace/description_stranka">
                    <meta name="description" content="{//root/stranka_detail/stranka/obecne_informace/description_stranka}"/>
                </xsl:if>
                <link rel="stylesheet" media="screen" type="text/css" href="/css/ico.css"/>
                <link rel="stylesheet" href="/css-web/prettyPhoto.css"/>
                <link rel="stylesheet" href="/css-web/justifiedGallery.min.css"/>
                <xsl:comment>[if lt IE 9]>
                    &lt;script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"&gt;&lt;/script&gt;
                    &lt;script src="/js-web/respond.min.js"&gt;&lt;/script&gt;
                    &lt;![endif]
                </xsl:comment>
              <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"/>
              <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png"/>
              <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png"/>
              <link rel="manifest" href="/site.webmanifest"/>
              <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous"/>
              
              <!-- Global site tag (gtag.js) - Google Analytics -->
              <script async="true" src="https://www.googletagmanager.com/gtag/js?id=UA-180653606-1"></script>
              <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', 'UA-180653606-1');
                gtag('config', 'AW-986873775');
              </script>
              <script src="https://www.google.com/recaptcha/api.js?render=6Ldk1_UkAAAAAE6kJZboEBWfu_R_JL7IivUz3EIB"></script>

            </head>
            <body>
            <xsl:choose>
                <xsl:when test="//root/stranka_detail/stranka/obecne_informace/nazev_pro_uri_stranka">
                    <xsl:attribute name="id"><xsl:value-of select="//root/stranka_detail/stranka/obecne_informace/nazev_pro_uri_stranka"/></xsl:attribute>
                </xsl:when>
            </xsl:choose>
                 <div class="containter-fluid" id="mainC">            
                    <div class="container-lg">
                        <div class="row d-block d-sm-block d-md-none">   
                                <nav class="navbar">                         
                                    <a class="navbar-brand" href="/">                               
                                        <img src="/assets/geomap-logo.png" alt="GEOMAP" loading="lazy"/>  
                                    </a>                    
                                </nav>  
                        </div>                     
                        <div class="row">                                                  
                            <div class="col-md-3 order-md-1 order-sm-3 order-3" id="leftCol">
                                <div>
                                  <h3><a href="/aktuality/">aktuality</a></h3>    
                                  <xsl:apply-templates select="//root/clanek_novinka_seznam" mode="hp"/>                                                         
                                </div>                                                 
                            </div>                                                  
                            <div class="col-md-7 order-md-2 order-sm-2 order-2" id="centerCol">                    
                                <nav class="navbar d-none d-md-block">                         
                                    <a class="navbar-brand" href="/">                               
                                        <img src="/assets/geomap-logo.png" alt="GEOMAP" loading="lazy"/>  </a>                    
                                </nav>     
                                <h1>
                                    <xsl:value-of select="//root/stranka_detail/stranka/nazev_stranka"/>
                                    <xsl:if test="//root/clanek_detail/clanek">
                                        <xsl:value-of select="//root/clanek_detail/clanek/nazev_clanek"/> / <xsl:value-of select="//root/clanek_detail/clanek/obecne_informace/datum_razeni"/> 
                                    </xsl:if>
                                </h1>                                                               
                               <xsl:apply-templates select="stranka_detail">
                                    <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                                </xsl:apply-templates>
                                <xsl:apply-templates select="clanek_detail"/>     
                                <xsl:if test="//root/chyba">
                                    <xsl:apply-templates select="/root/chyba"/>
                                </xsl:if>
                                <div id="formular"></div>                                      
                            </div>                                                  
                            <div class="col-md-2 col-sm-6 col-6 order-md-3 order-sm-1 order-1 offset-sm-6 offset-6 offset-md-0 offset-lg-0" id="rightCol">                                                             
                                      
                                    <xsl:call-template name="hlavni_menu">
                                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                                    </xsl:call-template>                                                                   
                                <p class="d-none d-md-block d-lg-block">
                                    GEOMAP s.r.o.<br/>
                                    Věšínova&#160;11, 100&#160;00 Praha&#160;10<br/>
                                    tel: 274 822 770<br/>
                                    e-mail : <a href="mailto:info@geomap.cz">info@geomap.cz</a><br/>
                                    IČ: 60469358<br/>
                                    <a href="https://mapy.cz/zakladni?x=14.4921675&amp;y=50.0743364&amp;z=17&amp;source=firm&amp;id=182718">mapa &gt;&gt;</a>
                                </p>                                                       
                            </div>                                        
                        </div>                                                                     
                    </div>                                            
                </div>
                <!--<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>-->
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js" type="text/javascript"></script>     
                <script src="https://cdn.jsdelivr.net/npm/jquery.scrollto@2.1.3/jquery.scrollTo.min.js"></script>     
                <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>          
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script> 
                <script src="/js-web/jquery.prettyPhoto.js"></script>
                <script src="/js-web/jquery.justifiedGallery.min.js"></script>
                <script src="/js-web/script.js?v2"></script>
                <script type="text/javascript">
                
                </script>
                
            </body>
        </html>
    </xsl:template>
    <!-- Obsah -->
    <xsl:template match="vysledek_seznam">
        <xsl:choose>
            <xsl:when test="string-length(//root/parametr_seznam/w)&gt;0">
                <p class="hlavicka_vyhledlavani">vyhledávání fráze "
                    <xsl:value-of select="//root/parametr_seznam/w"/>"
                </p>
                <xsl:call-template name="strankovani">
                    <xsl:with-param name="query_string">cs</xsl:with-param>
                    <xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_projekt</xsl:with-param>
                    <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
                    <xsl:with-param name="kod_jazyk">cs</xsl:with-param>
                </xsl:call-template>
                <xsl:for-each select="vysledek">
                    <div class="polozka_vyhledlavani">
                        <h3>
                            <a href="{cesta}">
                                <xsl:value-of select="nazev_fulltext"/>
                            </a>
                        </h3>
                        <p>
                            <xsl:value-of select="obsah_fulltext"/>
                        </p>
                    </div>
                </xsl:for-each>
            </xsl:when>
        </xsl:choose>
    </xsl:template>
    <xsl:template match="stranka_detail">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="not(key('p','mode'))">
            <xsl:for-each select="stranka">
                <xsl:if test="obecne_informace/filename_soubor_obrazek!='' or obecne_informace/anotace_stranka!=''">
                    <div class="media css-project-box">
                        <div class="img-box">
                            <xsl:choose>
                                <xsl:when test="obecne_informace/filename_soubor_obrazek!=''">
                                    <img class="img-responsive" src="/upload/obrazek/zvetsena/{obecne_informace/filename_soubor_obrazek}" alt="Image" style="width:100%;"/>
                                </xsl:when>
                            </xsl:choose>
                            
                        </div>
                        <div class="media-body anotation">
                            <xsl:if test="string-length(obecne_informace/anotace_stranka)&gt;0">
                                <p>
                                    <xsl:value-of select="obecne_informace/anotace_stranka"/>
                                </p>
                            </xsl:if>
                        </div>
                    </div>
                </xsl:if>
                <xsl:value-of select="obsah_stranka/obsah_stranka" disable-output-escaping="yes"/>

                <xsl:if test="obecne_informace/id_typ_stranka=6">
                    <xsl:apply-templates select="stranka_seznam" mode="crossroad-annotation">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                <xsl:if test="obecne_informace/id_typ_stranka=7">
                    <xsl:apply-templates select="stranka_seznam" mode="crossroad">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                <xsl:if test="obecne_informace/id_typ_stranka=8">
                    <xsl:apply-templates select="stranka_seznam" mode="navi-crossroad-annotation">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                <xsl:if test="obecne_informace/id_typ_stranka=9">
                    <xsl:apply-templates select="stranka_seznam" mode="navi-crossroad">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                <xsl:if test="obecne_informace/id_typ_stranka=10">
                    <xsl:apply-templates select="/root/stranka_navigace_seznam" mode="sitemap">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                <xsl:if test="obecne_informace/id_typ_stranka=11">
                    <xsl:apply-templates select="/root/stranka_navigace_seznam" mode="sitemap-lite">
                        <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                    </xsl:apply-templates>
                </xsl:if>
                  
                <xsl:apply-templates select="obrazek_seznam" mode="fotogalerie"/>
                <xsl:apply-templates select="sortiment_seznam"/>

                <xsl:apply-templates select="//root/clanek_seznam">
                    <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                </xsl:apply-templates>
                <xsl:apply-templates select="uredni_deska_seznam"/>
                <xsl:call-template name="formular"/>
            </xsl:for-each>
            <xsl:apply-templates select="//root/vysledek_seznam"/>

        </xsl:if>

    </xsl:template>

    <!-- crossroad -->
    <xsl:template match="stranka_seznam" mode="crossroad-annotation">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(stranka)&gt;0">
            <ul class="crossroad-annotation">
                <xsl:for-each select="stranka">
                    <li>
                        <xsl:if test="position() mod 2 = 1">
                            <xsl:attribute name="class">break</xsl:attribute>
                        </xsl:if>
                        <xsl:variable name="local_url">
                            <xsl:choose>
                                <xsl:when test="$url_vcetne_languge_code!=1">
                                    <xsl:value-of select="cesta_stranka"/>
                                </xsl:when>
                                <xsl:otherwise>
                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:variable>
                        <a href="{$local_url}" title="{nazev_stranka}">

                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                        <xsl:if test="string-length(obecne_informace/anotace_stranka)&gt;0">
                            <p>
                                <xsl:value-of select="obecne_informace/anotace_stranka"/>
                            </p>
                        </xsl:if>
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="crossroad">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(stranka)&gt;0">
            <ul class="crossroad-annotation">
                <xsl:for-each select="stranka">
                    <li>
                        <xsl:if test="position() mod 2 = 1">
                            <xsl:attribute name="class">break</xsl:attribute>
                        </xsl:if>
                        <xsl:variable name="local_url">
                            <xsl:choose>
                                <xsl:when test="$url_vcetne_languge_code!=1">
                                    <xsl:value-of select="cesta_stranka"/>
                                </xsl:when>
                                <xsl:otherwise>
                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:variable>
                        <a href="{$local_url}" title="{nazev_stranka}">
                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="navi-crossroad-annotation">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(stranka[obecne_informace/id_je_navigace_stranka='1'])&gt;0">
            
            <xsl:for-each select="stranka[obecne_informace/id_je_navigace_stranka='1']">
                <div class="media css-project-box">
                        

                    <xsl:variable name="local_url">
                        <xsl:choose>
                            <xsl:when test="$url_vcetne_languge_code!=1">
                                <xsl:value-of select="cesta_stranka"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <div class="img-box">
                        <xsl:choose>
                            <xsl:when test="obecne_informace/filename_soubor_obrazek!=''">
                                <a title="{nazev_stranka}" href="{$local_url}"></a>
                                <img class="img-responsive" src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" alt="Image"/>
                            </xsl:when>
                        </xsl:choose>
                            
                    </div>
                    <div class="media-body">
                        <h2 class="media-heading">
                            <a href="{$local_url}">
                                <xsl:value-of select="nazev_stranka"/>
                            </a>
                        </h2>
                        <xsl:if test="string-length(obecne_informace/anotace_stranka)&gt;0">
                            <p>
                                <xsl:value-of select="obecne_informace/anotace_stranka"/>
                            </p>
                        </xsl:if>
                        <div>
                            <a class="css-readmore-button" href="{$local_url}">Číst dále</a>
                        </div>
                    </div>
                </div>
            </xsl:for-each>
            
        </xsl:if>
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="navi-crossroad">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(stranka[obecne_informace/id_je_navigace_stranka='1'])&gt;0">
            <ul class="crossroad-annotation">
                <xsl:for-each select="stranka[obecne_informace/id_je_navigace_stranka='1']">
                    <li>
                        <xsl:if test="position() mod 2 = 1">
                            <xsl:attribute name="class">break</xsl:attribute>
                        </xsl:if>
                        <xsl:variable name="local_url">
                            <xsl:choose>
                                <xsl:when test="$url_vcetne_languge_code!=1">
                                    <xsl:value-of select="cesta_stranka"/>
                                </xsl:when>
                                <xsl:otherwise>
                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:variable>
                        <a href="{$local_url}" title="{nazev_stranka}">
                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <!-- /crossroad -->

    <!-- sitemap -->
    <xsl:template match="stranka_navigace_seznam" mode="sitemap">
        <xsl:param name="url_vcetne_languge_code"/>
        <ul>
            <xsl:for-each select="stranka">
                <li>
                    <xsl:variable name="local_url">
                        <xsl:choose>
                            <xsl:when test="$url_vcetne_languge_code!=1">
                                <xsl:value-of select="cesta_stranka"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <a href="{$local_url}" title="{nazev_stranka}">
                        <xsl:value-of select="nazev_stranka"/>
                    </a>
                    <xsl:if test="string-length(obecne_informace/anotace_stranka)&gt;0">
                        <p>
                            <xsl:value-of select="obecne_informace/anotace_stranka"/>
                        </p>
                    </xsl:if>
                    <xsl:if test="count(stranka_seznam/stranka)&gt;0">
                        <ul>
                            <xsl:apply-templates select="stranka_seznam" mode="sitemap">
                                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                                <xsl:with-param name="cesta" select="$local_url"/>
                                <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
                            </xsl:apply-templates>
                        </ul>
                    </xsl:if>
                </li>
            </xsl:for-each>
        </ul>
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="sitemap">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:param name="cesta"/>
        <xsl:param name="nazev_pro_uri"/>
        <xsl:for-each select="stranka">
            <xsl:variable name="aktualni_cesta" select="cesta_stranka"/>

            <xsl:variable name="aktualni_cesta_full">
                <xsl:choose>
                    <xsl:when test="$url_vcetne_languge_code!=1">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>

            <li>
                <a href="{$aktualni_cesta_full}">
                    <xsl:value-of select="nazev_stranka"/>
                </a>
                <xsl:if test="string-length(obecne_informace/anotace_stranka)&gt;0">
                    <p>
                        <xsl:value-of select="obecne_informace/anotace_stranka"/>
                    </p>
                </xsl:if>
                <xsl:if test="count(stranka_seznam/stranka)&gt;0">
                    <ul>
                        <xsl:apply-templates select="stranka_seznam" mode="sitemap">
                            <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                            <xsl:with-param name="cesta" select="$aktualni_cesta"/>
                            <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
                        </xsl:apply-templates>
                    </ul>
                </xsl:if>
            </li>
        </xsl:for-each>
    </xsl:template>
    <xsl:template match="stranka_navigace_seznam" mode="sitemap-lite">
        <xsl:param name="url_vcetne_languge_code"/>
        <ul>
            <xsl:for-each select="stranka">
                <li>
                    <xsl:variable name="local_url">
                        <xsl:choose>
                            <xsl:when test="$url_vcetne_languge_code!=1">
                                <xsl:value-of select="cesta_stranka"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <a href="{$local_url}" title="{nazev_stranka}">
                        <xsl:value-of select="nazev_stranka"/>
                    </a>
                    <xsl:if test="count(stranka_seznam/stranka)&gt;0">
                        <ul>
                            <xsl:apply-templates select="stranka_seznam" mode="sitemap-lite">
                                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                                <xsl:with-param name="cesta" select="$local_url"/>
                                <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
                            </xsl:apply-templates>
                        </ul>
                    </xsl:if>
                </li>
            </xsl:for-each>
        </ul>
    </xsl:template>
    <xsl:template match="stranka_seznam" mode="sitemap-lite">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:param name="cesta"/>
        <xsl:param name="nazev_pro_uri"/>
        <xsl:for-each select="stranka">
            <xsl:variable name="aktualni_cesta" select="cesta_stranka"/>
            <xsl:variable name="aktualni_cesta_full">
                <xsl:choose>
                    <xsl:when test="$url_vcetne_languge_code!=1">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>
            <li>
                <a href="{$aktualni_cesta_full}">
                    <xsl:value-of select="nazev_stranka"/>
                </a>
                <xsl:if test="count(stranka_seznam/stranka)&gt;0">
                    <ul>
                        <xsl:apply-templates select="stranka_seznam" mode="sitemap-lite">
                            <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                            <xsl:with-param name="cesta" select="$aktualni_cesta"/>
                            <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
                        </xsl:apply-templates>
                    </ul>
                </xsl:if>
            </li>
        </xsl:for-each>
    </xsl:template>
    <!-- /sitemap  -->

    <xsl:template name="iterate_table">
        <xsl:param name="celkem"/>
        <xsl:param name="position"/>
        <tr>
            <td class="position">
                <xsl:value-of select="$position"/>
            </td>
            <td>&#160;</td>
        </tr>
        <xsl:if test="$position &lt; $celkem">
            <xsl:call-template name="iterate_table">
                <xsl:with-param name="celkem" select="$celkem"/>
                <xsl:with-param name="position" select="$position+1"/>
            </xsl:call-template>
        </xsl:if>
    </xsl:template>
    <xsl:template match="stranka_detail" mode="nadpis_stranka">
        <xsl:for-each select="stranka">
            <xsl:if test="string-length(nazev_stranka) &gt; 0">
                <h1 class="project">
                    <span class="nadpis">
                        <xsl:value-of select="nazev_stranka" disable-output-escaping="yes"/>
                    </span>
                </h1>
            </xsl:if>
        </xsl:for-each>
    </xsl:template>
<xsl:template match="uredni_deska_seznam">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(uredni_deska)&gt;0">
            <h2>Aktuální záznamy na úřední desce</h2>
            <xsl:call-template name="strankovani">				
                <xsl:with-param name="nazev_parametr_cislo_stranky">p</xsl:with-param>				
                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>			
            </xsl:call-template>
	
               
            <xsl:for-each select="uredni_deska">
                  <article class="blog_listing_wrapper clear" style="border-bottom:none;padding-top:10px;">
                    <xsl:variable name="url_clanek">
                        <xsl:choose>                                
                            <xsl:when test="$url_vcetne_languge_code!=1">
                                <xsl:value-of select="obecne_informace/cesta_uredni_deska"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),obecne_informace/cesta_uredni_deska)"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <div class="pull-right" style="width:100%;">
                    <figure class="post_title">                                                       
                            <h3>
                                <a href="{$url_clanek}" >
                                   <xsl:value-of select="obecne_informace/nazev_uredni_deska"/>
                                </a>
                            </h3>
                          </figure>
                          <figure class="post_meta">
                           
                        <span>
                                <i class="fa fa-calendar"></i>&#160;Datum: 
                                <xsl:value-of select="obecne_informace/datum_publikovani_zahajeni_uredni_deska"/> - 
                                <xsl:value-of select="obecne_informace/datum_publikovani_ukonceni_uredni_deska"/>
                                 
                        </span>
                    </figure>
                    </div>	
                </article>
                
            </xsl:for-each>
             <div class="clear">&#160;</div>
            <xsl:call-template name="strankovani">				
                <xsl:with-param name="nazev_parametr_cislo_stranky">p</xsl:with-param>				
                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>			
            </xsl:call-template>    
        </xsl:if>
    </xsl:template>
    <xsl:template match="uredni_deska_detail">
        <xsl:if test="not(key('p','mode'))">
            <xsl:for-each select="uredni_deska">
              
                          
                <h1>
                    
                    <xsl:value-of select="nazev_uredni_deska" disable-output-escaping="yes"/>
                    
                </h1>
                <p><i class="fa fa-calendar"></i>&#160;Datum: <xsl:value-of select="obecne_informace/datum_publikovani_zahajeni_uredni_deska"/> - 
                                <xsl:value-of select="obecne_informace/datum_publikovani_ukonceni_uredni_deska"/></p>
         
                <xsl:value-of select="obecne_informace/obsah_uredni_deska" disable-output-escaping="yes"/>
                <xsl:apply-templates select="soubory_seznam"/>
                		
            </xsl:for-each>
        </xsl:if>
    </xsl:template>    
    <xsl:template match="obrazek_seznam" mode="fotogalerie">
        <xsl:if test="count(obrazek)&gt;0">
            <!--<section class="team-member-wrapper mt-50">
                <div class="row">    -->
                <div id="mygallery" >
                    <xsl:for-each select="obrazek">
                        <!--<div class="col-md-3 col-sm-6 col-xs-12">
                            <figure class="team-member">
                                <div class="img-box">
                                    <a title="{nazev_stranka}" href="/upload/obrazek/zvetsena/{filename_soubor_obrazek}" rel="prettyPhoto[gallery]" data-rel="prettyPhoto">
                                        <img class="img-responsive" src="/upload/obrazek/zvetsena/{filename_soubor_obrazek}" alt="{anotace_soubor_obrazek}"/>
                                    </a>
                                </div>
                                <p> 
                                    <xsl:value-of select="anotace_soubor_obrazek"/>
                                </p>
                            </figure>
                        </div>-->
                        <a title="{nazev_stranka}" href="/upload/obrazek/zvetsena/{filename_soubor_obrazek}" data-rel="prettyPhoto" data-gal="gallery[my]"> <!--rel="prettyPhoto[gallery]" -->
                          <img src="/upload/obrazek/nahled/{filename_soubor_obrazek}" alt="{anotace_soubor_obrazek}"/>
                        </a>
                    </xsl:for-each>
                  </div>
                <!--</div>
            </section>-->
        </xsl:if>
    </xsl:template>

    <xsl:template name="formular">
        <xsl:variable name="nazev" select="//root/stranka_detail/stranka/systemove_informace/nazev_formular"/>
        <xsl:choose>
            <xsl:when test="$nazev='registrace_uzivatele'">
                <xsl:call-template name="formular_registrace_uzivatele">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/systemove_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='editace_uzivatele'">
                <xsl:call-template name="formular_editace_uzivatele">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/systemove_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='overeni_emailu'">
                <xsl:call-template name="formular_overeni_emailu">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/systemove_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='zapomenute_heslo'">
                <xsl:call-template name="formular_zapomenute_heslo">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/systemove_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='kosik_detail'">
                <xsl:call-template name="formular_kosik">
                    <xsl:with-param name="uri_formular"
                                    select="//root/stranka_detail/stranka/systemove_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
        </xsl:choose>
    </xsl:template>
    <xsl:template match="clanek_seznam">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(clanek)&gt;0">

            <xsl:call-template name="strankovani">
                <xsl:with-param name="nazev_parametr_cislo_stranky">p</xsl:with-param>
                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
            </xsl:call-template>


            <xsl:for-each select="clanek">

                <xsl:variable name="url_clanek">
                    <xsl:choose>
                        <xsl:when test="$url_vcetne_languge_code!=1">
                            <xsl:value-of select="obecne_informace/cesta_clanek"/>
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:value-of select="concat('/',key('p','kod_jazyk'),obecne_informace/cesta_clanek)"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <article class="blog-post-wrapper">   
                    <header class="entry-header clearfix">
                        <h4>
                            <a href="{$url_clanek}">
                                <xsl:value-of select="obecne_informace/nazev_clanek"/> <small> / <xsl:value-of select="obecne_informace/datum_razeni"/></small>
                            </a>
                        </h4>
                        <xsl:if test="obecne_informace/nazev_soubor_obrazek!=''">
                            <p><a href="{$url_clanek}">
                                <img src="/upload/obrazek/zvetsena/{obecne_informace/nazev_soubor_obrazek}" alt="Image" style="width:100%;"/>
                                </a>
                            </p>
                        </xsl:if>
                        <xsl:if test="obecne_informace/perex_clanek!=''">
                            <p>
                                <xsl:value-of select="obecne_informace/perex_clanek"/>
                            </p>
                        </xsl:if>
                    </header>
                    <p style="text-align:right;"><a href="{$url_clanek}">číst dále</a></p>
                </article>
            </xsl:for-each>
            <xsl:call-template name="strankovani">
                <xsl:with-param name="nazev_parametr_cislo_stranky">p</xsl:with-param>
                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
            </xsl:call-template>
        </xsl:if>
    </xsl:template>
    <xsl:template match="clanek_detail">
        <xsl:if test="not(key('p','mode'))">
            <xsl:for-each select="clanek">
                <!--<h1>
                    <xsl:value-of select="nazev_clanek" disable-output-escaping="yes"/>
                </h1>-->

                

                <p class="anotation" style="background-color:silver;">
                    <xsl:if test="obecne_informace/filename_soubor_obrazek">
                        
                        <img alt="{nazev_clanek}"
                             src="/upload/obrazek/zvetsena/{obecne_informace/filename_soubor_obrazek}"
                             style="width:100%;"/>
                        
                    </xsl:if>
                    <xsl:value-of select="obecne_informace/perex_clanek"/>
                </p>
                <xsl:value-of select="obsah_clanek/obsah_clanek" disable-output-escaping="yes"/>
                <xsl:apply-templates select="soubory_seznam"/>
                <xsl:apply-templates select="obrazek_seznam" mode="fotogalerie"/>
            </xsl:for-each>
            <div class="spacer">&#160;</div>
        </xsl:if>
    </xsl:template>
    <xsl:template match="soubory_seznam">
        <xsl:if test="count(soubory)&gt;0">
            <div class="lead-title">
                <h2>Soubory ke stažení</h2>
            </div>
            <ul>
                <xsl:for-each select="soubory">
                    <li>
                        <a href="/upload/soubor/original/{filename_soubor_dokument}">
                            <xsl:attribute name="class">
                                <xsl:call-template name="class_ico">
                                    <xsl:with-param name="filename">
                                        <xsl:value-of select="filename_soubor_dokument"/>
                                    </xsl:with-param>
                                </xsl:call-template>
                            </xsl:attribute>
                            <xsl:choose>
                                <xsl:when test="anotace_soubor_dokument!=''">
                                    <xsl:value-of select="anotace_soubor_dokument"/> (<xsl:value-of
                                        select="nazev_soubor_dokument"/>)
                                </xsl:when>
                                <xsl:otherwise>
                                    <xsl:value-of select="nazev_soubor_dokument"/>
                                </xsl:otherwise>
                            </xsl:choose>
                            [<xsl:value-of select="velikost_vystup_original_soubor_dokument"/>]
                        </a>
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <xsl:template match="sortiment_seznam">
        <xsl:if test="count(sortiment)&gt;0">

            <xsl:call-template name="strankovani">
                <xsl:with-param name="nazev_parametr_cislo_stranky">p</xsl:with-param>
                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
            </xsl:call-template>

            <div class="sortiment">
                <xsl:for-each select="sortiment">
                    <div class="polozka clear">
                        <h3>
                            <xsl:if test="obecne_informace/id_je_akce_sortiment=1">Akce!
                                <br/>
                            </xsl:if>
                            <a href="/{key('p','kod_jazyk')}{key('p','nazev_pro_uri')}{obecne_informace/nazev_pro_uri_sortiment}/">
                                <xsl:value-of select="nazev_sortiment"/>
                            </a>
                        </h3>
                        <div class="span-8">
                            <xsl:if test="obecne_informace/filename_soubor_obrazek">
                                <p class="left">
                                    <img alt="{nazev_clanek}"
                                         src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}"
                                         width="{obecne_informace/sirka_nahled_soubor_obrazek}"
                                         height="{obecne_informace/vyska_nahled_soubor_obrazek}"/>
                                </p>
                            </xsl:if>
                            <p>
                                <xsl:value-of select="obecne_informace/perex_sortiment"/>
                            </p>
                            <p>
                                Cena:
                                <strong>
                                    <xsl:value-of
                                        select="format-number(obecne_informace/cena_s_dph_sortiment,'###.###,00','cesky')"/>
                                    Kč s DPH
                                </strong>
                                (
                                <xsl:value-of
                                    select="format-number(obecne_informace/cena_bez_dph_sortiment,'###.###,00','cesky')"/>
                                Kč bez DPH)
                                <br/>
                                Skladem:
                                <xsl:value-of select="obecne_informace/pocet_kusu_sortiment"/>&#160;
                                <xsl:choose>
                                    <xsl:when test="obecne_informace/pocet_kusu_sortiment=1">kus</xsl:when>
                                    <xsl:when test="obecne_informace/pocet_kusu_sortiment&lt;5">kusy</xsl:when>
                                    <xsl:otherwise>kusů</xsl:otherwise>
                                </xsl:choose>
                            </p>
                        </div>
                        <xsl:call-template name="pridat-do-kosiku"/>
                    </div>
                </xsl:for-each>
            </div>
        </xsl:if>
    </xsl:template>
    <xsl:template match="sortiment_detail">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(sortiment)&gt;0">
            <div class="sortiment">
                <xsl:for-each select="sortiment">
                    <div class="polozka">
                        <h3>
                            <xsl:value-of select="nazev_sortiment"/>
                        </h3>
                        <div class="span-10">
                            <xsl:if test="obecne_informace/filename_soubor_obrazek">
                                <p class="left">
                                    <img alt="{nazev_clanek}"
                                         src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}"
                                         width="{obecne_informace/sirka_nahled_soubor_obrazek}"
                                         height="{obecne_informace/vyska_nahled_soubor_obrazek}"/>
                                </p>
                            </xsl:if>

                            <xsl:for-each
                                select="sortiment_preklad_seznam/sortiment_preklad[id_jazyk=//root/parametr_seznam/id_jazyk]">
                                <p>
                                    <xsl:value-of select="anotace_sortiment_preklad"/>
                                </p>
                            </xsl:for-each>
                            <p>
                                Cena:
                                <strong>
                                    <xsl:value-of
                                        select="format-number(obecne_informace/cena_s_dph_sortiment,'###.##0,00','cesky')"/>
                                    Kč s DPH
                                </strong>
                                (
                                <xsl:value-of
                                    select="format-number(obecne_informace/cena_bez_dph_sortiment,'###.##0,00','cesky')"/>
                                Kč bez DPH)
                                <br/>
                                Skladem:
                                <xsl:value-of select="obecne_informace/pocet_kusu_sortiment"/>&#160;
                                <xsl:choose>
                                    <xsl:when test="obecne_informace/pocet_kusu_sortiment=1">kus</xsl:when>
                                    <xsl:when test="obecne_informace/pocet_kusu_sortiment&lt;5">kusy</xsl:when>
                                    <xsl:otherwise>kusů</xsl:otherwise>
                                </xsl:choose>
                            </p>
                        </div>
                        <xsl:call-template name="pridat-do-kosiku"/>
                        <div class="span-18 last">

                            <xsl:for-each
                                select="sortiment_preklad_seznam/sortiment_preklad[id_jazyk=//root/parametr_seznam/id_jazyk]">
                                <xsl:value-of select="popis_sortiment_preklad" disable-output-escaping="yes"/>
                            </xsl:for-each>

                            <table>
                                <xsl:for-each select="sortiment_vlastnost_seznam/sortiment_vlastnost">
                                    <tr>
                                        <th>
                                            <xsl:value-of select="nazev_typ_sortiment_vlastnost"/>
                                        </th>
                                        <td>
                                            <xsl:value-of select="hodnota_sortiment_vlastnost"/>
                                            <xsl:value-of select="jednotka_typ_sortiment_vlastnost"/>
                                        </td>
                                    </tr>
                                </xsl:for-each>
                            </table>
                        </div>
                    </div>
                </xsl:for-each>
            </div>
        </xsl:if>
    </xsl:template>
    <xsl:template name="vertikalni_menu">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:for-each select="/root/stranka_navigace_seznam/stranka/obecne_informace[je_navigace_stranka=1]">
            <xsl:variable name="url_z_menu">
                <xsl:value-of select="cesta_stranka"/>
            </xsl:variable>
            <xsl:if test="$url_z_menu !='/' and contains(//root/parametr_seznam/nazev_pro_uri,$url_z_menu)">
                <!-- misto pro submenu-->
                <xsl:for-each select="../stranka_seznam">
                    <ul>
                        <xsl:for-each select="stranka[obecne_informace[je_navigace_stranka=1]]">
                            <li>

                                <xsl:variable name="local_url">
                                    <xsl:choose>
                                        <xsl:when test="$url_vcetne_languge_code!=1">
                                            <xsl:value-of select="cesta_stranka"/>
                                        </xsl:when>
                                        <xsl:otherwise>
                                            <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                        </xsl:otherwise>
                                    </xsl:choose>
                                </xsl:variable>
                                <a href="{$local_url}" title="{nazev_stranka}">

                                    <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                        <xsl:attribute name="class">active</xsl:attribute>
                                    </xsl:if>
                                    <xsl:value-of select="nazev_stranka"/>

                                </a>

                                <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                    <xsl:for-each select="stranka_seznam">
                                        <ul>
                                            <xsl:for-each select="stranka[obecne_informace[je_navigace_stranka=1]]">
                                                <li>

                                                    <xsl:variable name="local_url1">
                                                        <xsl:choose>
                                                            <xsl:when test="$url_vcetne_languge_code!=1">
                                                                <xsl:value-of select="cesta_stranka"/>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:value-of
                                                                    select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                                            </xsl:otherwise>
                                                        </xsl:choose>
                                                    </xsl:variable>
                                                    <a href="{$local_url1}" title="{nazev_stranka}">

                                                        <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                                            <xsl:attribute name="class">active</xsl:attribute>
                                                        </xsl:if>
                                                        <xsl:value-of select="nazev_stranka"/>

                                                    </a>
                                                    <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                                        <xsl:for-each select="stranka_seznam">
                                                            <ul>
                                                                <xsl:for-each
                                                                    select="stranka[obecne_informace[je_navigace_stranka=1]]">
                                                                    <li>

                                                                        <xsl:variable name="local_url2">
                                                                            <xsl:choose>
                                                                                <xsl:when
                                                                                    test="$url_vcetne_languge_code!=1">
                                                                                    <xsl:value-of
                                                                                        select="cesta_stranka"/>
                                                                                </xsl:when>
                                                                                <xsl:otherwise>
                                                                                    <xsl:value-of
                                                                                        select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                                                                </xsl:otherwise>
                                                                            </xsl:choose>
                                                                        </xsl:variable>
                                                                        <a href="{$local_url2}" title="{nazev_stranka}">

                                                                            <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                                                                <xsl:attribute name="class">active
                                                                                </xsl:attribute>
                                                                            </xsl:if>
                                                                            <xsl:value-of select="nazev_stranka"/>

                                                                        </a>

                                                                    </li>
                                                                </xsl:for-each>
                                                            </ul>
                                                        </xsl:for-each>
                                                    </xsl:if>
                                                </li>
                                            </xsl:for-each>
                                        </ul>
                                    </xsl:for-each>
                                </xsl:if>
                            </li>
                        </xsl:for-each>
                    </ul>
                </xsl:for-each>
            </xsl:if>
        </xsl:for-each>
    </xsl:template>
    <xsl:template name="hlavni_menu">
        <xsl:param name="url_vcetne_languge_code"/>
        <ul class="nav flex-column">
            <xsl:for-each select="/root/stranka_navigace_seznam/stranka/obecne_informace[je_navigace_stranka=1]">
                <xsl:variable name="url_z_menu">
                    <xsl:value-of select="cesta_stranka"/>
                </xsl:variable>
                <li class="nav-item">
                <xsl:if test="cesta_stranka='/kontakty/'">
                            <xsl:attribute name="id">kontakt</xsl:attribute>
                        </xsl:if>
                    <xsl:variable name="local_url">
                        <xsl:choose>
                            <xsl:when test="$url_vcetne_languge_code!=1">
                                <xsl:value-of select="cesta_stranka"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:variable>
                    <a href="{$local_url}" title="{nazev_stranka}">
                        
                      
                          <xsl:choose>
                              <xsl:when test="($url_z_menu !='/' and contains(//root/parametr_seznam/nazev_pro_uri,$url_z_menu)) or (//root/parametr_seznam/nazev_pro_uri='' and $url_z_menu='/')">
                                  <xsl:attribute name="class">nav-link active</xsl:attribute>
                              </xsl:when>
                              <xsl:otherwise>
                                  <xsl:attribute name="class">nav-link</xsl:attribute>
                              </xsl:otherwise>
                          </xsl:choose>
                        <xsl:value-of select="nazev_stranka"/>
                    </a>
                    <!--
                    <xsl:if test="count(../stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1])&gt;0">
                        <div class="submenu-wrapper submenu-wrapper-topbottom">        
                            <div class="submenu-inner  submenu-inner-topbottom">
                                <ul class="level1 dropdown-menu">
                                    <xsl:for-each select="../stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1]">
                                        <li>
                                            <xsl:variable name="local_url_sub">
                                                <xsl:choose>
                                                    <xsl:when test="$url_vcetne_languge_code!=1">
                                                        <xsl:value-of select="cesta_stranka"/>
                                                    </xsl:when>
                                                    <xsl:otherwise>
                                                        <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                                    </xsl:otherwise>
                                                </xsl:choose>
                                            </xsl:variable>
                                            <a href="{$local_url_sub}">
                                                <xsl:value-of select="nazev_stranka"/>
                                            </a>
                                        </li>
                                    </xsl:for-each>
                                </ul>
                            </div>
                        </div>
                    </xsl:if>-->
                </li>
            </xsl:for-each>
        </ul>
    </xsl:template>
    <xsl:template name="hlavni_menu_offcanvas">
        <xsl:param name="url_vcetne_languge_code"/>
        <div class="offcanvas-menu offcanvas-effect">
            <button type="button" class="close" aria-hidden="true" data-toggle="offcanvas" id="off-canvas-close-btn">
                <i class="fa fa-times"/>
            </button>
            <h2>Navigace</h2>
            <ul>
                <xsl:for-each select="/root/stranka_navigace_seznam/stranka/obecne_informace[je_navigace_stranka=1]">
                    <xsl:variable name="url_z_menu">
                        <xsl:value-of select="cesta_stranka"/>
                    </xsl:variable>
                    <li>
                        <xsl:variable name="local_url">
                            <xsl:choose>
                                <xsl:when test="$url_vcetne_languge_code!=1">
                                    <xsl:value-of select="cesta_stranka"/>
                                </xsl:when>
                                <xsl:otherwise>
                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                </xsl:otherwise>
                            </xsl:choose>
                        </xsl:variable>
                        <a href="{$local_url}" title="{nazev_stranka}">
                            <i class="fa fa-chevron-down"></i>
                            <xsl:value-of select="nazev_stranka"/>
                        </a>
                        <xsl:if test="count(../stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1])&gt;0">
                            <ul>
                                <xsl:for-each select="../stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1]">
                                    <li>
                                        <xsl:variable name="local_url_sub">
                                            <xsl:choose>
                                                <xsl:when test="$url_vcetne_languge_code!=1">
                                                    <xsl:value-of select="cesta_stranka"/>
                                                </xsl:when>
                                                <xsl:otherwise>
                                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                                </xsl:otherwise>
                                            </xsl:choose>
                                        </xsl:variable>
                                        <a href="{$local_url_sub}">
                                            <i class="fa fa-chevron-right"></i>
                                            <xsl:value-of select="nazev_stranka"/>
                                        </a>
                                    </li>
                                </xsl:for-each>
                            </ul>
                        </xsl:if>
                    </li>
                </xsl:for-each>
            </ul>
        </div>
    </xsl:template>
    <xsl:template name="hlavni_submenu">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:for-each select="//root/stranka_navigace_seznam/stranka[(cesta_stranka !='/') and contains(//root/parametr_seznam/nazev_pro_uri,cesta_stranka)]">
            <xsl:if test="count(stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1])&gt;0">
                <div class="widget_pages">
                    <div class="lead-title">
                        <h2>
                            <xsl:value-of select="key('kt','systemove__navigace')" disable-output-escaping="yes"/>
                        </h2>
                    </div>
                    <ul>
                        <xsl:for-each select="stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1]">
                            <li>
                                <xsl:variable name="local_url">
                                    <xsl:choose>
                                        <xsl:when test="$url_vcetne_languge_code!=1">
                                            <xsl:value-of select="cesta_stranka"/>
                                        </xsl:when>
                                        <xsl:otherwise>
                                            <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                        </xsl:otherwise>
                                    </xsl:choose>
                                </xsl:variable>
                                <i class="fa fa-chevron-right"></i>
                                <a href="{$local_url}" title="{nazev_stranka}">
                                    <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka)">
                                        <xsl:attribute name="class">active</xsl:attribute>
                                    </xsl:if>
                                    <span>
                                        <xsl:value-of select="nazev_stranka"/>
                                    </span>
                                </a>
                                <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka)">
                                    <xsl:if test="count(stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1])&gt;0">
                                        <ul>
                                            <xsl:for-each
                                                select="stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1]">
                                                <li>
                                                    <xsl:if test="position()=1">
                                                        <xsl:attribute name="class">first</xsl:attribute>
                                                    </xsl:if>
                                                    <i class="fa fa-chevron-right"></i>
                                                    <a href="{concat('/',key('p','kod_jazyk'),cesta_stranka)}">
                                                        <xsl:attribute name="title">
                                                            <xsl:value-of select="nazev_stranka"/>
                                                        </xsl:attribute>

                                                        <xsl:if test="obecne_informace/cesta_stranka=//root/stranka_detail/stranka/obecne_informace/cesta_stranka">
                                                            <xsl:attribute name="class">active</xsl:attribute>
                                                        </xsl:if>
                                                        <span>
                                                            <xsl:value-of select="nazev_stranka"/>
                                                        </span>
                                                    </a>
                                                </li>
                                            </xsl:for-each>
                                        </ul>
                                    </xsl:if>

                                </xsl:if>
                            </li>
                        </xsl:for-each>
                    </ul>
                </div>
            </xsl:if>
        </xsl:for-each>
    </xsl:template>

    <xsl:template match="vysledek_seznam">
        <xsl:choose>
            <xsl:when test="string-length(//root/parametr_seznam/w)&gt;0">
                <p class="hlavicka_vyhledlavani">vyhledávání fráze "
                    <xsl:value-of select="//root/parametr_seznam/w"/>"
                </p>
                <!--
                                                        <xsl:call-template name="strankovani">
                                                                <xsl:with-param name="query_string">cs</xsl:with-param>
                                                                <xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_projekt</xsl:with-param>
                                                                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
                                                                <xsl:with-param name="kod_jazyk">cs</xsl:with-param>
                                                        </xsl:call-template>
                -->
                <xsl:choose>
                    <xsl:when test="count(vysledek) =0">
                        <div class="zadnyZaznam">Není nalezen žádný záznam pro "
                            <xsl:value-of select="/root/parametr_seznam/w"/>"
                        </div>
                    </xsl:when>
                </xsl:choose>
                <xsl:for-each select="vysledek">
                    <div class="polozka_vyhledlavani">
                        <h3>
                            <a href="{cesta}">
                                <xsl:value-of select="nazev_fulltext"/>
                            </a>
                        </h3>
                        <p>
                            <xsl:value-of select="obsah_fulltext"/>
                        </p>
                    </div>
                </xsl:for-each>
            </xsl:when>
        </xsl:choose>
    </xsl:template>

    <xsl:template match="fulltext_seznam">
        <xsl:choose>
            <xsl:when test="string-length(//root/parametr_seznam/w)&gt;0">
                <p class="hlavicka_vyhledlavani">vyhledávání klíčového slova "
                    <xsl:value-of select="//root/parametr_seznam/w"/>"
                </p>
                <!--
                                                        <xsl:call-template name="strankovani">
                                                                <xsl:with-param name="query_string">cs</xsl:with-param>
                                                                <xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_projekt</xsl:with-param>
                                                                <xsl:with-param name="zobrazit_text">ano</xsl:with-param>
                                                                <xsl:with-param name="kod_jazyk">cs</xsl:with-param>
                                                        </xsl:call-template>
                -->
                <xsl:choose>
                    <xsl:when test="count(fulltext) =0">
                        <div class="zadnyZaznam">Není nalezen žádný záznam pro "
                            <xsl:value-of select="/root/parametr_seznam/w"/>"
                        </div>
                    </xsl:when>
                </xsl:choose>
                <xsl:for-each select="fulltext">
                    <div class="polozka_vyhledlavani">
                        <h3>
                            <a href="/{key('p','kod_jazyk')}{@uri}">
                                <xsl:value-of select="@nazev" disable-output-escaping="yes"/>
                            </a>
                        </h3>
                        <p>
                            <xsl:value-of select="text()" disable-output-escaping="yes"/>
                        </p>
                    </div>
                </xsl:for-each>
            </xsl:when>
        </xsl:choose>
    </xsl:template>


    <xsl:template match="klicove_slovo_seznam">
        <!-- stranka_detail/stranka/klicove_slovo_seznam/klicove_slovo -->
        <xsl:choose>
            <xsl:when test="count(klicove_slovo) &gt; 0">
                <div class="klicova_slova">
                    <h2>Klíčová slova</h2>
                    <ul>
                        <xsl:for-each select="klicove_slovo">
                            <li>
                                <a href="/cs/vyhledavani/?w={nazev_klicove_slovo}">
                                    <xsl:value-of select="nazev_klicove_slovo"/>
                                </a>
                            </li>
                        </xsl:for-each>
                    </ul>
                </div>
            </xsl:when>
        </xsl:choose>
    </xsl:template>
    <xsl:template match="clanek_novinka_seznam">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(clanek)&gt;0">
            <div class="widget_pages">
                <div class="lead-title">
                    <h2>
                        <xsl:value-of select="key('kt','systemove__navigace__clanky')" disable-output-escaping="yes"/>
                    </h2>
                </div>
                <ul>
                    <xsl:for-each select="clanek">
                        <li>
                            <xsl:variable name="url_clanek">
                                <xsl:choose>
                                    <xsl:when test="$url_vcetne_languge_code!=1">
                                        <xsl:value-of select="obecne_informace/cesta_clanek"/>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <xsl:value-of
                                            select="concat('/',key('p','kod_jazyk'),obecne_informace/cesta_clanek)"/>
                                    </xsl:otherwise>
                                </xsl:choose>
                            </xsl:variable>
                            <i class="fa fa-chevron-right"></i>
                            <a href="{$url_clanek}" title="{obecne_informace/perex_clanek}">
                                <strong><xsl:value-of select="obecne_informace/nazev_clanek"/>&#160;/&#160;<xsl:value-of select="obecne_informace/datum_razeni"/></strong>
                                <xsl:if test="obecne_informace/nazev_soubor_obrazek!=''">
                                    <img src="/upload/obrazek/nahled/{obecne_informace/nazev_soubor_obrazek}" alt="image" width="100%"/>
                                </xsl:if>
                                <p>
                                    <xsl:value-of select="substring(obecne_informace/perex_clanek,0,100)"/>...</p>
                            </a>
                        </li>
                    </xsl:for-each>
                </ul>
            </div>
        </xsl:if>
    </xsl:template>
    <xsl:template match="clanek_novinka_seznam" mode="hp">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:if test="count(clanek)&gt;0">
            
                    <xsl:for-each select="clanek[position()&lt;4]">
                        
                            <xsl:variable name="url_clanek">
                                <xsl:choose>
                                    <xsl:when test="$url_vcetne_languge_code!=1">
                                        <xsl:value-of select="obecne_informace/cesta_clanek"/>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <xsl:value-of
                                            select="concat('/',key('p','kod_jazyk'),obecne_informace/cesta_clanek)"/>
                                    </xsl:otherwise>
                                </xsl:choose>
                            </xsl:variable>
                            <p>
                                  <a href="{$url_clanek}" title="{obecne_informace/perex_clanek}">
                                   <xsl:value-of select="obecne_informace/nazev_clanek"/>&#160;/&#160;<xsl:value-of select="obecne_informace/datum_razeni"/>
                                  </a>
                            <br/>
                            
                                <xsl:if test="obecne_informace/nazev_soubor_obrazek!=''">
                                    <a href="{$url_clanek}" title="{obecne_informace/perex_clanek}">
                                      <img src="/upload/obrazek/nahled/{obecne_informace/nazev_soubor_obrazek}" alt="image" width="100%" class="img-responsive" style="margin-top:7px;max-width:300px;"/>
                                    </a>
                               </xsl:if>
                              
                                <xsl:value-of select="substring(obecne_informace/perex_clanek,0,100)"/>...<br/>
                                <a href="{$url_clanek}">číst dále</a></p>
                             
                        
                    </xsl:for-each>
                
        </xsl:if>
    </xsl:template>
    <xsl:template match="promo_hp_seznam">
        <section class="slider-wrapper">
            <div class="row">
                <div class="col-md-8 col-sm-12 col-xs-12">
                    <div class="left-slider mb-30">
                        <div class="tp-banner-container">
                            <div class="tp-banner">
                                <ul>
                                    <xsl:for-each select="promo[obecne_informace/id_typ_promo=1]">
                                        <xsl:sort select="poradi_promo" data-type="number" order="ascending"/>
                                        <li data-transition="random" data-slotamount="2" data-masterspeed="300"
                                            data-thumb="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" data-delay="5000"
                                            data-saveperformance="off" data-title="{nazev_promo}">
                                            
                                            <img src="/upload/obrazek/zvetsena/{obecne_informace/filename_soubor_obrazek}" alt="" data-bgposition="center center"
                                                 data-kenburns="on" data-duration="9000" data-ease="Linear.easeNone"
                                                 data-bgfit="100" data-bgfitend="150" data-bgpositionend="right center"/>
                                            <div class="tp-caption css_medium_light_white lfl tp-resizeme"
                                                 data-x="right" data-hoffset="-50"
                                                 data-y="center" data-voffset="130"
                                                 data-speed="1000"
                                                 data-start="1000"
                                                 data-easing="Power2.easeInOut"
                                                 data-splitin="none"
                                                 data-splitout="none"
                                                 data-elementdelay="0.1"
                                                 data-endelementdelay="0.1"
                                                 data-endspeed="300"
                                                 style="z-index: 2; max-width: auto; max-height: auto; white-space: nowrap;">
                                                 <a href="{obecne_informace/url_promo}" style="color:black;">
                                                  <xsl:value-of select="obecne_informace/nazev_promo"/>
                                                </a>
                                            </div>
                                            <div class="tp-caption css_small_light_white lfr tp-resizeme"
                                                 data-x="right" data-hoffset="-90"
                                                 data-y="center" data-voffset="160"
                                                 data-speed="1000"
                                                 data-start="1000"
                                                 data-easing="Power1.easeInOut"
                                                 data-splitin="none"
                                                 data-splitout="none"
                                                 data-elementdelay="0.1"
                                                 data-endelementdelay="0.1"
                                                 data-endspeed="300"
                                                 data-fsize="20"
                                                 style="z-index: 3; max-width: auto; max-height: auto; white-space: nowrap;">
                                                 <a href="{obecne_informace/url_promo}" style="color:white;">
                                                <xsl:value-of select="obecne_informace/text_promo"/>
                                                </a>
                                            </div>
                                            
                                            <!--
                                               <a href="{obecne_informace/url_promo}">
                                                <img src="/upload/obrazek/zvetsena/{obecne_informace/filename_soubor_obrazek}"
                                                     alt="image"/>
                                            </a>
                                            -->
                                        </li>
                                        
                                    </xsl:for-each>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-12">
                  <xsl:for-each select="//root/stranka_detail/stranka/promo_seznam/promo[obecne_informace/id_typ_promo=2]">
                    <div id="showcase-content1">
                        <div class="custom feature">
                            <div>
                              <a href="{obecne_informace/url_promo}">
                                 <img src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" title="{obecne_informace/nazev_promo}" width="100%" style="max-width:300px;"/>
                                 <span><xsl:value-of select="obecne_informace/nazev_promo"/></span>
                              </a>      
                            </div>
                        </div>
                    </div>
                  </xsl:for-each>
                </div>
            </div>
                        
            
        </section>

    </xsl:template>
    <xsl:template match="promo_seznam" mode="hp_ikony">
        <section class="l-header-region row">
            <div class="large-12 columns">
                <section class="block block-block boxes  colored block-block-1 header">
                    <div class="row text-center ">
                        <xsl:for-each select="promo[obecne_informace/id_typ_promo=2]">
                            <xsl:sort select="poradi_promo"/>
                            <div class="large-3 columns">
                                <div class="box-container">
                                    <a href="{obecne_informace/url_promo}">
                                        <div class="box-icon">
                                            <i class="{obecne_informace/ikona_promo}"></i>
                                        </div>
                                        <h3 class="box-title">
                                            <xsl:value-of select="obecne_informace/anotace_promo"/>
                                        </h3>
                                        <p class="box-body">

                                            <xsl:value-of select="text_promo/text_promo" disable-output-escaping="yes"/>


                                        </p>
                                    </a>
                                </div>
                            </div>
                        </xsl:for-each>
                    </div>
                </section>
            </div>
        </section>

    </xsl:template>
    
    <xsl:template match="chyba">
        
        
        <xsl:choose>
            <xsl:when test="code=401">
                <xsl:choose>
                    <xsl:when test="key('p','kod_jazyk')='cs'">
                        <h1>
                            Přístup odepřen
                        </h1>
                        <p>Omlouváme se, ale stránka kterou požadujete je chráněna. Využijte prosím přihlašovacího
                            formuláře níže.
                        </p>
                        <p>Děkujeme za pochopení.</p>
                    </xsl:when>
                    <xsl:otherwise>
                        <p>Unfortunately, the document you tried to request is protected. Use login form bellow,
                            please.
                        </p>
                        <p>We apologize for any inconvenience.</p>
                    </xsl:otherwise>
                </xsl:choose>
                <xsl:if test="count(//root/stranka_detail/stranka)=0">
                    <xsl:call-template name="login"/>
                </xsl:if>
            </xsl:when>
            <xsl:when test="code=404">
                        <h1>Stránka nenalezena :-(</h1>
                        <p>Omlouváme se, ale stránka kterou požadujete není k dispozici.</p>
                        <p>V případě, že jste se na tuto stránku dostali z nějakého odkazu,
                            <a href="mailto:skvrna@geomap.cz">informujte nás prosím</a>.
                        </p>
                        <p>Děkujeme za pochopení.</p>
            </xsl:when>
            <xsl:otherwise>
                <p>
                    <xsl:value-of select="zprava"/>
                </p>
                <p>V případě dotazů nás prosím kontaktujte na adrese
                    <a href="mailto:support@egsc.cz">support@egsc.cz</a>.
                </p>
            </xsl:otherwise>
        </xsl:choose>
        
    </xsl:template>
    <xsl:template name="login">


        <form action="/{key('p','kod_jazyk')}{//parametr_seznam/nazev_pro_uri}" method="post"
              enctype="multipart/form-data" onsubmit="return proved_md5();" class="loginform">
            <input type="hidden" name="authHash" id="authHash" value=""/>
            <input type="hidden" name="authPrihlasit" value="1"/>
            <fieldset>
                <legend>Přihlašovací formulář</legend>
                <ul>
                    <li>
                        <label for="authLogin" class="required">Uživatelské jméno:</label>
                        <input type="text" name="authLogin" id="authLogin" value="" size="20"/>
                    </li>
                    <li>
                        <label for="authHeslo" class="required">Heslo:</label>
                        <input type="password" name="authHeslo" id="authHeslo" value="" size="20"/>
                    </li>
                    <li class="nobg">
                        <button class="small" type="submit">Přihlásit</button>
                    </li>
                </ul>
            </fieldset>
        </form>
    </xsl:template>
</xsl:stylesheet>
