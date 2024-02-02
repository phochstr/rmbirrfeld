<?php

function varDumpToString($var) {
    ob_start();
    var_dump($var);
    $result = ob_get_clean();
    return $result;
}

function getSponsors(string $sponsors_csv) {
    $rows = array_map('str_getcsv', file($sponsors_csv));
    $header = array_shift($rows);
    $sponsors = array();
    foreach ($rows as $row) {
        $sponsors[] = array_combine($header, $row);
    }
    return $sponsors;    
}


$base = $_SERVER['DOCUMENT_ROOT'];
$rm_web_offset = '/www';
$rm_root = $base . $rm_web_offset;

$csvFile = "{$rm_root}/for_everybody/sponsoren/sponsoren.csv";

/* 
$csvData = [];

if (($handle = fopen($csvFile, 'r')) !== false) {
    // Read the first row as headers
    $headers = fgetcsv($handle);

    // Loop through the remaining rows
    while (($row = fgetcsv($handle)) !== false) {
        // Combine headers with row data to create an associative array
        $rowData = array_combine($headers, $row);

        // Add the associative array to the main data array
        $csvData[] = $rowData;
    }

    fclose($handle);
}

// Now $csvData contains the CSV data as an associative array
echo varDumpToString($csvData);
echo "\n --\n";
*/

$sponsors = [];
$sponsors = getSponsors($csvFile);
echo varDumpToString($sponsors);

print "\r\n---------------------------------------------\r\n";
echo chr(13) . chr(10);

$x = shuffle($sponsors);

echo varDumpToString( $sponsors);

?>