<?php
class Tree
{
    // Setted by construct
    private $db_tbl;
    private $db_id;
    private $db_parent;
    private $db_level;
    private $db_lft;
    private $db_rgt;
    private $db_active;
    private $db_name;
    
    // WHERE clausule, which will be used for definition of tree (used in all queries)
    private $db_where;

    // Constructor
    public function __construct($db_tbl, $db_id, $db_parent, $db_level, $db_lft, $db_rgt, $db_active, $db_name)
    {
        $this->db_tbl    = $db_tbl;
        $this->db_id     = $db_id;
        $this->db_parent = $db_parent;
        $this->db_level  = $db_level;
        $this->db_lft    = $db_lft;
        $this->db_rgt    = $db_rgt;
        $this->db_active = $db_active;
        $this->db_name   = $db_name;
        $this->db_where  = "";
    }
    
    
    // set table engine to InnoDB
    private function _setTableEngime()
    {
        return Sql::get()->query("ALTER TABLE $this->db_tbl ENGINE = InnoDB");
    }
    

    // Method for setting of other params
    public function set($var, $val)
    {
        $this->$var = $val;
        return $this;
    }


    // Method for setting of where clausule
    public function where($where)
    {
        $this->db_where = " AND " . $where;
        return $this;
    }


    // Methods for insert of node
    public function insert($idParent, $data)
    {
        if($idParent > 0)
            return $this->_insertChild($idParent, $data);
        else
            return $this->_insertRoot($data);
    }
    
    private function _insertRoot($data)
    {
        $q = "  SET autocommit = 0;
                LOCK TABLES $this->db_tbl WRITE;

                UPDATE  $this->db_tbl SET
                        $this->db_lft = $this->db_lft+2,
                        $this->db_rgt = $this->db_rgt+2
                WHERE   $this->db_active = 1
                        $this->db_where;

                INSERT INTO $this->db_tbl (
                        $this->db_parent,
                        $this->db_level,
                        $this->db_lft,
                        $this->db_rgt
                        %s)
                VALUES (null,
                        1,
                        1,
                        2
                        %s);

                SELECT  LAST_INSERT_ID() as INSERT_ID;
                COMMIT;
                UNLOCK TABLES;
        ";

        $cols = ""; $vals = "";
        foreach($data as $col => $val) {
            $cols .= ","  . $col;
            
            if($val == 'TIMESTAMP')     $vals .= ",NOW()";
            else                        $vals .= ",'" . Sql::get()->escape_string($val) . "'";
        }
        $q = sprintf($q, $cols, $vals);
        
        try {
            if(!Sql::get()->multi_query($q)) throw new Exception("TreeInsertError");

            $id = 0;
            do {
                if ($result = Sql::get()->store_result()) {
                    $row = $result->fetch_assoc();
                    $id = isset($row['INSERT_ID']) ? $row['INSERT_ID'] : $id;
                    $result->free();
                }
            } while(Sql::get()->next_result());
            
            if(!($id > 0)) throw new Exception("TreeInsertError");

        } catch(Exception $e) {
            throw new Exception($e->getMessage(),$e->getCode());
        }

        return $id;
    }

    private function _insertChild($idParent, $data)
    {
        $q = "  SET autocommit = 0;
                LOCK TABLES $this->db_tbl WRITE,  $this->db_tbl AS TBL READ;

                SELECT  @lft    := $this->db_lft,
                        @rgt    := $this->db_rgt
                FROM    $this->db_tbl
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_id = $idParent;

                UPDATE  $this->db_tbl SET
                        $this->db_lft = $this->db_lft + 2
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_lft > @rgt;

                UPDATE  $this->db_tbl SET
                        $this->db_rgt = $this->db_rgt + 2
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_rgt >= @rgt;

                INSERT INTO $this->db_tbl (
                        $this->db_parent,
                        $this->db_level,
                        $this->db_lft,
                        $this->db_rgt
                        %s)
                SELECT  $this->db_id,
                        $this->db_level+1,
                        @rgt,
                        @rgt+1
                        %s
                FROM    $this->db_tbl as TBL
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_id = $idParent;

                SELECT LAST_INSERT_ID() as INSERT_ID;
                COMMIT;
                UNLOCK TABLES;
        ";
        
        $cols = ""; $vals = "";
        foreach($data as $col => $val) {
            $cols .= ","  . $col;
            
            if($val == 'TIMESTAMP')     $vals .= ",NOW()";
            else                        $vals .= ",'" . Sql::get()->escape_string($val) . "'";
        }
        $q = sprintf($q, $cols, $vals);

        try {
            if(!Sql::get()->multi_query($q)) throw new Exception("TreeInsertError");

            // zjistime vlozene ID
            $id = 0;
            do {
                if ($result = Sql::get()->store_result()) {
                    $row = $result->fetch_assoc();
                    $id = isset($row['INSERT_ID']) ? $row['INSERT_ID'] : $id;
                    $result->free();
                }
            } while(Sql::get()->next_result());

            if(!($id > 0)) {
                throw new Exception("TreeInsert[$id]",__LINE__);
            }
        } catch(Exception $e) {
            throw new Exception($e->getMessage(),$e->getCode());
        }

        return $id;
    }


    // Method for update
    public function update($id, $data = array())
    {
        if(count($data) == 0) throw new Exception("TreeItemUpdateNoData");
        
        $itemFormat = "%s = '%s'";
        $q = "  UPDATE  $this->db_tbl SET
                        %s
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_id = $id
        ";
        $items = "";
        $item = array();

        foreach($data as $col => $val) {
            if($val == 'TIMESTAMP')     $item[] = $col . " = NOW()";
            else                        $item[] = sprintf($itemFormat, $col, Sql::get()->escape_string($val));
        }

        $items = implode(",\n", $item);
        $q = sprintf($q, $items);

        if(!Sql::get()->query($q)) throw new Exception("TreeItemUpdateError");
        
        return $this;
    }
    

    // Method for delete of node
    public function delete($id)
    {
        $q = "  SET autocommit = 0;
                LOCK TABLES $this->db_tbl WRITE, $this->db_tbl AS TBL READ;
                
                SELECT  @lft := $this->db_lft,
                        @rgt := $this->db_rgt,
                        @dif := $this->db_rgt - $this->db_lft + 1,
                        @par := $this->db_parent
                FROM    $this->db_tbl as TBL
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_id = $id;
                
                UPDATE  $this->db_tbl SET
                        $this->db_active = 0,
                        $this->db_lft = null,
                        $this->db_rgt = null,
                        $this->db_level = null
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_lft >= @lft
                        AND $this->db_rgt <= @rgt;

                UPDATE  $this->db_tbl SET
                        $this->db_lft = $this->db_lft - @dif
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_lft >= @lft;

                UPDATE  $this->db_tbl SET
                        $this->db_rgt = $this->db_rgt - @dif
                WHERE   $this->db_active = 1
                        $this->db_where
                        AND $this->db_rgt > @lft;
                
                COMMIT;
                UNLOCK TABLES;
        ";

        if(!Sql::get()->multi_query($q)) throw new Exception("TreeDeleteError");
        
        do {
            if ($result = Sql::get()->store_result())
                $result->free();
        } while(Sql::get()->next_result());

        return $this;
    }


    // Rebuild of tree
    public function rebuild($idParent = false, $level = false, $lft = false)
    {
        $q = "  SELECT  $this->db_id
                FROM    $this->db_tbl as TBL
                WHERE   $this->db_active = 1
                        $this->db_where";

        if($idParent === false) {
            Sql::get()->query("SET autocommit = 0");
            Sql::get()->query("LOCK TABLES $this->db_tbl WRITE, $this->db_tbl AS TBL READ;");
            $lft   = 1;
            $level = 1;
            $q .= " AND $this->db_parent IS NULL";
            $q .= " ORDER BY $this->db_id DESC";
        } else {
            $q .= " AND $this->db_parent = $idParent";
            $q .= " ORDER BY $this->db_id ASC";
        }

        $arr = Sql::get()->pole($q);
        if(!$arr) throw new Exception("TreeRebuildError_SelectItems");

        $rgt = $lft + 1;
        foreach($arr as $node) {
            $rgt = $this->rebuild($node[$this->db_id], $level + 1, $rgt);
            $q = "  UPDATE  $this->db_tbl SET
                            $this->db_lft   = $lft,
                            $this->db_rgt   = $rgt,
                            $this->db_level = $level
                    WHERE   $this->db_active = 1
                            $this->db_where
                            AND $this->db_id    = " . $node[$this->db_id];

            if(!Sql::get()->query($q)) throw new Exception("TreeRebuildError_UpdateItem");

            $lft = $rgt + 1;
            $rgt = $lft + 1;
        }

        if($idParent === false) {
            Sql::get()->query("COMMIT");
            Sql::get()->query("UNLOCK TABLES");
            return $this;
        } else {
            return $rgt - 1;
        }
    }


    // Method for export of tree to string
    public function export($listName = 'item_list', $itemName = 'item', $cols = array(), $node = false)
    {
        $nodeWhere = "";
        $minLevel = 1;
        if($node > 0) {
            $q = "  SELECT  $this->db_lft,
                            $this->db_rgt,
                            $this->db_level
                    FROM    $this->db_tbl
                    WHERE   $this->db_active = 1
                            AND $this->db_id = $node
                            $this->db_where
            ";

            $arr = Sql::get()->pole($q, true);
            if(is_array($arr)) {
                $lft   = $arr[$this->db_lft];
                $rgt   = $arr[$this->db_rgt];
                $minLevel = $arr[$this->db_level];

                $nodeWhere = "AND $this->db_lft >= $lft AND $this->db_rgt <= $rgt";
            }
            if(!(intval($lft) > 0 && intval($rgt) > 0))
                throw new Exception("TreeExportError_WrongChild");
        }
        
        $listStart = "<$listName>";
        $listEnd   = "</$listName>";
        $itemStart = "<$itemName %s>";
        $itemEnd   = "</$itemName>";

        $q = "  SELECT  $this->db_id,
                        $this->db_parent,
                        $this->db_level,
                        $this->db_name
                        %s
                FROM    $this->db_tbl
                WHERE   $this->db_active = 1
                        $this->db_where
                        $nodeWhere
                ORDER BY $this->db_lft";

        $otherCols = "";
        foreach($cols as $col) $otherCols .= "," . $col;
        $q = sprintf($q, $otherCols);

        if(!$result = Sql::get()->query($q)) throw new Exception("TreeExportSQLError<br/>".Sql::get()->error."<pre>".$q."</pre>");

        $str = "";
        while ($row = $result->fetch_assoc()) {
            if ($level < $row[$this->db_level]) {
                $str .= $listStart;
            } else {
                $str .= str_repeat($itemEnd . $listEnd, $level - $row[$this->db_level]) . $itemEnd;
            }

            $attrs = $this->db_id      . '="' . $row[$this->db_id] . '" '
                   . (strlen($row[$this->db_parent]) ? $this->db_parent  . '="' . $row[$this->db_parent] . '" ' : '')
                   . $this->db_level   . '="' . $row[$this->db_level] . '"';

            $str .= sprintf($itemStart, $attrs);
            foreach($row as $col => $val) {
                if($col != $this->db_id && $col != $this->db_parent && $col != $this->db_level) {
                    $str .= '<' . $col . '>' . $val . '</' . $col . '>';
                }
            }
            $level = $row[$this->db_level];
        }
        $str .= str_repeat($itemEnd . $listEnd, $level-$minLevel+1);
        $result->free();

        $DOM = new DOMDocument('1.0','UTF-8');
        if(!empty($str)) {
            try {
                $DOM->loadXML($str);// or die('>>>'.$str.'<<<');
            } catch(Exception $e) {
                echo $str;
            }
        } else {
            $DOM->appendChild($DOM->createElement($listName));
        }
        return $DOM;
    }
}
