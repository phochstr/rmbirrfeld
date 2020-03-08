<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
        <table>
          <tr> 
            <td class="nav">Checks und Administration</td>
	        <td class="navlink"><a href="frame_ok.php?hnav=foto_upload/foto_upload_hnav.php&page=foto_upload/picture_list.php">Foto Verwaltung</a></td>
            <td class="navlink"><a href="teilnehmer_check.php">Admin Check</a></td>
            <td class="navlink"><a href="auswertung/teilnehmerdaten.php">ID Check</a></td>
          </tr>
        </table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Admin Checks', 'hnav', $renderedHTML);

?>

