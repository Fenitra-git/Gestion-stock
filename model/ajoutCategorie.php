<?php
include 'connexion.php';

// test si les info dans le formulaire ont bine été saisie
if ( 
    !empty($_POST['libelle_categorie'])
){
    $sql = "INSERT INTO categorie_produit(libelle_categorie) VALUES (?)";
    
    // Preparer le fichier de connexion
    $req = $connexion->prepare($sql);

    // On va executer et faire un tableau de notre PDO où on va passer nos info
    $req->execute(array(
        $_POST['libelle_categorie']
    ));

    // On vérifie si les lignes ont bien été modifier
    if ($req->rowCount() != 0) {
        $_SESSION  ['message'] ['text'] = "Catégorie ajoutée avec succès"; // On stock le message dans Session
        $_SESSION  ['message'] ['type'] = "succes";
    } else {
        $_SESSION  ['message'] ['text'] = "Une erreur s'est produite lors de l'ajout duCatégorie"; 
        $_SESSION  ['message'] ['type'] = "danger";
    }
} else {
    $_SESSION  ['message'] ['text'] = "Une information obligatoire non renseignée"; 
    $_SESSION  ['message'] ['type'] = "danger";
}

// Redirection du message de la session
header('Location: ../view/categorie.php');
