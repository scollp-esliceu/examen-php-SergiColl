<?php

$serverName = "db";               
$username   = "examen";    
$password   = "examen123";  
$dbName     = "examen_php";         


$conn=new mysqli($serverName,$username,$password,$dbName);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

