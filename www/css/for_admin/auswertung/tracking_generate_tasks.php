<?php
// TODO: Tracking Task Dateien erstellen

require_once ('inc.php');

error_reporting(E_ALL);

/*
 * Generate Task files for tracking services:
 * - upload SeeYou cup (not cupx) file to task file archive with current date and time as file name (so you can upload as many variants as you like)
 * - get tasks for each class
 * - generate one task file per class in the designated directory (e.g. <websiteroot>/trk, see $rm_tracking_dir)
 */

function ImportCSV2Array($filename)
{
	$row = 0;
	$col = 0;
	
	$handle = @fopen($filename, "r");
	if ($handle)
	{
		while (($row = fgetcsv($handle, 4096)) !== false)
		{
//			echo print_r($row);
			if (empty($fields))
			{
				$fields = $row;
				continue;
			}
			
			foreach ($row as $k=>$value)
			{
				$results[$col][$fields[$k]] = $value;
			}
			$col++;
			unset($row);
		}
		if (!feof($handle))
		{
			echo "Error: unexpected fgets() fail";
		}
		fclose($handle);
	}
	
	return $results;
}

$filename = "{$rm_resources}/seeyou/test.csv";
$csvArray = ImportCSV2Task($filename);

echo print_r($csvArray);
/* 
foreach ($csvArray as $row) {
	echo $row['column1'];
	echo $row['column2'];
	echo $row['column3'];
}
 */
// main body

// upload cup file


$filename = 'test.cup';


// read CUP into CSV array

$cupContent = ImportCSV2Array($filename);

foreach ($cupContent as $row) {
	echo $row['column1'];
}



?>