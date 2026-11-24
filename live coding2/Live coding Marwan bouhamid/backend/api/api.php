<?php

ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
require_once __DIR__ . "/../services/services.php";

header('Content-Type : application/json');
$methode = $_SERVER["REQUEST_METHOD"];
$services = new Services();
if($methode == "GET"){
echo json_encode($services->listerGroupeMusculaire());
}
if($methode == "POST"){
echo json_encode($services->ajouterGroupeMusculaire());
}