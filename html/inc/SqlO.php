<?php
$_SQLInstance = null;

class Sql
{
    public    $sql;
    public    $vysledek;
    private   $_instance;

    public function __construct($dotaz = false) {
        global $_SQLInstance;
        
        $this->_instance = &$_SQLInstance;
        
        if($this->_instance === null) {
            $this->_instance = new mysqli(Nastaveni::GET("DBHost"), Nastaveni::GET("DBUzivatel"), Nastaveni::GET("DBHeslo"), Nastaveni::GET("DBNazev"));
            $this->aktualizujVlastnosti();
            
            if($this->_instance->warning_count > 0)
            {
                die(Preklad::GET("php-chyba-spojeni-s-db"));
            }
            else
            {
                $this->query("SET CHARACTER SET 'utf8'", false);
                $this->query("SET NAMES 'utf8'", false);
                $this->query("SET COLLATION_CONNECTION='utf8_czech_ci'", false);
                $this->query("SET sql_mode='ANSI'", false);
            }
        }
        if($dotaz)
        {
            $this->query($dotaz);
        }
    }
    
	public function queryXml($nazevRoot, $zobrazitPrazdne = false) {
		// deklarace pracovních arrays
		$struktura = array(); // uložení informací o nodech
		$element = array(); // uložení informací o otevřených nodech

		// deklarace XML DOM dokumentu
		$xmldom = new DOMDocument("1.0", "UTF-8");
		$element[0] = $xmldom->createElement($nazevRoot);
		$xmldom->appendChild($element[0]);

		if($this->vysledek)
		{
			// získání informací o sloupcích
			$sloupec = $this->vysledek->fetch_fields();
			for($i=0; $i < count($sloupec); $i++)
			{
				$casti = explode("!",$sloupec[$i]->name);
				if($sloupec[$i]->name != "Tag" && $sloupec[$i]->name != "Parent")
				{
					$struktura[$casti[1]][$casti[2]]["nazevNadrizenyNode"] = $casti[0];
					$struktura[$casti[1]][$casti[2]]["nazevNode"] = $casti[2];
					$struktura[$casti[1]][$casti[2]]["druhNode"] = $casti[3] != "" ? $casti[3] : "element";
					$struktura[$casti[1]][$casti[2]]["NazevSloupec"] = $sloupec[$i]->name;
				}
			}

			// Procházení výsledku dotazu
			while ($radek = $this->vysledek->fetch_array(MYSQLI_ASSOC))
			{
				// deklarace ID tagu a ID parentu
				$idTag = $radek["Tag"];
				$idParent = $radek["Parent"] > 0 ? $radek["Parent"] : 0;
				$prvniPrubeh = true;
				foreach($struktura[$idTag] as $sloupec)
				{
					// pokud jde o první sloupec, vytvoříme nový element
					if($prvniPrubeh)
					{
						$element[$idTag] = $xmldom->createElement($sloupec["nazevNadrizenyNode"]);
						$prvniPrubeh = false;
					}

					// pokud nod obsahuje hodnotu, pokračujeme ve zpracování
					if(strlen($radek[$sloupec["NazevSloupec"]]) > 0 || $zobrazitPrazdne)
					{
						if($sloupec["druhNode"] == "element")
						{
						//vytvoření podřízeného nodu typu ELEMENT
							$textNode = $xmldom->createTextNode($radek[$sloupec["NazevSloupec"]]);
							if(strlen($sloupec["nazevNode"]) > 0)
							{
								$podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
								$podrizenyNode->appendChild($textNode);
								$element[$idTag]->appendChild($podrizenyNode);
							}
							else
							{
								$element[$idTag]->appendChild($textNode);
							}
						}
						elseif($sloupec["druhNode"] == "cdata")
						{
						//vytvoření podřízeného nodu typu CDATA v elementu
							$textNode = $xmldom->createCDATASection($radek[$sloupec["NazevSloupec"]]);
							if(strlen($sloupec["nazevNode"]) > 0)
							{
								$podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
								$podrizenyNode->appendChild($textNode);
								$element[$idTag]->appendChild($podrizenyNode);
							}
							else
							{
								$element[$idTag]->appendChild($textNode);
							}
						}
						elseif($sloupec["druhNode"] == "xml")
						{
						//vytvoření podřízeného nodu typu ELEMENT
							$DOM = new DOMDocument();
							$vysledek = $DOM->loadXML($radek[$sloupec["NazevSloupec"]]);
							if($vysledek)
							{
								$xml_node = $xmldom->importNode($DOM->firstChild,true);
								if(strlen($sloupec["nazevNode"]) > 0)
								{
									$podrizenyNode = $xmldom->createElement($sloupec["nazevNode"]);
									$podrizenyNode->appendChild($xml_node);
									$element[$idTag]->appendChild($podrizenyNode);
								}
								else
								{
									$element[$idTag]->appendChild($DOM->firstChild);
								}
							}
						}
						elseif($sloupec["druhNode"] == "idref")
						{
							//vytvoření podřízeného nodu typu IDREF
							$podrizenyNode = $xmldom->createAttribute($sloupec["nazevNode"]);
							$textNode = $xmldom->createTextNode($radek[$sloupec["NazevSloupec"]]);
							$podrizenyNode->appendChild($textNode);
							$element[$idTag]->appendChild($podrizenyNode);
						}

						// přiřazení k nadřízenému elementu dle parent ID
						$element[$idParent]->appendChild($element[$idTag]);
					}
				}
			}
		}
		$this->vysledek = $xmldom;
		unset($element,$sloupec,$radek);

		return $this->vysledek;
	}

    public function queryArray($jedenRadek = false) {
        if($this->vysledek)
        {
            $data = array();
            while ($radek = $this->vysledek->fetch_assoc())
            {
                if($jedenRadek)
                {
                    $data = $radek;
                }
                else
                {
                    $data[] = $radek;
                }
            }

            return $data;
        } else {
            return false;
        }
    }
    
    public function queryHodnota()
    {
        if (is_object($this->vysledek))
        {
            $radek = $this->vysledek->fetch_array(MYSQLI_NUM);
            $data  = $radek[0];

            return $data;
        }
        else
        {
            return false;
            
        } 
    }
    
    public function query($query = false, $log = true)
    {
        $casStart = microtime();
        if($query) $this->dotaz = $query;
        $this->vysledek = $this->_instance->query($this->dotaz);
        $this->aktualizujVlastnosti();
        if($log === true) {
            $cas = microtime() - $casStart;
            //Func::Log("sql->query (" . round($cas*1000) . " ms)", __FILE__, __LINE__);
        }

        return $this->vysledek;
    }
    
    private function aktualizujVlastnosti()
    {
        $this->affected_rows    = $this->_instance->affected_rows;
        $this->client_info      = $this->_instance->client_info;
        $this->client_version   = $this->_instance->client_version;
        $this->connect_errno    = $this->_instance->connect_errno;
        $this->connect_error    = $this->_instance->connect_error;
        $this->errno            = $this->_instance->errno;
        $this->error            = $this->_instance->error;
        $this->field_count      = $this->_instance->field_count;
        $this->client_version   = $this->_instance->client_version;
        $this->host_info        = $this->_instance->host_info;
        $this->protocol_version = $this->_instance->protocol_version;
        $this->server_info      = $this->_instance->server_info;
        $this->server_version   = $this->_instance->server_version;
        $this->info             = $this->_instance->info;
        $this->insert_id        = $this->_instance->insert_id;
        $this->sqlstate         = $this->_instance->sqlstate;
        $this->thread_id        = $this->_instance->thread_id;
        $this->warning_count    = $this->_instance->warning_count;
    }
    
    public function autocommit($mode)
        {return $this->_instance->autocommit($mode);}
    public function change_user($user, $password, $database)
        {return $this->_instance->change_user($user, $password, $database);}
    public function character_set_name()
        {return $this->_instance->character_set_name();}
    public function get_client_info()
        {return $this->_instance->get_client_info();}
    public function close()
        {return null; /*return $this->_instance->close();*/}
    public function commit()
        {return $this->_instance->commit();}
    public function debug($message)
        {return $this->_instance->debug($message);}
    public function dump_debug_info()
        {return $this->_instance->dump_debug_info();}
    public function get_charset()
        {return $this->_instance->get_charset();}
    public function get_connection_stats()
        {return $this->_instance->get_connection_stats();}
    public function get_warnings()
        {return $this->_instance->get_warnings();}
    public function init()
        {return $this->_instance->init();}
    public function kill($processid)
        {return $this->_instance->kill($processid);}
    public function more_results()
        {return $this->_instance->more_results();}
    public function multi_query($query)
        {$this->aktualizujVlastnosti(); return $this->_instance->multi_query($query);}
    public function next_result()
        {return $this->_instance->next_result();}
    public function options($option, $value)
        {return $this->_instance->options($option, $value);}
    public function ping()
        {return $this->_instance->ping();}
    public function poll(&$read, &$error, &$reject, $sec, $usec = null)
        {return $this->_instance->poll($read , $error , $reject , $sec , $usec);}
    public function prepare($query)
        {return $this->_instance->prepare($query);}
    public function real_connect($host = null, $username = null, $passwd = null, $dbname = null, $port = null, $socket = null, $flags = null)
        {return $this->_instance->real_connect($host, $username, $passwd, $dbname, $port, $socket, $flags);}
    public function real_escape_string($escapestr)
        {return $this->_instance->real_escape_string($escapestr);}
    public function escape_string($escapestr)
        {return $this->_instance->real_escape_string($escapestr);}
    public function real_query($query)
        {return $this->_instance->real_query($query);}
    public function reap_async_query()
        {return $this->_instance->reap_async_query();}
    public function rollback()
        {return $this->_instance->rollback();}
    public function select_db($dbname)
        {return $this->_instance->select_db($dbname);}
    public function set_charset($charset)
        {return $this->_instance->set_charset($charset);}
    public function set_local_infile_handler($link, $read_func)
        {return $this->_instance->set_local_infile_handler($link, $read_func);}
    public function ssl_set($key, $cert, $ca, $capath, $cipher)
        {return $this->_instance->ssl_set($key, $cert, $ca, $capath, $cipher);}
    public function stat()
        {return $this->_instance->stat();}
    public function stmt_init()
        {return $this->_instance->stmt_init();}
    public function store_result()
        {return $this->_instance->store_result();}
    public function use_result()
        {return $this->_instance->use_result();}
}
