<?php
	include "../autoload.php";

	$sql = <<<END
SELECT DISTINCT
	1 as Tag,
	null as Parent,
    REPLACE(CONCAT(
        'http:////'
        ,'{$_SERVER['HTTP_HOST']}'
        ,CONCAT('/',CJA.kod_jazyk,'/')
        ,IFNULL(NULLIF(TST.cesta_stranka,'/'),'')
    ),'//','/') as "url!1!loc!element",
    DATE_FORMAT(IFNULL(TST.datum_zmena,TST.datum_vlozeno),'%Y-%m-%dT%H:%i+00:00') as "url!1!lastmod!element",
    'monthly' as "url!1!changefreq!element",
    '0.7' as "url!1!priority!element"
FROM
    tab__stranka TST
    LEFT OUTER JOIN cis__jazyk CJA ON CJA.id_jazyk = TST.id_jazyk
WHERE
    TST.je_aktivni = 1 AND
    TST.je_publikovano_stranka = 1
ORDER BY
    "url!1!loc!element"
END;

	//$mysql = new Sql(  $sql);
	//$mysql->queryXml("urlset");
  
	//$dom = $mysql->vysledek;
  $dom = Sql::get()->xml($sql,"urlset"); 
	$a_xmlns = $dom->createAttribute("xmlns");
	$a_xmlns_hodnota = $dom->createTextNode("http://www.google.com/schemas/sitemap/0.9");
	$a_xmlns->appendChild($a_xmlns_hodnota);
	$dom->firstChild->appendChild($a_xmlns);

	header("Content-type: text/xml; charset=UTF-8");
	echo $dom->saveXML();
