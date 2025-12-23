<?php
define("SITE_PATH", "http://".$_SERVER["HTTP_HOST"]."/admin/");
define("SITE_URL", "http://".$_SERVER["HTTP_HOST"]."/");
$path = $_SERVER['DOCUMENT_ROOT'] . '/';
define('SITEPATH', str_replace('\\', '/', $path));
define("DB_HOST","localhost");
define("DB_USER","panelspace_laxmi");
define("DB_PASSWORD","Kiran@9027");
define("DB_NAME","panelspace_srilaxmi");
define("SITENAME","https://www.srilaxmisales.com/");
date_default_timezone_set("Asia/Kolkata");

ob_start();
error_reporting(1);
$filename =  basename($_SERVER['PHP_SELF']);
$connection = mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD);
if (!$connection) {
    die("Database connection failed: " . mysqli_error());
}

// 2. Select a database to use
$db_select = mysqli_select_db($connection, DB_NAME);
if (!$db_select) {
    die("Database selection failed: " . mysqli_error());
}

?>
