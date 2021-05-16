<?php
require_once ('inc.php');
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
 * - there is a single list of all gliders in all classes delivered as a separate endpoint/URL
 * - the task URLs are built from the competition URL on SoaringSpot
 */

/*
 * generate the common aircraft data file according to the spec:
 * [
    {
        "comp": "<class id>",
        "name": "<vorname> <name>",
        "cn": "<wk>",
        "glider": "<flugzeug>",
        "hc": true,
        "flarm": ["<FlarmId>"],
        "status": null,
        // following left away as it is optional
        "launch": "", 
        "start": "",
        "finish": "",
        "landout": {
            "time": "",
            "pos": [lat, lng],
            "w3w": ""
        }
    }
]
 */

function gsTrackingWriteAircraftFile() {
    global $rm_tbl_teilnehmer, $rm_tracking_dir;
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
    }
    if (!is_dir($rm_tracking_dir)) {
        if (!mkdir($rm_tracking_dir, 0744, true)) {
            die('Failed to create tracking folder');
        }
    }
    // finally, write aircraft data json in file www/trk/aircraft.json
    file_put_contents("$rm_tracking_dir/aircraft.json", json_encode($aircraftdata, JSON_UNESCAPED_UNICODE));
}

/*
 * generate the competition data file, according to the spec:
 *  
 * {
 *   "comps": [
 *       {
 *           "id": "<class id>",
 *           "name": "<class name> - <rm name lang>",
 *           "short": "<clas name>",
 *           "task": "<SoaringSpot Day's competition URL>",
 *           "colour": "#ff0000" // optional
 *       }
 *   ],
 *   "gliders": "Url to an endpoint following the aircraft-data-interface with optional additional attributes defined below"
 * }
 * where asoaringspot url to a task is structured as follows:
 * https://www.soaringspot.com/de/rm-birrfeld-2017/tasks/offene/task-1-on-2017-05-13
 * < site & language             ><comp name      >     <class ><tasknr. ><compdate>
 * - site & language: fixed
 * - comp name: defined in soaringspot admin settings, edit competition, Competition, edit, permalink
 * - class: defined in soaringspot admin settings, edit competition, Classes, edit, class permalink. Use the $class_tracking_name names from inc.php in Soaringspot.
 * - tasknr.: "task-<n>-on-" more or less fixed.
 * - compdate: yyyy-mm-dd. needs to be today's date.
 */

function gsTrackingGenerateCompetitionsFile() {
    global $class_key, $class_tracking_color, $class_tracking_name, $rm_name_kurz, $rm_name_lang, $rm_soaringspot_url, $rm_tracking_dir, $rm_tracking_dir_url;
// preliminaries
// tasks/offene/task-1-on-2017-05-13
    $today = date('Y-m-d');
    
    $competitions = <<<EOT
    {
        "comps":[';
    EOT;
    foreach ($class_key as $class) {
        if ($class != 0) {
            $current_competition = getCurrentCompetitionNumber($class);
            $competitions .= <<<EOT
            {            
                "id": "$class",
                    "name": "${class_name[$class]} - $rm_name_lang",
                    "short": "${class_tracking_name[$class]} - $rm_name_kurz",
                    "task": "$rm_soaringspot_url/tasks/${class_tracking_name[$class]}/task-${current_competition}-on-${today}",
                    "colour": "${class_tracking_color[$class]}"
            },
    EOT;
        }
    }
    
    // now, we have a superfluous "," after the last comp data block - remove it
    $competitions = substr($competitions, 0, strlen($competitions) - 1) . <<<EOT
        ],
        "gliders": "${rm_tracking_dir_url}/aircraft.json"
    }
    EOT;
    
    if (!is_dir($rm_tracking_dir)) {
        if (!mkdir($rm_tracking_dir, 0744, true)) {
            die('Failed to create tracking folder');
        }
    }
    // finally, write competitions data json in file www/trk/competitions.json
    file_put_contents("$rm_tracking_dir/competitions.json", $competitions);
}

function getCurrentCompetitionNumber(int $class) {
    global $rm_tbl_config, $class_tracking_name;
    // get current competition number of given class today from the configuration database table.
    $today = date('Y-m-d');
    
    
    return '1';
}
?>