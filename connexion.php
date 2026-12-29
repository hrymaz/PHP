<?php 
$dsn = "mysql:host=db;dbname=atelier;charset=utf8mb4";

$user = "root" ; 
$passwored = "atelier";

try{

    $pdo = new PDO($dsn, $user, $passwored); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


}catch(PDOException $e){ 

      echo "❌ Erreur de connexion : " . $e->getMessage(); 
 }
?>
