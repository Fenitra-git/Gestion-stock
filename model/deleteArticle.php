<?php
include 'connexion.php';

if (!empty($_GET['id_article'])) {
    
    $sql = "UPDATE article SET etat=? WHERE id_article=?";

    $req = $connexion->prepare($sql);
    $req->execute(array(0, $_GET['id_article']));

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Article supprimé avec succès";
        $_SESSION['message']['type'] = "danger";
    } else {
        $_SESSION['message']['text'] = "Impossible de supprimer l'article";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Element introuvable pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/article.php');
