<?php

$host = "localhost";
$user = "admin";
$password = "";
$database = "bibliothequePHP";


try {
    $table = new mysqli($host, $user, $password, $database);
} catch (mysqli_sql_exception $e) {
    die("Connexion échouée : " . $e->getMessage());
}
?>