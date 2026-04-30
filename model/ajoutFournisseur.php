<?php
include 'connexion.php';

// test si les info dans le formulaire ont bine été saisie
if ( 
    !empty($_POST['nom'])
    && !empty($_POST['prenom'])
    && !empty($_POST['telephone'])
    && !empty($_POST['adresse'])
){
    $sql = "INSERT INTO fournisseur (nom, prenom, telephone, adresse)
    VALUES (?, ?, ?, ?)";
    
    // Preparer le fichier de connexion
    $req = $connexion->prepare($sql);

    // On va executer et faire un tableau de notre PDO où on va passer nos info
    $req->execute(array(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['telephone'],
        $_POST['adresse']
    ));

    // On vérifie si les lignes ont bien été modifier
    if ($req->rowCount() != 0) {
        $_SESSION  ['message'] ['text'] = "Fournisseur ajouté avec succès"; // On stock le message dans Session
        $_SESSION  ['message'] ['type'] = "succes";
    } else {
        $_SESSION  ['message'] ['text'] = "Une erreur s'est produite lors de l'ajout du fournisseur"; 
        $_SESSION  ['message'] ['type'] = "danger";
    }
} else {
    $_SESSION  ['message'] ['text'] = "Une information obligatoire non renseignée"; 
    $_SESSION  ['message'] ['type'] = "danger";
}

// Redirection du message de la session
header('Location: ../view/fournisseur.php');
