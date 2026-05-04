<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$db_host = 'localhost';
$db_name = 'insecure_notes'; 
$db_user = 'postgres';
$db_pass = 'admin'; 

$conn = pg_connect("host=$db_host dbname=$db_name user=$db_user password=$db_pass");

if (!$conn) {
    
    die("Error de conexión");
}


ini_set('session.cookie_httponly', 0); 
ini_set('session.cookie_samesite', ''); 
ini_set('session.cookie_secure', 0);   
ini_set('session.use_strict_mode', 0); 

session_start(); 

?>