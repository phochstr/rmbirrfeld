<?php
require_once ('inc.php');

$renderedHTML = <<<EOT
        <table>
          <tr> 
            <td class="nav">Restaurant SM</td>
            <td class="navlink"><a href="einleitung.php">&nbsp;Einleitung&nbsp;</a></td>
            <td class="navlink"><a href="menukarte.php">&nbsp;Menukarte&nbsp;</a></td>
          </tr>
        </table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage('Newsverwaltung', 'hnav', $renderedHTML);

?>

