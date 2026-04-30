<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Indian/Mauritius');

$nom_serveur = "localhost";
$nom_BD = "gestion_stock";
$user = "root";
$mdp ="";

try {
    $connexion = new PDO("mysql:host=$nom_serveur; dbname=$nom_BD", $user, $mdp);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $e) {
    die("Erreur de connexion: " .$e->getMessage());
}
