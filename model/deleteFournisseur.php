<?php
include 'connexion.php';

if (!empty($_GET['id_fournisseur'])) {

    $sql = "UPDATE fournisseur SET etat=? WHERE id_fournisseur=?";

    $req = $connexion->prepare($sql);
    $req->execute(array(0, $_GET['id_fournisseur']));

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Fournisseur supprimé avec succès";
        $_SESSION['message']['type'] = "danger";
    } else {
        $_SESSION['message']['text'] = "Impossible de supprimer le fournisseur";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Element introuvable pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/fournisseur.php');
