<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output omit-xml-declaration="yes" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd" encoding="utf-8" media-type="text/html" method="xml" indent="no"/>
    <xsl:include href="obecne-class-ico.xsl" />
    <xsl:include href="admin-strankovani.xsl"/>
    <xsl:include href="obecne-nl2br.xsl"/>
    <xsl:variable name="prvni_verze_ilog">2007</xsl:variable>
    <xsl:variable name="ver">?1</xsl:variable>
    <xsl:variable name="nazev_modul">
        <xsl:value-of select="//root/parametr_seznam/modul"/>
    </xsl:variable>
    <xsl:variable name="predfiltr">
        <xsl:choose>
            <xsl:when test="//root/parametr_seznam/predfiltr/predfiltr">
                <xsl:value-of select="//root/parametr_seznam/predfiltr/predfiltr"/>
            </xsl:when>
            <xsl:otherwise>
                <xsl:value-of select="//root/parametr_seznam/predfiltr"/>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:variable>
    <xsl:variable name="modul">
        <xsl:value-of select="translate(//root/parametr_seznam/modul,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstubwxyz')"/>
    </xsl:variable>
    <xsl:variable name="akce">
        <xsl:value-of select="//root/parametr_seznam/akce"/>
    </xsl:variable>
    <xsl:variable name="root">
        <xsl:value-of select="$modul"/>_<xsl:value-of select="$akce"/>
    </xsl:variable>
    <xsl:variable name="id_sloupec">
        <xsl:value-of select="//root/modul/databaze/id_sloupec/@nazev"/>
    </xsl:variable>
    <xsl:variable name="nazev_sloupec">
        <xsl:value-of select="//root/modul/databaze/nazev_sloupec/@nazev"/>
    </xsl:variable>
    <xsl:variable name="id_zaznam">
        <xsl:value-of select="//root/parametr_seznam/id_zaznam"/>
    </xsl:variable>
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
    <xsl:variable name="base">https://<xsl:value-of select="//root/rparametr_seznam/domena"/>/</xsl:variable>
    <xsl:key use="../@ident" name="preklad" match="fraze_seznam/fraze/preklad[@lang=//root/parametr_seznam/lang]"/>
	
    <!-- HLAVNÍ TEMPLATE -->
    <xsl:template match="root">
        <html xml:lang="cs" lang="cs">
            <head>
                <meta http-equiv="content-type" content="text/html; charset=utf-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

                <title>
                    <xsl:value-of select="key('preklad','general-interface-egsc-cms')"/>
                    <xsl:if test="parametr_seznam/modul">
                        | <xsl:value-of select="key('preklad',modul/obecne_informace/popisek)"/>
                    </xsl:if>
                    <!--<xsl:value-of select="titulek" disable-output-escaping="yes"/>-->
                                    
                </title>
                <script type="text/javascript" src="/js/jquery-2.1.1.js{$ver}"></script>
                <script type="text/javascript" src="/js/dropzone/dropzone.js{$ver}"></script>
                <link rel="stylesheet" type="text/css" media="screen" href="/css/ico.css{$ver}" />
                <link rel="stylesheet" type="text/css" media="screen" href="/css/dropzone/dropzone.css{$ver}" />
                <link href="/css/bootstrap.min.css{$ver}" rel="stylesheet"></link>
                <!--<link href="/font-awesome/css/font-awesome.css" rel="stylesheet"></link>-->
                <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css"/>

                <link href="/css/animate.css{$ver}" rel="stylesheet"></link>
                <link href="/css/style.css{$ver}" rel="stylesheet"></link>
                <link href="/css/plugins/datapicker/datepicker3.css{$ver}" rel="stylesheet"></link>
                <link href="/css/bootstrap-datetimepicker.css{$ver}" rel="stylesheet"></link>
                <link href='https://fonts.googleapis.com/css?family=Open+Sans&amp;subset=latin,latin-ext' rel='stylesheet' type='text/css'></link>
                <link href="/css/plugins/iCheck/custom.css{$ver}" rel="stylesheet"></link>
				
                                
                <xsl:if test="$akce='editace' and $id_zaznam&gt;0">
                    <script type="text/javascript" src="/jscripts/external_link_list_url.php"></script>
                    <script type="text/javascript" src="/jscripts/external_image_list_url.php"></script>
                                
                    <xsl:apply-templates select="modul_data" mode="editace_javascript"/>
                    
                </xsl:if>
                <xsl:if test="$akce='editace' and $id_zaznam&lt;0">
                    <xsl:apply-templates select="modul" mode="editace_javascript"/>
                </xsl:if>
                                
            </head>
            <body>
                <xsl:if test="(parametr_seznam/uzivatel/login)">
                    <xsl:attribute name="data-a"><xsl:value-of select="parametr_seznam/uzivatel/auth_upload"/></xsl:attribute>
                </xsl:if>
                <div id="wrapper"> 
                    <xsl:apply-templates select="skupina_modulu_seznam" />
                    <div id="page-wrapper" class="gray-bg">
                        <div class="row border-bottom">
                            <nav class="navbar navbar-static-top" role="navigation" style="margin-bottom: 0">
                                <div class="navbar-header">
                                    <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#" title="zobrazit/skrýt menu"><i class="fa fa-bars"></i> </a>
                                </div>
                                <ul class="nav navbar-top-links navbar-right">                
                                                       
                                        
                                    <xsl:choose>
                                        <xsl:when test="not(parametr_seznam/uzivatel/login)">
                                            <li> 
                                                <xsl:value-of select="key('preklad','interface-not-login')"/>
                                            </li> 
                                        </xsl:when>
                                        <xsl:otherwise>
                                            <li> <strong>
                                                    <xsl:value-of select="parametr_seznam/uzivatel/nazev_uzivatel" disable-output-escaping="yes"/>
                                                </strong>
                                            </li>  
                                            <li>
                                                <a href="{$link_odhlaseni}">
                                                    <i class="fa fa-unlock"></i>
                                                    <xsl:value-of select="key('preklad','interface-logout')"/>
                                                </a>
                                            </li>
                                            <li> 
                                                <a href="{$link_zmena_hesla}" title="{key('preklad','interface-password-change')}">
                                                    <i class="fa fa-wrench"></i>
                                                </a>
                                            </li>
                                            <li> 
                                                <a href="/scripts/sprava-prekladu.php" title="{key('preklad','interface-translation-administration')}">
                                                    <i class="fa fa-language"></i>
                                                </a>
                                            </li>
                                        </xsl:otherwise>
                                    </xsl:choose>
                                    <li> 
                                        <a href="/">
                                            <i class="fa fa-globe"></i>
                                            <xsl:value-of select="key('preklad','interface-leave-administration')"/>
                                        </a>
                                    </li> 
                                                    
                                     
                                </ul> 
                            </nav>
                        </div>
                        <div class="row wrapper border-bottom white-bg page-heading"> 
                            <div class="col-lg-12">                      
                                
                                    <xsl:choose>
                                        <xsl:when test="parametr_seznam/modul">
                                        
                                            <h2>
                                                <i class="fa {modul/@ico}"></i>&#160;
                                                <xsl:value-of select="key('preklad',modul/obecne_informace/popisek)" disable-output-escaping="yes"/>
                                            </h2>
                                            <xsl:if test="modul/obecne_informace/napoveda!=''">
                                                <p>
                                                    <xsl:value-of select="key('preklad',modul/obecne_informace/napoveda)" disable-output-escaping="yes"/>
                                                </p>
                                            </xsl:if>
                                        </xsl:when>
                                        <xsl:when test="count(modul)=0 and count(chyba)=0">
							
                                            <h2> 
                                                <i class="fa fa-home"></i>&#160;
                                                <xsl:value-of select="key('preklad','interface-welcome-to-cms')"/>
                                            </h2>
                                            <p>
                                                <xsl:value-of select="key('preklad','interface-continue-to-choice-modul')"/>
                                            </p>
                                        </xsl:when>
                                    </xsl:choose>
                                
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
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
                        </div>
                    </div>
                </div>
                
                <!-- Zaklad -->
                <!--<script type="text/javascript" src="/js/ilog.md5.js{$ver}"></script>
                <script type="text/javascript" src="/js/twin-bcrypt.min.js{$ver}"></script>-->
                <script type="text/javascript" src="/js/ilog.admin.js{$ver}"></script>
                <script type="text/javascript" src="/js/ilog.admin.rozsirujici-funkcionalita.js{$ver}"></script>
                <!-- /Zaklad -->
                <!-- TinyMCE -->
                <script type="text/javascript" src="/jscripts/tinymce/jquery.tinymce.min.js{$ver}"></script>
                <script type="text/javascript" src="/jscripts/tinymce/tinymce.min.js{$ver}"></script>
                <!-- /TinyMCE -->
                <!-- jQuery - Uploadify -->
                <link rel="stylesheet" type="text/css" media="screen" href="/js/jquery.uploadify/uploadify.css{$ver}" />
                <script type="text/javascript" src="/js/jquery.uploadify/swfobject.js{$ver}"></script>
                <script type="text/javascript" src="/js/jquery.uploadify/jquery.uploadify.v2.1.0.js{$ver}"></script>
                <!-- / jQuery - Uploadify -->
                <script type="text/javascript" src="/js/plugins/fancybox/jquery.fancybox.js{$ver}"></script>
                <script type="text/javascript" src="/js/plugins/fancybox/helpers/jquery.fancybox-buttons.js{$ver}"></script>
                <link href="/js/plugins/fancybox/jquery.fancybox.css{$ver}" rel="stylesheet"></link>
                <link href="/js/plugins/fancybox/helpers/jquery.fancybox-buttons.css{$ver}" rel="stylesheet"></link>
                <script type="text/javascript">
                    var hlaskaOdhlaseni = "<xsl:value-of select="key('preklad','general-interface-automatic-logout')"/>";
                    var hlaskaOdeberSkupinu = "<xsl:value-of select="key('preklad','interface-remove-post')"/>";
                    var hlaskaDuplikujSkupinu = "<xsl:value-of select="key('preklad','interface-duplicate-post')"/>";
                    
                    var hlaskaOpravduSmazat = "<xsl:value-of select="key('preklad','interface-really-to-delete')"/>"; 
                    var hlaskaOdeberSkupinu = "<xsl:value-of select="key('preklad','interface-remove-post')"/>"; 
                    var hlaskaPotvrdte = "<xsl:value-of select="key('preklad','interface-confirm')"/>"; 
                    var hlaskaUzivatelskaPodpora = "<xsl:value-of select="key('preklad','interface-user-support')"/>";  
                    var hlaskaZobrazFiltr = '<i class="fa fa-chevron-down"></i>&#160;'+
                    '<xsl:value-of select="key('preklad','interface-show-filter')"/>';
                    var hlaskaSkryjFiltr = '<i class="fa fa-chevron-up"></i>&#160;'+
                    '<xsl:value-of select="key('preklad','interface-hide-filter')"/>';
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
                
                <!-- Mainly scripts -->
                
                <script src="/js/bootstrap.min.js{$ver}"></script>
                <script src="/js/plugins/metisMenu/jquery.metisMenu.js{$ver}"></script>
                <script src="/js/plugins/slimscroll/jquery.slimscroll.min.js{$ver}"></script>
                <script src="/js/plugins/iCheck/icheck.min.js{$ver}"></script>
                
                <script src="/js/plugins/validate/jquery.validate.min.js{$ver}"></script>
                <script src="/js/plugins/validate/messages_cs.js{$ver}"></script>
                
                <!-- Custom and plugin javascript -->
                <script src="/js/inspinia.js{$ver}"></script>
                <!--<script src="/js/plugins/pace/pace.min.js"></script>-->
                
                 <!-- Data picker -->
                <script src="/js/plugins/datapicker/bootstrap-datepicker.js{$ver}"></script>
                <script src="/js/plugins/datapicker/bootstrap-datepicker.cs.js{$ver}"></script>
                
                <script src="/js/moment.js{$ver}"></script>
                <script src="/js/cs.js{$ver}"></script>
                <script src="/js/bootstrap-datetimepicker.min.js{$ver}"></script>
                
   
                <xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
                link_list_array=""; 
                image_list_array="";
                <xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
            </body>
        </html>
    </xsl:template>


    <!-- VRÁCENÍ HODNOTY POLOŽKY NA ZÁKLADĚ SKUPINY A POLOŽKY -->
    <xsl:template name="vrat_hodnotu_polozky">
        <xsl:param name="skupina"/>
        <xsl:param name="polozka"/>
        <xsl:param name="index"/>
        <xsl:choose>
            <xsl:when test="$index">
                <xsl:value-of select="//root/child::node()[name()=$root]/child::node()[name()=$modul]/child::node()[name()=concat($skupina,'_seznam')]/child::node()[name()=$skupina and position()=$index]/child::node()[name()=$polozka]/text()"/>
            </xsl:when>
            <xsl:otherwise>
                <xsl:value-of select="//root/child::node()[name()=$root]/child::node()[name()=$modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]/text()"/>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>


    <!-- NAVIGACE -->
    <xsl:template match="skupina_modulu_seznam">
        
        <nav class="navbar-default navbar-static-side" role="navigation">        
            <div class="sidebar-collapse">
                <ul class="nav side-menu" id="side-menu">  
                    <li class="nav-header">
                       
                        <div class="logo-element">
                            CMS EGSC
                        </div>
                    </li>
                    <li>
                      <xsl:if test="count(//root/modul)=0 and count(//root/chyba)=0 ">
                                <xsl:attribute name="class">active</xsl:attribute>
                            </xsl:if>
                        <a>
                            <xsl:attribute name="href">/admin/</xsl:attribute>
                           
                            <i class="fa fa-home"></i>
                            <span class="nav-label">
                                <xsl:value-of select="key('preklad','interface-intro')"/>
                            </span>
                            <span class="fa arrow"></span>
                        </a>
                    </li>
                
                <xsl:if test="//root/parametr_seznam/uzivatel/login">
                    <xsl:for-each select="skupina[@nazev=//root/modul_seznam/modul/skupina_modulu]">
                        <xsl:sort select="@poradi" data-type="number" order="ascending"/>
                        <xsl:variable name="n" select="@nazev"/>
                        <li>
                            <xsl:if test="count(/root/modul_seznam/modul[skupina_modulu=$n][nazev_modul=/root/parametr_seznam/modul])&gt;0">
                                  <xsl:attribute name="class">active</xsl:attribute>
                              </xsl:if>
                        <a href="#">
                            <i class="fa {@ico}"></i> 
                            <span class="nav-label">
                                <xsl:value-of select="key('preklad',concat('group-modul-',@nazev))"/>
                            </span>
                            <span class="fa arrow"></span>
                        </a>   
                        
                        
                        <ul class="nav nav-second-level">  
                            <li>
                                <xsl:if test="@class!=''">
                                    <xsl:attribute name="class">active</xsl:attribute>
                                </xsl:if>
                               <xsl:if test="count(/root/modul_seznam/modul[skupina_modulu=$n][nazev_modul=/root/parametr_seznam/modul])&gt;0">
                                  <xsl:attribute name="class">active</xsl:attribute>
                              </xsl:if>
                            </li>
                                 
                                <xsl:apply-templates select="//root/modul_seznam">
                                    <xsl:with-param name="skupina_modulu">
                                        <xsl:value-of select="@nazev"/>
                                    </xsl:with-param>
                                </xsl:apply-templates>
                        </ul>
                        </li>
                    </xsl:for-each>
                </xsl:if>
                </ul>
            </div>
        </nav>
    </xsl:template>
    <xsl:template match="modul_seznam">
        <xsl:param name="skupina_modulu"/>
        <xsl:if test="count(modul[skupina_modulu=$skupina_modulu])&gt;0">
            
                <xsl:for-each select="modul[skupina_modulu=$skupina_modulu]">
                    <xsl:sort select="popisek_modul" order="ascending" lang="cs"/>
                    <li>
                       <xsl:if test="nazev_modul=/root/parametr_seznam/modul">
                                <xsl:attribute name="class">active</xsl:attribute>
                            </xsl:if>
                        <a>
                            <xsl:variable name="modul">
                                <xsl:value-of select="nazev_modul"/>
                            </xsl:variable>
                            <xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:if test="count(//root/cookie_seznam/filtr/child::*[name()=$modul])&gt;0">?zrusFiltr=true</xsl:if></xsl:attribute>
                            
                            <i class="fa {ico_modul}"></i> 
                            <xsl:value-of select="key('preklad',popisek_modul)"/>
                            
                        </a>
                    </li>
                </xsl:for-each>
            
        </xsl:if>
    </xsl:template>


    <!-- PŘIHLÁŠENÍ UŽIVATELE -->
    <xsl:template name="prihlaseni">
        <xsl:param name="status_code" select="//root/status_code"/>
        <xsl:choose>
            <xsl:when test="$status_code='401' or $status_code='400'">
                <div class="row m-t-lg">
                    <div class="col-lg-6">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <xsl:value-of select="key('preklad','interface-login-form')" disable-output-escaping="yes"/>
                            </div>
                            <div class="ibox-content form-horizontal">
                                <div class="form-group">
                            
                                    <div class="col-lg-12">
                                        <xsl:value-of select="key('preklad','general-interface-error-401')" disable-output-escaping="yes"/>
                                    </div>
                                </div>
                                <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                    <!--<input type="hidden" name="authHash" id="authHash" value=""/>-->
                                    <input type="hidden" name="authPrihlasit" value="1"/>
                    
                                    <div class="form-group">
                                        <label for="authLogin" class="required col-sm-6 control-label">
                                            <xsl:value-of select="key('preklad','general-user-name')"/>:</label>
                                        <input type="text" name="authLogin" id="authLogin" value="" size="20" class="col-sm-4"/>
                                    </div>
                        
                                    <div class="form-group">						
                                        <label for="authHeslo" class="required col-sm-6 control-label">
                                            <xsl:value-of select="key('preklad','general-password')" disable-output-escaping="yes"/>:</label>
                                        <input type="password" name="authHeslo" id="authHeslo" value="" size="20" class="col-sm-4" />
                                    </div>
                        		
                                    <div class="form-group">
                                        <div class="col-sm-6"></div>						
                                        <div class="col-sm-6">
                                            <button class="btn btn-sm btn-primary" type="submit">
                                                <xsl:value-of select="key('preklad','interface-login')" disable-output-escaping="yes"/>
                                            </button>
                                        </div>						
                                    </div>						
                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
            </xsl:when>
        </xsl:choose>
    </xsl:template>


    <!-- SEZNAM ZÁZNAMŮ - FILTROVANI -->
    <xsl:template match="modul" mode="filtrovani">
        
		
        <xsl:if test="count(skupina_seznam/skupina/polozka_seznam/polozka[@filtrovatelne='1'])">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>
                        <xsl:value-of select="key('preklad','general-interface-filtering')"/>
                    </h5>&#160;
                    <a href="#" class="btn btn-white btn-sm" onclick="zobraz_filtrovani(); return false;" id="zobrazeni_filtru">
                        <i class="fa fa-chevron-down"></i>&#160;
                        <xsl:value-of select="key('preklad','interface-show-filter')"/>
                    </a>&#160;
                    <a class="btn btn-warning btn-sm" onclick="location.href=location.href+(location.href.indexOf('?') &gt; 0 ? '&amp;' : '?')+'zrusFiltr=true'; this.disabled=true">
                        <i class="fa fa-times-circle"></i>&#160;
                                            <xsl:value-of select="key('preklad','interface-filter-off')"/>
                                        </a>
                </div>
                <div class="ibox-content">
                    <form enctype="multipart/form-data" method="post" class="form-horizontal">
                        <input type="hidden" name="XML" value="0"/>
                        
                    
					
                            <div class="btn-group">
                                <xsl:for-each select="predfiltr_seznam/predfiltr[@povoleno=1]">
                            
                                    <xsl:choose>
                                        <xsl:when test="@nazev=$predfiltr">
                                            <strong class="btn btn-primary btn-sm active">
                                                <xsl:value-of select="key('preklad',@popisek)"/>
                                                <xsl:if test="count(//root/cookie_seznam/filtr/child::node()[name()=$modul])&gt;0"> (filtrované)</xsl:if>
                                            </strong>
                                            
                                        </xsl:when>
                                        <xsl:otherwise>
                                            <a class="btn btn-white btn-sm">
                                                <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="@nazev"/>/</xsl:attribute>
                                                <xsl:value-of select="key('preklad',@popisek)"/>
                                            </a>
                                        </xsl:otherwise>
                                    </xsl:choose>
                                </xsl:for-each>
                            </div>
					
                            <div  id="tabulka_filtrovani">
                                <xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@filtrovatelne='1']">
                                    <xsl:variable name="skupina">
                                        <xsl:value-of select="../../@nazev"/>
                                    </xsl:variable>
                                    <xsl:variable name="polozka">
                                        <xsl:value-of select="@nazev"/>
                                    </xsl:variable>
                                    <div class="form-group">
                                
                                        <label class="col-xs-4 col-sm-4 col-md-2 control-label">
                                            <xsl:attribute name="for">filtrovani_<xsl:value-of select="$polozka"/></xsl:attribute>
                                            <xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
                                        </label>
                                        <div class="col-xs-8 col-sm-8 col-md-6">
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
                                                                <xsl:attribute name="value">
                                                                    <xsl:value-of select="id_polozka"/>
                                                                </xsl:attribute>
                                                                <xsl:if test="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]=id_polozka">
                                                                    <xsl:attribute name="selected">selected</xsl:attribute>
                                                                </xsl:if>
                                                                <xsl:choose>
                                                                    <xsl:when test="$preklad=1">
                                                                        <xsl:value-of select="key('preklad',nazev_polozka)"/>
                                                                    </xsl:when>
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
                                                        <xsl:attribute name="value">
                                                            <xsl:value-of select="//root/cookie_seznam/filtr/child::node()[name()=$nazev_modul]/child::node()[name()=$skupina]/child::node()[name()=$polozka]"/>
                                                        </xsl:attribute>
                                                        <xsl:attribute name="style">width: 99%;</xsl:attribute>
                                                    </input>
                                                </xsl:otherwise>
                                            </xsl:choose>
                                        </div>
                                    </div>
                                </xsl:for-each>
                            
                                <div class="form-group">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-6">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-check-circle"></i>&#160;
                                            <xsl:value-of select="key('preklad','general-interface-apply-filter')"/>
                                        </button>
								&#160;
                                        <button type="button" class="btn btn-warning btn-sm" onclick="location.href=location.href+(location.href.indexOf('?') &gt; 0 ? '&amp;' : '?')+'zrusFiltr=true'; this.disabled=true">
                                            <i class="fa fa-times-circle"></i>&#160;
                                            <xsl:value-of select="key('preklad','interface-filter-off')"/>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        
                    </form>
                </div>
            </div>
        </xsl:if>
       
    </xsl:template>
	
    <!-- SEZNAM ZÁZNAMŮ - DATA -->
    <xsl:template match="modul_data" mode="seznam">
        
        <xsl:choose>
            <xsl:when test="count(modul)&gt;0">
                
                <div class="ibox float-e-margins">
                    <div class="ibox-title" style="line-height:30px;padding-top:8px;">Seznam záznamů modulu
                         <div style="text-align:right;float:right;">
                        <xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=1 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')]">
                                        <a>
                                            <xsl:attribute name="class">
                                                <xsl:choose>
                                                    <xsl:when test="@nazev='export'">btn btn-info btn-sm</xsl:when>
                                                    <xsl:when test="@nazev='editace'">btn btn-success btn-sm</xsl:when>
                                                    <xsl:otherwise>btn btn-primary</xsl:otherwise>
                                                </xsl:choose>
                                            </xsl:attribute>
                                            <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/-1/<xsl:value-of select="@nazev"/>/</xsl:attribute>
                                            <xsl:choose>
                                                <xsl:when test="@nazev='export'">
                                                    <i class="fa fa-file-excel-o"></i>&#160;
                                                </xsl:when>
                                                <xsl:when test="@nazev='editace'">
                                                    <i class="fa fa-plus-circle"></i>&#160;
                                                </xsl:when>
                                            </xsl:choose>
                                            <xsl:value-of select="key('preklad',@popisek)"/>
                                        </a>&#160;
                                    </xsl:for-each>
                         </div>
                    </div>
                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <xsl:call-template name="strankovani">
                                    <xsl:with-param name="nazev_parametr_cislo_stranky">cislo_stranky_<xsl:value-of select="$modul"/></xsl:with-param>
                                </xsl:call-template>
                            </div>
                            <!--<div class="col-sm-3">
                                <p align="right">
                                    
                                </p>
                            </div>-->
                        </div>
                        <xsl:variable name="je_jazykovy_ciselnik">
                            <xsl:choose>
                                <xsl:when test="$nazev_modul='barva_rukojeti'">1</xsl:when>
                                <xsl:when test="$nazev_modul='dostupnost'">1</xsl:when>
                                <xsl:when test="$nazev_modul='klip'">1</xsl:when>
                                <xsl:when test="$nazev_modul='material_cepele'">1</xsl:when>
                                <xsl:when test="$nazev_modul='material_rukojeti'">1</xsl:when>
                                <xsl:when test="$nazev_modul='pouzdro'">1</xsl:when>
                                <xsl:when test="$nazev_modul='stitek_sortiment'">1</xsl:when>
                                <xsl:when test="$nazev_modul='typ_cepele'">1</xsl:when>
                                <xsl:when test="$nazev_modul='typ_pojistka'">1</xsl:when>
                                <xsl:when test="$nazev_modul='typ_sortiment'">1</xsl:when>
                                <xsl:when test="$nazev_modul='typ_uprava_cepel'">1</xsl:when>
                                <xsl:when test="$nazev_modul='urceni_noze'">1</xsl:when>
                                <xsl:when test="$nazev_modul='zeme_puvodu'">1</xsl:when>
                                <xsl:when test="$nazev_modul='znacka_sortiment'">1</xsl:when>
                                <xsl:when test="$nazev_modul='zpusob_otevirani'">1</xsl:when>
                                <xsl:otherwise>0</xsl:otherwise>
                            </xsl:choose>
                        </xsl:variable>
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <xsl:if test="$nazev_modul='obrazek'">
                                        <th>
                                            <xsl:value-of select="key('preklad','general-interface-preview')"/>
                                        </th>
                                    </xsl:if>
                                    <xsl:choose>
                                        <xsl:when test="$je_jazykovy_ciselnik=1">
                                            <th>
                                                <xsl:value-of select="key('preklad','general-language-czech')"/>
                                            </th>
                                            <th>
                                                <xsl:value-of select="key('preklad','general-language-english')"/>
                                            </th>
                                        </xsl:when>
                                        <xsl:when test="$nazev_modul='sortiment'">
                                             <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-image')"/>
                                            </th>
                                        </xsl:when>
                                        <xsl:when test="$nazev_modul='mailing_adresy'">
                                             <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-title')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-surname')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-anotation')"/>
                                            </th>
                                        </xsl:when>
                                        <xsl:when test="$nazev_modul='akreditace'">
                                             <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','modul-product-assortment-title')"/>
                                            </th>
                                        </xsl:when>
                                        <xsl:when test="$nazev_modul='objednavka'">
                                             <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-status')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-vs')"/>
                                            </th>
                                             <th>
                                                <xsl:value-of select="key('preklad','general-price-with-vat')"/>
                                            </th>
                                        </xsl:when>
                                        
                                        <xsl:when test="$nazev_modul='uredni_deska'">
                                            <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                              <th style="text-align:center;">Od</th>
                                              <th style="text-align:center;">Do</th>
                                         </xsl:when>
                                        <xsl:when test="$nazev_modul='clanek'">
                                            <th style="text-align:center;">Datum</th>
                                            <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                         </xsl:when>
                                        <xsl:when test="$nazev_modul='uzivatel'">
                                            <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                            <th style="width:100px;">Foto</th>
                                            <th style="">Akreditace (do)</th>
                                         </xsl:when>
                               
                                        <xsl:otherwise>
                                            <th>
                                                <xsl:value-of select="key('preklad','interface-post')"/>
                                            </th>
                                        </xsl:otherwise>
                                    </xsl:choose>
                                    
                                    <!--<xsl:if test="count(modul/skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
                                        <th colspan="2">
                                            <xsl:value-of select="key('preklad','general-system-information')"/>
                                        </th>
                                    </xsl:if>-->
                                    <xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
                                        <th rowspan="1" style="width:200px;">
                                             <xsl:if test="$nazev_modul='objednavka'">
                                                 <xsl:attribute name="style">width:250px</xsl:attribute>
                                             </xsl:if>
                                             &#160;
                                            <!--<xsl:value-of select="key('preklad','general-interface-action')"/>-->
                                        </th>
                                    </xsl:if>
                                    
                                </tr>
                                <!--<xsl:if test="count(modul/skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
                                    <tr>
                                        <th>
                                            <xsl:value-of select="key('preklad','interface-insert')"/>
                                        </th>
                                        <th>
                                            <xsl:value-of select="key('preklad','interface-last-change')"/>
                                        </th>
                                    </tr>
                                </xsl:if>-->
                                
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
                                                <xsl:variable name="velikost">
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename"/>
                                                </xsl:variable>
                                                <img>
                                                    <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename"/></xsl:attribute>
                                                    <!--
                                                    <xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
                                                    <xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
                                                    -->
                                                    <xsl:attribute name="width">100</xsl:attribute>
                                                    <xsl:attribute name="alt">
                                                        <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                    </xsl:attribute>
                                                </img>
                                            </td>
                                        </xsl:if>
                                        
                                        <xsl:choose>
                                            <xsl:when test="$nazev_modul='termin_aktivity'">
                                                <td>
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
												
                                                        <xsl:if test="$nazev_modul='promo'">
                                                            <br/>
                                                            <img>
                                                                <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
                                                                <!--
                                                                <xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
                                                                <xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
                                                                -->
                                                                <xsl:attribute name="width">300</xsl:attribute>
                                                                <xsl:attribute name="alt">
                                                                    <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                </xsl:attribute>
                                                            </img>
                                                        </xsl:if>
                                                    </strong>										
                                                    <xsl:call-template name="zaznam_modul"/>
                                                </td>
                                            </xsl:when>
                                            <xsl:when test="$nazev_modul='clanek'">
                                                <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='datum_razeni']/hodnota"/>
                                                </td>
                                                <td>
                                                    <strong>
                                                        <xsl:choose>
                                                            <xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
                                                                    <xsl:choose>
                                                                        <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='je_aktualne_publikovano']/hodnota=1">
                                                                            <xsl:attribute name="style">color:green;</xsl:attribute>
                                                                            
                                                                            <i class="fa fa-globe" title="Aktuálně publikováno"></i>&#160;
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:otherwise>
                                                                    </xsl:choose>
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                            </xsl:otherwise>
                                                        </xsl:choose>
												
                                                        
                                                    </strong>										
                                                </td>
                                                
                                            </xsl:when>
                                            <xsl:when test="$nazev_modul='uzivatel'">

                                                <td>
                                                    <strong>
                                                        <xsl:choose>
                                                            <xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
                                                                    <xsl:choose>
                                                                        <xsl:when test="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='id_stav_profilu']/hodnota/id=2">
                                                                            <xsl:attribute name="style">color:green;</xsl:attribute>
                                                                            
                                                                            <i class="fa fa-globe" title="Publikovaný profil"></i>&#160;
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                            (<a href="/cs/{skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='nazev_pro_uri_uzivatel']/hodnota}" target="_blank">profil</a>)
                                                                        </xsl:when>
                                                                        <xsl:when test="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='id_stav_profilu']/hodnota/id=1">
                                                                            <xsl:attribute name="style">color:orange;</xsl:attribute>
                                                                            
                                                                            <i class="fa fa-wrench" title="Profil v přípravě"></i>&#160;
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:otherwise>
                                                                    </xsl:choose>
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                            </xsl:otherwise>
                                                        </xsl:choose>
												
                                                        
                                                    </strong>										
                                                </td>
                                                <td>
                                                    <xsl:if test="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename!=''">
                                                        <a href="/upload/soubor/original/{skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/hodnota/filename}" class="fancybox soubor_odkaz">Zobrazit</a>
                                                    </xsl:if>
                                                </td>
                                                <td>
                                                    <xsl:if test="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='id_typ_akreditace']/hodnota/nazev!=''">
                                                        <xsl:value-of select="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='id_typ_akreditace']/hodnota/nazev"/>
                                                        <xsl:if test="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='datum_akreditace_do']/hodnota!=''">
                                                            (<xsl:choose>
                                                                <xsl:when test="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='je_aktualni_akreditace']/hodnota=1">
                                                                    <span style="color:green;"><i class="fa fa-check" title="Akreditace platná"></i>
                                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='datum_akreditace_do']/hodnota"/>
                                                                    </span>
                                                                </xsl:when>
                                                                <xsl:otherwise>
                                                                    <i class="fa fa-times" title="Akreditace neplatná"></i>
                                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='akreditace']/polozka_seznam/polozka[@nazev='datum_akreditace_do']/hodnota"/>
                                                                </xsl:otherwise>
                                                            </xsl:choose>
                                                        )
                                                        </xsl:if>
                                                    </xsl:if>
                                                </td>
                                                
                                            </xsl:when>
                                            <xsl:when test="$nazev_modul='ucastnik_aktivity'">
                                                <td>
                                                    <strong>
                                                        <xsl:choose>
                                                            <xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
                                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='jmeno']/hodnota"/>&#160;
                                                                    <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                    (<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_termin_aktivity']/hodnota/nazev"/>)
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                            </xsl:otherwise>
                                                        </xsl:choose>
												
                                                        <xsl:if test="$nazev_modul='promo'">
                                                            <br/>
                                                            <img>
                                                                <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
                                                                <!--
                                                                <xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
                                                                <xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
                                                                -->
                                                                <xsl:attribute name="width">300</xsl:attribute>
                                                                <xsl:attribute name="alt">
                                                                    <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                </xsl:attribute>
                                                            </img>
                                                        </xsl:if>
                                                    </strong>										
                                                    <xsl:call-template name="zaznam_modul"/>
                                                </td>
                                            </xsl:when>
                                            <xsl:when test="$je_jazykovy_ciselnik=1">
                                                <td>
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
                                                </td>
                                                <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[2]/hodnota"/>
                                                </td>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <td>
                                                    <strong>
                                                        <xsl:choose>
                                                            <xsl:when test="count(//modul/akce_seznam/akce[@nazev='detail' and @povoleno=1])&gt;0">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="obecne_informace/id_zaznam"/>/detail/</xsl:attribute>
                                                                    <xsl:if test="$nazev_modul='stranka'">
                                                                      <xsl:call-template name="GetNoOfOccurance">
                                                                        <xsl:with-param name="String" select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='cesta_stranka']/hodnota"/>
                                                                        <xsl:with-param name="SubString">/</xsl:with-param>
                                                                        
                                                                      </xsl:call-template>
                                                                        <!--<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='cesta_stranka']/hodnota"/>--> 
                                                                      </xsl:if>
                                                                      <xsl:choose>
                                                                        <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='je_aktualne_publikovano']/hodnota=1">
                                                                            <xsl:attribute name="style">color:green;</xsl:attribute>
                                                                            <i class="fa fa-globe" title="Aktuálně publikováno"></i>&#160;
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="($nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='je_vice_jak_3_dny_po_objednavce']/hodnota=1)  or ($nazev_modul='akreditace'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_akreditace']/hodnota/id=4)">
                                                                            <xsl:attribute name="style">color:red;</xsl:attribute>
                                                                            <i class="fa fa-warning"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:if test="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='uzivatelska_poznamka_objednavka']/hodnota!=''">
                                                                                 <i class="fa fa-flag-o" data-original-title="{skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='uzivatelska_poznamka_objednavka']/hodnota}" data-toggle="tooltip" data-placement="bottom"></i>&#160;
                                                                            </xsl:if>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="$nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=1">
                                                                            <xsl:attribute name="style">color:#104cbb;</xsl:attribute>
                                                                            <i class="fa fa-shopping-cart"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="$nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=2">
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota!=1">
                                                                                    <xsl:attribute name="style">color:#eb8500;</xsl:attribute>
                                                                                </xsl:when>
                                                                                <xsl:otherwise>
                                                                                    <xsl:attribute name="style">color:green;</xsl:attribute>
                                                                                </xsl:otherwise>
                                                                            </xsl:choose>
                                                                            
                                                                            <i class="fa fa-money"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="($nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=3) or ($nazev_modul='akreditace'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_akreditace']/hodnota/id=2)">
                                                                            <xsl:attribute name="style">color:#909090;</xsl:attribute>
                                                                            <i class="fa fa-thumbs-o-down"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="$nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=4">
                                                                            <xsl:attribute name="style">color:#8824e6;</xsl:attribute>
                                                                            <i class="fa fa-money"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="$nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=5">
                                                                            <xsl:attribute name="style">color:#195e01;</xsl:attribute>
                                                                            <i class="fa fa-money"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:when test="$nazev_modul='objednavka'  and skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id=6">
                                                                            <xsl:attribute name="style">color:#195e01;</xsl:attribute>
                                                                            <i class="fa fa-money"></i>&#160;
                                                                            <xsl:choose>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=1">
                                                                                    <i class="fa fa-paw" title="osobní odběr"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=2">
                                                                                    <i class="fa fa-envelope" title="doporučeně poštou"></i>&#160;
                                                                                </xsl:when>
                                                                                <xsl:when test="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota=3">
                                                                                    <i class="fa fa-envelope" title="dobírkou"></i>&#160;
                                                                                </xsl:when>
                                                                            </xsl:choose>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>
                                                                            <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                        </xsl:otherwise>
                                                                    </xsl:choose>
                                                                    
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                              
                                                              <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                            </xsl:otherwise>
                                                        </xsl:choose>
												                               
                                                        <xsl:if test="$nazev_modul='promo'">
                                                            <br/>
                                                            <img>
                                                                <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_promo']/hodnota/filename"/></xsl:attribute>
                                                                <!--
                                                                <xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
                                                                <xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
                                                                -->
                                                                <xsl:attribute name="width">300</xsl:attribute>
                                                                <xsl:attribute name="alt">
                                                                    <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                                </xsl:attribute>
                                                            </img>
                                                        </xsl:if>
                                                    </strong>
                                                    <xsl:choose>		
                                                        <xsl:when test="$nazev_modul='dokument'">
                                                            <br/>
                                                            {dokument|<xsl:value-of select="obecne_informace/id_zaznam"/>}
                                                        </xsl:when>
                                                        <xsl:when test="$nazev_modul='audio'">
                                                            <br/>
                                                            {audio|<xsl:value-of select="obecne_informace/id_zaznam"/>}
                                                        </xsl:when>
                                                        <xsl:when test="$nazev_modul='video'">
                                                            <br/>
                                                            {video|<xsl:value-of select="obecne_informace/id_zaznam"/>}
                                                        </xsl:when>
                                                        <xsl:when test="$nazev_modul='obrazek'">
                                                            <br/>
                                                            {obrazek|<xsl:value-of select="obecne_informace/id_zaznam"/>}
                                                        </xsl:when>
                                                        
                                                    </xsl:choose>	
                                                          							
                                                    <!--<xsl:call-template name="zaznam_modul"/>-->
                                                </td>
                                                <xsl:choose>
                                                  <xsl:when test="$nazev_modul='uredni_deska'">
                                                            <td style="text-align:center;">
                                                              <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='datum_publikovani_zahajeni_uredni_deska']/hodnota"/>
                                                            
                                                            </td>
                                                            <td style="text-align:center;">
                                                            <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='datum_publikovani_ukonceni_uredni_deska']/hodnota"/>
                                                            </td>
                                                        </xsl:when>
                                                </xsl:choose>
                                            </xsl:otherwise>
                                        
                                       
                                        </xsl:choose>
					<xsl:if test="$nazev_modul='sortiment'">
                                            <td align="center">
                                                <xsl:if test="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_hlavni_sortiment']/hodnota/filename!=''">
                                                <xsl:variable name="velikost">
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_hlavni_sortiment']/hodnota/filename"/>
                                                </xsl:variable>
                                                <a class="fancybox">
                                                    <xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_hlavni_sortiment']/hodnota/filename"/></xsl:attribute>
                                                    <xsl:attribute name="title"><xsl:value-of select="obecne_informace/nazev_zaznam"/></xsl:attribute>
                                                <img>
                                                    <xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek_hlavni_sortiment']/hodnota/filename"/></xsl:attribute>
                                                    
                                                    <!--
                                                    <xsl:attribute name="width"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@sirka_nahled"/></xsl:attribute>
                                                    <xsl:attribute name="height"><xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_soubor_obrazek']/velikost_obrazek_seznam/velikost_obrazek[@nazev=$velikost]/@vyska_nahled"/></xsl:attribute>
                                                    -->
                                                    <xsl:attribute name="height">50</xsl:attribute>
                                                    <xsl:attribute name="alt">
                                                        <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                    </xsl:attribute>
                                                </img>
                                                </a>
                                                </xsl:if>
                                            </td>
                                        </xsl:if>				
					<xsl:if test="$nazev_modul='akreditace'">
                                            <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_sortiment_akreditace']/hodnota/nazev"/>
                                            </td>
                                        </xsl:if>				
					<xsl:if test="$nazev_modul='mailing_adresy'">
                                            <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='jmeno_mailing_adresy']/hodnota"/>
                                            </td>
                                            <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='prijmeni_mailing_adresy']/hodnota"/>
                                            </td>
                                            <td>
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='poznamka_mailing_adresy']/hodnota"/>
                                            </td>
                                        </xsl:if>				
					<xsl:if test="$nazev_modul='objednavka'">
                                             <td>
                                                 <xsl:value-of select="key('preklad',skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/nazev)" disable-output-escaping="yes"/>
                                            </td>
                                             <td align="center">
                                                <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='vs_objednavka']/hodnota" disable-output-escaping="yes"/>
                                            </td>
                                             <td align="center">
                                                <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='cena_s_dph_objednavka']/hodnota" disable-output-escaping="yes"/>
                                            </td>
                                        </xsl:if>				
									
									
                                        
                                        <!--
                                        <xsl:if test="count(skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka)&gt;0">
                                            <td>
                                                <xsl:for-each select="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka">
                                                    <xsl:if test="@nazev='id_uzivatel_vlozeno'">
                                                        <xsl:variable name="modul">
                                                            <xsl:value-of select="ciselnik/@modul"/>
                                                        </xsl:variable>
                                                        <xsl:choose>
                                                            <xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
                                                                    <xsl:choose>
                                                                        <xsl:when test="ciselnik/@preklad=1">
                                                                            <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>
                                                                            <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                                        </xsl:otherwise>
                                                                    </xsl:choose>
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:choose>
                                                                    <xsl:when test="ciselnik/@preklad=1">
                                                                        <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                                    </xsl:when>
                                                                    <xsl:otherwise>
                                                                        <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                                    </xsl:otherwise>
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
                                                        <xsl:variable name="modul">
                                                            <xsl:value-of select="ciselnik/@modul"/>
                                                        </xsl:variable>
                                                        <xsl:choose>
                                                            <xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
                                                                <a>
                                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
                                                                    <xsl:choose>
                                                                        <xsl:when test="ciselnik/@preklad=1">
                                                                            <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>
                                                                            <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                                        </xsl:otherwise>
                                                                    </xsl:choose>
                                                                </a>
                                                            </xsl:when>
                                                            <xsl:otherwise>
                                                                <xsl:choose>
                                                                    <xsl:when test="ciselnik/@preklad=1">
                                                                        <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                                    </xsl:when>
                                                                    <xsl:otherwise>
                                                                        <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                                    </xsl:otherwise>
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
                                        </xsl:if>-->
                                        <xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
                                            <td align="right">
                                                <xsl:variable name="id_zaznam">
                                                    <xsl:value-of select="obecne_informace/id_zaznam"/>
                                                </xsl:variable>
                                                <xsl:variable name="nazev_zaznam">
                                                    <xsl:value-of select="obecne_informace/nazev_zaznam"/>
                                                </xsl:variable>
                                                <xsl:variable name="id_stav">
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='obecne_informace']/polozka_seznam/polozka[@nazev='id_stav_objednavka']/hodnota/id"/>
                                                </xsl:variable>
                                                <xsl:variable name="id_doprava">
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='id_sortiment_platba_dodavka']/hodnota"/>
                                                </xsl:variable>
                                                <xsl:variable name="pocet_fotek">
                                                    <xsl:value-of select="skupina_seznam/skupina[@nazev='systemove_informace']/polozka_seznam/polozka[@nazev='pocet_fotek_fotogalerie']/hodnota"/>
                                                </xsl:variable>
                                                <xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')]">
                                                    <xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>
                                                    <xsl:if test="not(@zapis=1) or (@zapis=1 and $pravo_zapis=1)">
                                                        <xsl:choose>
                                                            <xsl:when test="(@nazev='odeslat' and $nazev_modul='objednavka' and ($id_stav=3)) or (@nazev='storno' and $nazev_modul='objednavka' and ($id_stav=3))"></xsl:when>
                                                            
                                                            <xsl:when test="(@nazev='odeslat' and $nazev_modul='objednavka' and ($id_stav=6) and $id_doprava=1)"></xsl:when>
                                                            <xsl:when test="(@nazev='odeslat' and $nazev_modul='objednavka' and ($id_stav=5))"></xsl:when>
                                                            <xsl:when test="(@nazev='storno' and $nazev_modul='objednavka' and ($id_stav!=1))"></xsl:when>
                                                            <xsl:when test="(@nazev='odeslatpotvrzeni' and $nazev_modul='objednavka' and ($id_stav!=1))"></xsl:when>
                                                            <xsl:otherwise>
                                                                
                                                                <a>
                                                                    <xsl:attribute name="class">
                                                                        <xsl:choose>
                                                                            <xsl:when test="@nazev='smazat'">btn btn-danger btn-xs</xsl:when>
                                                                            <xsl:when test="@nazev='storno'">btn btn-danger btn-xs</xsl:when>
                                                                            <xsl:when test="@nazev='detail'">btn btn-info btn-xs</xsl:when>
                                                                            <xsl:when test="@nazev='editace'">btn btn-primary btn-xs</xsl:when>
                                                                            <xsl:when test="@nazev='export'">btn btn-info btn-xs</xsl:when>
                                                                            <xsl:otherwise>btn btn-primary btn-xs</xsl:otherwise>  
                                                                        </xsl:choose>

                                                                    </xsl:attribute>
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
                                                                                                <xsl:with-param name="text">
                                                                                                    <xsl:value-of select="@javascript"/>
                                                                                                </xsl:with-param>
                                                                                                <xsl:with-param name="replace">%id_zaznam%</xsl:with-param>
                                                                                                <xsl:with-param name="with">
                                                                                                    <xsl:value-of select="$id_zaznam"/>
                                                                                                </xsl:with-param>
                                                                                            </xsl:call-template>
                                                                                        </xsl:with-param>
                                                                                        <xsl:with-param name="replace">%nazev_zaznam%</xsl:with-param>
                                                                                        <xsl:with-param name="with">
                                                                                            <xsl:value-of select="$nazev_zaznam"/>
                                                                                        </xsl:with-param>
                                                                                    </xsl:call-template>
                                                                                </xsl:with-param>
                                                                                <xsl:with-param name="replace">%modul%</xsl:with-param>
                                                                                <xsl:with-param name="with">
                                                                                    <xsl:value-of select="$modul"/>
                                                                                </xsl:with-param>
                                                                            </xsl:call-template>
                                                                        </xsl:attribute>
                                                                    </xsl:if>
                                                                    <xsl:attribute name="title">
                                                                         <xsl:value-of select="key('preklad',@popisek)"/>
                                                                    </xsl:attribute>
                                                                    <xsl:choose>
                                                                        <xsl:when test="@nazev='mailpocet'">
                                                                            <i class="fa fa-eye"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='testmail'">
                                                                            <i class="fa fa-send-o"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='odeslatpotvrzeni'">
                                                                            <i class="fa fa-send-o"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='watermark'">
                                                                            <i class="fa fa-certificate"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='smazat'">
                                                                            <i class="fa fa-trash-o"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='detail'">
                                                                            <i class="fa fa-search"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='editace'">
                                                                            <i class="fa fa-pencil"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='odeslat'">
                                                                             <i class="fa fa-check"></i><i class="fa fa-money"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='storno'">
                                                                             <i class="fa fa-thumbs-o-down"></i>
                                                                        </xsl:when>
                                                                        <xsl:when test="@nazev='export'">
                                                                             <i class="fa fa-file-excel-o"></i>
                                                                        </xsl:when>
                                                                        <xsl:otherwise>btn btn-primary</xsl:otherwise>  
                                                                    </xsl:choose>&#160;

                                                                </a>&#160;
                                                          </xsl:otherwise>
                                                        </xsl:choose>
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
                    </div>
                </div>
            </xsl:when>
            <xsl:otherwise>
                <div class="row">
                    <div class="col-sm-6">
                                
                    </div>
                    <div class="col-sm-6">
                        <p align="right">
                            <xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=1 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')]">
                                <!--<xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>-->

                                <a>
                                    <xsl:attribute name="class">
                                        <xsl:choose>
                                            <xsl:when test="@nazev='export'">btn btn-info btn-sm</xsl:when>
                                            <xsl:when test="@nazev='editace'">btn btn-success btn-sm</xsl:when>
                                            <xsl:otherwise>btn btn-primary</xsl:otherwise>
                                        </xsl:choose>
                                    </xsl:attribute>
                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$nazev_modul"/>/-1/<xsl:value-of select="@nazev"/>/</xsl:attribute>
                                    <xsl:choose>
                                        <xsl:when test="@nazev='export'">
                                            <i class="fa fa-file-excel-o"></i>&#160;
                                        </xsl:when>
                                        <xsl:when test="@nazev='editace'">
                                            <i class="fa fa-plus-circle"></i>&#160;
                                        </xsl:when>
                                    </xsl:choose>
                                    <xsl:value-of select="key('preklad',@popisek)"/>
                                </a>&#160;
                            </xsl:for-each>
                        </p>
                    </div>
                </div>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>
	
	
    <!-- DETAIL ZÁZNAMU -->
    <xsl:template match="modul_data" mode="detail">
        <h2>
            <xsl:value-of select="modul/obecne_informace/nazev_zaznam"/> (ID <xsl:value-of select="modul/obecne_informace/id_zaznam"/>)</h2>
        
        <div>
            <button type="submit" class="btn btn-info btn-sm" onclick="history.back()">
                <i class="fa fa-mail-reply"></i>&#160;
                <xsl:value-of select="key('preklad','interface-back')"/>
            </button>
				&#160;
               
            
          
            <xsl:if test="count(//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='')])&gt;0">
                <xsl:variable name="id_zaznam">
                    <xsl:value-of select="modul/obecne_informace/id_zaznam"/>
                </xsl:variable>
                <xsl:variable name="nazev_zaznam">
                    <xsl:value-of select="modul/obecne_informace/nazev_zaznam"/>
                </xsl:variable>
                <xsl:for-each select="//root/modul/akce_seznam/akce[@globalni=0 and @zobrazeno=1 and @povoleno=1 and (@rezim='admin' or @rezim='') and @nazev!='detail']">
                    <xsl:sort data-type="text" order="ascending" lang="cs" select="key('preklad',@popisek)"/>
                    <xsl:if test="not(@zapis=1) or (@zapis=1 and $pravo_zapis=1)">
						&#160;
                        <button type="button">
                            <xsl:attribute name="class">
                                <xsl:choose>
                                    <xsl:when test="@nazev='smazat'">btn btn-danger btn-sm</xsl:when>
                                    <xsl:otherwise>btn btn-primary btn-sm</xsl:otherwise>
                                </xsl:choose>
                            </xsl:attribute>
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
                                                            <xsl:with-param name="text">
                                                                <xsl:value-of select="@javascript"/>
                                                            </xsl:with-param>
                                                            <xsl:with-param name="replace">%id_zaznam%</xsl:with-param>
                                                            <xsl:with-param name="with">
                                                                <xsl:value-of select="$id_zaznam"/>
                                                            </xsl:with-param>
                                                        </xsl:call-template>
                                                    </xsl:with-param>
                                                    <xsl:with-param name="replace">%nazev_zaznam%</xsl:with-param>
                                                    <xsl:with-param name="with">
                                                        <xsl:value-of select="$nazev_zaznam"/>
                                                    </xsl:with-param>
                                                </xsl:call-template>
                                            </xsl:with-param>
                                            <xsl:with-param name="replace">%modul%</xsl:with-param>
                                            <xsl:with-param name="with">
                                                <xsl:value-of select="$modul"/>
                                            </xsl:with-param>
                                        </xsl:call-template>
                                    </xsl:attribute>
                                </xsl:when>
                            </xsl:choose>
                            <xsl:choose>
                                <xsl:when test="@nazev='smazat'">
                                    <i class="fa fa-trash-o"></i>&#160;
                                </xsl:when>
                                <xsl:otherwise>
                                    <i class="fa fa-pencil"></i>&#160;
                                </xsl:otherwise>
                            </xsl:choose>
                            <xsl:value-of select="key('preklad',@popisek)"/>
                        </button>
                    </xsl:if>
                </xsl:for-each>
            </xsl:if>
        </div>
        <xsl:for-each select="modul[skupina_seznam/skupina/polozka_seznam/@vyplneno=1]">
            <xsl:call-template name="zaznam_modul">
                <xsl:with-param name="detail">
                    <xsl:value-of select="key('preklad','general-interface-yes')"/>
                </xsl:with-param>
            </xsl:call-template>
        </xsl:for-each>
    </xsl:template>


    <!-- OBSAH ZÁZNAMU -->
    <xsl:template name="zaznam_modul">
        <xsl:param name="detail">ne</xsl:param>
        <xsl:for-each select="skupina_seznam/skupina[(@nazev!='systemove_informace' or $detail='ano') and count(polozka_seznam/polozka/hodnota)&gt;0]">
            <xsl:if test="@seznam=0 or @seznam=1">
                <h2>
                    <xsl:value-of select="key('preklad',popisek)"/>
                </h2>
                <div class="spacer">&#160;</div>
				
                <xsl:for-each select="polozka_seznam[@vyplneno=1 and count(polozka/hodnota)&gt;0]">
                    <xsl:if test="position()!=1">
                        <div class="oddelovac">&#160;</div>
                    </xsl:if>
                    <xsl:for-each select="polozka[hodnota!='']">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                <xsl:value-of select="key('preklad',popisek)"/>:
                            </label>
                            <xsl:choose>
                                <xsl:when test="@datovy_typ='html'">
                                    <!--<div class="spacer">&#160;</div>-->
                                    <div class="hodnota_polozky_cely_radek">
                                        <xsl:value-of select="hodnota" disable-output-escaping="yes"/>
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='dlouhy_text'">
                                    <!--<div class="spacer">&#160;</div>-->
                                    <div class="col-sm-9">
                                        <xsl:value-of select="hodnota" disable-output-escaping="yes"/>
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='ciselnik'">
                                    <div class="col-sm-9">
                                        <xsl:variable name="modul">
                                            <xsl:value-of select="ciselnik/@modul"/>
                                        </xsl:variable>
                                        <xsl:choose>
                                            <xsl:when test="$modul!='' and //root/modul_seznam/modul[nazev_modul=$modul]">
                                                <a>
                                                    <xsl:attribute name="href">/admin/<xsl:value-of select="$modul"/>/<xsl:value-of select="hodnota/id"/>/detail/</xsl:attribute>
                                                    <xsl:choose>
                                                        <xsl:when test="ciselnik/@preklad=1">
                                                            <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                        </xsl:when>
                                                        <xsl:otherwise>
                                                            <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                        </xsl:otherwise>
                                                    </xsl:choose>
                                                </a>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <xsl:choose>
                                                    <xsl:when test="ciselnik/@preklad=1">
                                                        <xsl:value-of select="key('preklad',hodnota/nazev)" disable-output-escaping="yes"/>
                                                    </xsl:when>
                                                    <xsl:otherwise>
                                                        <xsl:value-of select="hodnota/nazev" disable-output-escaping="yes"/>
                                                    </xsl:otherwise>
                                                </xsl:choose>
                                            </xsl:otherwise>
                                        </xsl:choose>
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='formular'">
                                    <div class="col-sm-9">
                                        <xsl:value-of select="hodnota/popisek" disable-output-escaping="yes"/>
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='soubor'">
                                    <div class="col-sm-9">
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
                                                    <xsl:with-param name="filename">
                                                        <xsl:value-of select="hodnota/filename"/>
                                                    </xsl:with-param>
                                                </xsl:call-template>
                                            </xsl:attribute>
                                            <xsl:value-of select="hodnota/filename"/>
                                        </a> [<xsl:value-of select="hodnota/filesize"/>]
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='logicky_stav'">
                                    <div class="col-sm-9">
                                        <xsl:choose>
                                            <xsl:when test="hodnota=1">
                                                <xsl:value-of select="key('preklad','general-interface-yes')"/>
                                            </xsl:when>
                                            <xsl:when test="hodnota=0">
                                                <xsl:value-of select="key('preklad','interface-no')"/>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <xsl:value-of select="key('preklad','interface-nondeterminate')"/>
                                            </xsl:otherwise>
                                        </xsl:choose>
                                    </div>
                                </xsl:when>
                                <xsl:when test="@datovy_typ='e_mail'">
                                    <div class="col-sm-9">
                                        <xsl:if test="hodnota!=''">
                                            <a>
                                                <xsl:attribute name="href">mailto:<xsl:value-of select="hodnota"/></xsl:attribute>
                                                <xsl:value-of select="hodnota"/>
                                            </a>
                                        </xsl:if>
                                    </div>
                                </xsl:when>
                                <xsl:otherwise>
                                    <div class="col-sm-9">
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
        <!-- ovladani html editoru -->
        <xsl:if test="count(modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='html' and @editovatelne=1])&gt;0">
            <xsl:for-each select="modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='html' and @editovatelne='1']">
                <xsl:variable name="skupina">
                    <xsl:value-of select="../../@nazev"/>
                </xsl:variable>
                <xsl:variable name="polozka">
                    <xsl:value-of select="@nazev"/>
                </xsl:variable>
                <xsl:choose>
                    <xsl:when test="../../@seznam='1'">
                         $(document).ready(function() {
                        zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/>');
                        });
                    </xsl:when>
                    <xsl:otherwise>
                         $(document).ready(function() {
                        zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>');
                        });
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:for-each>
        </xsl:if>
				
         <!-- upload souboru -->
        <xsl:if test="count(modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='soubor' and @editovatelne=1])&gt;0">
            $(document).ready(function() {
            <xsl:for-each select="modul/skupina_seznam/skupina/polozka_seznam[@vyplneno=1]/polozka[@datovy_typ='soubor' and @editovatelne=1]">
                <xsl:variable name="skupina">
                    <xsl:value-of select="../../@nazev"/>
                </xsl:variable>
                <xsl:variable name="polozka">
                    <xsl:value-of select="@nazev"/>
                </xsl:variable>
                <xsl:variable name="id_polozka">
                    <xsl:choose>
                        <xsl:when test="../../@seznam='1'">
                            <xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/>
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <xsl:variable name="multiple">
                    <xsl:choose>
                        <xsl:when test="../../@seznam=1">true</xsl:when>
                        <xsl:otherwise>false</xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                zaregistrujUploadify('<xsl:value-of select="hodnota/id_soubor"/>','<xsl:value-of select="$id_polozka"/>','<xsl:choose>
                    <xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">obrazek</xsl:when>
                    <xsl:otherwise>soubor</xsl:otherwise>
                </xsl:choose>', <xsl:value-of select="$multiple"/>);
            </xsl:for-each>
            });
        </xsl:if>
				
        <!-- podformuláře -->
        <xsl:for-each select="modul/skupina_seznam/skupina[@seznam=1]">
            $(document).ready(function() {
            indexSkupina["<xsl:value-of select="@nazev"/>"] = <xsl:value-of select="count(polozka_seznam[@vyplneno=1])"/>;
            });
        </xsl:for-each>
	$(document).ready(function() {			
         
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
                        zasobnikEditor["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                    <xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam)&gt;0">
                        zasobnikObrazek["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                    <xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam)=0">
                        zasobnikSoubor["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                </xsl:choose>
            </xsl:for-each>
        </xsl:for-each>
        });
        <xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
    </xsl:template>
	
    <xsl:template match="modul" mode="editace_javascript">
        <xsl:text disable-output-escaping="yes">&lt;script type="text/javascript"&gt;</xsl:text>
        
        <!-- ovladani html editoru -->
        <xsl:if test="count(skupina_seznam/skupina[@seznam=0]/polozka_seznam/polozka[@datovy_typ='html' and @editovatelne=1])&gt;0">
            <xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='html' and @editovatelne='1']">
                <xsl:variable name="skupina">
                    <xsl:value-of select="../../@nazev"/>
                </xsl:variable>
                <xsl:variable name="polozka">
                    <xsl:value-of select="@nazev"/>
                </xsl:variable>
                 $(document).ready(function() {
                zaregistruj_editor('<xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>');
                });
            </xsl:for-each>
        </xsl:if>
				
        <!-- upload souboru -->
        <xsl:if test="count(skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='soubor' and @editovatelne=1])&gt;0">
            $(document).ready(function() {
            <xsl:for-each select="skupina_seznam/skupina/polozka_seznam/polozka[@datovy_typ='soubor' and @editovatelne=1]">
                <xsl:variable name="skupina">
                    <xsl:value-of select="../../@nazev"/>
                </xsl:variable>
                <xsl:variable name="polozka">
                    <xsl:value-of select="@nazev"/>
                </xsl:variable>
                <xsl:variable name="id_polozka">
                    <xsl:choose>
                        <xsl:when test="../../@seznam='1'">
                            <xsl:value-of select="$skupina"/>__<xsl:value-of select="../@id_zaznam"/>__<xsl:value-of select="$polozka"/>
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                <xsl:variable name="multiple">
                    <xsl:choose>
                        <xsl:when test="../../@seznam=1">true</xsl:when>
                        <xsl:otherwise>false</xsl:otherwise>
                    </xsl:choose>
                </xsl:variable>
                zaregistrujUploadify('<xsl:value-of select="hodnota/id_soubor"/>','<xsl:value-of select="$id_polozka"/>','<xsl:choose>
                    <xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">obrazek</xsl:when>
                    <xsl:otherwise>soubor</xsl:otherwise>
                </xsl:choose>', <xsl:value-of select="$multiple"/>);
            </xsl:for-each>
            });
        </xsl:if>
				
        <!-- podformuláře -->
        <xsl:for-each select="skupina_seznam/skupina[@seznam=1]">
            $(document).ready(function() {
            indexSkupina["<xsl:value-of select="@nazev"/>"] = 0;
            });
        </xsl:for-each>
	$(document).ready(function() {			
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
                        zasobnikEditor["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                    <xsl:when test="@datovy_typ='soubor' and count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
                        zasobnikObrazek["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                    <xsl:when test="@datovy_typ='soubor'">
                        zasobnikSoubor["<xsl:value-of select="../../@nazev"/>"].push("<xsl:value-of select="@nazev"/>");
                    </xsl:when>
                </xsl:choose>
            </xsl:for-each>
        </xsl:for-each>
        });
        <xsl:text disable-output-escaping="yes">&lt;/script&gt;</xsl:text>
    </xsl:template>
	
	
    <!-- EDITAČNÍ ROZHRANÍ - EDITACE -->
    <xsl:template match="modul_data" mode="editace">
        
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h2>
                    <xsl:value-of select="key('preklad','general-interface-post-id')"/>&#160;
                    <xsl:value-of select="modul/obecne_informace/id_zaznam"/> - <xsl:value-of select="modul/obecne_informace/nazev_zaznam"/>
                </h2>
            </div>
            <div class="ibox-content">
        
                <form enctype="multipart/form-data" method="post" id="editacni_formular" onsubmit="return edituj_zaznam();">
                    <xsl:attribute name="action">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/aktualizovat/</xsl:attribute>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-ok')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-info btn-sm">
                            <!--<xsl:attribute name="onclick">
                                <xsl:text>check(this);</xsl:text>
                            </xsl:attribute>-->
                            <xsl:attribute name="onclick">
                                <xsl:text>this.form.action+='?redir='+location.href; edituj_zaznam(); if($('form#editacni_formular').valid()){document.getElementById('editacni_formular').submit();}</xsl:text>
                            </xsl:attribute>
                            <i class="fa fa-save"></i>&#160;
                            <i class="fa fa-refresh"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-apply')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-danger btn-sm">
                            <xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
                            <i class="fa fa-reply"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-storno')"/>
                        </button>
                    </div>
			
                    <xsl:for-each select="modul/skupina_seznam/skupina">
                         
                        <!--
                            <div class="ibox float-e-margins">
                                <div class="ibox-title">
                                    <h5>Basic form <small>Simple login form example</small></h5>
                                    <div class="ibox-tools">
                                        <a class="collapse-link">
                                            <i class="fa fa-chevron-up"></i>
                                        </a>
                                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                            <i class="fa fa-wrench"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="ibox-content">

                                </div>
                            </div>
                        -->
                        <div class="ibox float-e-margins">
                            <xsl:attribute name="id">skupina__<xsl:value-of select="@nazev"/></xsl:attribute> 
                            <xsl:variable name="skupina">
                                <xsl:value-of select="@nazev"/>
                            </xsl:variable>
                            <xsl:variable name="popisek">
                                <xsl:value-of select="key('preklad',@popisek)"/>
                            </xsl:variable>
                            <xsl:variable name="je_seznam">
                                <xsl:value-of select="@seznam"/>
                            </xsl:variable>
                            <div class="ibox-title">
                                <h5>
                                    <xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
                                </h5>
                                <div class="ibox-tools">
                                       
                                    <xsl:if test="$je_seznam=1">
                                        <a href="#" onclick="vlozSkupinu('{$skupina}'); return false;" class="btn btn-info btn-xs my">
                                            <i class="fa fa-plus"></i>&#160;
                                            <xsl:value-of select="key('preklad','interface-add-post')"/>
                                        </a>
                                    </xsl:if>
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                                
                            
                            <div class="ibox-content form-horizontal">
                                
                                <xsl:choose>
                                    <xsl:when test="$je_seznam=1">
                                    
                                    
                                    
                                        <xsl:for-each select="polozka_seznam[@vyplneno=1]">
                                            <div class="well">
                                                <div class="form-horizontal">
                                                    <xsl:attribute name="id">polozka_skupina_<xsl:value-of select="../@nazev"/>_index_<xsl:value-of select="position()"/></xsl:attribute>
                                                    <xsl:if test="polozka/@editovatelne=1">
                                                        <div class="pull-right">
                                                            <a href="#" class="btn btn-danger btn-xs">
                                                                <xsl:attribute name="onclick">odeberSkupinu('<xsl:value-of select="../@nazev"/>','polozka_skupina_<xsl:value-of select="../@nazev"/>_index_<xsl:value-of select="position()"/>'); return false;</xsl:attribute>
                                                                <i class="fa fa-minus"></i>&#160;
                                                                <xsl:value-of select="key('preklad','interface-remove-post')"/>
                                                            </a>&#160;
                                                            <a href="#" class="btn btn-info btn-xs">
                                                                <xsl:attribute name="onclick">duplikujSkupinu('<xsl:value-of select="../@nazev"/>','polozka_skupina_<xsl:value-of select="../@nazev"/>_index_<xsl:value-of select="position()"/>'); return false;</xsl:attribute>
                                                                <i class="fa fa-copy"></i>&#160;
                                                                <xsl:value-of select="key('preklad','interface-duplicate-post')"/>
                                                            </a>
                                                        </div>
                                                    </xsl:if>
                                                    <xsl:call-template name="editacni_rozhrani_polozka">
                                                        <xsl:with-param name="skupina">
                                                            <xsl:value-of select="$skupina"/>
                                                        </xsl:with-param>
                                                        <xsl:with-param name="id_sloupec">
                                                            <xsl:value-of select="$id_sloupec"/>
                                                        </xsl:with-param>
                                                        <xsl:with-param name="id_zaznam_skupina">
                                                            <xsl:value-of select="@id_zaznam"/>
                                                        </xsl:with-param>
                                                        <xsl:with-param name="index">
                                                            <xsl:value-of select="position()"/>
                                                        </xsl:with-param>
                                                        <xsl:with-param name="je_seznam">
                                                            <xsl:value-of select="$je_seznam"/>
                                                        </xsl:with-param>
                                                    </xsl:call-template>
                                            
                                                </div>
                                            </div>                                       
                                        </xsl:for-each>
                                    </xsl:when>
                                    <xsl:otherwise>
                                        <xsl:for-each select="polozka_seznam[@vyplneno=1]">
                                            <xsl:call-template name="editacni_rozhrani_polozka">
                                                <xsl:with-param name="skupina">
                                                    <xsl:value-of select="$skupina"/>
                                                </xsl:with-param>
                                                <xsl:with-param name="id_sloupec">
                                                    <xsl:value-of select="$id_sloupec"/>
                                                </xsl:with-param>
                                                <xsl:with-param name="je_seznam">
                                                    <xsl:value-of select="$je_seznam"/>
                                                </xsl:with-param>
                                            </xsl:call-template>
                                        </xsl:for-each>
                                    </xsl:otherwise>
                                </xsl:choose>
                            </div>
                        </div>
                    </xsl:for-each>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-ok')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-info btn-sm">
                            <xsl:attribute name="onclick">
                                <xsl:text>this.form.action+='?redir='+location.href; edituj_zaznam(); document.getElementById('editacni_formular').submit();</xsl:text>
                            </xsl:attribute>
                            <i class="fa fa-save"></i>&#160;
                            <i class="fa fa-refresh"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-apply')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-danger btn-sm">
                            <xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
                            <i class="fa fa-reply"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-storno')"/>
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </xsl:template>
	

    <!-- EDITAČNÍ ROZHRANÍ - VKLADANI -->
    <xsl:template match="modul" mode="editace">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h2>
                    <xsl:value-of select="key('preklad','general-new-post')"/>
                </h2>
            </div>
        
            <div class="ibox-content">
                <form enctype="multipart/form-data" method="post" id="editacni_formular" onsubmit="return edituj_zaznam();">
                    <xsl:attribute name="action">/admin/<xsl:value-of select="$nazev_modul"/>/<xsl:value-of select="$id_zaznam"/>/vlozit/</xsl:attribute>
			

                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-ok')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-danger btn-sm">
                            <xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
                            <i class="fa fa-reply"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-storno')"/>
                        </button>
                    </div>			
                    <xsl:for-each select="skupina_seznam/skupina[polozka_seznam/polozka/@editovatelne=1]">
                        <div class="ibox float-e-margins">
                            <xsl:attribute name="id">skupina__<xsl:value-of select="@nazev"/></xsl:attribute> 
                            <xsl:variable name="skupina">
                                <xsl:value-of select="@nazev"/>
                            </xsl:variable>
                            <xsl:variable name="je_seznam">
                                <xsl:value-of select="@seznam"/>
                            </xsl:variable>
                
                            <div class="ibox-title">
                                <h5>
                                    <xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
                                </h5>
                                <div class="ibox-tools">
                                    <xsl:if test="$je_seznam=1">
                                        <a href="#" onclick="vlozSkupinu('{$skupina}'); return false;" class="btn btn-info btn-xs my">
                                            <i class="fa fa-plus"></i>&#160;
                                            <xsl:value-of select="key('preklad','interface-add-post')"/>
                                        </a>
                                    </xsl:if>
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>

                                </div>
                            </div>
                    
                            <div class="ibox-content form-horizontal">
                                <xsl:if test="$je_seznam=0">
                                    <xsl:for-each select="polozka_seznam[polozka/@editovatelne=1]">
                                        <xsl:call-template name="editacni_rozhrani_polozka">
                                            <xsl:with-param name="skupina">
                                                <xsl:value-of select="$skupina"/>
                                            </xsl:with-param>
                                            <xsl:with-param name="id_sloupec">
                                                <xsl:value-of select="$id_sloupec"/>
                                            </xsl:with-param>
                                            <xsl:with-param name="je_seznam">
                                                <xsl:value-of select="$je_seznam"/>
                                            </xsl:with-param>
                                        </xsl:call-template>
                                    </xsl:for-each>
                       
                                </xsl:if>
                            </div>
                        </div>
                    </xsl:for-each>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-save"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-ok')"/>
                        </button>
				&#160;
                        <button type="button" class="btn btn-danger btn-sm">
                            <xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
                            <i class="fa fa-reply"></i>&#160;
                            <xsl:value-of select="key('preklad','interface-storno')"/>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </xsl:template>
	
	
    <!-- POLOZKA EDITACNIHO ROZHRANI -->
    <xsl:template name="editacni_rozhrani_polozka">
        <xsl:param name="skupina"/>
        <xsl:param name="id_sloupec"/>
        <xsl:param name="index"/>
        <xsl:param name="je_seznam">0</xsl:param>
        <xsl:param name="id_zaznam_skupina"/>
		
        <xsl:variable name="index_nazev_polozka">
            <xsl:choose>
                <xsl:when test="$je_seznam=1">[<xsl:value-of select="$index"/>]</xsl:when>
                <xsl:otherwise></xsl:otherwise>
            </xsl:choose>
        </xsl:variable>
		
        <input type="hidden">
            <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[id]</xsl:attribute>
            <xsl:attribute name="value">
                <xsl:value-of select="$id_zaznam_skupina"/>
            </xsl:attribute>
        </input>
        <xsl:for-each select="polozka">
            <xsl:variable name="polozka">
                <xsl:value-of select="@nazev"/>
            </xsl:variable>
            <xsl:variable name="id_polozka">
                <xsl:choose>
                    <xsl:when test="$je_seznam=1">
                        <xsl:value-of select="$skupina"/>__<xsl:value-of select="$id_zaznam_skupina"/>__<xsl:value-of select="$polozka"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>
                    </xsl:otherwise>
                </xsl:choose>
            </xsl:variable>
            <div class="form-group">
                <xsl:attribute name="id">
                    <xsl:value-of select="$skupina"/>__<xsl:value-of select="$id_zaznam_skupina"/>
                </xsl:attribute>
                <xsl:if test="popisek!=''">
                    
                    <label class="col-sm-3 control-label">
                        <xsl:if test="$skupina='systemove_informace'">
                            <xsl:attribute name="class">col-sm-4 control-label</xsl:attribute>
                        </xsl:if>
                        <!--<xsl:if test="@povinne=1">
                            <xsl:attribute name="class">required</xsl:attribute>
                        </xsl:if>-->
                        <xsl:attribute name="for">
                            <xsl:value-of select="$id_polozka"/>
                        </xsl:attribute>
                        <xsl:value-of select="key('preklad',popisek)" disable-output-escaping="yes"/>
                        <xsl:if test="@povinne=1">*</xsl:if>
                    </label>
                    
                </xsl:if>
                <xsl:if test="@datovy_typ='html'">
                    <div class="spacer">&#160;</div>
                </xsl:if>
                <div class="col-sm-9" id="{$id_polozka}_obal">
                    <xsl:if test="$skupina='systemove_informace'">
                        <xsl:attribute name="class">col-sm-8</xsl:attribute>
                    </xsl:if>
                    <!--<xsl:if test="@datovy_typ='html'">
                        <xsl:attribute name="style">margin-left:0px;</xsl:attribute>
                    </xsl:if>-->
                    <xsl:choose>
                        <xsl:when test="@editovatelne!=1">
                            <span class="form-control disabled">
                                <xsl:choose>
                                    <xsl:when test="@datovy_typ='soubor'">
                                        <xsl:variable name="velikost">
                                            <xsl:value-of select="hodnota/velikost"/>
                                        </xsl:variable>
                                        <xsl:variable name="filename">
                                            <xsl:value-of select="hodnota/filename"/>
                                        </xsl:variable>
                                        <xsl:variable name="filesize">
                                            <xsl:value-of select="hodnota/filesize"/>
                                        </xsl:variable>
                                        <a onclick="window.open(this.href);return false;">
                                            <xsl:choose>
                                                <xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
                                                    <xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                                </xsl:when>
                                                <xsl:otherwise>
                                                    <xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                                </xsl:otherwise>
                                            </xsl:choose>
                                            <xsl:attribute name="class">soubor_odkaz <xsl:call-template name="class_ico">
                                                    <xsl:with-param name="filename">
                                                        <xsl:value-of select="$filename"/>
                                                    </xsl:with-param>
                                                </xsl:call-template>
                                            </xsl:attribute>
                                            <xsl:value-of select="$filename"/>
                                        </a> [<span class="soubor_velikost">
                                            <xsl:value-of select="$filesize"/>
                                        </span>]<br/>
                                        <xsl:if test="$filename!=''">
                                            <img src="/upload/obrazek/nahled/{$filename}" height="100" />
                                        </xsl:if>
                                    </xsl:when>
                                    <xsl:when test="@datovy_typ='ciselnik'">
                                        <xsl:variable name="hodnota">
                                            <xsl:value-of select="hodnota/id"/>
                                        </xsl:variable>
                                        <xsl:variable name="preklad">
                                            <xsl:value-of select="ciselnik/@preklad"/>
                                        </xsl:variable>
                                        <xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
                                            <xsl:if test="id_polozka=$hodnota">
                                                <xsl:choose>
                                                    <xsl:when test="$preklad=1">
                                                        <xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/>
                                                    </xsl:when>
                                                    <xsl:otherwise>
                                                        <xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/>
                                                    </xsl:otherwise>
                                                </xsl:choose>
                                            </xsl:if>
                                        </xsl:for-each>
                                    </xsl:when>
                                    <xsl:when test="@datovy_typ='formular'">
                                        <xsl:variable name="hodnota">
                                            <xsl:value-of select="hodnota/id"/>
                                        </xsl:variable>
                                        <xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
                                            <xsl:if test="id_polozka=$hodnota">
                                                <xsl:choose>
                                                    <xsl:when test="@preklad=1">
                                                        <xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/>
                                                    </xsl:when>
                                                    <xsl:otherwise>
                                                        <xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/>
                                                    </xsl:otherwise>
                                                </xsl:choose>
                                            </xsl:if>
                                        </xsl:for-each>
                                    </xsl:when>
                                    <xsl:when test="@datovy_typ='logicky_stav'">
                                        <xsl:choose>
                                            <xsl:when test="hodnota=1">
                                                <xsl:value-of select="key('preklad','general-yes')" disable-output-escaping="yes"/>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <xsl:value-of select="key('preklad','general-no')" disable-output-escaping="yes"/>
                                            </xsl:otherwise>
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
                            <xsl:attribute name="class">polozka_hodnota cely_radek col-sm-9</xsl:attribute>
                            <textarea class="form-control">
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka" disable-output-escaping="yes"/>
                                </xsl:attribute>
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="cols">80</xsl:attribute>
                                <xsl:attribute name="rows">4</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>   
                                <xsl:value-of select="hodnota"/>
                            </textarea>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='html'">
                            <input type="hidden">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                
                            </input>
                            <div>
                                <textarea id="{$id_polozka}_editor" class="tinyMCE" width="80%">
                                    <xsl:if test="@povinne=1">
                                        <xsl:attribute name="required">required</xsl:attribute>
                                    </xsl:if>   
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
                            <input type="text" class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">50</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='url'">
                            <input type="url" class="form-control w-70">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">50</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='e_mail'">
                            <input type="email" class="form-control w-70">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                                <xsl:attribute name="size">50</xsl:attribute>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='telefon'">
                            <input type="text" class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                                <xsl:attribute name="size">50</xsl:attribute>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='datum'">
                            <input type="text" class="form-control">
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">10</xsl:attribute>
                                <xsl:attribute name="class">form-control my-form-control-30 date</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='datumcas'">
                            <input type="text" class="form-control">
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">10</xsl:attribute>
                                <xsl:attribute name="class">form-control my-form-control-30 datetime</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='cele_cislo'">
                            <input type="number" class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">10</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='desetinne_cislo'">
                            <input type="text" class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">10</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='hidden'">
                            <input type="hidden">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">50</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                            <!--<span><xsl:value-of select="hodnota"/></span>-->
                        </xsl:when>
                        <xsl:when test="@datovy_typ='soubor'">
                            <xsl:variable name="velikost">
                                <xsl:value-of select="hodnota/velikost"/>
                            </xsl:variable>
                            <xsl:variable name="filename">
                                <xsl:value-of select="hodnota/filename"/>
                            </xsl:variable>
                            <xsl:variable name="filesize">
                                <xsl:value-of select="hodnota/filesize"/>
                            </xsl:variable>
                            <div>
                                <input type="hidden">
                                    <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][id_soubor]</xsl:attribute>
                                    <xsl:attribute name="value">
                                        <xsl:value-of select="hodnota/id_soubor"/>
                                    </xsl:attribute>
                                </input>
                                <input type="hidden">
                                    <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][filename]</xsl:attribute>
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>__filename</xsl:attribute>
                                    <xsl:attribute name="value">
                                        <xsl:value-of select="hodnota/filename"/>
                                    </xsl:attribute>
                                </input>


                                <div class="fileReplacement dropzone">
                                    <xsl:attribute name="name">
                                        <xsl:value-of select="$skupina"/>
                                        <xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>
                                    </xsl:attribute><i class="fa fa-upload"></i>&#160;Nahrát soubor<!--<xsl:value-of select="$id_polozka"/>--></div>

                                <!--
                                <input type="file" class="text">
                                    <xsl:attribute name="name">
                                        <xsl:value-of select="$skupina"/>
                                        <xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>
                                    </xsl:attribute>
                                    <xsl:attribute name="size">20</xsl:attribute>
                                </input>-->
                            </div>
                            <xsl:if test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
                                <div>
                                    <xsl:value-of select="key('preklad','interface-image-size')"/>:<select>
                                        <xsl:attribute name="id">
                                            <xsl:choose>
                                                <xsl:when test="$index_nazev_polozka!=''">
                                                    <xsl:value-of select="$skupina"/>__<xsl:value-of select="$index_nazev_polozka"/>__<xsl:value-of select="$polozka"/>
                                                </xsl:when>
                                                <xsl:otherwise>
                                                    <xsl:value-of select="$skupina"/>__<xsl:value-of select="$polozka"/>
                                                </xsl:otherwise>
                                            </xsl:choose>__velikost</xsl:attribute>
                                        <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>][velikost]</xsl:attribute>
                                        <xsl:for-each select="velikost_obrazek_seznam/velikost_obrazek">
                                            <option>
                                                <xsl:attribute name="value">
                                                    <xsl:value-of select="@nazev"/>
                                                </xsl:attribute>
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
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>_smazat</xsl:attribute>
                                </input>
                                <label>
                                    <xsl:attribute name="for">
                                        <xsl:value-of select="$id_polozka"/>_smazat</xsl:attribute>
                                    <xsl:value-of select="key('preklad','general-delete-small')" disable-output-escaping="yes"/>
                                </label>&#160;<a>
                                    <xsl:choose>
                                        <xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
                                            <xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                            <xsl:attribute name="class">fancybox soubor_odkaz <xsl:call-template name="class_ico">
                                                    <xsl:with-param name="filename">
                                                        <xsl:value-of select="$filename"/>
                                                    </xsl:with-param>
                                                </xsl:call-template>
                                            </xsl:attribute>
                                        </xsl:when>
                                        <xsl:otherwise>
                                            <xsl:attribute name="target">_blank</xsl:attribute>
                                            <xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                            <xsl:attribute name="class">soubor_odkaz <xsl:call-template name="class_ico">
                                                    <xsl:with-param name="filename">
                                                        <xsl:value-of select="$filename"/>
                                                    </xsl:with-param>
                                                </xsl:call-template>
                                            </xsl:attribute>
                                        </xsl:otherwise>
                                    </xsl:choose>

                                    <xsl:value-of select="$filename"/>
                                </a> [<span class="soubor_velikost">
                                    <xsl:value-of select="$filesize"/>
                                </span>]<br/>
                                <xsl:if test="($filename!='') and (count(velikost_obrazek_seznam/velikost_obrazek)&gt;0)">
                                    <a class="fancybox">
                                        <xsl:choose>
                                            <xsl:when test="count(velikost_obrazek_seznam/velikost_obrazek)&gt;0">
                                                <xsl:attribute name="href">/upload/obrazek/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <xsl:attribute name="href">/upload/soubor/original/<xsl:value-of select="$filename"/></xsl:attribute>
                                            </xsl:otherwise>
                                        </xsl:choose>
                                        <img src="/upload/obrazek/nahled/{$filename}" height="100" />
                                    </a>
                                </xsl:if>
                            </div>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='heslo'">
                            <input type="password" class="text">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">20</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>
                            </input>
                        </xsl:when>
                        <xsl:when test="(@datovy_typ='ciselnik')">
                            
                            <xsl:variable name="hodnota">
                                <xsl:value-of select="hodnota/id"/>
                            </xsl:variable>
                            <xsl:variable name="preklad">
                                <xsl:value-of select="ciselnik/@preklad"/>
                            </xsl:variable>
                            <select class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:if test="@povinne='0'">
                                    <option value="" style="font-style: italic;">-- <xsl:value-of select="key('preklad','interface-blank')" disable-output-escaping="yes"/> --</option>
                                </xsl:if>
                                <xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
                                    <option>
                                        <xsl:attribute name="value">
                                            <xsl:value-of select="id_polozka"/>
                                        </xsl:attribute>
                                        <xsl:if test="id_polozka=$hodnota">
                                            <xsl:attribute name="selected">selected</xsl:attribute>
                                        </xsl:if>
                                        <xsl:choose>
                                            <xsl:when test="$preklad=1">
                                                <xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/>
                                            </xsl:when>
                                            <xsl:otherwise>
                                                <xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/>
                                            </xsl:otherwise>
                                        </xsl:choose>
                                    </option>
                                </xsl:for-each>
                            </select>
                            
                        </xsl:when>
                        <xsl:when test="(@datovy_typ='formular')">
                            <div>
                                <xsl:variable name="hodnota">
                                    <xsl:value-of select="hodnota/id"/>
                                </xsl:variable>
                                <select>
                                    <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>
                                    </xsl:attribute>
                                    <xsl:if test="@povinne='0'">
                                        <option value="" style="font-style: italic;">-- <xsl:value-of select="key('preklad','interface-blank')" disable-output-escaping="yes"/> --</option>
                                    </xsl:if>
                                    <xsl:for-each select="//root/ciselnik_seznam/ciselnik[@skupina=$skupina and @polozka=$polozka]/polozka">
                                        <option>
                                            <xsl:attribute name="value">
                                                <xsl:value-of select="id_polozka"/>
                                            </xsl:attribute>
                                            <xsl:if test="id_polozka=$hodnota">
                                                <xsl:attribute name="selected">selected</xsl:attribute>
                                            </xsl:if>
                                            <xsl:choose>
                                                <xsl:when test="@preklad=1">
                                                    <xsl:value-of select="key('preklad',nazev_polozka)" disable-output-escaping="yes"/>
                                                </xsl:when>
                                                <xsl:otherwise>
                                                    <xsl:value-of select="nazev_polozka" disable-output-escaping="yes"/>
                                                </xsl:otherwise>
                                            </xsl:choose>
                                        </option>
                                    </xsl:for-each>
                                </select>
                            </div>
                        </xsl:when>
                        <xsl:when test="@datovy_typ='logicky_stav'">
                            <label class="checkbox-inline i-checks">
                                <input type="checkbox">
                                    <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                    <xsl:attribute name="id">
                                        <xsl:value-of select="$id_polozka"/>
                                    </xsl:attribute>
                                    <xsl:attribute name="value">1</xsl:attribute>
                                    <xsl:if test="hodnota=1">
                                        <xsl:attribute name="checked">checked</xsl:attribute>
                                    </xsl:if>
                                </input>
                            
                            </label>
                        </xsl:when>
                        <xsl:otherwise>
                            <input type="text" class="form-control">
                                <xsl:attribute name="name">editace[<xsl:value-of select="$skupina"/>]<xsl:value-of select="$index_nazev_polozka"/>[<xsl:value-of select="$polozka"/>]</xsl:attribute>
                                <xsl:attribute name="id">
                                    <xsl:value-of select="$id_polozka"/>
                                </xsl:attribute>
                                <xsl:attribute name="value">
                                    <xsl:value-of select="hodnota"/>
                                </xsl:attribute>
                                <xsl:attribute name="size">50</xsl:attribute>
                                <xsl:if test="@povinne=1">
                                    <xsl:attribute name="required">required</xsl:attribute>
                                </xsl:if>                           
                            </input>
                           
                        </xsl:otherwise>
                    </xsl:choose>
                </div>
            </div>
            <div class="spacer">
                <xsl:text disable-output-escaping="yes">&amp;nbsp;</xsl:text>
            </div>
            
        </xsl:for-each>
    </xsl:template>
	
    <!-- OSETRENI VYJIMKY -->
    <xsl:template match="chyba">
        <div class="m-t-lg">
            <xsl:if test="zprava!=''">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            <xsl:call-template name="nl2br">
                                <xsl:with-param name="input">
                                    <xsl:value-of select="zprava" disable-output-escaping="yes"/>
                                </xsl:with-param>
                            </xsl:call-template>
                        </div>
                    </div>
                </div>
                
            </xsl:if>
            <div style="display: none;" id="{generate-id()}">
                <xsl:if test="code&gt;0">
                    <p>
                        <strong>
                            <xsl:value-of select="key('preklad','general-interface-number-of-error')" disable-output-escaping="yes"/>:</strong>&#160;
                        <xsl:value-of select="code"/>
                    </p>
                </xsl:if>
                <xsl:if test="soubor!=''">
                    <p>
                        <strong>
                            <xsl:value-of select="key('preklad','interface-file')" disable-output-escaping="yes"/>:</strong>&#160;
                        <xsl:value-of select="soubor"/>
                    </p>
                </xsl:if>
                <xsl:if test="radka!=''">
                    <p>
                        <strong>
                            <xsl:value-of select="key('preklad','interface-row')" disable-output-escaping="yes"/>:</strong>&#160;
                        <xsl:value-of select="radka"/>
                    </p>
                </xsl:if>
                <xsl:if test="zprava!=''">
                    <p>
                        <strong>
                            <xsl:value-of select="key('preklad','interface-trace')" disable-output-escaping="yes"/>:</strong>
                        <br/>
                        <xsl:call-template name="nl2br">
                            <xsl:with-param name="input">
                                <xsl:value-of select="trace"/>
                            </xsl:with-param>
                        </xsl:call-template>
                    </p>
                </xsl:if>
            </div>
            <!--<xsl:if test="code!=401">-->
            <div>
                <button type="button" class="btn btn-danger btn-sm">
                    <xsl:attribute name="onclick">if(confirm('<xsl:value-of select="key('preklad','interface-are-you-really-to-leave')"/>')){history.back();};return false;</xsl:attribute>
                    <i class="fa fa-reply"></i>&#160;
                    <xsl:value-of select="key('preklad','interface-back')"/>
                </button>&#160;
                <button type="button" class="btn btn-info btn-sm" onclick="location.reload(); this.disabled = true; return true;">
                    <i class="fa fa-undo"></i>&#160;
                    <xsl:value-of select="key('preklad','interface-refresh')"/>
                </button>
               
                <!--<button type="button" class="button show" onclick="zobrazitSkrytElement('{generate-id()}');return true;"><xsl:value-of select="key('preklad','interface-show-hidden-details')" disable-output-escaping="yes"/></button>-->
            </div>
            <!--</xsl:if>-->
        </div>
        <xsl:if test="code=401">
            <xsl:call-template name="prihlaseni">
                <xsl:with-param name="status_code">
                    <xsl:value-of select="code"/>
                </xsl:with-param>
            </xsl:call-template>
        </xsl:if>
    </xsl:template>
    <xsl:template name="zmena_hesla">
        <h1>
            <xsl:value-of select="key('preklad','interface-change-of-password')"/>
        </h1>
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
                        <legend>
                            <xsl:value-of select="key('preklad','interface-change-of-password')"/>
                        </legend>
                        <div>
                            <div class="polozka_popisek">
                                <label for="authHeslo_stare" class="required">
                                    <xsl:value-of select="key('preklad','interface-current-password')"/>
                                </label>
                            </div>
                            <div class="polozka_hodnota">
                                <input type="password" name="authHeslo_stare" id="authHeslo_stare" value="" size="20" />
                            </div>
                        </div>
                        <div>
                            <div class="polozka_popisek">
                                <label for="authHeslo_nove1" class="required">
                                    <xsl:value-of select="key('preklad','interface-new-password')"/>
                                </label>
                            </div>
                            <div class="polozka_hodnota">
                                <input type="password" name="authHeslo_nove1" id="authHeslo_nove1" value="" size="20" />
                            </div>
                        </div>
                        <div>
                            <div class="polozka_popisek">
                                <label for="authHeslo_nove2" class="required">
                                    <xsl:value-of select="key('preklad','interface-new-password-check')"/>
                                </label>
                            </div>
                            <div class="polozka_hodnota">
                                <input type="password" name="authHeslo_nove2" id="authHeslo_nove2" value="" size="20" />
                            </div>
                        </div>
                        <button type="submit">
                            <xsl:value-of select="key('preklad','interface-password-change')"/>
                        </button>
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
    <xsl:template name="GetNoOfOccurance">
        <xsl:param name="String"/>
        <xsl:param name="SubString"/>
        <xsl:param name="Counter" select="0" />

        <xsl:variable name="sa" select="substring-after($String, $SubString)" />

        <xsl:choose>
            <xsl:when test="$sa != '' or contains($String, $SubString)">
                <xsl:if test="number($Counter)&gt;1">
                    <i class="fa fa-chevron-right" style="margin-right:2px;"></i>
                </xsl:if>
                <xsl:call-template name="GetNoOfOccurance">
                    <xsl:with-param name="String"    select="$sa" />
                    <xsl:with-param name="SubString" select="$SubString" />
                    <xsl:with-param name="Counter"   select="$Counter + 1" />
                </xsl:call-template>
            </xsl:when>
            <xsl:otherwise>
                <!--<xsl:value-of select="$Counter" />-->
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>

</xsl:stylesheet>
