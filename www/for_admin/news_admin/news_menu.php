<?php
require_once ("../../../include/inc.php");
require_once ("../../../include/functions.php");
require_once ("../../../include/classes.php");

$bodyStart = <<<EOT
<body class=menu_body>
    <div class=menu_body>
EOT;

$newsDates = new NewsDates();
$width = 150 + (count($newsDates->list) +1) * 100;
$renderedHTML = <<<EOT
        <table>
            <tr>
                <td class=nav width=150>Liveticker verwalten</td>
EOT;
foreach ($newsDates->list as $newDate)
{
    $renderedHTML .= <<<EOT
                <td class=navlink width=80>
                    <a href=news.php?datum={$newDate['datum']} target=news_main>{$newDate['titel']}</a>
                </td>
EOT;
}
$renderedHTML .= <<<EOT
            </tr>
        </table>
EOT;

// ------------------------------------------------------------------------------------------------
// Common HTML Output
// ------------------------------------------------------------------------------------------------

rm_displayPage($renderedHTML, $bodyStart);

?>
