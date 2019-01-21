<?php
session_start();
error_reporting(E_ALL);
// var_dump($_SESSION);

if ($_SESSION['logged_in']) {
    session_unset();
    session_destroy();
}
header("Location: anmeld-start.php");
?>
