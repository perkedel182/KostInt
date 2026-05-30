<?php
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "db_kostint"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Aduh! Jembatan terputus: " . mysqli_connect_error());
}
?>