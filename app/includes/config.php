<?php
ob_start(); //Turns on output buffering 
session_start();

date_default_timezone_set("Asia/Dubai");

try {
    $con = new PDO("mysql:dbname=wellnessoo_db;host=localhost", "root", "rootroot");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
}
catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>