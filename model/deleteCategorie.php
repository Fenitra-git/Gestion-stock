<?php
include 'connexion.php';

if (!empty($_GET['id_categorie'])) {
    $sql = "SELECT COUNT(*) AS nbre FROM article WHERE id_categorie=?";
    $req = $connexion->prepare($sql);
    $req->execute(array($_GET['id_categorie']));
    $article = $req->fetch();

    if (!empty($article) && $article['nbre'] > 0) {
        $_SESSION['message']['text'] = "Impossible de supprimer cette catégorie car elle est utilisée";
        $_SESSION['message']['type'] = "danger";
    } else {
        $sql = "DELETE FROM categorie_produit WHERE id_categorie=?";
        $req = $connexion->prepare($sql);
        $req->execute(array($_GET['id_categorie']));

        if ($req->rowCount() != 0) {
            $_SESSION['message']['text'] = "Catégorie supprimée avec succès";
            $_SESSION['message']['type'] = "danger";
        } else {
            $_SESSION['message']['text'] = "Impossible de supprimer la catégorie";
            $_SESSION['message']['type'] = "danger";
        }
    }
} else {
    $_SESSION['message']['text'] = "Element introuvable pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/categorie.php');
