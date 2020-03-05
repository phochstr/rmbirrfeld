<?php
require_once ('inc.php');
require_once ('functions.php');

$bodyStart = <<<EOT
<body class=menu_body>
    <div>   
EOT;


$teilnehmer = $rm_root . "/resources/photos/teilnehmer/";

$renderedHTML = <<<EOT
        <table>
            <tr>
                <td class=nav width=150>Galerie</td>
                <td class=navlink><a href=picture_list.php?folder={$teilnehmer} target=main>Teilnehmer</a></d>
            </tr>
        </table>

EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
