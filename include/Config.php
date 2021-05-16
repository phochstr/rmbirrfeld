<?php
require_once ('inc.php');
require_once ('dblib.inc.php');


final class Config {

    private string $area;
    private string $name;
    private string $value;
    private string $type;

    private array $configs;
    
    function __construct(string $myArea = null) {
        global $rm_tbl_config;
        
        $whereClause = $myArea ? "WHERE area = $myArea" : "";
        $result = DBQuery("SELECT * FROM {$rm__tbl_config} {$whereClause}");
        if ($result) {
            $configs = DBFetchAllAssoc($result);
        }
    }
    
    function getConfig(string $area, string $name) {
        $value = $configs["$area"]["$name"]["value"];
        $type = $configs["$area"]["$name"]["type"];
        switch ($type) {
            case 'string':      return $value;
            case 'int':         return intval($value);
  //          case 'real':        return number($value);
  //          case 'timestamp':   return intval($value);
  //          case 'date':        return date('Y-m-d', $value);
            default: return $value;
                
        }
    }

}

