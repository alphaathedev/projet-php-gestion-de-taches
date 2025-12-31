<?php

$host = "localhost";
$dbname = "task_manager";
$user = "root";       
$pass = "";         

try {
   
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

     // echo "Connexion réussie !"; 

} catch (PDOException $e) {
   
    die("Erreur de connexion : " . $e->getMessage());
}
