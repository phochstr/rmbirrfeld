<?php
require_once ("../../include/inc.php");
require_once ("../../include/functions.php");
require_once ("../../include/classes.php");
require_once ("../../include/class.phpmailer.php");

/**
 * create list of mail recipients as "F.
 * name, " entries, i.e. first char of first name and last name followed by comma space.
 *
 * @param string $participant
 *            (on, off)
 * @param string $nonparticipant
 *            (on, off)
 */
function addresseeString($participant, $nonparticipant)
{
    require_once ("../../include/inc.php");
    $teilnehmer_list = new Teilnehmer();
    $text = '';
    foreach ($teilnehmer_list->list as $teilnehmer) 
	{
        if ($teilnehmer['email'] == '')	continue;
        
        if (($participant == 'on' && $teilnehmer['rmactiv'] == 'ja') || ($nonparticipant == 'on' && $teilnehmer['rmactiv'] == 'nein')) 
		{
            $text .= substr($teilnehmer['vorname'], 0, 1) . ".&nbsp;{$teilnehmer['name']}, ";
        }
    }
    return ($text == '') ? encodeToUtf8("") : encodeToUtf8("{$text}");
}

function displayErrorMessage($emsg)
{
    return ($emsg == "") ? "" : "<div class=error>$emsg</div>";
}

function emailTable()
{
    $emails = new emails();
    if (count($emails->list) > 0) {
        $table = <<<EOT
	<div class=rm_h2>Gespeicherte E-Mails</div>
		<table>
EOT;
        
        foreach ($emails->list as $email) {
            $areaname = "emailtext" . $email['id'];
            $text = encodeToUtf8($email['welcome'] . "\n\n{$email['message']}\n\n{$email['greeting']}\n");
            
            $table .= <<<EOT

			<tr>
				<td class=td_1 width=30%>
					<a href=email_teilnehmer.php?action=loeschen&id={$email['id']} onclick=\"return confirm('Wirklich l&ouml;schen?')\">l&ouml;schen</a>
				</td>
  				<td class=td_1 width=70% rowspan=4>
  					<textarea name=\"{$areaname}\" cols="80" rows="10">$text</textarea>
  				</td>
  			</tr>
			<tr>
				<td class=td_1><a href=email_teilnehmer.php?action=kopieren&id={$email['id']} onclick=\"return confirm('Wirklich &uuml;bernhmen?')\">&uuml;bernehmen</a></td>
			</tr>
			<tr>
				<td class=td_1>{$email['timestamp']}</td>
			</tr>
			<tr>
				<td class=td_1>{$email['subject']}</td>
			</tr>
EOT;
        }
        $table .= <<<EOT

		</table>
EOT;
    }
    return $table;
}
// ------------------------------------------------------
// start of main code
// ------------------------------------------------------

$action 		= getRequestOrInit('action', '');
$id 			= getRequestOrInit('id', '');
$welcome 		= getRequestOrInit('welcome', 'Liebe Teilnehmende');
$subject 		= getRequestOrInit('subject', $rm_name_lang);
$greeting 		= getRequestOrInit('greeting', 'Liebe Gruesse, das SM Birrfeld Team');
$message 		= getRequestOrInit('message', '');
$mode 			= getRequestOrInit('mode', '');
$class 			= getRequestOrInit('class', '');
$participant	= getRequestOrInit('participant', 'off');
$nonparticipant	= getRequestOrInit('nonparticipant', 'off');
$ok				= getRequestOrInit('ok', 'off');

$error_message = '';
$tmp_message = "{$welcome}\n\n{$message}\n\n{$greeting}\n";
$tmp_message = encodeToIso($tmp_message);
$emails = new emails();

switch ($action) 
{

    case 'loeschen':
        $emails->delete($id);
        break;

		case 'speichern':
        $emails->insert($subject, $welcome, $message, $greeting);
        break;

	case 'kopieren':
        $email = $emails->item_by_id($id);
        $subject = $email['subject'];
        $welcome = $email['welcome'];
        $message = $email['message'];
        $greeting = $email['greeting'];
        break;
    
    case 'senden':
		$PHPMailer = new PHPMailer();
		$PHPMailer->From      	= $sm_mail;
		$PHPMailer->FromName	= "SM 2018 Birrfeld";

		$PHPMailer->Subject		= $subject;
		$PHPMailer->Body		= $tmp_message;

		$tmp_list_ok = '';
		if ($ok == 'on' ) 
		{
			$PHPMailer->AddAddress( $mailto_list_ok );
			$tmp_list_ok = $mailto_list_ok;
		}
//		foreach($mailto_list_ok as $tmp_email)		$PHPMailer->AddBCC( $tmp_email );
	
        $teilnehmer_list = new Teilnehmer();
        foreach ($teilnehmer_list->list as $teilnehmer) 
		{
            if ($teilnehmer['email'] == '')										        continue;
            if ($participant == 'on' && $teilnehmer['rmactiv'] == 'ja')					$PHPMailer->AddBCC( $teilnehmer['email'] );
            if ($nonparticipant == 'on' && $teilnehmer['rmactiv'] == 'nein')			$PHPMailer->AddBCC( $teilnehmer['email'] );

        }
 		if (!$PHPMailer->Send())
		{
            $error_message = "E-Mails konnten nicht verschickt werden! ".$PHPMailer->ErrorInfo;
		}
		
		// save mail in database.
        $emails->insert($subject, $welcome, $message, $greeting);
       break;
    
    case 'testen':
		$PHPMailer = new PHPMailer();
		$PHPMailer->CharSet = "utf-8";

		$PHPMailer->From      	= $sm_mail;
		$PHPMailer->FromName	= "SM 2018 Birrfeld";
		
		$PHPMailer->Subject		= $subject;
		$PHPMailer->Body		= utf8_decode($tmp_message);
		
		$PHPMailer->AddAddress( $mailto_list_test );
		
 		if (!$PHPMailer->Send())
		{
            $error_message = "E-Mails konnten nicht verschickt werden! ".$PHPMailer->ErrorInfo;
		}
 
		// save mail in database.
        $emails->insert($subject, $welcome, $message, $greeting);
        break;
}

$addressees 			= addresseeString($participant, $nonparticipant);
$emsg 					= displayErrorMessage($error_message);
$mailTable 				= emailTable();
$okChecked 				= ($ok == 'on') ? "checked" : "";
$participantChecked 	= ($participant == 'on') ? "checked" : "";
$nonparticipantChecked	= ($nonparticipant == 'on') ? "checked" : "";
		
if ($ok == 'on' ) 
{	
	$tmp_list_ok = $mailto_list_ok;
}

// -------------------------------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------------------------------------
// the following heredoc contains the complete output of this page. Everything above this comment generates no output.
// -------------------------------------------------------------------------------------------------------------------------
header('Content-Type: text/html; charset=UTF-8');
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
	function doSubmit() { document.email.submit(); }
</script>


<div class=rm_h1>E-Mails an die Teilnehmer</div><br>
	<form name="email">
		<table>
			<tr>
				<td class=td_1>
					Mail an OK<input type="checkbox" name="ok" {$okChecked} onchange="doSubmit()">
				</td>
				<td class=td_1>
					Mail an angemeldete Teilnehmer<input type="checkbox" name="participant" {$participantChecked} onchange="doSubmit()">
				</td>
				<td class=td_1>
					Mail an unentschlossene<input type="checkbox" name="nonparticipant" {$nonparticipantChecked} onchange="doSubmit()"></td>
				</td>
			<tr>
		</table>

		<div class=rm_h3>E-Mails geht an folgende Teilnehmer:</div>
		<table>
			<tr>
				<td>
					{$addressees}
				</td>
			</tr>
		</table>

		<div class=rm_h3>E-Mails geht an folgende OK-Teilnehmer:</div>
		<table>
			<tr>
				<td>
					{$tmp_list_ok}
				</td>
			</tr>
		</table>

		<div class=rm_h3>Test geht an:</div>
		<table>
			<tr>
				<td>
					{$mailto_list_test}
				</td>
			</tr>
		</table>

		<table width=1000>
			<tr>
				<td class=td_1>Subject</td>
				<td><input 		name="subject" 	size="50" value="{$subject}"></input></td>
			</tr>
			<tr>
				<td class=td_1>Begr&uuml;ssung</td>
				<td><input name="welcome" 	size="50" value="{$welcome}"></input></td>
			</tr>
			<tr>
				<td class=td_1>Text</td>
				<td><textarea 		name="message" 	cols="80" rows="10">{$message}</textarea></td>
			</tr>
			<tr>
				<td class=td_1>Gruss</td>
				<td><input 			name="greeting" 	size="50" value="{$greeting}"></input></td>
			</tr>
		</table>

		<input type="submit" name="action" value="senden" 		onclick="return confirm('Wirklich senden?')"></input>
		<input type="submit" name="action" value="testen" 		onclick="return confirm('Wirklich testen?')"></input>
		<input type="submit" name="action" value="speichern" 	onclick="return confirm('Wirklich speichern?')"></input>
	</form>

	{$emsg}
	{$mailTable}

</body>
</html>
EOT;
?>

