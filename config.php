<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "master_class_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion.");
}
?>