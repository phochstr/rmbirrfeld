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
$gliderquery = <<<EOT
   SELECT 
        klasse
        , vorname
        , name
        , wk
        , flugzeug
        , flarmid
    FROM $rm_tbl_teilnehmer WHERE rmactiv = 'ja' 
    ORDER BY wk ASC;
EOT;


$res = DBQuery($gliderquery);

$gliderdb = DBFetchArray($res);

$renderedHTML = "<pre>" + print_a($gliderdb) + "</pre>";

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPageAndSponsors('glideandseek - gliders', 'page', $renderedHTML);



?>