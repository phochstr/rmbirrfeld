<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");
require_once ("../../include/classes.php");
require_once ("../../include/TeilnehmerSMS.php");

error_reporting(E_ALL);

function addresseeString($class)
{
    $teilnehmer_list = new Teilnehmer($class);
    $text = "";
    foreach ($teilnehmer_list->list as $teilnehmer) {
        $teilnehmer['mobg'] = str_replace(" ", "", $teilnehmer['mobg']);
        $teilnehmer['mobp'] = str_replace(" ", "", $teilnehmer['mobp']);
        if ($teilnehmer['mobp'] == '' && $teilnehmer['mobg'] == '') {
            // no mobile number, no SMS.
            continue;
        }
        if ($text != "") {
            $text .= ", ";
        }
        $text .= $teilnehmer['vorname'] . " " . $teilnehmer['name'];
    }
    return $text;
}

// generate SMS number list for $class - private handy number has priority, if no private handy number , then send to business handy number if available.
function smsToString($class)
{
    $teilnehmer_list = new Teilnehmer($class);
    $text = "";
    $sms_nr = "";
    
    foreach ($teilnehmer_list->list as $teilnehmer) {
        if ($teilnehmer['mobp'] == '') {
            if ($teilnehmer['mobg'] == '') {
                // no mobile number, no SMS.
                $sms_nr = "";
                continue;
            } else {
                $sms_nr = $teilnehmer['mobg'];
            }
		} else {
            $sms_nr = $teilnehmer['mobp'];
        }
        if ($sms_nr != "") {
            if ($text != "") { // no comma up front.
                $text .= ", ";
			}
            $text .= str_replace(" ", "", $sms_nr) . "@sms.ecall.ch";
        }
    }
    return $text;
}

function displayErrorMessage($emsg)
{
    return ($emsg == "") ? "" : "<div class=error>$emsg</div>";
}

function smsTable()
{
    $smses = new smses();
    $table = "";
    if (count($smses->list) > 0) {
        $table = "<div class=rm_h2>Gespeicherte SMS</div><table>";
        
        foreach ($smses->list as $sms) {
            $areaname = "sms_" . $sms['id'];
            
            $table .= <<<EOT

			<tr>
				<td class=td_1 width=140><a href=sms_teilnehmer.php?action=loeschen&id={$sms['id']} onclick=\"return confirm('Wirklich l&ouml;schen?')\">l&ouml;schen</a></td>
  				<td class=td_1 rowspan=4><textarea name=\"{$areaname}\" cols=80 rows=4>{$sms['message']}</textarea></td>
  			</tr>
			<tr><td class=td_1><a href=sms_teilnehmer.php?action=kopieren&id={$sms['id']} onclick=\"return confirm('Wirklich &uuml;bernhmen?')\">&uuml;bernehmen</a></td></tr>
			<tr><td class=td_1>{$sms['timestamp']}</td></tr>
			<tr><td class=td_1>{$sms['subject']}</td></tr>
EOT;
        }
        $table .= <<<EOT

		</table>
EOT;
    }
    return $table;
}

/*
 * generate the selection boxes for each defined class.
 * box name is class_<class_number>
 * <class_number> is the index into $class_name.
 * Additionally, there is the OK box. 
 * We can handle a dynamic number of classes.
 */ 

function checkboxBar ($sendTo, $class_name) {
    global $checkboxName_main;
    
    $checked = ($sendTo[0] != 'off') ? "checked" : "";
    $tblLine = <<<EOT
                <td class=td_1>OK <input type="checkbox" name="{$checkboxName_main}0" {$checked} onchange="doSubmit()"></td>                
EOT;

    foreach ($class_name as $k => $v) { 
        if ($k > 0) {
            $checked = ($sendTo[$k] != 'off') ? "checked" : "";
            $tblLine .= <<<EOT
                <td class=td_1>{$v} <input type="checkbox" name="{$checkboxName_main}{$k}" {$checked} onchange="doSubmit()"></td>                
EOT;
        }
    }  
    return $tblLine;
}


// ------------------------------------------------------
// start of main code
// ------------------------------------------------------

$action =   getRequestOrInit('action', '');
$id =       getRequestOrInit('id', '');
$subject =  getRequestOrInit('subject', $rm_name_lang);
$message =  getRequestOrInit('message', '');
$mode =     getRequestOrInit('mode', '');


$checkboxName_main = 'sms';
$smsto = "";
$addressees = "";

$sendTo[0] = getRequestOrInit($checkboxName_main . '0', 'off');

if ($sendTo[0] == 'on') {
    $smsto = $smsto_list_ok;
    $addressees = "<tr><td><b>OK: </b></td><td>$smsto</td></tr>";
}
foreach ($class_name as $k => $v) {
    // skip select message at index 0
    if ($k > 0) {
        $checkboxName = $checkboxName_main . $k;  
        $sendTo[$k] = getRequestOrInit($checkboxName, 'off');
        if ($sendTo[$k] == 'on') {
            $smsNrs = smsToString($k);
            $smsNames = "<tr><td><b>{$class_name[$k]}: </b>" . addresseeString($k) . "</td></tr>";
            if ($smsto != "") {
                $smsto .= ", ";
            }
            $smsto .= $smsNrs;
            $addressees .= $smsNames; 
        }
    }
}
$addressees .= "<tr><td>$smsto</td></tr>";
$error_message = '';
$smses = new smses();


switch ($action) {
    case 'loeschen':
        $smses->delete($id);
        break;
    
    case 'speichern':
        $smses->insert($subject, $message);
        break;
    
    case 'kopieren':
        $sms = $smses->item_by_id($id);
        $subject = $sms['subject'];
        $message = $sms['message'];
        break;
    
    case 'senden':
        $header = "From: {$sm_mail}";
        if (! mail($smsto, $subject, $message, $header)) {
            $error_message = "SMS konnte nicht verschickt werden! #$smsto#, #$subject#, #$message#, #$header#";
        } else {
            $error_message = "SMS erfolgreich verschickt! #$smsto#, #$subject#, #$message#, #$header#";
        }
        
        // save mail in database.
        $smses->insert($subject, $message);
        break;
    
    case 'testen':
        $smsto = $smsto_list_test;
        $header = "From: {$sm_mail}";
        
        if (! mail($smsto, $subject, $message, $header)) {
            $error_message = "Test-SMS konnte nicht verschickt werden! #$smsto#, #$subject#, #$message#, #$header#";
        }
        // save mail in database.
        $smses->insert($subject, $message);
        break;
}
$emsg = displayErrorMessage($error_message);
$smsTable = smsTable();
$checkBoxBarTableLine = checkBoxBar($sendTo, $class_name);
// var_dump($checkBoxBarTableLine);
// var_dump($class_name);
// var_dump($sendTo);


// -------------------------------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------------------------------------
// the following heredoc contains the complete output of this page. Everything above this comment generates no output.
// -------------------------------------------------------------------------------------------------------------------------
echo <<<EOT
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<style type="text/css">
	<!--
	@import url(../css/rm.css);
	-->
	</style>
	<base target="_self">
</head>

<body>
<script LANGUAGE="javascript">
	function doSubmit() { document.sms.submit(); }
</script>
<div class=rm_h1>SMS verschicken an ...</div><br>
	<form name="sms">
		<table>
			<tr>
			     {$checkBoxBarTableLine}
			<tr>
		</table>

		<div class=rm_h3>SMS geht an folgende Teilnehmer:</div>
		<br>
		<table>
			{$addressees}
		</table>

		<table>
			<tr>
				<td class=td_1 width=140>Subject</td>
				<td><input 		name="subject" 	size="50" value="{$subject}"></input></td>
			</tr>
			<tr>
				<td class=td_1>Text</td>
				<td><textarea 		name="message" 	cols="80" rows="2">{$message}</textarea></td>
			</tr>
		</table>

		<input type="submit" name="action" value="senden" onclick="return confirm('Wirklich senden?')"></input>
		<input type="submit" name="action" value="testen"></input>
		<input type="submit" name="action" value="speichern" onclick="return confirm('Wirklich speichern?')"></input>
	</form>

	{$emsg}
	{$smsTable}

</body>
</html>
EOT;
?>

