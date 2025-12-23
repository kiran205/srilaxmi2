<?php
include_once("config/dbconn.php");
require_once('lib/func.php');

if(isset($_POST['service_id'])) {
    $obj = new cDbUtils();
    $service_id = $_POST['service_id'];
    
    if($obj->deleteService($service_id)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>