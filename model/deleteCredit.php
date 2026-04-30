<?php
include 'connexion.php';

if (!empty($_GET['id_credit'])) {
    $sql = "UPDATE credit SET etat=? WHERE id_credit=?";

    $req = $connexion->prepare($sql);
    $req->execute(array(0, $_GET['id_credit']));

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Client crédit supprimé avec succès";
        $_SESSION['message']['type'] = "danger";
    } else {
        $_SESSION['message']['text'] = "Impossible de supprimer le client credit";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Element introuvable pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/credit.php');
