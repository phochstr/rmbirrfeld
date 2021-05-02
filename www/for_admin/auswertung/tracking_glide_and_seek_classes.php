<?php
require_once ('dblib.inc.php');

/*
 * generates a competition data set for www.glideandseek.org; see 
 * https://glideandseek.com/about/interfaces/comp-data-interface.html#comp-data-interface:
 * {
 *   "comps": [
 *       {
 *           "id": "15m-2020",
 *           "name": "UK 15m National Championships 2020",
 *           "short": "15m Class",
 *           "task": "Url to an endpoint following the task-data-interface schema or a Soaringspot task url",
 *           "colour": "#ff0000" // optional
 *       }
 *   ],
 *   "gliders": "Url to an endpoint following the aircraft-data-interface with optional additional attributes defined below"
 * }
 * where 
 * - there is one entry per class as a "comp"
 * - there is a single list of all gliders in all classes dlivered as a separate endpoint
 * - the task URLs are built from the competition URL on SoaringSpot
 */

/*
 * [
    {
        "comp": "<class id>",
        "name": "<vorname> <name>",
        "cn": "123",
        "glider": "K6e",
        "hc": true,
        "flarm": ["DDEEFF"],
        "status": "Landed out",
        "launch": "12:35",
        "start": "13:01",
        "finish": "15:26",
        "landout": {
            "time": "15:28",
            "pos": [lat, lng],
            "w3w": "what.three.words"
        }
    }
]
 */

// initialize aircraft data array
$aircraftdata = array();
$renderedHTML = '';
$gliderquery = <<<EOT
   SELECT
        klasse as comp
        , CONCAT( vorname, ' ', name) as name
        , wk as cn
        , flugzeug as glider
        , flarmid as flarm
    FROM $rm_tbl_teilnehmer WHERE rmactiv = 'ja'
    ORDER BY wk ASC;
EOT;
$ResultPointer = DBQuery($gliderquery);
// $renderedHTML .= "query result: <pre>" . print_r($ResultPointer, true) . "</pre><p />";

// if we got results, then construct the aircraft data array.
if ($ResultPointer) {
    
    $gliderdb = DBFetchAllAssoc($ResultPointer);
    $rows = count($gliderdb);
    
    for ($i = 0; $i < $rows; $i ++) {
        $aircraft = array (
            'comp' => $gliderdb[$i]['comp'],
            'name' => $gliderdb[$i]['name'],
            'cn' => $gliderdb[$i]['cn'],
            'glider' => $gliderdb[$i]['glider'],
            'flarm' => array($gliderdb[$i]['flarm']),
            'status' => null
        );
        $aircraftdata[] = $aircraft;
    }
    // $renderedHTML .= "glider db: <pre>" . print_r($gliderdb, true) . "</pre><p />";
}
// $renderedHTML .= "aircraft data: <pre>" . print_r($aircraftdata, true) . "</pre><p />";
$renderedHTML = json_encode($aircraftdata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('glideandseek - gliders', 'page', $renderedHTML);



?>