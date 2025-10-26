<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
	<xsl:template name="class_ico">
		<xsl:param name="filename"/>
		<xsl:if test="$filename!=''">
			<xsl:choose>
				<xsl:when test="substring-after($filename,'.')='mp3'">ico-audio</xsl:when>
				<xsl:when test="substring-after($filename,'.')='vma'">ico-audio</xsl:when>
				<xsl:when test="substring-after($filename,'.')='mp4'">ico-audio</xsl:when>
				<xsl:when test="substring-after($filename,'.')='doc'">ico-doc</xsl:when>
				<xsl:when test="substring-after($filename,'.')='docx'">ico-doc</xsl:when>
				<xsl:when test="substring-after($filename,'.')='rtf'">ico-rtf</xsl:when>
				<xsl:when test="substring-after($filename,'.')='dwg'">ico-dwg</xsl:when>
				<xsl:when test="substring-after($filename,'.')='exe'">ico-exe</xsl:when>
				<xsl:when test="substring-after($filename,'.')='gif'">ico-gif-png</xsl:when>
				<xsl:when test="substring-after($filename,'.')='png'">ico-gif-png</xsl:when>
				<xsl:when test="substring-after($filename,'.')='chm'">ico-chm</xsl:when>
				<xsl:when test="substring-after($filename,'.')='hlp'">ico-hlp</xsl:when>
				<xsl:when test="substring-after($filename,'.')='html'">ico-html</xsl:when>
				<xsl:when test="substring-after($filename,'.')='htm'">ico-html</xsl:when>
				<xsl:when test="substring-after($filename,'.')='indd'">ico-indd</xsl:when>
				<xsl:when test="substring-after($filename,'.')='jpg'">ico-jpg</xsl:when>
				<xsl:when test="substring-after($filename,'.')='jpeg'">ico-jpg</xsl:when>
				<xsl:when test="substring-after($filename,'.')='pdf'">ico-pdf</xsl:when>
				<xsl:when test="substring-after($filename,'.')='pps'">ico-pps</xsl:when>
				<xsl:when test="substring-after($filename,'.')='ppsx'">ico-pps</xsl:when>
				<xsl:when test="substring-after($filename,'.')='ppt'">ico-ppt</xsl:when>
				<xsl:when test="substring-after($filename,'.')='pptx'">ico-ppt</xsl:when>
				<xsl:when test="substring-after($filename,'.')='tif'">ico-tif</xsl:when>
				<xsl:when test="substring-after($filename,'.')='tiff'">ico-tif</xsl:when>
				<xsl:when test="substring-after($filename,'.')='ttf'">ico-ttf</xsl:when>
				<xsl:when test="substring-after($filename,'.')='txt'">ico-txt</xsl:when>
				<xsl:when test="substring-after($filename,'.')='sql'">ico-txt</xsl:when>
				<xsl:when test="substring-after($filename,'.')='avi'">ico-video</xsl:when>
				<xsl:when test="substring-after($filename,'.')='wmv'">ico-video</xsl:when>
				<xsl:when test="substring-after($filename,'.')='mpg'">ico-video</xsl:when>
				<xsl:when test="substring-after($filename,'.')='xls'">ico-xls</xsl:when>
				<xsl:when test="substring-after($filename,'.')='xlsx'">ico-xls</xsl:when>
				<xsl:when test="substring-after($filename,'.')='zip'">ico-zip</xsl:when>
				<xsl:when test="substring-after($filename,'.')='rar'">ico-zip</xsl:when>
				<xsl:when test="substring-after($filename,'.')='gz'">ico-zip</xsl:when>
				<xsl:otherwise>ico-default</xsl:otherwise>
			</xsl:choose>
		</xsl:if>
	</xsl:template>
</xsl:stylesheet>
