<?php
require_once ("inc.php");
require_once ("dblib.inc.php");

class TeilnehmerSMS {
    
    function __construct($classes = NULL) {
        $this->load($classes);
    }
    
/*
 * Abfrage relevante SMS Daten aller Piloten aller Klassen:
    SELECT 
    	name
        ,vorname
        ,klasse
        ,REPLACE(mobp, ' ','') as mobp
        ,REPLACE(mobg, ' ', '') as mobg
    FROM `teilnehmer` 
    	WHERE `rmactiv` = 1 and `klasse` in (<aktive klassen>)
        ORDER BY klasse, name, vorname
*/
    function load( $classes = NULL) {
        global $rm_tbl_teilnehmer, $class_name;
        
        if ($classes == NULL) {
        	$classes = '';
        	foreach($class_name as $key => $value) {
        		$classes .= $key . ',';
        	}
        	$classes = substr($classes, 0, - 1); // remove last comma
         }
        $table = array();
        $result = DBQuery("SELECT name, vorname, klasse,REPLACE(mobp, ' ','') as mobp, REPLACE(mobg, ' ', '') as mobg"
            . " FROM {$rm_tbl_teilnehmer} "
            . " WHERE `rmactiv` = 1 and `klasse` in ({$classes})"
            . " ORDER BY klasse, name, vorname"
        );
        if ($result) {
            $row = DBFetchAssoc($result);
            while ($row) {
                $table[] = $row;
                $row = DBFetchAssoc($result);
            }
        }
        reset($table);
        return $table;
    }
        
        
}