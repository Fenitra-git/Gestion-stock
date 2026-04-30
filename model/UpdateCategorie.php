<?php
include 'connexion.php';

// test si les info dans le formulaire ont bine été saisie
if (
    !empty($_POST['libelle_categorie'])
    && !empty($_POST['id_categorie'])
) {
    $sql = "UPDATE categorie_produit SET libelle_categorie=? WHERE id_categorie=?";

    // Preparer le fichier de connexion
    $req = $connexion->prepare($sql);

    // On va executer et faire un tableau de notre PDO où on va passer nos info
    $req->execute(array(
        $_POST['libelle_categorie'],
        $_POST['id_categorie']
    ));

    // On vérifie si les lignes ont bien été modifier
    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Catégorie modifiée avec succès"; // On stock le message dans Session
        $_SESSION['message']['type'] = "succes";
    } else {
        $_SESSION['message']['text'] = "Rien a été modifié";
        $_SESSION['message']['type'] = "warning";
    }
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignée";
    $_SESSION['message']['type'] = "danger";
}

// Redirection du message de la session
header('Location: ../view/categorie.php');
