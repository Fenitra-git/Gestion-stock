<?php
include 'connexion.php';

// test si les info dans le formulaire ont bine été saisie
if (
    !empty($_POST['nom_article'])
    && !empty($_POST['id_categorie'])
    && !empty($_POST['quantite'])
    && !empty($_POST['prix_unitaire'])
    && !empty($_POST['date_fabrication'])
    && !empty($_POST['date_expiration'])
    && !empty($_POST['id_article'])
) {
    $sql = "UPDATE article SET nom_article=?, id_categorie=?, quantite=?, prix_unitaire=?, date_fabrication=?, date_expiration=? WHERE id_article=?";

    // Preparer le fichier de connexion
    $req = $connexion->prepare($sql);

    // On va executer et faire un tableau de notre PDO où on va passer nos info
    $req->execute(array(
        $_POST['nom_article'],
        $_POST['id_categorie'],
        $_POST['quantite'],
        $_POST['prix_unitaire'],
        $_POST['date_fabrication'],
        $_POST['date_expiration'],
        $_POST['id_article']
    ));

    // On vérifie si les lignes ont bien été modifier
    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Article modifié avec succès"; // On stock le message dans Session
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
header('Location: ../view/article.php');
