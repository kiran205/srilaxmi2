<?php 
session_start();
include_once("config/dbconn.php"); 
session_destroy();
header('Location: '.SITE_PATH);
?>