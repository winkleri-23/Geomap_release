<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output omit-xml-declaration="yes" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd" encoding="UTF-8" media-type="text/html" method="xml" indent="yes"/>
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
    <xsl:decimal-format name="cesky" decimal-separator="," grouping-separator="." digit="#" zero-digit="0"/>
    <xsl:variable name="verze_css_js">1</xsl:variable>
    <xsl:variable name="prvni_verze_ilog">2007</xsl:variable>
    <xsl:key use="name()" name="p" match="//root/parametr_seznam/child::*"/>
    <xsl:key use="name()" name="c" match="//root/cookie_seznam/child::*"/>
    <xsl:key use="name()" name="u" match="//root/uzivatel_detail/uzivatel/child::*/child::*"/>
    <xsl:key use="../nazev_konstanta" name="k" match="//root/konstanta_seznam/konstanta/obecne_informace/hodnota_konstanta"/>
    <xsl:key use="../nazev_konstanta" name="kt" match="//root/konstanta_seznam/konstanta/obecne_informace/hodnota_text_konstanta"/>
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

        <xsl:call-template name="strip-tags">
            <xsl:with-param name="text">
                <xsl:value-of select="key('kt','nazev_website')" disable-output-escaping="yes"/>
            </xsl:with-param>
        </xsl:call-template>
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
        <xsl:value-of select="clanek/nazev_clanek"/>&#160;|&#160;
    </xsl:template>
    <xsl:template match="sortiment_detail" mode="titulek">
        <xsl:value-of select="sortiment/nazev_sortiment"/>&#160;|&#160;
    </xsl:template>
    <!-- Cesta -->
    <xsl:template name="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <ul>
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
                    
            </li>
            <xsl:apply-templates select="//root/stranka_navigace_seznam" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/clanek_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
            <xsl:apply-templates select="//root/sortiment_detail" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
            </xsl:apply-templates>
        </ul>
    </xsl:template>
    <xsl:template match="stranka_navigace_seznam" mode="cesta">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:for-each select="stranka[contains(key('p','nazev_pro_uri'),cesta_stranka) and (cesta_stranka!='/')]">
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
                            
                    <xsl:if test="count(stranka_seznam/stranka[contains(key('p','nazev_pro_uri'),cesta_stranka)])&lt;1">
                        <xsl:attribute name="class">last</xsl:attribute>
                    </xsl:if>
                    <xsl:value-of select="nazev_stranka"/>
                </a>
            </li>
            <xsl:apply-templates select="stranka_seznam" mode="cesta">
                <xsl:with-param name="url_vcetne_languge_code" select="$url_vcetne_languge_code"/>
                <xsl:with-param name="cesta" select="cesta_stranka"/>
                <xsl:with-param name="nazev_pro_uri" select="key('p','nazev_pro_uri')"/>
            </xsl:apply-templates>
        </xsl:for-each>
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
                <a href="{$aktualni_cesta_full}">
                    <xsl:value-of select="nazev_stranka"/>
                </a>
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
                <xsl:value-of select="clanek/nazev_clanek"/>
            </a>
        </li>
		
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
        <html xml:lang="cs" lang="cs">
            <head>
                <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
                <title>
                    Geomap IS
                </title>
                <meta name="Author" content="Euro Grid Support Center s.r.o. (www.egsc.cz); " />
                <link rel="stylesheet" media="screen" type="text/css" href="/css/bootstrap.css" />
                <link rel="stylesheet" media="screen" type="text/css" href="/css/sb-admin.css" />
                <link rel="stylesheet" media="screen" type="text/css" href="/css/custom.css"/>
                <link rel="stylesheet" media="screen" type="text/css" href="/font-awesome/css/font-awesome.min.css" />
                <link rel="stylesheet" media="screen" type="text/css" href="/css/morris-0.4.3.min.css" />
                <link rel="stylesheet" media="screen" type="text/css" href="/css/datepicker3.css"/>
                <link rel="stylesheet" media="screen" type="text/css" href="/css/ico.css"/>
                
                <script type="text/javascript" src="/js/ilog.md5.js"></script>
                <!-- JavaScript -->
                <script src="/js/jquery-1.10.2.js"></script>
                <script src="/js/bootstrap.js"></script>

                <!-- Page Specific Plugins -->
                <script src="/js/raphael-min.js"></script>
                
                <script src="/js/tablesorter/jquery.tablesorter.js"></script>
                <script src="/js/tablesorter/tables.js"></script>
                <script src="/js/bootbox.min.js"></script>
                <script src="/js/jqueryvalidation/jquery.validate.js"></script>
                <script src="/js/jqueryvalidation/messages_cs.js"></script>
                <script src="/js/bootstrap-paginator.js"></script>
                <script src="/js/bootstrap-datepicker.js"></script>
                <script src="/js/bootstrap-datepicker.cs.js"></script>
                <script src="/js/typeahead.bundle.js"></script>
                
                
                <!-- <script type="text/javascript" src="/js/main-1.js"></script> -->
                <script type="text/javascript" src="/js/main.js?v=20240304_01"></script>
                   <xsl:comment>[if lte IE 9]>
                       &lt;script src="/js/respond.min.js"&gt;&lt;/script&gt;
                      &lt;![endif]</xsl:comment>
                    
                
            </head>
            <body>
                <div id="wrapper">

                    <!-- Sidebar -->
                    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                        <!-- Brand and toggle get grouped for better mobile display -->
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                                <span class="sr-only">Navigace</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                            <a class="navbar-brand" href="index.html">
                                <span class="hidden">Geomap IS</span>
                            </a>
                        </div>

                        <!-- Collect the nav links, forms, and other content for toggling -->
                        <div class="collapse navbar-collapse navbar-ex1-collapse">
                            <ul class="nav navbar-nav side-nav">
                                <li class="active">
                                    <a href="#" id="home" class="menu">
                                        <i class="fa fa-dashboard"></i> Home</a>
                                </li>
                                <xsl:if test="//root/uzivatel_detail/uzivatel/role_seznam/role[id_role=2]/id_role">
                                    <li>
                                        <a href="#" id="dashboard" class="menu">
                                            <i class="fa fa-calendar"></i> Dashboard</a>
                                    </li> <li>
                                        <a href="#" id="vzkaznik" class="menu">
                                            <i class="fa fa-bullhorn"></i> Nástěnka</a>
                                    </li>
                                    <li>
                                        <a href="#" id="klienti" class="menu">
                                            <i class="fa fa-suitcase"></i> Klienti</a>
                                    </li>
                                    <li>
                                        <a href="#" id="zakazky" class="menu">
                                            <i class="fa fa-book"></i> Kniha zakázek</a>
                                    </li>
                                    <li>
                                        <a href="#" id="overeni" class="menu">
                                            <i class="fa fa-archive"></i> Kniha ověření</a>
                                    </li>
                                    <li>
                                        <a href="#" id="overeniKopie" class="menu">
                                            <i class="fa fa-archive"></i> Kniha ověření kopií</a>
                                    </li>
                                    <li>
                                        <a href="#" id="uzivatele" class="menu">
                                            <i class="fa fa-users"></i> Uživatelé</a>
                                    </li>
                                    <li>
                                        <a href="#" id="ciselniky" class="menu">
                                            <i class="fa fa-wrench"></i> Číselníky</a>
                                    </li>
                                    
                                </xsl:if>
                            </ul>
                            <xsl:if test="//root/uzivatel_detail/uzivatel/role_seznam/role[id_role=2]/id_role">
                            <ul class="nav navbar-nav navbar-right navbar-user">
                              
                              <li class="dropdown user-dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user"></i> <xsl:value-of select="//root/uzivatel_detail/uzivatel/obecne_informace/nazev_uzivatel"/> <b class="caret"></b></a>
                                <ul class="dropdown-menu">
                                  <li><a href="#"><i class="fa fa-gear"></i> Nastavení</a></li>
                                  <li class="divider"></li>
                                  <li><a href="/cs/?logout=yes"><i class="fa fa-power-off"></i> Odhlásit</a></li>
                                </ul>
                              </li>
                            </ul>
                            </xsl:if>
                        </div>
                    </nav>

                    <div id="page-wrapper">
                        <xsl:choose>
                                <xsl:when test="//root/chyba">
                                    <div class="row">
                                        <div class="col-lg-3">&#160;</div>
                                        <div class="col-lg-6">
                                            <h1 class="mt-40">Přihlášení k systému</h1>
                                            <p>Přihlaste se pomocí následujícího formuláře</p>
                                            <form action="/cs/" class="form-horizontal" method="post" enctype="multipart/form-data" onsubmit="return proved_md5();">
                                                <fieldset>

                                                <!-- Form Name -->
                                                <legend>Přihlašovací formulář</legend>

                                                <!-- Text input-->
                                                <div class="form-group">
                                                  <label class="col-md-4 control-label" for="authLogin">Přihlašovací jméno</label>  
                                                  <div class="col-md-4">
                                                  <input id="authLogin" name="authLogin" type="text" placeholder="e-mailová adresa" class="form-control input-md" required=""/>

                                                  </div>
                                                </div>

                                                <!-- Password input-->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label" for="authHeslo">Přístupové heslo</label>
                                                    <div class="col-md-4">
                                                        <input id="authHeslo" name="authHeslo" type="password" placeholder="heslo" class="form-control input-md" required=""/>

                                                    </div>
                                                </div>

                                                <!-- Button -->
                                                <div class="form-group">
                                                    <label class="col-md-4 control-label" for="singlebutton"></label>
                                                    <div class="col-md-4">
                                                        <button id="singlebutton" name="singlebutton" class="btn btn-primary">Přihlásit</button>
                                                       
                                                        <input type="hidden" name="authHash" id="authHash" value="" />
                                                        <input type="hidden" name="authPrihlasit" id="authHash" value="1" />
                                                    </div>
                                                </div>

                                                </fieldset>
                                            </form>
                                        </div>
                                        <div class="col-lg-3">&#160;</div>
                                    </div>
                                </xsl:when>
                                <xsl:otherwise>
                                    
                                        <xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
                                            startManage();
                                        <xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>   
                                    
                                </xsl:otherwise>
                        </xsl:choose>
                        <!--
                        <div class="row">
                            <div class="col-lg-12">
                                <h1>Přehled zakázek<small>Statistický přehled</small></h1>
                                <ol class="breadcrumb">
                                    <li class="active">
                                        <i class="fa fa-dashboard"></i> Přehled</li>
                                </ol>
            
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-3">
                                <div class="panel panel-info">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <i class="fa fa-desktop fa-5x"></i>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <p class="announcement-heading">6</p>
                                                <p class="announcement-text">založeno</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#">
                                        <div class="panel-footer announcement-bottom">
                                            <div class="row">
                                                <div class="col-xs-6">
                                                    všechny založené
                                                </div>
                                                <div class="col-xs-6 text-right">
                                                    <i class="fa fa-arrow-circle-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="panel panel-warning">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <i class="fa fa-crop fa-5x"></i>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <p class="announcement-heading">2</p>
                                                <p class="announcement-text">ke změření</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#">
                                        <div class="panel-footer announcement-bottom">
                                            <div class="row">
                                                <div class="col-xs-6">
                                                    všechny ke změření
                                                </div>
                                                <div class="col-xs-6 text-right">
                                                    <i class="fa fa-arrow-circle-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
          
                            <div class="col-lg-3">
                                <div class="panel panel-success">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <i class="fa fa-spinner fa-5x"></i>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <p class="announcement-heading">5</p>
                                                <p class="announcement-text">na katastru</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#">
                                        <div class="panel-footer announcement-bottom">
                                            <div class="row">
                                                <div class="col-xs-6">
                                                    všechny na katastru
                                                </div>
                                                <div class="col-xs-6 text-right">
                                                    <i class="fa fa-arrow-circle-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="panel panel-danger">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <i class="fa fa-bell-o fa-5x"></i>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <p class="announcement-heading">3</p>
                                                <p class="announcement-text">čeká na klienta</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#">
                                        <div class="panel-footer announcement-bottom">
                                            <div class="row">
                                                <div class="col-xs-6">
                                                    všechny čekající
                                                </div>
                                                <div class="col-xs-6 text-right">
                                                    <i class="fa fa-arrow-circle-right"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>-->

        
                        <!--<div class="row">
                            <div class="col-lg-3">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">
                                            <i class="fa fa-desktop"></i> Zakázky založené</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover table-striped tablesorter">
                                                <thead>
                                                    <tr>
                                                        <th>Č. zak. <i class="fa fa-sort"></i></th>
                                                        <th>Klient <i class="fa fa-sort"></i></th>
                                                        <th>Zakázka<i class="fa fa-sort"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>103/13</td>
                                                        <td>Skokánek</td>
                                                        <td>RD na 846/16</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                                                    <tr>
                                                        <td>105/13</td>
                                                        <td>Baracom</td>
                                                        <td>RD na 350/119</td>
                                                    </tr>
                                                    <tr>
                                                        <td>103/13</td>
                                                        <td>Skokánek</td>
                                                        <td>RD na 846/16</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                                                    <tr>
                                                        <td>105/13</td>
                                                        <td>Baracom</td>
                                                        <td>RD na 350/119</td>
                                                    </tr>
                      
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-right">
                                            <a href="#">všechny založené <i class="fa fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">
                                            <i class="fa fa-crop"></i> Zakázky ke změření</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover table-striped tablesorter">
                                                <thead>
                                                    <tr>
                                                        <th>Č. zak. <i class="fa fa-sort"></i></th>
                                                        <th>Klient <i class="fa fa-sort"></i></th>
                                                        <th>Zakázka<i class="fa fa-sort"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>103/13</td>
                                                        <td>Skokánek</td>
                                                        <td>RD na 846/16</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                    
                      
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-right">
                                            <a href="#">všechny ke změření <i class="fa fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">
                                            <i class="fa fa-spinner"></i> Zakázky na katastru</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover table-striped tablesorter">
                                                <thead>
                                                    <tr>
                                                        <th>Č. zak. <i class="fa fa-sort"></i></th>
                                                        <th>Klient <i class="fa fa-sort"></i></th>
                                                        <th>Zakázka<i class="fa fa-sort"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>103/13</td>
                                                        <td>Skokánek</td>
                                                        <td>RD na 846/16</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                                                    <tr>
                                                        <td>105/13</td>
                                                        <td>Baracom</td>
                                                        <td>RD na 350/119</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                                                    <tr>
                                                        <td>105/13</td>
                                                        <td>Baracom</td>
                                                        <td>RD na 350/119</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-right">
                                            <a href="#">všechny čekající <i class="fa fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">
                                            <i class="fa fa-bell-o"></i> Zakázky čekající na klienta</h3>
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover table-striped tablesorter">
                                                <thead>
                                                    <tr>
                                                        <th>Č. zak. <i class="fa fa-sort"></i></th>
                                                        <th>Klient <i class="fa fa-sort"></i></th>
                                                        <th>Zakázka<i class="fa fa-sort"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>103/13</td>
                                                        <td>Skokánek</td>
                                                        <td>RD na 846/16</td>
                                                    </tr>
                                                    <tr>
                                                        <td>104/13</td>
                                                        <td>Muška</td>
                                                        <td>parcelace 202/65-70</td>
                                                    </tr>
                                                    <tr>
                                                        <td>105/13</td>
                                                        <td>Baracom</td>
                                                        <td>RD na 350/119</td>
                                                    </tr>
                      
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-right">
                                            <a href="#">všechny čekající <i class="fa fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->

                    </div><!-- /#page-wrapper -->

                </div><!-- /#wrapper -->

                
            </body>
        </html>
    </xsl:template>
    <!-- Obsah -->
    <xsl:template match="vysledek_seznam">
        <xsl:choose>
            <xsl:when test="string-length(//root/parametr_seznam/w)&gt;0">
                <p class="hlavicka_vyhledlavani"> vyhledávání fráze "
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
    <xsl:template match="obrazek_seznam" mode="fotogalerie">
        <xsl:if test="count(obrazek)&gt;0">
            <div class="fotogalerie">
                <xsl:for-each select="obrazek">
                    <span class="img-float-left" style="width:{sirka_nahled_soubor_obrazek}px;">
                        <a href="/upload/obrazek/zvetsena/{filename_soubor_obrazek}" rel="fancybox" name="image" title="{anotace_soubor_obrazek}">
                            <img src="/upload/obrazek/nahled/{filename_soubor_obrazek}" alt="{anotace_soubor_obrazek}"/>
                            <xsl:if test="anotace_soubor_obrazek!=''">
                                <span class="anotace" style="width:{sirka_nahled_soubor_obrazek}px;">
                                    <span>
                                        <xsl:value-of select="anotace_soubor_obrazek"/>
                                    </span>
                                </span>
                            </xsl:if>
                        </a>
                    </span>
                    <xsl:if test="position() mod 3 = 0">
                        <div class="spacer">&#160;</div>
                    </xsl:if> 
                    <!--
                    <xsl:choose>
                        <xsl:when test="sirka_nahled_soubor_obrazek=240">
                            <xsl:if test="position() mod 3 = 0">
                                <div class="spacer">&#160;</div>
                            </xsl:if>    
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:if test="position() mod 4 = 0">
                                <div class="spacer">&#160;</div>
                            </xsl:if>    
                        </xsl:otherwise>
                    </xsl:choose>-->


                </xsl:for-each>
            </div>
        </xsl:if>
    </xsl:template>

    <xsl:template name="formular">
        <xsl:variable name="nazev" select="//root/stranka_detail/stranka/obecne_informace/nazev_formular"/>
        <xsl:choose>
            <xsl:when test="$nazev='registrace_uzivatele'">
                <xsl:call-template name="formular_registrace_uzivatele">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/obecne_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='editace_uzivatele'">
                <xsl:call-template name="formular_editace_uzivatele">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/obecne_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='overeni_emailu'">
                <xsl:call-template name="formular_overeni_emailu">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/obecne_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='zapomenute_heslo'">
                <xsl:call-template name="formular_zapomenute_heslo">
                    <xsl:with-param name="uri" select="//root/stranka_detail/stranka/obecne_informace/uri_formular"/>
                </xsl:call-template>
            </xsl:when>
            <xsl:when test="$nazev='kosik_detail'">
                <xsl:call-template name="formular_kosik">
                    <xsl:with-param name="uri_formular" select="//root/stranka_detail/stranka/obecne_informace/uri_formular"/>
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
	
            <ul class="articles-list">
                <xsl:for-each select="clanek">
                    <li>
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
  			   
           
 			   
    			                                                                
                        <h3>
                            <a href="{$url_clanek}">
                                <xsl:if test="obecne_informace/nazev_soubor_obrazek!=''">
                                    <img src="/upload/obrazek/nahled/{obecne_informace/nazev_soubor_obrazek}" class="left" alt="image"/>
                                </xsl:if> 
                        
                                <xsl:value-of select="obecne_informace/nazev_clanek"/> (<xsl:value-of select="obecne_informace/datum_razeni"/>)
                            </a>
                        </h3>
                        <p>     
                            <a href="{$url_clanek}">
                                <xsl:value-of select="obecne_informace/perex_clanek"/>
                            </a>
                        </p>
                        <div class="spacer">&#160;</div>	
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <xsl:template match="clanek_detail">
        <xsl:if test="not(key('p','mode'))">
            <xsl:for-each select="clanek">
                <h1>
                    <span class="odrazka">&#160;</span>
                    <span class="nadpis">
                        <xsl:value-of select="nazev_clanek" disable-output-escaping="yes"/>
                    </span>
                </h1>
                <hr class="cleaner"/>
                <xsl:if test="obecne_informace/filename_soubor_obrazek">
                    <p class="left">
                        <img alt="{nazev_clanek}" src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" width="{obecne_informace/sirka_nahled_soubor_obrazek}" height="{obecne_informace/vyska_nahled_soubor_obrazek}"/>
                    </p>
                </xsl:if>

                <p class="perex">
                    <xsl:value-of select="obecne_informace/perex_clanek"/>
                </p>
                <xsl:value-of select="obsah_clanek/obsah_clanek" disable-output-escaping="yes"/>
                <xsl:apply-templates select="obrazek_seznam" mode="fotogalerie"/>
            </xsl:for-each>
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
                                    <img alt="{nazev_clanek}" src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" width="{obecne_informace/sirka_nahled_soubor_obrazek}" height="{obecne_informace/vyska_nahled_soubor_obrazek}"/>
                                </p>
                            </xsl:if>
                            <p>
                                <xsl:value-of select="obecne_informace/perex_sortiment"/>
                            </p>
                            <p>
                                Cena: 
                                <strong>
                                    <xsl:value-of select="format-number(obecne_informace/cena_s_dph_sortiment,'###.###,00','cesky')"/> Kč s DPH
                                </strong> (
                                <xsl:value-of select="format-number(obecne_informace/cena_bez_dph_sortiment,'###.###,00','cesky')"/> Kč bez DPH)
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
                                    <img alt="{nazev_clanek}" src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" width="{obecne_informace/sirka_nahled_soubor_obrazek}" height="{obecne_informace/vyska_nahled_soubor_obrazek}"/>
                                </p>
                            </xsl:if>
                            
                            <xsl:for-each select="sortiment_preklad_seznam/sortiment_preklad[id_jazyk=//root/parametr_seznam/id_jazyk]">
                                <p>
                                    <xsl:value-of select="anotace_sortiment_preklad"/>
                                </p>
                            </xsl:for-each>
                            <p>
                                Cena: 
                                <strong>
                                    <xsl:value-of select="format-number(obecne_informace/cena_s_dph_sortiment,'###.##0,00','cesky')"/> Kč s DPH
                                </strong> (
                                <xsl:value-of select="format-number(obecne_informace/cena_bez_dph_sortiment,'###.##0,00','cesky')"/> Kč bez DPH)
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
                            
                            <xsl:for-each select="sortiment_preklad_seznam/sortiment_preklad[id_jazyk=//root/parametr_seznam/id_jazyk]">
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
                                                                <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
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
                                                                <xsl:for-each select="stranka[obecne_informace[je_navigace_stranka=1]]">
                                                                    <li>
                                                                  
                                                                        <xsl:variable name="local_url2">
                                                                            <xsl:choose>
                                                                                <xsl:when test="$url_vcetne_languge_code!=1">
                                                                                    <xsl:value-of select="cesta_stranka"/>
                                                                                </xsl:when>
                                                                                <xsl:otherwise>
                                                                                    <xsl:value-of select="concat('/',key('p','kod_jazyk'),cesta_stranka)"/>
                                                                                </xsl:otherwise>
                                                                            </xsl:choose>
                                                                        </xsl:variable>
                                                                        <a href="{$local_url2}" title="{nazev_stranka}">
                                  									
                                                                            <xsl:if test="starts-with(//root/stranka_detail/stranka/obecne_informace/cesta_stranka,obecne_informace/cesta_stranka) or starts-with(//root/clanek_detail/clanek/obecne_informace/cesta_clanek,obecne_informace/cesta_stranka)">
                                                                                <xsl:attribute name="class">active</xsl:attribute>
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
        <ul>
            <xsl:for-each select="/root/stranka_navigace_seznam/stranka/obecne_informace[je_navigace_stranka=1]">
                <xsl:variable name="url_z_menu">
                    <xsl:value-of select="cesta_stranka"/>
                </xsl:variable>
                <li>
                    <xsl:if test="position()=1">
                        <xsl:attribute name="class">first</xsl:attribute>
                    </xsl:if>
                    <xsl:if test="position()=last()">
                        <xsl:attribute name="class">last</xsl:attribute>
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
                                <xsl:attribute name="class">active</xsl:attribute>
                            </xsl:when>
                        </xsl:choose>
                        <xsl:value-of select="nazev_stranka"/>
                    </a>
                </li>
            </xsl:for-each>
        </ul>
    </xsl:template>
    <xsl:template name="hlavni_submenu">
        <xsl:param name="url_vcetne_languge_code"/>
        <xsl:for-each select="//root/stranka_navigace_seznam/stranka[(cesta_stranka !='/') and contains(//root/parametr_seznam/nazev_pro_uri,cesta_stranka)]">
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
                                    <xsl:for-each select="stranka_seznam/stranka[obecne_informace/je_navigace_stranka=1]">
                                        <li>
                                            <xsl:if test="position()=1">
                                                <xsl:attribute name="class">first</xsl:attribute>
                                            </xsl:if>
                                            <a>
                                                <xsl:attribute name="href">/
                                                    <xsl:value-of select="key('p','kod_jazyk')"/>
                                                    <xsl:value-of select="cesta_stranka"/>
                                                </xsl:attribute>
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
        </xsl:for-each>
    </xsl:template>

    <xsl:template match="vysledek_seznam">
        <xsl:choose>
            <xsl:when test="string-length(//root/parametr_seznam/w)&gt;0">
                <p class="hlavicka_vyhledlavani"> vyhledávání fráze "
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
                <p class="hlavicka_vyhledlavani"> vyhledávání klíčového slova "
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
            <ul class="clanky_seznam_polozka">
                <xsl:for-each select="clanek">
                    <li>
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
                        <xsl:if test="obecne_informace/nazev_soubor_obrazek!=''">
                            <img src="/upload/obrazek/nahled/{obecne_informace/nazev_soubor_obrazek}" class="left" alt="image"/>
                        </xsl:if>  			   
    			                                                                
                        <h3>
                            <a href="{$url_clanek}">
                                <xsl:value-of select="obecne_informace/nazev_clanek"/> (
                                <xsl:value-of select="substring(obecne_informace/datum_publikovani_zahajeni_clanek,1,2)"/>.
                                <xsl:value-of select="substring(obecne_informace/datum_publikovani_zahajeni_clanek,4,2)"/>.
                                <xsl:value-of select="substring(obecne_informace/datum_publikovani_zahajeni_clanek,7,4)"/>)
                            </a>
                        </h3>
                        <p>     
                            <a href="{$url_clanek}">
                                <xsl:value-of select="obecne_informace/perex_clanek"/>
                            </a>
                        </p>
  				
                    </li>
                </xsl:for-each>
            </ul>
        </xsl:if>
    </xsl:template>
    <xsl:template match="promo_seznam">
        <ul id="slider">
            <xsl:for-each select="promo">
                <li>
                    <img src="/upload/obrazek/nahled/{obecne_informace/filename_soubor_obrazek}" alt="image">
                        <xsl:if test="position()=1">
                            <xsl:attribute name="class">active</xsl:attribute>
                        </xsl:if>
                    </img>
                </li>			 
            </xsl:for-each>
        </ul>
    </xsl:template>
    <xsl:template match="chyba">
        <h1>
            Při zpracování došlo k chybě:
        </h1>
        <p>
            <xsl:choose>
                <xsl:when test="code=401">
                    <xsl:choose>
                        <xsl:when test="key('p','kod_jazyk')='cs'">
                            <p>Omlouváme se, ale stránka kterou požadujete je chráněna. Využijte prosím přihlašovacího formuláře níže.</p>
                            <p>Děkujeme za pochopení.</p>
                        </xsl:when>
                        <xsl:otherwise>
                            <p>Unfortunately, the document you tried to request is protected. Use login form bellow, please.</p>
                            <p>We apologize for any inconvenience. </p>
                        </xsl:otherwise>
                    </xsl:choose>
                    <xsl:if test="count(//root/stranka_detail/stranka)=0">
                        <xsl:call-template name="login"/>
                    </xsl:if>
                </xsl:when>
                <xsl:when test="code=404">
                    <xsl:choose>
                        <xsl:when test="key('p','kod_jazyk')='cs'">
                            <h1>Stránka nenalezena</h1>
                            <p>Omlouváme se, ale stránka kterou požadujete není k dispozici.</p>
                            <p>V případě, že jste se na tuto stránku dostali z nějakého odkazu, 
                                <a href="mailto:support@egsc.cz">informujte nás prosím</a>.
                            </p>
                            <p>Děkujeme za pochopení.</p>
                        </xsl:when>
                        <xsl:otherwise>
                            <h1>Page not found!</h1>
                            <p>Unfortunately , the document you tried to request does not exist. </p>
                            <p>Please 
                                <a href="mailto:support@egsc.cz">let us know</a> where did you found this broken link.
                            </p>
                            <p>We apologize for any inconvenience. </p>
                        </xsl:otherwise>
                    </xsl:choose>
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
        </p>
    </xsl:template>
    <xsl:template name="login">
		
	
        <form action="/{key('p','kod_jazyk')}{//parametr_seznam/nazev_pro_uri}" method="post" enctype="multipart/form-data" onsubmit="return proved_md5();" class="loginform">
            <input type="hidden" name="authHash" id="authHash" value=""/>
            <input type="hidden" name="authPrihlasit" value="1"/>
            <fieldset>
                <legend>Přihlašovací formulář</legend>
                <ul>
                    <li>
                        <label for="authLogin" class="required">Uživatelské jméno:</label>
                        <input type="text" name="authLogin" id="authLogin" value="" size="20" />
                    </li>
                    <li>
                        <label for="authHeslo" class="required">Heslo:</label>
                        <input type="password" name="authHeslo" id="authHeslo" value="" size="20" />
                    </li>
                    <li class="nobg">
                        <button type="submit">Přihlásit</button>
                    </li>
                </ul>
            </fieldset>
        </form>
    </xsl:template>
</xsl:stylesheet>
