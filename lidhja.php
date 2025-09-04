<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "Mobileshop";


$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
	die("Lidhja me bazen e te dhenave deshtoi!");
}

?>