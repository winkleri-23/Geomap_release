<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output omit-xml-declaration="yes" encoding="utf-8" method="xml" indent="yes"/>
    <xsl:include href="obecne-class-ico.xsl" />
    <xsl:template match="obrazek_detail">
		
		<!-- <span style="width:{obrazek/sirka_nahled_soubor}px;height:{obrazek/vyska_nahled_soubor}px;">  -->
        
        <xsl:for-each select="obrazek_samostatny">
            <span class="img-float-left" style="width:{sirka_nahled_soubor_obrazek}px;">
                <a href="/upload/obrazek/zvetsena/{filename_soubor}" rel="fancybox" class="image">
                    <xsl:attribute name="title">
                        <xsl:choose>
                            <xsl:when test="anotace_obrazek!=''">
                                <xsl:value-of select="anotace_obrazek"/>
                            </xsl:when>
                            <xsl:otherwise>
                                <xsl:value-of select="nazev_obrazek"/>
                            </xsl:otherwise>
                        </xsl:choose>
                    </xsl:attribute>
                    <img src="/upload/obrazek/nahled/{filename_soubor}" alt="{nazev_obrazek}"/>
                    <xsl:if test="anotace_obrazek!=''">
                        <span class="anotace" style="width:{sirka_nahled_soubor_obrazek}px;">
                            <span>
                                <xsl:value-of select="anotace_obrazek"/>
                            </span>
                        </span>
                    </xsl:if>
                </a>
            </span>
            <!--<a href="/upload/obrazek/zvetsena/{filename_soubor}" title="{anotace_obrazek}" rel="fancybox">
                <img src="/upload/obrazek/nahled/{filename_soubor}" alt="{nazev_obrazek}"/>
            </a>-->
        </xsl:for-each>
        
        <xsl:for-each select="obrazek">
				<!--
				Může obsahovat následující elementy:
				
				nazev_soubor
				filename_soubor
				filename_full_soubor
				nazev_velikost_soubor
				sirka_nahled_soubor
				sirka_zvetsena_soubor
				sirka_original_soubor
				sirka_max_nahled_soubor
				sirka_max_zvetsena_soubor
				vyska_nahled_soubor
				vyska_zvetsena_soubor
				vyska_original_soubor
				vyska_max_nahled_soubor
				vyska_max_zvetsena_soubor
				velikost_nahled_soubor
				velikost_zvetsena_soubor
				velikost_original_soubor
				velikost_vystup_zvetsena_soubor
				velikost_vystup_original_soubor
				nazev_obrazek
				anotace_obrazek
				-->
				
<!--		<xsl:choose>
			<xsl:when test="sirka_nahled_soubor&gt;100 and (sirka_nahled_soubor!=sirka_original_soubor)">-->
            <a href="/upload/obrazek/nahled/{filename_full_soubor}" title="{nazev_obrazek}" class="image" rel="fancybox">
                <img src="/upload/obrazek/nahled/{filename_soubor}" alt="{nazev_obrazek}"/>
            </a>
			<!--</xsl:when>
			<xsl:otherwise>
				<img>
				<xsl:attribute name="src">/upload/obrazek/nahled/<xsl:value-of select="filename_soubor"/></xsl:attribute>
				<xsl:attribute name="width"><xsl:value-of select="sirka_nahled_soubor"/></xsl:attribute>
				<xsl:attribute name="height"><xsl:value-of select="vyska_nahled_soubor"/></xsl:attribute>
				<xsl:attribute name="alt"><xsl:value-of select="nazev_obrazek"/></xsl:attribute>
				</img>-->
					<!-- <div class="popisekObrazku">                            
                        <div class="popisekText">
                            <xsl:value-of select="nazev_obrazek"/>                           
                        </div>                      
                    </div>  -->
				
				
		<!--</xsl:otherwise>
		</xsl:choose>-->
		
		
		<!--<xsl:if test="nazev_obrazek!=''"><p class="popis" style="width:{sirka_nahled_soubor}px;"><xsl:value-of select="nazev_obrazek"/></p></xsl:if><xsl:if test="anotace_obrazek!=''"><p class="anotace" style="width:{sirka_nahled_soubor}px;"><xsl:value-of select="anotace_obrazek"/></p></xsl:if>-->
        </xsl:for-each>
		<!-- </span> -->
    </xsl:template>
    <xsl:template match="dokument_detail">
        <span class="soubor">
            <xsl:for-each select="dokument">
				<!--
				Může obsahovat následující elementy:
				
				nazev_dokument
				filename_soubor
				nazev_velikost_soubor
				sirka_nahled_soubor
				sirka_zvetsena_soubor
				sirka_original_soubor
				sirka_max_nahled_soubor
				sirka_max_zvetsena_soubor
				vyska_nahled_soubor
				vyska_zvetsena_soubor
				vyska_original_soubor
				vyska_max_nahled_soubor
				vyska_max_zvetsena_soubor
				velikost_nahled_soubor
				velikost_zvetsena_soubor
				velikost_original_soubor
				velikost_vystup_nahled_soubor
				velikost_vystup_zvetsena_soubor
				velikost_vystup_original_soubor
				-->
                <a href="/upload/soubor/original/{filename_soubor}">
                    <xsl:if test="anotace_dokument">
                        <xsl:attribute name="title">
                            <xsl:value-of select="anotace_dokument"/>
                        </xsl:attribute>
                    </xsl:if>
                    <xsl:attribute name="class">
                        <xsl:call-template name="class_ico">
                            <xsl:with-param name="filename">
                                <xsl:value-of select="filename_soubor"/>
                            </xsl:with-param>
                        </xsl:call-template>
                    </xsl:attribute>
                    <xsl:value-of select="nazev_dokument"/>
                </a> [
                <xsl:value-of select="velikost_vystup_original_soubor"/>]
            </xsl:for-each>
        </span>
    </xsl:template>
    <xsl:template match="video_detail">
		
		
        <xsl:for-each select="video">
			<!-- <h3><xsl:value-of select="video_dokument"/></h3>-->
            <div class="video" style="width:{sirka_nahled_soubor_obrazek}px;height:{vyska_nahled_soubor_obrazek}px;">
                
                <xsl:choose>
                    <xsl:when test="string-length(filename_soubor_obrazek)&gt;0">
                        <a href="/upload/obrazek/nahled/{filename_soubor_obrazek}" name="upload/soubor/original/{filename_soubor}" title="{anotace_video}" class="video_link" rel="gallery" style="background-repeat:no-repeat;display:block;background-image:url(/upload/obrazek/nahled/{filename_soubor_obrazek});width:{sirka_nahled_soubor_obrazek}px;height:{vyska_nahled_soubor_obrazek}px;">
                            <div class="video_image" style="width:{sirka_nahled_soubor_obrazek}px;height:{vyska_nahled_soubor_obrazek}px;">.</div>            
                        </a>
                    </xsl:when>
                    <xsl:otherwise>
                        <a href="/images/video/video-default.png" name="upload/soubor/original/{filename_soubor}" title="{anotace_video}" class="video_link" rel="gallery">
                            <img src="/images/video/video-default.png"/>
                        </a>
                    </xsl:otherwise>
                </xsl:choose>
                    
                

                <xsl:value-of select="anotace_video"/>

                <!--<xsl:for-each select="klicove_slovo_seznam/klicove_slovo">
                    - 
                    <xsl:value-of select="@nazev_klicove_slovo"/>
                    <br/>
                    
                </xsl:for-each>-->
                
                <!--
                <object type="application/x-shockwave-flash" data="/swf/videoPlayer.swf?videoSrc=/upload/soubor/original/{filename_soubor}" width="630" height="515">
                    <param name="movie" value="/swf/videoPlayer.swf?videoSrc=/upload/soubor/original/{filename_soubor}" />
                    <span style='font-size:80%;' >Naistalujte si prosím plugin pro přehrávání obsahu typu FLASH.</span>
                    <br />
                </object>-->
            </div>
			
			
			
        </xsl:for-each>
		

    </xsl:template>		
    <xsl:template match="audio_detail">
        <xsl:for-each select="audio">
			<!-- <h3><xsl:value-of select="video_dokument"/></h3>-->
            <div class="audio">
                <object type="application/x-shockwave-flash" data="/swf/audioPlayer.swf?src=/upload/soubor/original/{filename_soubor}" width="420" height="45">
                    <param name="movie" value="/swf/audioPlayer.swf?src=/upload/soubor/original/{filename_soubor}" />
                    <span style='font-size:80%;' >Naistalujte si prosím plugin pro přehrávání obsahu typu FLASH.</span>
                    <br />
                </object>
            </div>
        </xsl:for-each>
		

    </xsl:template>			
</xsl:stylesheet>
